<?php

namespace App\Http\Controllers;


use App\Models\DiamondPackage;
use App\Models\Game;
use Illuminate\Http\Request;


class DiamondPackageController extends Controller
{
    // Menampilkan semua paket diamond
    public function index()
    {
        // Eager loading relasi 'game' untuk efisiensi query
        $packages = DiamondPackage::with('game')->latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    // Menampilkan form tambah paket diamond
    public function create()
    {
        $games = Game::all(); // Untuk pilihan dropdown game
        return view('admin.packages.create', compact('games'));
    }

    // Menyimpan paket diamond baru
    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'name'    => 'required|string|max:255',
            'amount'  => 'required|integer|min:1',
            'price'   => 'required|numeric|min:0',
        ]);

        DiamondPackage::create($request->all());

        return redirect()->route('admin.packages.index')->with('success', 'Paket Diamond berhasil ditambahkan!');
    }

    // Menampilkan form edit paket diamond
    public function edit(DiamondPackage $package)
    {
        $games = Game::all();
        return view('admin.packages.edit', compact('package', 'games'));
    }

    // Memperbarui paket diamond
    public function update(Request $request, DiamondPackage $package)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'name'    => 'required|string|max:255',
            'amount'  => 'required|integer|min:1',
            'price'   => 'required|numeric|min:0',
        ]);

        $package->update($request->all());

        return redirect()->route('admin.packages.index')->with('success', 'Paket Diamond berhasil diperbarui!');
    }

    // Menghapus paket diamond
    public function destroy(DiamondPackage $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Paket Diamond berhasil dihapus!');
    }
}