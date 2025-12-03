<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;

class CantanteController extends Controller
{
    public function readall()
    {
        return response()->json(Cantante::with('canciones')->get());
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'nombre_artistico' => 'required|string',
            'fecha_nacimiento' => 'required|date',
            'activo' => 'required|boolean'
        ]);

        $cantante = Cantante::create($data);
        return response()->json($cantante, 201);
    }

    public function showone($id)
    {
        return response()->json(
            Cantante::select('id','nombre_artistico','fecha_nacimiento','activo')->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::findOrFail($id);
        $data = $request->only(['nombre_artistico', 'fecha_nacimiento', 'activo']);
        $cantante->update($data);
        return response()->json($cantante);
    }

    public function delete($id)
    {
        $cantante = Cantante::findOrFail($id);
        $cantante->nombre_artistico = '';
        $cantante->activo = false;
        $cantante->save();

        return response()->json(['message' => 'Cantante desactivado']);
    }
}