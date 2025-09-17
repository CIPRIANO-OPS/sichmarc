<?php

namespace App\Http\Controllers;

use App\Models\ProductoCategoria;
use Illuminate\Http\Request;

class ProductoCategoriaController extends Controller
{
    public function index()
    {
        $categorias = ProductoCategoria::all();
        return view('producto_categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('producto_categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        ProductoCategoria::create($request->all());
        return redirect()->route('producto_categorias.index')->with('success', 'Categoría creada');
    }

    public function edit(ProductoCategoria $producto_categoria)
    {
        return view('producto_categorias.edit', compact('producto_categoria'));
    }

    public function update(Request $request, ProductoCategoria $producto_categoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $producto_categoria->update($request->all());
        return redirect()->route('producto_categorias.index')->with('success', 'Categoría actualizada');
    }

    public function destroy(ProductoCategoria $producto_categoria)
    {
        $producto_categoria->delete();
        return redirect()->route('producto_categorias.index')->with('success', 'Categoría eliminada');
    }

    public function json()
    {
        $producto_categorias = ProductoCategoria::all();

        return json_encode($producto_categorias);
    }
}
