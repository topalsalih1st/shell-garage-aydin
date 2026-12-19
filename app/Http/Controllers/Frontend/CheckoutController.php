<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Iyzipay\Options;
use Iyzipay\Model\PaymentCard;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\Address as IyzicoAddress;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\BasketItemType;
use Iyzipay\Model\ThreedsInitialize;
use Iyzipay\Model\ThreedsPayment;
use Iyzipay\Model\Locale;
use Iyzipay\Model\Currency;
use Iyzipay\Model\PaymentChannel;
use Iyzipay\Model\PaymentGroup;
use Iyzipay\Request\CreatePaymentRequest;
use Iyzipay\Request\CreateThreedsPaymentRequest;

class CheckoutController extends Controller
{
    // Checkout Sayfası
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.view')->with('error', 'Sepetinizde ürün bulunmamaktadır.');
        }

        $address = null;
        if (Auth::check()) {
            $userId = Auth::user()->user_id ?? Auth::id();
            $address = Address::where('user_id', $userId)->where('is_default', 1)->first() 
                    ?? Address::where('user_id', $userId)->latest()->first();
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $userAddresses = Auth::check() 
            ? DB::table('addresses')->where('user_id', Auth::id())->get()
            : collect();

        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();

        return view('frontend.checkout.index', compact('cart', 'subtotal', 'address', 'categories', 'brands', 'userAddresses'));
    }

    private function getIyzicoOptions(): Options
    {
        $options = new Options();
        $options->setApiKey(config('services.iyzico.api_key', env('IYZICO_API_KEY')));
        $options->setSecretKey(config('services.iyzico.secret_key', env('IYZICO_SECRET_KEY')));
        $options->setBaseUrl(config('services.iyzico.base_url', env('IYZICO_BASE_URL', 'https://sandbox-api.iyzipay.com')));
        return $options;
    }

    // Siparişi Başlat
    public function process(Request $request)
    {
        $request->validate([
            'selected_address_id' => 'nullable',
            'city'                => 'required_if:selected_address_id,new|nullable|string|max:100',
            'district'            => 'required_if:selected_address_id,new|nullable|string|max:100',
            'neighborhood'        => 'required_if:selected_address_id,new|nullable|string|max:150',
            'address'             => 'required_if:selected_address_id,new|nullable|string',
            'payment_method'      => 'required|in:credit_card,bank_transfer,cash_on_delivery',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.view')->with('error', 'Sepetiniz boş.');
        }

        // Toplam tutar hesabı
        $totalAmount = 0;
        foreach ($cart as $item) {
            $price = is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0);
            $qty   = is_array($item) ? ($item['quantity'] ?? $item['qty'] ?? 1) : ($item->quantity ?? $item->qty ?? 1);
            $totalAmount += ($price * $qty);
        }

        $formattedTotal = number_format($totalAmount, 2, '.', '');
        $orderCode = 'SHL-' . strtoupper(Str::random(6)) . rand(100, 999);

        // Adres Belirleme / Kaydetme
        if ($request->filled('selected_address_id') && $request->selected_address_id !== 'new') {
            $addressId = $request->selected_address_id;
            $savedAddress = Address::find($addressId);
            $city = $savedAddress->city ?? 'Aydin';
            $district = $savedAddress->district ?? 'Efeler';
            $fullAddress = trim(($savedAddress->neighborhood ?? '') . ' ' . ($savedAddress->address ?? ''));
        } else {
            $addressId = DB::table('addresses')->insertGetId([
                'user_id'      => auth()->id(),
                'title'        => $request->title ?? 'Ev',
                'address'      => $request->address,
                'city'         => $request->city,
                'district'     => $request->district,
                'neighborhood' => $request->neighborhood,
                'zipcode'      => $request->zipcode ?? '09000',
                'is_default'   => 0,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            $city = $request->city ?? 'Aydin';
            $district = $request->district ?? 'Efeler';
            $fullAddress = trim(($request->neighborhood ?? '') . ' ' . ($request->address ?? ''));
        }

        // ========================================================
        // 1. KREDİ KARTI: 3D SECURE BAŞLATMA AKIŞI
        // ========================================================
        if ($request->payment_method === 'credit_card') {
            $request->validate([
                'card_name'   => 'required|string',
                'card_number' => 'required|string',
                'card_expiry' => 'required|string',
                'card_cvv'    => 'required|string',
            ]);

            // Callback için sepet ve sipariş bilgilerini session'a atıyoruz
            session()->put('pending_order', [
                'order_code' => $orderCode,
                'address_id' => $addressId,
                'total_amount' => $totalAmount,
                'card_id' => $request->card_id ?? null,
            ]);

            // SKT Parçalama
            $cleanExpiry = str_replace([' ', '-'], '', $request->card_expiry);
            $expiry = explode('/', $cleanExpiry);
            $expireMonth = str_pad($expiry[0] ?? '', 2, '0', STR_PAD_LEFT);
            $expireYear = isset($expiry[1]) ? (strlen($expiry[1]) == 2 ? '20' . $expiry[1] : $expiry[1]) : '';

            $paymentCard = new PaymentCard();
            $paymentCard->setCardHolderName($request->card_name);
            $paymentCard->setCardNumber(str_replace(' ', '', $request->card_number));
            $paymentCard->setExpireMonth($expireMonth);
            $paymentCard->setExpireYear($expireYear);
            $paymentCard->setCvc(trim($request->card_cvv));

            $requestData = new CreatePaymentRequest();
            $requestData->setLocale(Locale::TR);
            $requestData->setConversationId('CONV-' . time());
            $requestData->setPrice($formattedTotal);
            $requestData->setPaidPrice($formattedTotal);
            $requestData->setCurrency(Currency::TL);
            $requestData->setInstallment(1);
            $requestData->setBasketId($orderCode);
            $requestData->setPaymentChannel(PaymentChannel::WEB);
            $requestData->setPaymentGroup(PaymentGroup::PRODUCT);
            // 3DS Callback URL'i burası:
            $requestData->setCallbackUrl(route('checkout.3d.callback'));
            $requestData->setPaymentCard($paymentCard);

            // Alıcı
            $buyer = new Buyer();
            $buyer->setId(auth()->id() ? (string)auth()->id() : '1');
            $buyer->setName(auth()->user()->name ?? 'Salih');
            $buyer->setSurname('Topal');
            $buyer->setGsmNumber('+905350000000');
            $buyer->setEmail(auth()->user()->email ?? 'topalsalih1st@gmail.com');
            $buyer->setIdentityNumber('28562710186');
            $buyer->setRegistrationAddress($fullAddress ?: 'Aydin Efeler');
            $buyer->setIp($request->ip());
            $buyer->setCity($city);
            $buyer->setCountry('Turkey');
            $requestData->setBuyer($buyer);

            // Adres
            $iyzicoAddr = new IyzicoAddress();
            $iyzicoAddr->setContactName(auth()->user()->name ?? 'Salih Topal');
            $iyzicoAddr->setCity($city);
            $iyzicoAddr->setCountry('Turkey');
            $iyzicoAddr->setAddress($fullAddress ?: 'Aydin Efeler');
            $requestData->setShippingAddress($iyzicoAddr);
            $requestData->setBillingAddress($iyzicoAddr);

            // Sepet Kalemleri
            $basketItems = [];
            foreach ($cart as $key => $item) {
                $itemName  = is_array($item) ? ($item['name'] ?? 'Urun') : ($item->name ?? 'Urun');
                $itemPrice = is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0);
                $itemQty   = is_array($item) ? ($item['quantity'] ?? $item['qty'] ?? 1) : ($item->quantity ?? $item->qty ?? 1);

                $bItem = new BasketItem();
                $bItem->setId('ITEM-' . $key);
                $bItem->setName(Str::limit($itemName, 20, ''));
                $bItem->setCategory1('Oto Yedek Parca');
                $bItem->setItemType(BasketItemType::PHYSICAL);
                $bItem->setPrice(number_format($itemPrice * $itemQty, 2, '.', ''));
                $basketItems[] = $bItem;
            }
            $requestData->setBasketItems($basketItems);

            // 3D Secure Başlatma İsteği
            $threedsInitialize = ThreedsInitialize::create($requestData, $this->getIyzicoOptions());

            if ($threedsInitialize->getStatus() === 'success') {
                $rawHtml = $threedsInitialize->getHtmlContent();

                $decodedHtml = base64_decode($rawHtml, true);
                if ($decodedHtml !== false && base64_encode($decodedHtml) === $rawHtml) {
                    $finalHtml = $decodedHtml;
                } else {
                    $finalHtml = $rawHtml;
                }
                
                return view('frontend.checkout.3d-redirect', [
                    'htmlContent' => $finalHtml
                ]);    

                  
            }

            return back()->with('error', '3D Güvenlik Başlatılamadı: ' . $threedsInitialize->getErrorMessage());

            
        }

        // ========================================================
        // 2. HAVALE / KAPIDA ÖDEME AKIŞI
        // ========================================================
        $initialStatus = 'Onay Bekliyor';
        $paymentTypeMap = [
           'bank_transfer'    => 'Havale',
           'cash_on_delivery' => 'Kapıda Ödeme',
        ];
        $paymentType = $paymentTypeMap[$request->payment_method] ?? 'Diğer';

        $order = Order::create([
            'address_id'      => $addressId,
            'user_id'         => auth()->id(),
            'code'            => $orderCode,
            'total_amount'    => $totalAmount,
            'status'          => $initialStatus,
            'payment_method'  => $paymentType,
            'card_id'         => null,
        ]);

        foreach ($cart as $productId => $item) {
            $quantity = is_array($item) ? ($item['quantity'] ?? $item['qty'] ?? 1) : ($item->quantity ?? $item->qty ?? 1);
            $price    = is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0);

            DB::table('order_details')->insert([
                'order_id'   => $order->order_id ?? $order->id,
                'product_id' => $productId,
                'quantity'   => $quantity,
                'price'      => $price,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        session()->forget('cart');

        return redirect()->route('checkout.success', ['code' => $orderCode])
                         ->with('success', 'Siparişiniz başarıyla oluşturuldu!');
    }

    // ========================================================
    // 3. 3D SECURE CALLBACK (Bankadan SMS Onaylandıktan Sonra Dönüş)
    // ========================================================
    public function callback3d(Request $request)
    {
        if ($request->status !== 'success') {
            return redirect()->route('checkout.index')->with('error', '3D Doğrulaması başarısız oldu veya işlem iptal edildi.');
        }

        $threedsRequest = new CreateThreedsPaymentRequest();
        $threedsRequest->setLocale(Locale::TR);
        $threedsRequest->setConversationId($request->conversationId);
        $threedsRequest->setPaymentId($request->paymentId);
        $threedsRequest->setConversationData($request->conversationData);

        $payment = ThreedsPayment::create($threedsRequest, $this->getIyzicoOptions());

        if ($payment->getStatus() === 'success') {
            $cart = session()->get('cart', []);
            $pendingOrder = session()->get('pending_order', []);

            if (empty($pendingOrder)) {
                return redirect()->route('checkout.index')->with('error', 'Sipariş oturumunuz zaman aşımına uğradı.');
            }

            try {
                DB::beginTransaction();

                $order = Order::create([
                    'address_id'      => $pendingOrder['address_id'],
                    'user_id'         => auth()->id(),
                    'code'            => $pendingOrder['order_code'],
                    'total_amount'    => $payment->getPaidPrice(),
                    'status'          => 'Onaylandı',
                    'payment_method'  => 'Kredi Kartı',
                    'card_id'         => $pendingOrder['card_id'] ?? null,
                ]);

                foreach ($cart as $productId => $item) {
                    $quantity = is_array($item) ? ($item['quantity'] ?? $item['qty'] ?? 1) : ($item->quantity ?? $item->qty ?? 1);
                    $price    = is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0);

                    DB::table('order_details')->insert([
                        'order_id'   => $order->order_id ?? $order->id,
                        'product_id' => $productId,
                        'quantity'   => $quantity,
                        'price'      => $price,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    Product::where('id', $productId)->orWhere('product_id', $productId)->decrement('stock', $quantity);
                }

                DB::commit();
                session()->forget(['cart', 'pending_order']);

                return redirect()->route('checkout.success', ['code' => $pendingOrder['order_code']])
                                 ->with('success', '3D Doğrulama tamamlandı, siparişiniz başarıyla alındı!');

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('3D Başarılı fakat Sipariş Kaydı Hatası: ' . $e->getMessage());
                return redirect()->route('checkout.index')->with('error', 'Ödeme alındı ancak sipariş kaydedilemedi: ' . $e->getMessage());
            }
        }

        return redirect()->route('checkout.index')->with('error', 'Ödeme tamamlanamadı: ' . $payment->getErrorMessage());
    }

    // Başarılı Sipariş Sayfası
    public function success($code)
    {
        $order = Order::where('code', $code)->firstOrFail();
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();
        return view('frontend.checkout.success', compact('order', 'categories', 'brands'));
    }
}