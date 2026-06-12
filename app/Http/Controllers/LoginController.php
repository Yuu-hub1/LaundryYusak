<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            
            session([
                'id_user'   => $user->id,      
                'hakAkses'  => $user->role,   
                'nama'      => $user->username   
            ]);

            return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $user->username . '!');
        }

        return redirect()->route('login')->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/')->with('success', 'Berhasil logout.');
    }
}