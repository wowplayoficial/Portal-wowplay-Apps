<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Painel administrativo. As telas administrativas das próximas fases
     * serão anexadas a partir desta área.
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
