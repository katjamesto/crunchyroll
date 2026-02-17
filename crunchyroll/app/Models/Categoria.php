<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
    ];

    // RELACIÓN: una categoría tiene muchos libros
    public function libros()
    {
        return $this->hasMany(Libro::class);
    }
}
