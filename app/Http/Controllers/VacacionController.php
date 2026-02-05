<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Vacacion;
use App\Models\Tipo;

class VacacionController extends Controller {

    function index(Request $request): View {
        try {
            $tipos = Tipo::all();
            $query = Vacacion::with(['tipo', 'fotos']);

            if ($request->filled('pais')) {
                $query->where('pais', 'like', '%' . $request->pais . '%');
            }

            if ($request->filled('idtipo')) {
                $query->where('idtipo', $request->idtipo);
            }

            if ($request->filled('orden')) {
                switch ($request->orden) {
                    case 'precio_asc':
                        $query->orderBy('precio', 'asc');
                        break;
                    case 'precio_desc':
                        $query->orderBy('precio', 'desc');
                        break;
                }
            } else {
                $query->orderBy('id', 'desc');
            }

            $vacaciones = $query->paginate(6)->withQueryString();

            return view('vacaciones.index', compact('vacaciones', 'tipos'));
        } catch (\Exception $e) {
            return back()->withErrors('Error al cargar las ofertas: ' . $e->getMessage());
        }
    }

    function show($id): View {
        try {
            $vacacion = Vacacion::with(['tipo', 'fotos', 'comentarios.user'])->findOrFail($id);
            return view('vacaciones.show', compact('vacacion'));
        } catch (\Exception $e) {
            return redirect()->route('vacaciones.index')->withErrors('La oferta no existe.');
        }
    }
}