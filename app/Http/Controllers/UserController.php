<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller {

    function perfil(): View {
        $user = Auth::user()->load('reservas.vacacion');
        
        return view('user.perfil', compact('user'));
    }
}