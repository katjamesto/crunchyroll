<?php
namespace App\Repositories\Interfaces;

interface LibroInterface
{
    public function getAllLibros();
    public function getLibroById($id);
    public function createLibro(array $data);
    public function updateLibro($id, array $data);
    public function deleteLibro($id);
}