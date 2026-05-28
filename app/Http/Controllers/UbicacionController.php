<?php
namespace App\Http\Controllers;

use App\Models\Ubicacion; // Importar el modelo
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    // Mostrar el formulario y la lista
    public function index()
    {
        $ubicaciones = Ubicacion::all();
        return view('ubicaciones.index', compact('ubicaciones'));
    }

    // Guardar una nueva ubicación
    public function store(Request $request)
    {
        Ubicacion::create($request->all());
        return redirect()->route('ubicaciones.index');
    }

    // Eliminar ubicación
    public function destroy($id)
    {
        Ubicacion::find($id)->delete();
        return redirect()->route('ubicaciones.index');
    }
}