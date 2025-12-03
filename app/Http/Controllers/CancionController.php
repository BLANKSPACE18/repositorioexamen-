<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use Illuminate\Http\Request;

class CancionController extends Controller
{
    public function readall()
    {
        return response()->json(Cancion::with('cantantes')->get());
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'cantantes_id' => 'required|exists:cantante,id',
            'duracion'=> 'required|integer',
            'activo' => 'required|boolean'
        ]);

        $canciones = Cancion::create($data);
        return response()->json($canciones);
    }
    
    public function showone($id)
    {
        return response()->json(
            Cancion::select('id','cantantes_id','duracion','activo')->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $cancion = Cancion::findOrFail($id);
        $data = $request->only(['cantantes_id','duracion','activo']);
        $cancion->update($data);
        return response()->json($cancion);
    }

    public function delete($id)
    {
        $cancion = Cancion::findOrFail($id);
        $cancion->activo = false;
        $cancion->save();
        return response()->json(['message' => 'cancion inactiva']);
    }
}