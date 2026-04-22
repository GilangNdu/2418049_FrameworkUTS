<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Dashboardcontroller extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if($user->role === 'admin'){
            return view('DashboardAdmin.index');
        }
        else{
            return redirect()->intended(route('beranda.index'));
        }
    }
}
