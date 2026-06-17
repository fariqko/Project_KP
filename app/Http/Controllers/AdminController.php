<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password salah.']);
    }

    public function dashboard()
    {
        $totalPendaftaran = \App\Models\Pendaftaran::count();
        $pending   = \App\Models\Pendaftaran::where('status', 'pending')->count();
        $diterima  = \App\Models\Pendaftaran::where('status', 'diterima')->count();
        $ditolak   = \App\Models\Pendaftaran::where('status', 'ditolak')->count();

        return view('admin.dashboard', compact('totalPendaftaran', 'pending', 'diterima', 'ditolak'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
