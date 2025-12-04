<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    public function index()
    {
        $libros=Libro::all();
        return response()->json($libros,200);

    }

     public function store(Request $request)
    {
        $libro = Libro::create($request->all());
        return response()->json($libro, 201);
        
        
    }

    public function show($id)
    {
        $libro = Libro::findOrFail($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        return response()->json($libro, 200);
    }

    public function update(Request $request, $id)
    {
        $libro = Libro::findOrFail($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        $libro->update($request->all());
        return response()->json($libro, 200);
    }

    public function destroy($id)
    {
        $libro = Libro::findOrFail($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        $libro->delete();
        return response()->json(['message' => 'Libro eliminado'], status: 200);
    }
}


