<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiamondPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'name',
        'amount',
        'price',
    ];

    // Relasi: Paket ini milik satu Game
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}