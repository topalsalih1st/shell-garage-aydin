<?php

namespace App\Http\Controllers\Backend;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\VehicleModel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class ProductController extends Controller
{
    public $returnUrl;

    public function __construct()
    {
        $this->returnUrl = "/admin/products";
    }

    /**
     * Markaya göre ürün listeleme (Frontend için)
     */ 
    

    /**
     * Display a listing of the resource.
     */    
    public function index(): View
    {
        $products = Product::all();
        return view("backend.products.index", ["products" => $products]);
    }
    
    public function byBrand($id)
{
    // 1. Tıklanan kaydı al
    $item = \App\Models\Brand::with('childrens.childrens')->findOrFail($id);
    $categories = \App\Models\Category::all();
    $brands = \App\Models\Brand::with('childrens')->whereNull('parent_id')->get();
    // 2. Kendisinin ve varsa tüm alt modellerin (çocuklar + torunlar) ID'lerini topla
    $targetIds = collect([$item->id]);

    if ($item->childrens) {
        $targetIds = $targetIds->merge($item->childrens->pluck('id'));

        foreach ($item->childrens as $child) {
            if ($child->childrens) {
                $targetIds = $targetIds->merge($child->childrens->pluck('id'));
            }
        }
    }

    $targetIds = $targetIds->unique()->toArray();

    // 3. Doğrudan pivot tablodan ürün ID'lerini çek (En garanti ve en hızlı yöntem)
    // Sütun adı veritabanında 'vehide_model_id' olduğu için:
    $productIds = \DB::table('product_vehicle_model')
        ->whereIn('vehicle_model_id', $targetIds) // Eğer sütun adını düzelttiysen 'vehicle_model_id' yap
        ->pluck('product_id')
        ->toArray();

    // 4. Eşleşen ürünleri getir
    $products = \App\Models\Product::whereIn('product_id', $productIds)->paginate(12);

    $pageTitle = $item->name . " Uyumlu Parçalar";

    return view('frontend.products.filter_results', compact('products', 'categories', 'item', 'pageTitle','brands'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all(); 
        return view('backend.products.insert_form', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $product = new Product();
        $data = $this->prepare($request, $product->getFillable());
        
        $product->fill($data);
        $product->save();

        // --- ARAÇ / MOTOR EŞLEŞTİRME (PİVOT TABLO) ---
        // 1. Durum: Formdan doğrudan uyumlu motor ID'si geliyorsa:
        if ($request->filled('vehicle_model_id')) {
            DB::table('product_vehicle_model')->updateOrInsert([
                'product_id'       => $product->product_id,
                'vehicle_model_id' => $request->vehicle_model_id
            ]);
        }
        // 2. Durum: Motoru Kategori olarak seçtiysen ve brands tablosundaki motor varyantıyla eşleşiyorsa:
        elseif ($request->filled('category_id')) {
            $selectedCategory = Category::find($request->category_id);
            if ($selectedCategory) {
                $matchedEngine = Brand::whereNotNull('parent_id')
                    ->where('name', 'LIKE', '%' . trim($selectedCategory->name) . '%')
                    ->first();

                if ($matchedEngine) {
                    DB::table('product_vehicle_model')->updateOrInsert([
                        'product_id'       => $product->product_id,
                        'vehicle_model_id' => $matchedEngine->id
                    ]);
                }
            }
        }

        return Redirect::to($this->returnUrl)->with('success', 'Ürün başarıyla eklendi.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $categories = Category::all();
        return view("backend.products.update_form", [
            "product"    => $product, 
            "categories" => $categories
        ]);
    }

    /**
     * Frontend ürün detay sayfası
     */
    public function show($slug)
    {
        $product = Product::where('product_slug', $slug)->firstOrFail();
        $category = Category::find($product->category_id);

        // Benzer ürünler (aynı kategorideki diğer ürünler)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('product_id', '!=', $product->product_id)
            ->take(4)
            ->get();

        return view('frontend.pages.product_detail', compact('product', 'category', 'relatedProducts'));
    }
   
    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->prepare($request, $product->getFillable());
        $product->fill($data);
        $product->save();

        return Redirect::to($this->returnUrl)->with('success', 'Ürün başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();
        return response()->json([
            "message" => "Done",
            "id"      => $product->product_id
        ]);
    }
}