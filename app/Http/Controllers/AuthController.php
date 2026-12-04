<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // --- ORGANIZER REGISTER & LOGIN ---
    public function showOrganizerRegister()
    {
        return view('auth.organizer-register');
    }

    public function registerOrganizer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'organization_name' => 'required|string|max:150',
            'permit_number' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'organization_name' => $data['organization_name'],
            'permit_number' => strtoupper(trim($data['permit_number'])),
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'admin',
        ]);

        Auth::login($user);

        return redirect()->route('admin.events')
            ->with('success', 'Akun Organizer berhasil dibuat! Silakan buat konser pertamamu.');
    }

    public function showOrganizerLogin()
    {
        return view('auth.organizer-login');
    }

    public function loginOrganizer(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'admin']))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email/kata sandi salah, atau akun ini bukan akun Organizer.')->onlyInput('email');
    }

    // --- SCANNER LOGIN ---
    public function showScannerLogin()
    {
        return view('auth.scanner-login');
    }

    public function loginScanner(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'scanner']))) {
            $request->session()->regenerate();
            return redirect()->route('scanner.index');
        }

        return back()->with('error', 'Email/kata sandi salah, atau akun ini tidak terdaftar sebagai Petugas Scanner.')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
