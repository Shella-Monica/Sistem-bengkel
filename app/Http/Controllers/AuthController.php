<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    function index()
    {
        return view('login');
    }

    function auth(Request $req)
    {
       $credentials = $req->validate([
    'username' => 'required',
    'password' => 'required',
    ]);

        $remember = $req->has('remember') && $req->remember === 'on';

        if (Auth::attempt($credentials, $remember)) {
            $req->session()->regenerate();

            $role = Role::find(Auth::user()->role);
            Auth::user()->assignRole($role->name);

            return response()->json([
                'status' => 1,
                'msg' => 'Login berhasil',
                'url' => url('dashboard'),
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'msg' => 'Periksa username dan password',
            ]);
        }

            }

    function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route('login');
    }
}
