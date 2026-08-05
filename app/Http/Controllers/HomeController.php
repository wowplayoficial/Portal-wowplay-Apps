<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Área principal do sistema após a autenticação.
     */
    public function index(): View
    {
        return view('home');
    }
}
