<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'ruc',
        'razon_social',
        'direccion',
        'telefono',
        'correo',
        'representante',
        'rubro',
        'estado'
    ];

    public function practicas()
    {
        return $this->hasMany(Practica::class);
    }
}