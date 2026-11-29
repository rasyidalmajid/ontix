{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')
@section('title', 'Masuk - Ontix')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm mt-4">
        <div class="text-center mb-6">
            <h1 class="text-xl font-extrabold text-slate-900">Masuk ke Ontix</h1>
            <p class="text-xs text-slate-500 mt-1">Akses tiket Anda, halaman petugas scanner, atau dashboard admin.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk
            </button>
        </form>

        <!-- Info Akun Demo untuk Presentasi Tugas Kuliah -->
        <div class="mt-5 p-3 bg-slate-50 border border-slate-200 rounded-lg text-[11px] text-slate-600 space-y-1">
            <p class="font-bold text-slate-800">Akun Demo Seeder (Password: <code>password</code>):</p>
            <p>• Admin: <code>admin@konser.test</code></p>
            <p>• Scanner: <code>scanner@konser.test</code></p>
            <p>• Pembeli: <code>user@konser.test</code></p>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-500 space-y-2">
            <p>Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar sekarang</a></p>
            <p><a href="{{ route('home') }}" class="text-slate-600 hover:text-blue-600">Lanjut beli tiket tanpa login (Guest) &rarr;</a></p>
        </div>
    </div>
@endsection
