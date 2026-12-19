<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\View\View;
class HomeController extends Controller
{
    public function index(): View {
        $categories = Category::with('subcategories.subcategories')->whereNull('parent_id')->get();
        $featuredProducts = Product::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();
        return view("frontend.home.index", compact("categories","featuredProducts","brands"));
    }
    public function categoryProducts($id)
{
    // Tıklanan kategoriyi bul
    $category = Category::findOrFail($id);

    // Bu kategoriye ait ürünleri getir
    $products = Product::where('category_id', $id)
        ->where('is_active', 1)
        ->with('images')
        ->get();
    $categories = Category::all(); // veya where('is_active', 1)->get()
    $brands = Brand::whereNull('parent_id')->get();
    return view('frontend.products.category_results', compact('category', 'products','categories', 'brands'));
}
    public function productDetail($id):View {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::with("subcategories.subcategories")->whereNull('parent_id')->get();
        $brands = Brand::whereNull('parent_id')->get();
        
        return view("frontend.home.product_detail",compact("product","categories","brands"));

    }
    public function search(Request $request)
{
    $keyword = trim($request->input('q'));

    if (empty($keyword)) {
        return redirect()->back();
    }

    // Kelimeleri boşluklara göre ayıralım (örneğin "Egea balata" yazılırsa her iki kelimeyi de yakalamak için)
    $words = explode(' ', $keyword);

    $products = Product::where('is_active', 1)
        ->where(function ($query) use ($keyword, $words) {
            // 1. Ürün adı veya açıklamasında doğrudan eşleşme
            $query->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('lead', 'LIKE', "%{$keyword}%");

            // 2. Parçalanmış kelimelerle arama (örn: "Egea" ve "balata")
            foreach ($words as $word) {
                if (strlen($word) >= 2) {
                    $query->orWhere('name', 'LIKE', "%{$word}%");
                }
            }

            // 3. Eşleşen Araç/Model/Motor üzerinden arama (Pivot Tablo)
            $query->orWhereHas('vehicleModels', function ($q) use ($keyword, $words) {
                $q->where('name', 'LIKE', "%{$keyword}%");
                foreach ($words as $word) {
                    if (strlen($word) >= 2) {
                        $q->orWhere('name', 'LIKE', "%{$word}%");
                    }
                }
            });
        })
        ->with(['images', 'category'])
        ->get();
    $brands = Brand::whereNull('parent_id')->get();
    $categories = Category::where('is_active', 1)->get();
    return view('frontend.products.search_results', compact('products', 'keyword', 'categories','brands'));
}

}
