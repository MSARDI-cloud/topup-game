<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    // 1. Relasi ke Game (INI YANG KURANG/PENYEBAB ERROR)
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    // 2. Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 3. Relasi ke Diamond Package
    public function diamondPackage()
    {
        return $this->belongsTo(DiamondPackage::class);
    }
}