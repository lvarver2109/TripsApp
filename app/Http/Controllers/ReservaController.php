<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Comentario;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller {

    function store(Request $request): RedirectResponse {
        $request->validate([
            'idvacacion' => 'required|exists:vacacion,id',
        ]);

        try {
            $reserva = new Reserva();
            $reserva->iduser = Auth::id();
            $reserva->idvacacion = $request->idvacacion;
            $reserva->save();

            return back()->with('success', '¡Reserva realizada con éxito!');
        } catch (\Exception $e) {
            return back()->withErrors('No se pudo procesar la reserva. Inténtelo de nuevo.');
        }
    }

    function destroy(Request $request): RedirectResponse {
        $request->validate([
            'idvacacion' => 'required|exists:vacacion,id'
        ]);

        try {
            $reserva = Reserva::where('iduser', Auth::id())
                            ->where('idvacacion', $request->idvacacion)
                            ->first();

            if ($reserva) {
                Comentario::where('iduser', Auth::id())
                        ->where('idvacacion', $request->idvacacion)
                        ->delete();

                $reserva->delete();

                return back()->with('success', 'Reserva y comentarios asociados eliminados correctamente.');
            }

            return back()->withErrors('No se encontró ninguna reserva para cancelar.');
        } catch (\Exception $e) {
            return back()->withErrors('Error al procesar la cancelación.');
        }
    }
}