<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use Illuminate\Http\Request;

class PlatoController extends Controller
{
    public function index()
    {
        $platos = Plato::with('categoria')->get();
        return view('platos.index', compact('platos'));
    }

    public function create()
    {
        return view('platos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'idcategoriaplatos' => 'required|integer',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric',
            'tipo' => 'required|string|max:100',
        ]);

        Plato::create($request->all());
        return redirect()->route('platos.index')->with('success', 'Plato creado correctamente.');
    }

    public function edit(Plato $plato)
    {
        return view('platos.edit', compact('plato'));
    }

    public function update(Request $request, Plato $plato)
    {
        $request->validate([
            'idcategoriaplatos' => 'required|integer',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric',
            'tipo' => 'required|string|max:100',
        ]);

        $plato->update($request->all());
        return redirect()->route('platos.index')->with('success', 'Plato actualizado correctamente.');
    }

    public function destroy(Plato $plato)
    {
        $plato->delete();
        return redirect()->route('platos.index')->with('success', 'Plato eliminado.');
    }

}
