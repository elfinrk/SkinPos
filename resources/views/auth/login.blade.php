@extends('layouts.portal')

@section('title', 'SkinPOS — Masuk Sistem')

@section('content')
<div
    x-data="{
        username: @js(old('username', '')),
        password: '',
        showPassword: false,
        fillDemo(username, pass) {
            this.username = username;
            this.password = pass;
        }
    }"
    class="min-h-screen bg-[#FFF6F8] flex flex-col items-center justify-center p-6"
>
    <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-rose-100/80 p-8 lg:p-10">
        <!-- LOGO & HEADER -->
        <div class="flex flex-col items-center justify-center mb-6">
            <x-brand-logo variant="lockup" subtitle="Esthetic Rosereve Japan" />
        </div>

        @if (session('status'))
            <div class="mb-5 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-2xl text-xs font-bold">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 bg-rose-50 border border-rose-100 text-[#FF0055] px-4 py-3 rounded-2xl text-xs font-bold">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- UNIFIED BREEZE LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1.5">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    x-model="username"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username (contoh: elfin)"
                    class="w-full bg-[#FAFAFA] border border-slate-200 text-slate-800 px-4 py-3 rounded-2xl outline-none focus:border-[#FF0055] focus:bg-white font-bold text-xs"
                >
            </div>

            <div>
                <label for="password" class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        x-model="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full bg-[#FAFAFA] border border-slate-200 text-slate-800 pl-4 pr-16 py-3 rounded-2xl outline-none focus:border-[#FF0055] focus:bg-white font-bold text-xs"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 text-[10px] font-bold uppercase"
                        x-text="showPassword ? 'Tutup' : 'Lihat'"
                    ></button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-[#FF0055] focus:ring-[#FF0055]" name="remember">
                    <span class="ms-2 text-[11px] font-semibold text-slate-500">Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-slate-400 hover:text-slate-700">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="w-full py-3.5 rounded-2xl bg-[#FF0055] hover:bg-[#D40048] text-white font-black text-xs tracking-[0.2em] uppercase shadow-md transition-colors"
            >
                Masuk
            </button>
        </form>

        <!-- QUICK FILL AKUN TIM -->
        <div class="mt-6 pt-5 border-t border-slate-100">
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest text-center mb-2.5">Isi Cepat Akun Staf</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="fillDemo('sahwa', 'cashier123')" class="py-2 px-2 rounded-xl bg-rose-50 hover:bg-[#FF0055] text-[#FF0055] hover:text-white text-[10px] font-black transition-colors flex flex-col items-center justify-center leading-tight">
                    <span class="uppercase">Sahwa</span>
                    <span class="text-[8px] font-bold opacity-75">Kasir</span>
                </button>
                <button type="button" @click="fillDemo('elfin', 'manager123')" class="py-2 px-2 rounded-xl bg-slate-100 hover:bg-slate-800 text-slate-700 hover:text-white text-[10px] font-black transition-colors flex flex-col items-center justify-center leading-tight">
                    <span class="uppercase">Elfin</span>
                    <span class="text-[8px] font-bold opacity-75">Manager</span>
                </button>
                <button type="button" @click="fillDemo('elberth', 'marketing123')" class="py-2 px-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-[10px] font-black transition-colors flex flex-col items-center justify-center leading-tight">
                    <span class="uppercase">Elberth</span>
                    <span class="text-[8px] font-bold opacity-75">Marketing</span>
                </button>
            </div>
        </div>
    </div>

    <p class="mt-6 text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">
        cemamut pos • Esthetic Rosereve Japan
    </p>
</div>
@endsection
