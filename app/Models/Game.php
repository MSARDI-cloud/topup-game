<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'developer',
        'description',
        'image',
    ];

    public function diamondPackages()
{
    return $this->hasMany(DiamondPackage::class);
}
}

