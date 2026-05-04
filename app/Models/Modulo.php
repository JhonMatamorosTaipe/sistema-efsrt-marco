<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    use HasFactory;

    protected $fillable = [
        'programa_estudio_id', 
        'nombre', 
        'codigo', 
        'horas', 
        'creditos', 
        'descripcion', 
        'estado'
    ];

    public function programaEstudio()
    {
        return $this->belongsTo(ProgramaEstudio::class);
    }

    public function practicas()
    {
        return $this->belongsToMany(Practica::class, 'practica_modulo');
    }
}