<?php

<<<<<<< HEAD
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DiamondPackageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Models\Game;
use App\Models\Order; // Sesuaikan dengan nama model kamu
use Barryvdh\DomPDF\Facade\Pdf;
=======
use Illuminate\Support\Facades\Route;
>>>>>>> 7271e42f285c4534a48eb48ea7641a2bfd096c31

Route::get('/', function () {
    return view('welcome');
});
<<<<<<< HEAD

// KODE BARU (PETA LOGIKA PEMISAH TAMPILAN):
Route::get('/dashboard', function () {
    // 1. Cek jika pengguna yang login adalah ADMIN
    if (auth()->user()->role === 'admin') {
        $totalGames = \App\Models\Game::count();
        $totalPackages = \App\Models\DiamondPackage::count();
        $totalOrders = \App\Models\Order::count();
        $recentOrders = \App\Models\Order::with(['user', 'game', 'diamondPackage'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalGames', 'totalPackages', 'totalOrders', 'recentOrders'));
    }

    // 2. Jika BUKAN Admin (User Biasa), tampilkan Home / Codashop style
    $games = \App\Models\Game::latest()->get();
    return view('dashboard', compact('games'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/export-pdf', function () {
    // Ambil data angka dari database
    $totalGames = Game::count();
    $totalPackages = class_exists(Package::class) ? Package::count() : 0;
    $totalOrders = class_exists(Order::class) ? Order::count() : 0;

    // Load view PDF dan kirim datanya
    $pdf = Pdf::loadView('pdf.laporan', compact('totalGames', 'totalPackages', 'totalOrders'));

    return $pdf->download('Laporan_Admin_Control_Panel_' . date('d-m-Y') . '.pdf');
})->middleware(['auth'])->name('export.pdf');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Group route khusus Admin (perlu login & terverifikasi admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games', [GameController::class, 'store'])->name('games.store');

  
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');
    Route::resource('packages', DiamondPackageController::class);
     // Route Kelola Pesanan (Baru)
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

Route::middleware('auth')->group(function () {
    // Profile routes bawaan Breeze...

    // Route Katalog & Top Up Game (User)
    Route::get('/katalog', [OrderController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{game:slug}', [OrderController::class, 'show'])->name('katalog.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders/{order}', [OrderController::class, 'orderDetail'])->name('orders.show');
    // Route Kelola Pesanan (Baru)
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.myOrders');
    Route::get('/my-orders/{order}', [OrderController::class, 'orderDetail'])->name('orders.show');
});

=======
>>>>>>> 7271e42f285c4534a48eb48ea7641a2bfd096c31
