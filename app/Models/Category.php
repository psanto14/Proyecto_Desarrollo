<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Permite asignación masiva para estos campos
    protected $fillable = ['name'];

    // Resto del código (relaciones, etc.)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
