<?php

use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
// use App\Http\Controllers\KategoriController;
// use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NilamController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===================== AUTH ROUTES =====================
Route::get('/login', [AuthController::class, 'showLogin']);
Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================
// 🔹 HALAMAN UTAMA
// =====================

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('/berita', [BeritaController::class, 'index'])->name('news');
Route::get('/berita/{id}/detail', [BeritaController::class, 'show'])->name('news.detail');

Route::get('/beli', [ProdukController::class, 'beli'])->name('beli.show');

Route::put('/profil/update', [ProfileController::class, 'updateProfile'])->name('profil.update');
Route::put('/profil/change-password', [ProfileController::class, 'changePassword'])->name('profil.change-password');
Route::post('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');

// ===================== ROUTES WITH AUTH ================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});

// =====================
// 🔹 PROFIL NILAM ACEH
// =====================
Route::get('/profile-nilam', [NilamController::class, 'profile'])->name('profile-nilam');

// =====================
// 🔹 LOGOUT
// =====================
Route::get('/logout-confirm', function () {
    return view('logout-confirm');
})->name('logout.confirm');



// =================================================================================================
// 🔹 BACKEND DEBUGGING (REMOVE IT IMMEDIETLY)
// =================================================================================================
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/profile', [ProfileController::class, 'adminProfile'])->name('admin.profile');
    Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/profile/change-password', [ProfileController::class, 'changePassword'])->name('admin.profile.change-password');

    // Produk
    Route::get('/produk', [AdminProdukController::class, 'index'])->name('admin.produk.index');
    Route::get('/produk/create', [AdminProdukController::class, 'create'])->name('admin.produk.create');
    Route::get('/produk/{id}/detail', [AdminProdukController::class, 'show'])->name('admin.produk.show');
    Route::post('/produk/store', [AdminProdukController::class, 'store'])->name('admin.produk.store');
    Route::delete('/produk/{id}', [AdminProdukController::class, 'destroy'])->name('admin.produk.destroy');
    Route::post('/produk/bulk-delete', [AdminProdukController::class, 'bulkDestroy'])->name('admin.produk.bulk-destroy');

    Route::get('/produk/{id}/edit', [AdminProdukController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{id}', [AdminProdukController::class, 'update'])->name('admin.produk.update');

    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('admin.berita.index');
    Route::get('/berita/create', function () {
        return view('admin.berita.create');
    })->name('admin.berita.create');
    Route::get('/berita/{id}', [AdminBeritaController::class, 'show'])->name('admin.berita.show');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('admin.berita.create');
    Route::post('/berita/store', [AdminBeritaController::class, 'store'])->name('admin.berita.store');
    Route::get('/berita/{id}/edit', [AdminBeritaController::class, 'edit'])->name('admin.berita.edit');
    Route::put('/berita/{id}/edit', [AdminBeritaController::class, 'update'])->name('admin.berita.update');
    Route::delete('/berita/{id}/destroy', [AdminBeritaController::class, 'destroy'])->name('admin.berita.destroy');


    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('admin.transaksi.index');
    Route::get('/transaksi/edit', [AdminTransaksiController::class, 'edit'])->name('admin.transaksi.edit');
    Route::get('/transaksi/destroy', [AdminTransaksiController::class, 'destroy'])->name('admin.transaksi.destroy');
    Route::get('/transaksi/create', function () {
        return view('admin.transaksi.create');
    })->name('admin.transaksi.create');
    Route::get('/transaksi/{id}', [AdminTransaksiController::class, 'show'])->name('admin.transaksi.show');

    Route::post('/transaksi/{id}/mark-paid', [AdminTransaksiController::class, 'updateStatusLunas'])->name('admin.transaksi.mark-paid');
    Route::post('/transaksi/{id}/cancel', [AdminTransaksiController::class, 'updateStatusCancel'])->name('admin.transaksi.cancel');

    Route::get('/user', [AdminUserController::class, 'index'])->name('admin.user.index');
    Route::delete('/user/{id}', [AdminUserController::class, 'destroy'])->name('admin.user.destroy');
});


// Fungsi untuk mengubah bahasa
Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'id'])) {
        abort(400);
    }
    App::setLocale($locale);
    session()->put('locale', $locale);
    return redirect()->back();
});



Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::get('/product-detail', function () {
    return view('product-detail');
})->name('product.detail');

// Route detail berita dengan slug/parameter
Route::get('/berita/{slug}', function ($slug) {
    return view('isiberita', ['slug' => $slug]);
})->name('berita.show');
