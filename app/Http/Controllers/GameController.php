<?php

namespace App\Http\Controllers;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    // Menampilkan daftar game untuk admin
    public function index()
    {
        $games = Game::latest()->get();
        return view('admin.games.index', compact('games'));
    }

    // Menampilkan form tambah game
    public function create()
    {
        return view('admin.games.create');
    }

    // Menampilkan form edit game
public function edit(Game $game)
{
    return view('admin.games.edit', compact('game'));
}

    // Menyimpan data game baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'developer'   => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('games', 'public');
        }

        Game::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'developer'   => $request->developer,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan!');
    }
    // Menghapus data game
public function destroy(Game $game)
{
    $game->delete();
    return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');
}
}
