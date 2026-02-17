<?php
namespace App\Services;
use App\Repositories\Interfaces\LibroInterface;

class LibroService
{
    protected $libroRepository;

    public function __construct(LibroInterface $libroRepository)
    {
        $this->libroRepository = $libroRepository;
    }

    public function getAllLibros()
    {
        return $this->libroRepository->getAllLibros();
    }

    public function getLibroById($id)
    {
        return $this->libroRepository->getLibroById($id);
    }

    public function createLibro(array $data)
    {
        return $this->libroRepository->createLibro($data);
    }

    public function updateLibro($id, array $data)
    {
        return $this->libroRepository->updateLibro($id, $data);
    }

    public function deleteLibro($id)
    {
        return $this->libroRepository->deleteLibro($id);
    }
}