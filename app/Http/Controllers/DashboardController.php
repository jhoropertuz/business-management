<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('company');

        return view('dashboard', [
            'user' => $user,
            'company' => $user->company,
        ]);
    }

    public function pdf()
    {
        $user = Auth::user()->load('company');

        return view('reports.pdf', compact('user'));
    }
}
