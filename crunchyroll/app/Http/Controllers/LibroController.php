<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LibroService;
use App\Http\Requests\LibroRequest;

class LibroController extends Controller
{
    protected $libroService;

    public function __construct(LibroService $libroService)
    {
        $this->libroService = $libroService;
    }

    public function index()
    {
        $libros = $this->libroService->getAllLibros();
        return response()->json($libros);
    }

    public function show($id)
    {
        $libro = $this->libroService->getLibroById($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        return response()->json($libro);
    }

    public function store(LibroRequest $request)
    {
        $data = $request->validated(); // ya contiene categoria_id
        $libro = $this->libroService->createLibro($data);
        return response()->json($libro, 201);
    }

    public function update(LibroRequest $request, $id)
    {
        $data = $request->validated(); // ya contiene categoria_id
        $libro = $this->libroService->updateLibro($id, $data);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        return response()->json($libro);
    }

    public function destroy($id)
    {
        if ($this->libroService->deleteLibro($id)) {
            return response()->json(['message' => 'Libro eliminado correctamente']);
        }
        return response()->json(['message' => 'Libro no encontrado'], 404);
    }
}
