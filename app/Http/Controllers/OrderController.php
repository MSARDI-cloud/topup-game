<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\DiamondPackage;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Menampilkan katalog game untuk User
    public function index()
    {
        $games = Game::all();
        return view('user.games.index', compact('games'));
    }

    // Menampilkan halaman detail game & form pilihan paket
    public function show(Game $game)
    {
        $game->load('diamondPackages');
        return view('user.games.show', compact('game'));
    }

    // Memproses pembuatan pesanan baru oleh User
    public function store(Request $request)
    {
        $request->validate([
            'diamond_package_id' => 'required|exists:diamond_packages,id',
            'target_user_id'     => 'required|string|max:255',
            'payment_method'     => 'required|in:QRIS,VA_BANK',
        ]);

        $package = DiamondPackage::findOrFail($request->diamond_package_id);

        // Generate Kode Order Unik (contoh: ORD-20260722-XXXX)
        $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        // Generate Simulasi Kode Pembayaran / Virtual Account
        $paymentCode = $request->payment_method === 'QRIS' 
            ? 'QRIS-' . strtoupper(Str::random(10)) 
            : 'VA-88908' . rand(10000000, 99999999);

        $order = Order::create([
            'order_code'         => $orderCode,
            'user_id'            => auth()->id(),
            'diamond_package_id' => $package->id,
            'target_user_id'     => $request->target_user_id,
            'payment_method'     => $request->payment_method,
            'payment_code'       => $paymentCode,
            'total_price'        => $package->price,
            'status'             => 'pending',
        ]);

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    // Menampilkan detail pembayaran pesanan User
    public function orderDetail(Order $order)
    {
        // Pastikan user hanya bisa melihat pesanannya sendiri
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['diamondPackage.game']);
        return view('user.orders.show', compact('order'));
    }

    // --- METODE KHUSUS ADMIN ---

// Menampilkan daftar semua pesanan untuk Admin
public function adminIndex()
{
    $orders = Order::with(['user', 'diamondPackage.game'])->latest()->get();
    return view('admin.orders.index', compact('orders'));
}


// Memperbarui status pesanan oleh Admin
public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,antrian,diterima,selesai,ditolak',
    ]);

    $order->update([
        'status' => $request->status,
    ]);

    return redirect()->back()->with('success', 'Status pesanan #' . $order->order_code . ' berhasil diperbarui!');
}

// Menampilkan seluruh riwayat pesanan milik User yang sedang login
public function myOrders()
{
    $orders = Order::where('user_id', auth()->id())
        ->with(['diamondPackage.game'])
        ->latest()
        ->get();

    return view('user.orders.index', compact('orders'));
}
}