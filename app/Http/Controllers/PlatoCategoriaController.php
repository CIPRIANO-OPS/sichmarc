<?php

namespace App\Http\Controllers;

use App\Models\PlatoCategoria;
use Illuminate\Http\Request;

class PlatoCategoriaController extends Controller
{
        public function index()
    {
        $categorias = PlatoCategoria::all();
        return view('plato_categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('plato_categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        PlatoCategoria::create($request->all());
        return redirect()->route('plato_categorias.index')->with('success', 'Categoría creada');
    }

    public function edit(PlatoCategoria $platoCategoria)
    {
        return view('plato_categorias.edit', compact('platoCategoria'));
    }

    public function update(Request $request, PlatoCategoria $platoCategoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $platoCategoria->update($request->all());
        return redirect()->route('plato_categorias.index')->with('success', 'Categoría actualizada');
    }

    public function destroy(PlatoCategoria $platoCategoria)
    {
        $platoCategoria->delete();
        return redirect()->route('plato_categorias.index')->with('success', 'Categoría eliminada');
    }

}
