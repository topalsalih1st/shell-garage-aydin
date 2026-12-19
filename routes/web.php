<?php

use App\Models\Category;
use App\Models\Brand;

use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Backend\AddressController as BackendAddressController;
use App\Http\Controllers\Backend\AppointmentController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\GarageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProductImageController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Backend\OrderController as BackendOrderController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\VehicleFilterController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GENEL / FRONTEND ROTALARI
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, "index"]);
Route::get('/product/{id}', [HomeController::class, "productDetail"])->name("product.detail");
Route::get('/urun/{slug}', [ProductController::class, 'show'])->name('product.details');
Route::get('/kategori/{id}', [HomeController::class, 'categoryProducts'])->name('frontend.category.products');
Route::get('/arama', [HomeController::class, 'search'])->name('product.search');
Route::get('/marka/{slug}', [ProductController::class, 'byBrand'])->name('brand.products');

// Araç Filtreleme API
Route::get('/api/brands/{brand}/models', [VehicleFilterController::class, 'getModels']);
Route::get('/api/models/{model}/engines', [VehicleFilterController::class, 'getEngines']);
Route::get('/arac-filtrele', [VehicleFilterController::class, 'filter'])->name('vehicle.filter');

// Marka tıklandığında:
Route::get('/marka/{id}', [App\Http\Controllers\Frontend\ProductController::class, 'byBrand'])->name('brand.products');

Route::get('/hakkimizda', function () {
    $categories = Category::all(); // ya da senin modelindeki filtreleme mantığı
    $brands = Brand::whereNull('parent_id')->with('childrens')->get();
    return view('frontend.home.hakkimizda', compact('categories','brands'));
})->name('about');



// Auth Rotaları
Route::get('/giris', [AuthController::class, 'signInForm'])->name('login');
Route::post('/giris', [AuthController::class, 'signIn'])->name('login.post');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::match(['get', 'post'], '/cikis', [AuthController::class, 'logOut'])->name('logout');

Route::get("/uye-ol", [AuthController::class, "signUpForm"]);
Route::post("/uye-ol", [AuthController::class, "signUp"]);

// Sepet
Route::get("/sepetim", [CartController::class, "viewCart"])->name('cart.view');
Route::match(['get', 'post'], '/sepetim/ekle/{id}', [CartController::class, "addToCart"])->name('cart.add');
Route::patch('/update-cart', [CartController::class, 'updateCart'])->name('update.cart');
Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('remove.from.cart');

// Randevu Al (Müşteri)
Route::get('/randevu', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/randevu/musait-saatler', [AppointmentController::class, 'getAvailableSlots']);
Route::post('/randevu-kaydet', [AppointmentController::class, 'store'])->name('appointments.store');

// Ödeme
Route::get('/odeme', [CheckoutController::class, 'index'])->name('checkout.index');


/*
|--------------------------------------------------------------------------
| ÜYE (AUTH) ROTALARI - Sadece Giriş Yapan Müşteriler
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/hesabim', [AccountController::class, 'index'])->name('account.index');

    // Profil
    Route::get('/profilim', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profilim/guncelle', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profilim/sifre-guncelle', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Randevularım & Siparişlerim
    Route::get('/randevularim', [AppointmentController::class, 'myAppointments'])->name('appointments.my');
    Route::get('/siparislerim', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/siparislerim/{code}', [OrderController::class, 'show'])->name('orders.show');

    // Adreslerim
    Route::get('/adreslerim', [AddressController::class, 'index'])->name('adreslerim.index');
    Route::post('/adreslerim/kaydet', [AddressController::class, 'store'])->name('adreslerim.store');
    Route::put('/adreslerim/{id}', [AddressController::class, 'update'])->name('adreslerim.update');
    Route::patch('/adreslerim/{id}/varsayilan', [AddressController::class, 'setDefault'])->name('adreslerim.setDefault');
    Route::delete('/adreslerim/{id}', [AddressController::class, 'destroy'])->name('adreslerim.destroy');

    // Garajım
    Route::get('/garajim', [GarageController::class, 'index'])->name('garage.index');
    Route::post('/garajim/ekle', [GarageController::class, 'store'])->name('garage.store');
    Route::get('/garaj/modeller/{brand_id}', [GarageController::class, 'getModels'])->name('garage.getModels');
    Route::delete('/garajim/sil/{id}', [GarageController::class, 'destroy'])->name('garage.destroy');

    // Sepetten ödemeyi başlatan rota
    Route::post('/odeme/3d-baslat', [PaymentController::class, 'init3dPayment'])->name('payment.3d.init');

    // iyzico'nun banka onayı sonrası döneceği callback rotası
    Route::post('/checkout/3d-callback', [App\Http\Controllers\Frontend\CheckoutController::class, 'callback3d'])->name('checkout.3d.callback');

    // Ödeme İşlemi
    Route::post('/odeme/tamamla', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/odeme/basarili/{code}', [CheckoutController::class, 'success'])->name('checkout.success');
});

/*
|--------------------------------------------------------------------------
| KORUMALI ADMİN PANELİ (Prefix: /admin, Middleware: is_admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Kullanıcılar Modülü (/admin/users)
    Route::resource('users', UserController::class);
    Route::get('users/{user}/change-password', [UserController::class, 'passwordForm'])->name('users.passwordForm');
    Route::post('users/{user}/change-password', [UserController::class, 'changePassword'])->name('users.changePassword');
    Route::resource('users/{user}/addresses', AddressController::class);

    // 2. Kategoriler Modülü (/admin/categories)
    Route::resource('categories', CategoryController::class);

    // 3. Ürünler & Ürün Resimleri Modülü (/admin/products)
    Route::resource('products', ProductController::class);
    Route::resource('products/{product}/images', ProductImageController::class);

    // 4. Randevular Modülü (/admin/appointments)
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::delete('/appointments/destroy/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // 5. Siparişler Modülü (/admin/orders)
    Route::get('/orders', [BackendOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [BackendOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/items', [BackendOrderController::class, 'getItems'])->name('orders.items');
    Route::post('/orders/{id}/status', [BackendOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('/orders/{id}', [BackendOrderController::class, 'destroy'])->name('orders.destroy');

    // 6. Backend Adresler Modülü (/admin/addresses)
    Route::resource('addresses', BackendAddressController::class);
});