@extends('layouts.portal')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="min-h-screen bg-[#FFF6F8] flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl border border-rose-100 shadow-sm p-8 text-center">
        <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-rose-50 text-[#FF0055] flex items-center justify-center border border-rose-100">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>

        <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[#FF0055] mb-2">Error 403 • Akses Dibatasi</p>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-3">Akses Portal Ditolak</h1>
        <p class="text-xs font-semibold text-slate-500 leading-relaxed mb-6">
            {{ $message ?? 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
            @auth
                <br>Akun aktif: <span class="text-slate-800 font-bold">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            @endauth
        </p>

        <div class="flex flex-col gap-2.5">
            @auth
                <a href="{{ auth()->user()->portalRoute() }}" class="w-full py-3.5 rounded-2xl bg-[#FF0055] hover:bg-[#D40048] text-white font-black text-xs uppercase tracking-[0.15em] transition-colors">
                    Kembali ke Portal {{ auth()->user()->role }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs uppercase tracking-widest transition-colors">
                        Keluar &amp; Ganti Akun
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="w-full py-3.5 rounded-2xl bg-[#FF0055] hover:bg-[#D40048] text-white font-black text-xs uppercase tracking-[0.15em] transition-colors">
                    Masuk Sistem
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
