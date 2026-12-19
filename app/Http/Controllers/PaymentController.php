<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Address;
use Iyzipay\Options;
use Iyzipay\Model\PaymentCard;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\Address as IyzipayAddress;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\BasketItemType;
use Iyzipay\Model\ThreedsInitialize;
use Iyzipay\Model\ThreedsPayment;
use Iyzipay\Request\CreatePaymentRequest;
use Iyzipay\Request\CreateThreedsPaymentRequest;

class PaymentController extends Controller
{
    private function getOptions()
    {
        $options = new Options();
        $options->setApiKey(config('services.iyzico.api_key', env('IYZICO_API_KEY')));
        $options->setSecretKey(config('services.iyzico.secret_key', env('IYZICO_SECRET_KEY')));
        $options->setBaseUrl(config('services.iyzico.base_url', env('IYZICO_BASE_URL', 'https://api.iyzipay.com')));
        return $options;
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:credit_card,bank_transfer,cash_on_delivery',
            'selected_address_id' => 'required',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Sepetiniz boş.');
        }

        // 1. Adres Belirleme
        $city = $request->city;
        $district = $request->district;
        $fullAddress = $request->address;

        if ($request->selected_address_id !== 'new') {
            $savedAddr = Address::where('address_id', $request->selected_address_id)->first();
            if ($savedAddr) {
                $city = $savedAddr->city;
                $district = $savedAddr->district;
                $fullAddress = trim(($savedAddr->neighborhood ?? '') . ' ' . ($savedAddr->address ?? ''));
            }
        }

        $city = !empty($city) ? $city : 'Aydin';
        $district = !empty($district) ? $district : 'Efeler';
        $fullAddress = !empty($fullAddress) ? $fullAddress : 'Aydin Merkez';

        session()->put('checkout_shipping', [
            'city' => $city,
            'district' => $district,
            'address' => $fullAddress,
        ]);

        // ==========================================
        // SEÇENEK A: KREDİ KARTI (3D SECURE AKIŞI)
        // ==========================================
        if ($request->input('payment_method') === 'credit_card') {
            $request->validate([
                'card_name' => 'required|string',
                'card_number' => 'required|string',
                'card_expiry' => 'required|string',
                'card_cvv' => 'required|string',
            ]);

            // SKT Parçalama (MM/YY)
            $cleanExpiry = str_replace([' ', '-'], '', $request->card_expiry);
            $expiry = explode('/', $cleanExpiry);
            $expireMonth = str_pad($expiry[0] ?? '', 2, '0', STR_PAD_LEFT);
            $expireYear = isset($expiry[1]) ? (strlen($expiry[1]) == 2 ? '20' . $expiry[1] : $expiry[1]) : '';

            // Kart Numarası Temizleme
            $cleanCardNumber = preg_replace('/\D/', '', $request->card_number);

            // Ad ve Soyadı Ayrıştırma (İyzico için zorunlu)
            $rawName = trim($request->card_name ?: auth()->user()->name);
            $nameParts = explode(' ', $rawName);
            if (count($nameParts) > 1) {
                $buyerSurname = array_pop($nameParts);
                $buyerName = implode(' ', $nameParts);
            } else {
                $buyerName = $rawName;
                $buyerSurname = 'Musteri';
            }

            // Telefon Formatlama (+905XXXXXXXXX)
            $rawPhone = preg_replace('/\D/', '', auth()->user()->phone ?? '5555555555');
            if (str_starts_with($rawPhone, '90') && strlen($rawPhone) === 12) {
                $cleanPhone = '+' . $rawPhone;
            } elseif (str_starts_with($rawPhone, '0') && strlen($rawPhone) === 11) {
                $cleanPhone = '+9' . $rawPhone;
            } elseif (strlen($rawPhone) === 10) {
                $cleanPhone = '+90' . $rawPhone;
            } else {
                $cleanPhone = '+905555555555';
            }

            // Sepet Tutarı ve Öğeleri
            $totalPrice = 0;
            $basketItems = [];
            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);
                if ($product->stock < $item['quantity']) {
                    return redirect()->back()->with('error', "{$product->name} için yeterli stok yok.");
                }
                $itemTotal = $product->price * $item['quantity'];
                $totalPrice += $itemTotal;

