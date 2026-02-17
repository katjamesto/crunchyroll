<?php
namespace App\Repositories\Eloquent;

use App\Models\Libro;
use App\Repositories\Interfaces\LibroInterface;

class LibroRepository implements LibroInterface
{
    public function getAllLibros()
    {
        return Libro::with('categoria')->get(); // incluye categoría
    }

    public function getLibroById($id)
    {
        return Libro::with('categoria')->find($id); // incluye categoría
    }
    public function createLibro(array $data)
    {
        return Libro::create($data);
    }

    public function updateLibro($id, array $data)
    {
        $libro = Libro::find($id);
        if ($libro) {
            $libro->update($data);
            return $libro;
        }
        return null;
    }

    public function deleteLibro($id)
    {
        $libro = Libro::find($id);
        if ($libro) {
            $libro->delete();
            return true;
        }
        return false;
    }
}