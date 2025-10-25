<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeDetail extends Model
{
    use HasFactory;

    protected $fillable = ['income_id', 'product_id', 'quantity', 'price'];

    // Relación: Un detalle de ingreso pertenece a un ingreso
    public function income()
    {
        return $this->belongsTo(Income::class);
    }

    // Relación: Un detalle de ingreso pertenece a un producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
