<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Vacacion;
use App\Models\Tipo;
use App\Models\Foto;
use Illuminate\Support\Facades\File;

class AdminController extends Controller {

    function index(): View {
        $vacaciones = Vacacion::with('tipo')->orderBy('id', 'desc')->get();
        return view('admin.index', compact('vacaciones'));
    }

    function create(): View {
        $tipos = Tipo::all();
        return view('admin.create', compact('tipos'));
    }

    function store(Request $request): RedirectResponse {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'pais' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string',
            'idtipo' => 'required|exists:tipo,id',
            'foto' => 'nullable|image',
        ]);

        $vacacion = Vacacion::create($request->all());

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nombreFoto = time() . '_' . $file->getClientOriginalName();
            
            $file->move(public_path('img/vacaciones'), $nombreFoto);

            Foto::create([
                'idvacacion' => $vacacion->id,
                'ruta' => '/img/vacaciones/' . $nombreFoto,
            ]);
        }

        return redirect()->route('admin.index')->with('success', 'Vacación creada correctamente.');
    }

    function edit($id): View {
        $vacacion = Vacacion::findOrFail($id);
        $tipos = Tipo::all();
        return view('admin.edit', compact('vacacion', 'tipos'));
    }

    function update(Request $request, $id): RedirectResponse {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'pais' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string',
            'idtipo' => 'required|exists:tipo,id',
            'foto' => 'nullable|image',
        ]);

        $vacacion = Vacacion::findOrFail($id);
        $vacacion->update($request->all());

        if ($request->hasFile('foto')) {
            foreach ($vacacion->fotos as $fotoVieja) {
                if (File::exists(public_path($fotoVieja->ruta))) {
                    File::delete(public_path($fotoVieja->ruta));
                }
                $fotoVieja->delete();
            }

            $file = $request->file('foto');
            $nombreFoto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/vacaciones'), $nombreFoto);

            Foto::create([
                'idvacacion' => $vacacion->id,
                'ruta' => '/img/vacaciones/' . $nombreFoto,
            ]);
        }

        return redirect()->route('admin.index')->with('success', 'Vacación actualizada correctamente.');
    }

    function destroy($id): RedirectResponse {
        $vacacion = Vacacion::findOrFail($id);

        foreach ($vacacion->fotos as $foto) {
            if (File::exists(public_path($foto->ruta))) {
                File::delete(public_path($foto->ruta));
            }
            $foto->delete();
        }

        $vacacion->reservas()->delete();
        $vacacion->comentarios()->delete();
        
        $vacacion->delete();

        return redirect()->route('admin.index')->with('success', 'La vacación ha sido eliminada correctamente.');
    }
}