<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Giriş yapmış kullanıcının tüm siparişlerini listeler.
     */
    public function index()
    {
        $userId = Auth::id();

        // Kullanıcının siparişlerini en yeniden eskiye doğru sıralayarak getir
        $orders = Order::where('user_id', $userId)
                       ->orderBy('order_id', 'desc')
                       ->get();

        // Header / kategori menüsü için kategorileri de gönderiyoruz
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();

        return view('frontend.orders.index', compact('orders', 'categories','brands'));
    }

    /**
     * Belirli bir siparişin detaylarını, ürünlerini ve teslimat adresini gösterir.
     */
    public function show($code)
    {
        $userId = Auth::id();

        // 1. Siparişi doğrula ve çek
        $order = Order::where('code', $code)
                      ->where('user_id', $userId)
                      ->firstOrFail();

        $orderId = $order->order_id ?? $order->id;

        // 2. Varsa addresses tablosundan teslimat adresini çek
        $address = null;
        if (!empty($order->address_id)) {
        $address = DB::table('addresses')
                     ->where('address_id', $order->address_id)
                     ->first();
        }
        

        // 3. Siparişe ait kalemleri order_details tablosundan al
        $items = DB::table('order_details')
                   ->where('order_id', $orderId)
                   ->get();

        // 4. Her kalem için products tablosundan ürün adını,
        //    product_images tablosundan ise ilk görseli eşleştir
        foreach ($items as $item) {
            // products tablosundan 'name' sütununu çekiyoruz
            $product = DB::table('products')
                         ->where('product_id', $item->product_id)
                         ->first();

            $item->product_name = $product ? $product->name : 'Ürün #' . $item->product_id;

            // product_images tablosundan ürünün ilk görselini çekiyoruz
            $productImage = DB::table('product_images')
                              ->where('product_id', $item->product_id)
                              ->first();

            $item->product_image = $productImage 
                ? ($productImage->image_url) 
                : null;
        }

        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();
        

        return view('frontend.orders.show', compact('order', 'items', 'address', 'categories','brands'));
    }
}
