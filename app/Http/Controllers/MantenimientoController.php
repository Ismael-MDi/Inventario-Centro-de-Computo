<?php

namespace App\Http\Controllers;
use App\Models\Mantenimiento;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    // Jalamos los mantenimientos y los equipos disponibles para saber a quién dar servicio
    $mantenimientos = Mantenimiento::all();
    $equipos = \App\Models\Equipo::all();
    return view('mantenimientos.index', compact('mantenimientos', 'equipos'));
}
    /**
     * Show the form for creating a new resource.
     */

    
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Models\Mantenimiento::create($request->all());
        return redirect()->route('mantenimientos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        \App\Models\Mantenimiento::find($id)->delete();
        return redirect()->route('mantenimientos.index');
    }
}
