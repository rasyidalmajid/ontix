@extends('layouts.app')
@section('title', 'Login Organizer - Ontix')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm mt-4">
        <div class="text-center mb-6">
            <span class="inline-block bg-blue-50 text-blue-700 text-[11px] font-bold px-2.5 py-1 rounded-full mb-2">PORTAL PENYELENGGARA</span>
            <h1 class="text-xl font-extrabold text-slate-900">Masuk Dashboard Organizer</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola jadwal konser, penjualan tiket, dan akun petugas scanner.</p>
        </div>

        <form action="{{ route('organizer.login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Organizer</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Masuukan email"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Masukkan kata sandi"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk sebagai Organizer
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-500 space-y-2">
            <p>Ingin membuat konser baru? <a href="{{ route('organizer.register') }}" class="text-blue-600 font-semibold hover:underline">Daftar sebagai Organizer</a></p>
            <p>Petugas pintu masuk? <a href="{{ route('scanner.login') }}" class="text-slate-700 font-semibold hover:underline">Masuk di Login Scanner &rarr;</a></p>
        </div>
    </div>
@endsection
