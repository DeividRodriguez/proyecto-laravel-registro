<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('personas.index', compact('personas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'cedula' => 'required|unique:personas'
        ]);

        Persona::create([
            'nombre' => $request->nombre,
            'cedula' => $request->cedula
        ]);

        return redirect()->back()->with('success', 'Persona registrada correctamente');
    }
}