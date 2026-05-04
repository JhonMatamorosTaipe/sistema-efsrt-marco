<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramaEstudio extends Model
{
    use HasFactory;
    protected $table = 'programas_estudios';
    protected $fillable = ['nombre', 'codigo', 'descripcion', 'estado'];

    public function modulos()
    {
        return $this->hasMany(Modulo::class);
    }

    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class);
    }
}