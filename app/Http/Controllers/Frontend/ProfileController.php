<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();

        return view('frontend.profile.index', compact('user', 'categories', 'brands'));
    }

    // Kişisel bilgileri güncelleme (Ad, E-posta, Telefon)
    public function update(Request $request)
    {
        $user = Auth::user();
        $userId = $user->user_id ?? $user->id;

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId, $user->getKeyName()),
            ],
            'phone' => 'nullable|string|max:20',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        $user->save();

        return redirect()->back()->with('success', 'Profil bilgileriniz başarıyla güncellendi.');
    }

    // Şifre Değiştirme
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Mevcut şifreniz hatalı.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Şifreniz başarıyla değiştirildi.');
    }
}