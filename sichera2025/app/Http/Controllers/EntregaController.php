<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use Illuminate\Http\Request;


class EntregaController extends Controller
{
    public function index()
    {
        $entregas = Entrega::all();
        return view('entregas.index', compact('entregas'));
    }

    public function create()
    {
        return view('entregas.create');
    }

    public function store(Request $request)
    {
        Entrega::create($request->all());
        return redirect()->route('entregas.index')->with('success', 'Entrega creada');
    }

    public function edit($id)
    {
        $entrega = Entrega::findOrFail($id);
        return view('entregas.edit', compact('entrega'));
    }

    public function update(Request $request, $id)
    {
        $entrega = Entrega::findOrFail($id);
        $entrega->update($request->all());
        return redirect()->route('entregas.index')->with('success', 'Entrega actualizada');
    }

    public function destroy($id)
    {
        Entrega::destroy($id);
        return redirect()->route('entregas.index')->with('success', 'Entrega eliminada');
    }

}
