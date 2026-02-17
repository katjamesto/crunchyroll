<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';
    
    protected $fillable = [
        'titulo',
        'autor', 
        'descripcion', 
        'anio', 
        'genero',
        'categoria_id', // agregamos el campo de relación
    ];

    // RELACIÓN: un libro pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}

