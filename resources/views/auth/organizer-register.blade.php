@extends('layouts.app')
@section('title', 'Daftar Organizer - KonserTix')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm mt-4">
        <div class="text-center mb-6">
            <span class="inline-block bg-blue-50 text-blue-700 text-[11px] font-bold px-2.5 py-1 rounded-full mb-2">PORTAL PENYELENGGARA</span>
            <h1 class="text-xl font-extrabold text-slate-900">Daftar Sebagai Organizer</h1>
            <p class="text-xs text-slate-500 mt-1">Lengkapi identitas penyelenggara acara untuk mulai membuat konser dan menjual tiket.</p>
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

        <form action="{{ route('organizer.register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Penanggung Jawab (PIC)</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rasyid Almajid"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Organisasi / Komunitas</label>
                <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name') }}" required
                       placeholder="Contoh: PT Nada Nusantara / HMPS TI UIN Salatiga"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-semibold text-slate-700">Nomor Surat Izin Penyelenggara</label>
                    <button type="button" onclick="fillDummyPermit()" class="text-[11px] font-semibold text-blue-600 hover:underline">
                        Isi Contoh Demo
                    </button>
                </div>
                <input type="text" id="permit_number" name="permit_number" value="{{ old('permit_number') }}" required
                       placeholder="Contoh: SIUP-EO/2026/SLTG-0891"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm font-mono uppercase focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Organizer</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="eo@kampus.ac.id"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Buat Akun Organizer
            </button>
        </form>

        <p class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
            Sudah punya akun Organizer? <a href="{{ route('organizer.login') }}" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
@endsection

@push('scripts')
<script>
    function fillDummyPermit() {
        const orgInput = document.getElementById('organization_name');
        const permitInput = document.getElementById('permit_number');
        const randomNum = Math.floor(1000 + Math.random() * 9000);

        if (!orgInput.value) {
            orgInput.value = 'Komunitas Musik Salatiga Live';
        }
        permitInput.value = `IZIN-EO/2026/DEMO-${randomNum}`;
    }
</script>
@endpush
