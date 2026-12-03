<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal.
     */
    public function index(): View
    {
        return view('dashboard');
    }

    /**
     * Muestra la página informativa «Acerca».
     */
    public function acerca(): View
    {
        return view('acerca');
    }
}
