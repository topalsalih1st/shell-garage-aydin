<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Address;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->user_id ?? $user->id;

        // Kullanıcının siparişlerini en yeniden eskiye doğru çekiyoruz
        $orders = Order::where('user_id', $userId)
            ->latest()
            ->get();

        // Adresleri de çekip sayfaya gönderiyoruz
        $addresses = Address::where('user_id', $userId)
            ->latest()
            ->get();
        $categories = Category::all();
        $brands = Brand::whereNull('parent_id')->with('childrens')->get();    

        return view('frontend.account.index', compact('user', 'orders', 'addresses','categories','brands'));
    }
}