<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Practica extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id',
        'empresa_id',
        'fecha_inicio',
        'fecha_fin',
        'horas_realizadas',
        'nota_final',
        'condicion',
        'supervisor',
        'cargo_supervisor',
        'estado',
        'observaciones'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function modulos()
    {
        return $this->belongsToMany(Modulo::class, 'practica_modulo');
    }
}