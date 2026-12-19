<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class VehicleFilterController extends Controller
{
    // 1. Markaya ait modelleri getir
    public function getModels($brandId)
    {
        $models = Brand::where('parent_id', $brandId)
            ->select('id', 'name')
            ->get();

        return response()->json($models);
    }

    // 2. Modele ait motor tiplerini getir
    public function getEngines($modelId)
    {
        $engines = Brand::where('parent_id', $modelId)
            ->select('id', 'name')
            ->get();

        return response()->json($engines);
    }

    // 3. Seçilen motora uyumlu ürünleri getir ve listele
    public function filter(Request $request)
{
    $request->validate([
        'engine_id' => 'required|exists:brands,id'
    ]);

    // Seçilen motor ve üst ilişkileri
    $selectedEngine = Brand::with(['parent.parent'])->findOrFail($request->engine_id);

    // Motora uyumlu ürünleri çek
    $products = $selectedEngine->products()->where('is_active', 1)->get();

    // Layout (main_master) için gerekli veriler:
    $categories = \App\Models\Category::whereNull('parent_id')
        ->with('subcategories')
        ->get();

    // Üst menüdeki marka listesi (sadece ana markalar: parent_id IS NULL)
    $brands = Brand::whereNull('parent_id')->get();

    return view('frontend.products.vehicle_results', compact('selectedEngine', 'products', 'categories', 'brands'));
}
}