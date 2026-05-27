<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use Illuminate\Http\Request;
use App\Http\Requests\NotaRequest;

class NotaController extends Controller
{
 
    public function index()
    {
        $notas = Nota::orderByDesc('fijada')->latest()->paginate(10);
        return view('notas.index', compact('notas'));
    }

    public function create()
    {
        return view('notas.create');
    }

    public function store(NotaRequest $request)
    {
        Nota::create(array_merge(
            $request->validated(),
            ['fijada' => $request->boolean('fijada')]
        ));
        return redirect()->route('notas.index')
                        ->with('success', 'Nota creada correctamente.');
    }

    public function show(Nota $nota)
    {
        return view('notas.show', compact('nota'));
    }

    public function edit(Nota $nota)
    {
        return view('notas.edit', compact('nota'));
    }

    public function update(NotaRequest $request, Nota $nota)
    {
        $nota->update(array_merge(
            $request->validated(),
            ['fijada' => $request->boolean('fijada')]
        ));
        return redirect()->route('notas.index')
                        ->with('success', 'Nota actualizada correctamente.');
    }

    public function destroy(Nota $nota)
    {
        $nota->delete();
        return redirect()->route('notas.index')
                        ->with('success', 'Nota eliminada correctamente.');
    }
}
