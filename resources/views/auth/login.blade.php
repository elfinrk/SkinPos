@extends('layouts.portal')

@section('title', 'SkinPOS — Masuk Sistem')

@section('content')
<div
    x-data="{
        email: @js(old('email', '')),
        password: '',
        showPassword: false,
        fillDemo(email, pass) {
            this.email = email;
            this.password = pass;
        }
    }"
    class="min-h-screen bg-[#FFF6F8] flex flex-col items-center justify-center p-6"
>
    <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-rose-100/80 p-8 lg:p-10">
        <!-- LOGO & HEADER -->
        <div class="flex flex-col items-center justify-center mb-7">
            <div class="w-14 h-14 bg-[#FF0055] text-white rounded-2xl flex items-center justify-center mb-3.5 shadow-md">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">SkinPOS</h1>
            <p class="text-[#FF0055] text-[10px] font-black uppercase tracking-[0.2em] mt-1">
                Esthetic Rosereve Japan
            </p>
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
                <label for="email" class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1.5">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    x-model="email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@skinpos.id"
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

        <!-- QUICK FILL DEMO -->
        <div class="mt-6 pt-5 border-t border-slate-100">
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest text-center mb-2.5">Isi Cepat Akun Demo</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="fillDemo('cashier@skinpos.id', 'cashier123')" class="py-2 px-2 rounded-xl bg-rose-50 hover:bg-[#FF0055] text-[#FF0055] hover:text-white text-[10px] font-black uppercase transition-colors">
                    Kasir
                </button>
                <button type="button" @click="fillDemo('manager@skinpos.id', 'manager123')" class="py-2 px-2 rounded-xl bg-slate-100 hover:bg-slate-800 text-slate-700 hover:text-white text-[10px] font-black uppercase transition-colors">
                    Manager
                </button>
                <button type="button" @click="fillDemo('marketing@skinpos.id', 'marketing123')" class="py-2 px-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-[10px] font-black uppercase transition-colors">
                    Marketing
                </button>
            </div>
        </div>
    </div>

    <p class="mt-6 text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">
        SkinPOS System • Laravel 12 + Breeze
    </p>
</div>
@endsection
