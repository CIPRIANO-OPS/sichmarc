<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    // Mostrar todas las ventas
    public function index()
    {
        $ventas = Venta::all();
        return view('ventas.index', compact('ventas'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('ventas.create');
    }

    // Guardar nueva venta
    public function store(Request $request)
    {
        $request->validate([
            'idpedidos' => 'nullable|numeric',
            'idcuenta' => 'nullable|numeric',
            'fecha' => 'nullable|date',
            'idcomandas' => 'nullable|numeric',
            'idcliente' => 'nullable|numeric',
            'nombreCliente' => 'nullable|string|max:255',
            'total' => 'nullable|numeric',
            'totalgrabado' => 'nullable|numeric',
            'Campo' => 'nullable|string|max:255',
        ]);

        Venta::create($request->all());
        return redirect()->route('ventas.index')->with('success', 'Venta creada correctamente.');
    }

    // Mostrar una venta específica
    public function show($id)
    {
        $venta = Venta::findOrFail($id);
        return view('ventas.show', compact('venta'));
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $venta = Venta::findOrFail($id);
        return view('ventas.edit', compact('venta'));
    }

    // Actualizar venta
    public function update(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);

        $request->validate([
            'idpedidos' => 'nullable|numeric',
            'idcuenta' => 'nullable|numeric',
            'fecha' => 'nullable|date',
            'idcomandas' => 'nullable|numeric',
            'idcliente' => 'nullable|numeric',
            'nombreCliente' => 'nullable|string|max:255',
            'total' => 'nullable|numeric',
            'totalgrabado' => 'nullable|numeric',
            'Campo' => 'nullable|string|max:255',
        ]);

        $venta->update($request->all());
        return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente.');
    }

    // Eliminar venta
    public function destroy($id)
    {
        $venta = Venta::findOrFail($id);
        $venta->delete();
        return redirect()->route('ventas.index')->with('success', 'Venta eliminada correctamente.');
    }

}
