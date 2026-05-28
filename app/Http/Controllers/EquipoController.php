<?php
namespace App\Http\Controllers;

use App\Models\Equipo; // Importante
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    // Mostrar la lista
  public function index()
{
    // Jalamos los equipos y también todas las ubicaciones para el menú desplegable
    $equipos = Equipo::all();
    $ubicaciones = \App\Models\Ubicacion::all();
    return view('equipos.index', compact('equipos', 'ubicaciones'));
}  

    // Guardar nuevo registro
    public function store(Request $request)
    {
        Equipo::create($request->all());
        return redirect()->route('equipos.index');
    }

    // Eliminar
    public function destroy($id)
    {
        Equipo::find($id)->delete();
        return redirect()->route('equipos.index');
    }
}