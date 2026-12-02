<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsuarios = User::count();

        $ultimosUsuarios = User::latest()
            ->take(5)
            ->get();

        $mensajes = [
            [
                'message' => 'Bienvenido al sistema MarketPro.',
                'avatar' => asset('vendor/adminlte/img/AdminLTELogo.png'),
                'is_own' => false,
            ],
            [
                'message' => 'El panel administrativo está listo.',
                'avatar' => asset('vendor/adminlte/img/AdminLTELogo.png'),
                'is_own' => true,
            ],
        ];

        return view('dashboard', compact(
            'totalUsuarios',
            'ultimosUsuarios',
            'mensajes'
        ));
    }
}