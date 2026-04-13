<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//Peticiones
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PersonaController extends Controller
{
    //URL DEL BACKEND.
    private $apiUrl = 'http://localhost:8080/api/v1/personas';

    //Listar datos
    public function index()
    {
        $response = Http::get($this->apiUrl);
        $personas = $response->json();
        return view('personas.index', compact('personas'));
    }

    //vista de personas
    public function create()
    {
        return view('personas.create');
    }

    //Crear persona
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'edad' => 'required|integer',
            'phote' => 'nullable|image',
        ]);

        $rutaImagen = null;

        if ($request->hasFile('phote')) {
            $rutaImagen = $request->file('phote')->store('personas', 'public');
        }

        $data = [
            'names' => $request->nombres,
            'lastnames' => $request->apellidos,
            'email' => $request->email,
            'years' => $request->edad,
            'phote' => $rutaImagen,
        ];

        $response = Http::post($this->apiUrl, $data);

        if ($response->successful()) {
            return redirect()->route('personas.index')
                ->with('success', 'Persona creada correctamente');
        }

        return back()->withErrors([
            'api' => 'Error al guardar en la API: ' . $response->body()
        ])->withInput();
    }


    public function edit($id)
    {
        $response = Http::get($this->apiUrl . '/' . $id);

        if ($response->successful()) {
            $persona = $response->json();
            return view('personas.edit', compact('persona'));
        }

        return redirect()->route('personas.index')
            ->with('error', 'No se pudo obtener la información de la persona');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'edad' => 'required|integer',
            'phote' => 'nullable|image',
        ]);

        // Obtener datos actuales de la persona
        $responsePersona = Http::get($this->apiUrl . '/' . $id);

        if (!$responsePersona->successful()) {
            return back()->withErrors([
                'api' => 'No se pudo obtener la persona actual'
            ])->withInput();
        }

        $personaActual = $responsePersona->json();

        // Mantener imagen actual por defecto
        $rutaImagen = $personaActual['phote'] ?? null;

        // Si suben una nueva imagen, se guarda y reemplaza la ruta
        if ($request->hasFile('phote')) {
            if (!empty($personaActual['phote']) && Storage::disk('public')->exists($personaActual['phote'])) {
                Storage::disk('public')->delete($personaActual['phote']);
            }

            $rutaImagen = $request->file('phote')->store('personas', 'public');
        }

        $data = [
            'names' => $request->nombres,
            'lastnames' => $request->apellidos,
            'email' => $request->email,
            'years' => $request->edad,
            'phote' => $rutaImagen,
        ];

        $response = Http::put($this->apiUrl . '/' . $id, $data);

        if ($response->successful()) {
            return redirect()->route('personas.index')
                ->with('success', 'Persona actualizada correctamente');
        }

        return back()->withErrors([
            'api' => 'Error al actualizar en la API: ' . $response->body()
        ])->withInput();
    }


  public function destroy($id)
{
    // 1. Obtener la persona actual para saber si tiene imagen
    $responsePersona = Http::get($this->apiUrl . '/' . $id);

    if (!$responsePersona->successful()) {
        return redirect()->route('personas.index')
            ->with('error', 'No se pudo obtener la persona a eliminar');
    }

    $persona = $responsePersona->json();

    // 2. Eliminar primero en la API Java
    $responseDelete = Http::delete($this->apiUrl . '/' . $id);

    if ($responseDelete->successful()) {
        // 3. Si la API eliminó bien, borrar imagen del storage si existe
        if (!empty($persona['phote']) && Storage::disk('public')->exists($persona['phote'])) {
            Storage::disk('public')->delete($persona['phote']);
        }

        return redirect()->route('personas.index')
            ->with('success', 'Persona eliminada correctamente');
    }

    return redirect()->route('personas.index')
        ->with('error', 'No se pudo eliminar la persona');
}



}