                $basketItem = new BasketItem();
                $basketItem->setId((string) $product->id);
                $basketItem->setName(mb_substr($product->name, 0, 50));
                $basketItem->setCategory1("Madeni Yag");
                $basketItem->setItemType(BasketItemType::PHYSICAL);
                $basketItem->setPrice(number_format($itemTotal, 2, '.', ''));
                $basketItems[] = $basketItem;
            }

            $formattedTotal = number_format($totalPrice, 2, '.', '');

            // iyzico İstek Paketi
            $iyzicoRequest = new CreatePaymentRequest();
            $iyzicoRequest->setLocale(\Iyzipay\Model\Locale::TR);
            $iyzicoRequest->setConversationId('SHELL_' . uniqid());
            $iyzicoRequest->setPrice($formattedTotal);
            $iyzicoRequest->setPaidPrice($formattedTotal);
            $iyzicoRequest->setCurrency(\Iyzipay\Model\Currency::TL);
            $iyzicoRequest->setInstallment(1);
            $iyzicoRequest->setBasketId("BASKET_" . time());
            $iyzicoRequest->setPaymentChannel(\Iyzipay\Model\PaymentChannel::WEB);
            $iyzicoRequest->setPaymentGroup(\Iyzipay\Model\PaymentGroup::PRODUCT);
            $iyzicoRequest->setCallbackUrl(route('payment.3d.callback'));

            // Kart Bilgisi
            $paymentCard = new PaymentCard();
            $paymentCard->setCardHolderName($rawName);
            $paymentCard->setCardNumber($cleanCardNumber);
            $paymentCard->setExpireMonth($expireMonth);
            $paymentCard->setExpireYear($expireYear);
            $paymentCard->setCvc(trim($request->card_cvv));
            $iyzicoRequest->setPaymentCard($paymentCard);

            // Alıcı Bilgisi
            $buyer = new Buyer();
            $buyer->setId((string) auth()->id());
            $buyer->setName($buyerName);
            $buyer->setSurname($buyerSurname);
            $buyer->setGsmNumber($cleanPhone);
            $buyer->setEmail(auth()->user()->email);
            $buyer->setIdentityNumber('28562710186'); // Canlı algoritma doğrulamalı standart TCKN
            $buyer->setRegistrationAddress(mb_substr($fullAddress, 0, 150));
            $buyer->setIp($request->ip());
            $buyer->setCity($city);
            $buyer->setCountry('Turkey');
            $iyzicoRequest->setBuyer($buyer);

            // Teslimat ve Fatura Adresi
            $iyzicoAddr = new IyzipayAddress();
            $iyzicoAddr->setContactName($rawName);
            $iyzicoAddr->setCity($city);
            $iyzicoAddr->setCountry('Turkey');
            $iyzicoAddr->setAddress(mb_substr($fullAddress, 0, 150));
            $iyzicoRequest->setShippingAddress($iyzicoAddr);
            $iyzicoRequest->setBillingAddress($iyzicoAddr);

            $iyzicoRequest->setBasketItems($basketItems);

            // 3D Secure Başlat
            $threedsInitialize = ThreedsInitialize::create($iyzicoRequest, $this->getOptions());

            if ($threedsInitialize->getStatus() === "success") {
                return view('payment.3d-redirect', [
                    'htmlContent' => base64_decode($threedsInitialize->getHtmlContent())
                ]);
            }

            Log::error('iyzico 3D Başlatma Hatası: ', [
                'errorMessage' => $threedsInitialize->getErrorMessage(),
                'errorCode' => $threedsInitialize->getErrorCode(),
                'errorGroup' => $threedsInitialize->getErrorGroup(),
            ]);

            return redirect()->back()->with('error', '3D Doğrulama başlatılamadı: ' . $threedsInitialize->getErrorMessage());
        }

        // ==========================================
        // SEÇENEK B: HAVALE / KAPIDA ÖDEME
        // ==========================================
        try {
            DB::beginTransaction();

            $totalPrice = 0;
            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->findOrFail($id);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("{$product->name} için yeterli stok bulunmuyor.");
                }
                $totalPrice += ($product->price * $item['quantity']);
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_code' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $totalPrice,
                'payment_method' => $request->payment_method,
                'status' => ($request->payment_method === 'bank_transfer') ? 'pending_payment' : 'processing',
                'shipping_address' => ($city . ' / ' . $district . ' - ' . $fullAddress),
            ]);

            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.success', $order->id)->with('success', 'Siparişiniz başarıyla alındı!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Hata oluştu: ' . $e->getMessage());
        }
    }

    // 2. AŞAMA: 3D Secure Callback
    public function callback3d(Request $request)
    {
        if ($request->status !== "success") {
            return redirect()->route('checkout.index')->with('error', '3D Güvenlik doğrulaması başarısız oldu veya işlem iptal edildi.');
        }

        $threedsRequest = new CreateThreedsPaymentRequest();
        $threedsRequest->setLocale(\Iyzipay\Model\Locale::TR);
        $threedsRequest->setConversationId($request->conversationId);
        $threedsRequest->setPaymentId($request->paymentId);
        $threedsRequest->setConversationData($request->conversationData);

        $payment = ThreedsPayment::create($threedsRequest, $this->getOptions());

        if ($payment->getStatus() === "success") {
            $cart = session()->get('cart', []);
            $shippingInfo = session()->get('checkout_shipping', []);

            try {
                DB::beginTransaction();

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_code' => 'ORD-' . strtoupper(uniqid()),
                    'total_amount' => $payment->getPaidPrice(),
                    'payment_method' => 'credit_card',
                    'payment_id' => $payment->getPaymentId(),
                    'status' => 'paid',
                    'shipping_address' => ($shippingInfo['city'] ?? '') . ' / ' . ($shippingInfo['district'] ?? '') . ' - ' . ($shippingInfo['address'] ?? ''),
                ]);

                foreach ($cart as $id => $item) {
                    $product = Product::lockForUpdate()->findOrFail($id);
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->price,
                    ]);
                    $product->decrement('stock', $item['quantity']);
                }

                DB::commit();
                session()->forget(['cart', 'checkout_shipping']);

                return redirect()->route('orders.success', $order->id)->with('success', 'Ödemeniz onaylandı, siparişiniz başarıyla alındı!');

            } catch (\Exception $e) {
                DB::rollBack();
                Log::critical('3D Ödeme alındı ancak sipariş oluşturulamadı: ' . $e->getMessage(), [
                    'paymentId' => $request->paymentId
                ]);
                return redirect()->route('checkout.index')->with('error', 'Ödeme çekildi ancak sipariş kaydedilirken bir hata oluştu: ' . $e->getMessage());
            }
        }

        return redirect()->route('checkout.index')->with('error', 'Ödeme tamamlanamadı: ' . $payment->getErrorMessage());
    }
}