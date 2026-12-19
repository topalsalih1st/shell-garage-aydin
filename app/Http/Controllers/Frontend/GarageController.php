<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GarageVehicle;
use App\Models\Brand;
use App\Models\VehicleModel;
use App\Models\Category;

class GarageController extends Controller
{
    // Garajım Sayfası - Kullanıcının Araçlarını Getir
    public function index()
    {
        $userId = Auth::user()->user_id ?? Auth::id();
        $vehicles = GarageVehicle::where('user_id', $userId)->latest()->get();
        $categories =Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens.childrens')->get();

        return view('frontend.garage.index', compact('vehicles','categories','brands'));
    }

    // Yeni Araç Kaydet
    public function store(Request $request)
    {
        $request->validate([
            'brand'  => 'required|string|max:100',
            'model'  => 'required|string|max:100',
            'engine_id'  => 'required',
            'plate'  => 'nullable|string|max:20',
        ]);

        $userId = Auth::user()->user_id ?? Auth::id();

        GarageVehicle::create([
            'user_id' => $userId,
            'plate'   => strtoupper(trim($request->plate)),
            'brand'   => $request->brand,
            'model'   => $request->model,
            'engine_id'    => $request->engine_id,
            'engine'  => $request->engine,
        ]);

        return redirect()->back()->with('success', 'Araç garajınıza başarıyla eklendi.');
    }

    // Araç Sil
    public function destroy($id)
    {
        $userId = Auth::user()->user_id ?? Auth::id();
        $vehicle = GarageVehicle::where('vehicle_id', $id)->where('user_id', $userId)->firstOrFail();
        $vehicle->delete();

        return redirect()->back()->with('success', 'Araç garajdan kaldırıldı.');
    }
}