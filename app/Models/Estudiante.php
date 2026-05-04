<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'programa_estudio_id',
        'dni',
        'nombres',
        'apellidos',
        'correo',
        'telefono',
        'direccion',
        'fecha_nacimiento',
        'estado'
    ];

    public function programaEstudio()
    {
        return $this->belongsTo(ProgramaEstudio::class);
    }

    public function practicas()
    {
        return $this->hasMany(Practica::class);
    }
}