<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
     public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        Producto::create($request->validate([
            'idProducto' => 'required|unique:productos',
            'nombre' => 'required',
            'codigobarra' => 'nullable',
            'pventa' => 'required|numeric',
            'pcompra' => 'required|numeric',
            'stock' => 'required|integer',
        ]));

        return redirect()->route('productos.index')->with('success', 'Producto creado');
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->validate([
            'idProducto' => 'required|unique:productos,idProducto,' . $producto->pk,
            'nombre' => 'required',
            'codigobarra' => 'nullable',
            'pventa' => 'required|numeric',
            'pcompra' => 'required|numeric',
            'stock' => 'required|integer',
        ]));

        return redirect()->route('productos.index')->with('success', 'Producto actualizado');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado');
    }

}
