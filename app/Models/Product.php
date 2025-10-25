<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

protected $fillable = ['name', 'description', 'price', 'stock', 'image', 'category_id'];

    // Relación: Un producto pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relación: Un producto tiene muchos detalles de ingresos
    public function incomeDetails()
    {
        return $this->hasMany(IncomeDetail::class);
    }

    // Relación: Un producto tiene muchos detalles de ventas
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
