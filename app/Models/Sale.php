<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;
    protected $fillable = ['person_id', 'user_id', 'date', 'total'];

    // Relación: Una venta pertenece a una persona (cliente)
    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    // Relación: Una venta pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Una venta tiene muchos detalles
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
