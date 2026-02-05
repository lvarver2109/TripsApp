<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Comentario;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller {

    function store(Request $request): RedirectResponse {
        $request->validate([
            'texto' => 'required|string|min:10',
            'idvacacion' => 'required|exists:vacacion,id',
        ]);

        try {
            $haReservado = Reserva::where('iduser', Auth::id())
                                  ->where('idvacacion', $request->idvacacion)
                                  ->exists();

            if (!$haReservado) {
                return back()->withErrors('Solo puedes comentar si has reservado este viaje previamente.');
            }

            Comentario::create([
                'iduser' => Auth::id(),
                'idvacacion' => $request->idvacacion,
                'texto' => $request->texto,
            ]);

            return back()->with('success', 'Gracias por tu comentario.');
        } catch (\Exception $e) {
            return back()->withErrors('Error al publicar el comentario.');
        }
    }

    function edit($id): View {
        $comentario = Comentario::findOrFail($id);

        if ($comentario->iduser != Auth::id()) {
            return redirect()->route('vacaciones.index')->withErrors('No tienes permiso para editar este comentario.');
        }

        return view('comentarios.edit', compact('comentario'));
    }

    function update(Request $request, $id): RedirectResponse {
        $request->validate(['texto' => 'required|min:10']);

        try {
            $comentario = Comentario::findOrFail($id);

            if ($comentario->iduser != Auth::id()) {
                return abort(403);
            }

            $comentario->update(['texto' => $request->texto]);

            return redirect()->route('vacaciones.show', $comentario->idvacacion)
                             ->with('success', 'Comentario actualizado correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors('Error al actualizar el mensaje.');
        }
    }

    function destroy($id): RedirectResponse {
        try {
            $comentario = Comentario::findOrFail($id);

            $rol = Auth::user()->rol;
            if ($rol !== 'admin' && $rol !== 'advanced') {
                return back()->withErrors('No tienes permisos de moderación para borrar comentarios.');
            }

            $comentario->delete();

            return back()->with('success', 'Comentario borrado correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors('Error al intentar eliminar el comentario.');
        }
    }
}