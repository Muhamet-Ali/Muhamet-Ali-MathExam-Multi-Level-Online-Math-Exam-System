<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class mainController extends Controller
{
    public function home()
    {
        return view('main.home');
    }

    public function user()
    {
        $user = Auth::user();
        return view('main.userProfile', compact('user'));
    }
}
