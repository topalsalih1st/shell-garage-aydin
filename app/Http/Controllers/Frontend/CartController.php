<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Session;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
{
    $product = Product::findOrFail($id);

    // Formdan gelen adedi al (yoksa veya geçersizse varsayılan 1)
    $quantityToAdd = (int) $request->input('quantity', 1);
    if ($quantityToAdd < 1) {
        $quantityToAdd = 1;
    }

    $cart = session()->get('cart', []);

    // Sepette zaten varsa mevcut adedi, yoksa 0 alıyoruz
    $currentQuantity = isset($cart[$id]) ? (int) $cart[$id]['quantity'] : 0;
    $newTotalQuantity = $currentQuantity + $quantityToAdd;

    // Stok Kontrolü (Mevcut sepet adedi + yeni eklenen miktar)
    if ($newTotalQuantity > $product->stock) {
        $errorMessage = "Yetersiz stok! En fazla {$product->stock} adet ekleyebilirsiniz (Mevcut sepette: {$currentQuantity}).";
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ], 400);
        }
        return redirect()->back()->with('error', $errorMessage);
    }

    $productImage = $product->images->first() ? $product->images->first()->image_url : 'upload/no_image.jpg';

    // Sepete seçilen adet kadar ekle
    $cart[$id] = [
        "name"     => $product->name,
        "quantity" => $newTotalQuantity,
        "price"    => $product->price,
        "image"    => $productImage,
    ];

    session()->put('cart', $cart);

    $cartCount = count($cart);

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success'   => true,
            'message'   => "{$quantityToAdd} adet ürün sepete eklendi!",
            'cartCount' => $cartCount
        ]);
    }

    return redirect()->back()->with('success', "{$quantityToAdd} adet ürün sepete eklendi!");
}

    public function viewCart() {
        $cart = session()->get('cart', []);
        // Menülerin hata vermemesi için kategorileri ve markaları gönderiyoruz
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->get();
        
        return view('frontend.cart.view_cart', compact('cart', 'categories', 'brands'));
    }

    public function updateCart(Request $request) {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return response()->json(['status' => 'success']);
        }
    }

    public function remove(Request $request) {
        if($request->product_id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->product_id])) {
                unset($cart[$request->product_id]);
                session()->put('cart', $cart);
            }
            return response()->json(['status' => 'success']);
        }
    }
}