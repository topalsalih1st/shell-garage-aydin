<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
{
    $orders = DB::table('orders')
        ->leftJoin('users', 'orders.user_id', '=', 'users.user_id')
        ->leftJoin('addresses', 'orders.address_id', '=', 'addresses.address_id')
        ->select(
            'orders.*',
            'users.name as customer_name',
            'users.email as customer_email',
            'users.phone as customer_phone',
            'addresses.address as open_address',
            'addresses.neighborhood',
            'addresses.district',
            'addresses.city',
            'addresses.zipcode'
        )
        ->orderBy('orders.order_id', 'desc')
        ->paginate(15);

    $totalOrders = DB::table('orders')->count();

    return view('backend.orders.index', compact('orders', 'totalOrders'));
}

    public function show($id)
    {
        $order = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.user_id')
            ->where('orders.order_id', $id)
            ->select('orders.*', 'users.name as customer_name', 'users.email as customer_email', 'users.phone as customer_phone')
            ->first();

        if (!$order) {
            return redirect()->route('admin.orders.index')->with('error', 'Sipariş bulunamadı.');
        }

        $orderItems = DB::table('order_items')
            ->leftJoin('products', 'order_items.product_id', '=', 'products.product_id')
            ->where('order_items.order_id', $id)
            ->select('order_items.*', 'products.name as product_name', 'products.image as product_image')
            ->get();

        return view('backend.orders.show', compact('order', 'orderItems'));
    }

    public function updateStatus(Request $request, $id)
{
    DB::table('orders')->where('order_id', $id)->update([
        'status'     => $request->status,
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('swal_success', 'Sipariş durumu başarıyla güncellendi.');
}
// Sipariş ürünlerini getiren AJAX endpoint'i
public function getItems($id)
{
    try {
        // order_details tablosunu products ile güvenli şekilde bağlıyoruz
        $items = DB::table('order_details')
            ->leftJoin('products', function($join) {
                // products tablosunda product_id varsa ona, yoksa id'ye bakar
                $join->on('order_details.product_id', '=', 'products.product_id');
            })
            ->where('order_details.order_id', $id)
            ->select(
                'order_details.*',
                'products.name as product_name'
            )
            ->get();

        return response()->json($items);
    } catch (\Exception $e) {
        // Hata olursa tarayıcı konsoluna hatanın gerçek sebebini döndürür
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}

public function destroy($id)
{
    DB::table('orders')->where('order_id', $id)->delete();
    return redirect()->back()->with('swal_success', 'Sipariş başarıyla silindi.');
}
}