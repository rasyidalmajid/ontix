@extends('layouts.app')
@section('title', 'Login Gate Scanner - Ontix')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm mt-4">
        <div class="text-center mb-6">
            <span class="inline-block bg-slate-100 text-slate-700 text-[11px] font-bold px-2.5 py-1 rounded-full mb-2">PORTAL PETUGAS GATE</span>
            <h1 class="text-xl font-extrabold text-slate-900">Masuk Gate QR Scanner</h1>
            <p class="text-xs text-slate-500 mt-1">Gunakan akun petugas scanner yang dibuatkan oleh Organizer acara.</p>
        </div>

        <form action="{{ route('scanner.login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Petugas Scanner</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="scanner@konser.test"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk sebagai Petugas Scanner
            </button>
        </form>

        <p class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
            Anda penyelenggara acara? <a href="{{ route('organizer.login') }}" class="text-blue-600 font-semibold hover:underline">Masuk di Login Organizer</a>
        </p>
    </div>
@endsection
