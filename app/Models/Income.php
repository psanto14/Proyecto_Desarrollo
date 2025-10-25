<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;


    protected $fillable = ['person_id', 'user_id', 'type_receipt', 'series_receipt', 'number_receipt', 'date', 'tax', 'total'];
    // Relación: Un ingreso pertenece a una persona (proveedor)
    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    // Relación: Un ingreso pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Un ingreso tiene muchos detalles
    public function incomeDetails()
    {
        return $this->hasMany(IncomeDetail::class);
    }
}
