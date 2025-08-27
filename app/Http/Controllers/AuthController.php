<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login_user($id)
    {
        // // essa função já não tem funcionalidade apartir das permissions
        // $user = User::find($id);
        // Auth::login($user);
        // return redirect()->route('home');

        $user = User::with('permissions')->find($id);
        Auth::login($user);

        echo '<pre>';
        $user = Auth::user()->toArray();
        print_r($user);
        die();

        return redirect()->route('home');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
