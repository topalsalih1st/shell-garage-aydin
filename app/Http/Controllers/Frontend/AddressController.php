<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;
use App\Models\Category;
use App\Models\Brand;

class AddressController extends Controller
{
    // Kullanıcının kayıtlı adreslerini listeler
    public function index()
    {
        $addresses = Address::where('user_id', Auth::id())
            ->orderBy('address_id', 'desc')
            ->get();
         
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();    

        return view('frontend.addresses.index', compact('addresses','categories','brands'));
    }

    // Yeni adres ekleme (Ev / İş)
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:50',
            'city'         => 'required|string|max:100',
            'district'     => 'required|string|max:100',
            'neighborhood' => 'nullable|string|max:150',
            'address'      => 'required|string',
            'zipcode'      => 'nullable|string|max:10',
        ]);

        Address::create([
            'user_id'      => Auth::id(),
            'title'        => $request->title, // Ev veya İş
            'city'         => $request->city,
            'district'     => $request->district,
            'neighborhood' => $request->neighborhood,
            'address'      => $request->address,
            'zipcode'      => $request->zipcode ?? '09000',
            'is_default'   => 0,
        ]);

        return redirect()->back()->with('success', 'Adresiniz başarıyla kaydedildi.');
    }

    // Adres Güncelleme
    public function update(Request $request, $id)
    {
    $request->validate([
        'title'        => 'required|string|max:50',
        'city'         => 'required|string|max:100',
        'district'     => 'required|string|max:100',
        'neighborhood' => 'nullable|string|max:150',
        'address'      => 'required|string',
        'zipcode'      => 'nullable|string|max:10',
    ]);

    Address::where('address_id', $id)
        ->where('user_id', Auth::id())
        ->update([
            'title'        => $request->title,
            'city'         => $request->city,
            'district'     => $request->district,
            'neighborhood' => $request->neighborhood,
            'address'      => $request->address,
            'zipcode'      => $request->zipcode ?? '09000',
        ]);

    return redirect()->back()->with('success', 'Adres başarıyla güncellendi.');
    }

    // Varsayılan Yapma
    public function setDefault($id)
    {
    // Önce kullanıcının diğer adreslerini varsayılan olmaktan çıkar
    Address::where('user_id', Auth::id())->update(['is_default' => 0]);

    // Seçilen adresi varsayılan yap
    Address::where('address_id', $id)
        ->where('user_id', Auth::id())
        ->update(['is_default' => 1]);

    return redirect()->back()->with('success', 'Varsayılan adres güncellendi.');
    }

    // Adres silme
    public function destroy($id)
    {
        Address::where('address_id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back()->with('success', 'Adres silindi.');
    }
}