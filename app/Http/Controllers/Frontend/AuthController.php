<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignInRequest;
use App\Http\Requests\SignUpRequest;
use App\Models\User;
use App\Models\Address;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request; // <-- EKLENDİ (Eksik import tamamlandı)
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function signInForm(): View
    {
        return view("frontend.auth.signin_form");
    }

    public function signIn(SignInRequest $request): RedirectResponse
    {
        $credentials = $request->only(["email", "password"]);
        $rememberMe = $request->has("remember-me") || $request->has("remember");

        if (Auth::attempt($credentials, $rememberMe)) {
            $request->session()->regenerate();
            return redirect()->intended("/");
        }

        return redirect()->back()->withErrors([
            "email" => "Lütfen e-postanızı kontrol ediniz.",
            "password" => "Lütfen şifrenizi kontrol ediniz.",
        ])->withInput();
    }

    public function signUpForm(): View
    {
        return view("frontend.auth.signup_form");
    }

    public function signUp(SignUpRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try {
            // 1. Kullanıcı kaydı
            $user = User::create([
                'name'      => $request->get('name'),
                'email'     => $request->get('email'),
                'phone'     => $request->get('phone'),
                'password'  => Hash::make($request->get('password')),
                'is_admin'  => 0,
                'is_active' => 1,
            ]);

            // 2. Adres kaydı
            if ($request->filled('city') && $request->filled('address')) {
                Address::create([
                    'user_id'      => $user->user_id,
                    'city'         => $request->get('city'),
                    'district'     => $request->get('district'),
                    'neighborhood' => $request->get('neighborhood'),
                    'address'      => $request->get('address'),
                    'zipcode'      => $request->get('zipcode'),
                    'is_default'   => 1,
                ]);
            }

            DB::commit();

            Auth::login($user);

            // Sepette ürün varsa doğrudan ödeme ekranına
            if (session('cart') && count(session('cart')) > 0) {
                return redirect('/odeme');
            }

            return redirect('/')->with('success', 'Üyeliğiniz başarıyla tamamlandı.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'general' => 'Kayıt işlemi sırasında bir hata oluştu: ' . $e->getMessage(),
            ])->withInput();
        }
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember') || $request->has('remember-me');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Kullanıcı yetkili yönetici mi?
            if (Auth::user()->is_admin == 1) {
                return redirect()->intended(route('admin.orders.index'));
            }

            // Normal müşteriyse oturumu kapat
            Auth::logout();
            return back()->with('error', 'Bu alana sadece yetkili yöneticiler giriş yapabilir.');
        }

        return back()->with('error', 'Yönetici e-posta veya şifresi hatalı!')->withInput();
    }

    public function logOut(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/");
    }
}