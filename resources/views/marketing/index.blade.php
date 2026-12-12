@extends('layouts.portal')

@section('title', 'SkinPOS — Marketing Portal')

@section('content')
<div
    x-data="marketingPortal({
        promos: @js($initialPromos),
        inventory: @js($initialInventory),
        members: @js($initialMembers),
        orders: @js($initialOrders),
    })"
    class="flex h-screen bg-[#F8FAFC] text-slate-800 overflow-hidden"
>
    <!-- SIDEBAR -->
    <aside class="bg-white flex flex-col h-full shrink-0 border-r border-slate-200 z-20 transition-all duration-200" :class="isSidebarOpen ? 'w-[250px]' : 'w-0 opacity-0 overflow-hidden border-none'">
        <div class="h-20 flex items-center px-6 border-b border-slate-100 shrink-0 w-[250px] gap-3">
            <x-brand-logo variant="mark" />
            <div>
                <span class="font-extrabold text-slate-800 text-lg tracking-tight block leading-none">cemamut <span class="text-[#FF0055]">pos</span></span>
                <span class="text-[8px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-1 block">Marketing Portal</span>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-1.5 mt-6 overflow-y-auto w-[250px]">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Menu Utama</p>
            <button type="button" @click="activeTab = 'analytics'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm" :class="activeTab === 'analytics' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" /></svg>
                <span>Analisis Bisnis</span>
            </button>
            <button type="button" @click="activeTab = 'promo'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm" :class="activeTab === 'promo' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" /></svg>
                <span>Promo &amp; Bundling</span>
            </button>
            <button type="button" @click="activeTab = 'broadcast'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm" :class="activeTab === 'broadcast' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
                <span>Hubungan Pelanggan</span>
            </button>
        </nav>

        <div class="p-5 border-t border-slate-100 shrink-0 w-[250px]">
            <button type="button" @click="showLogoutConfirm = true" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-sm font-bold">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col min-w-0 bg-[#F4F7FA]">
        <header class="h-20 bg-white border-b border-slate-200 px-6 lg:px-8 flex items-center justify-between shrink-0 shadow-sm z-10">
            <div class="flex items-center gap-4">
                <button type="button" @click="isSidebarOpen = !isSidebarOpen" class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>
                <div>
                    <h1 class="text-[18px] lg:text-[20px] font-extrabold text-slate-800 tracking-tight" x-text="activeTab === 'analytics' ? 'Analisis Bisnis' : activeTab === 'promo' ? 'Manajemen Kampanye' : 'Hubungan Pelanggan'"></h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Klinik Rosereve Japan</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" @click="syncData(); showToast('info', 'Sinkronisasi', 'Data diperbarui dari server.')" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                    <span>Refresh</span>
                </button>
                <div class="flex items-center gap-2 bg-rose-50 border border-rose-100 pl-2 pr-3.5 py-1.5 rounded-full">
                    <div class="w-7 h-7 rounded-full bg-[#FF0055] flex items-center justify-center text-white shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" /></svg>
                    </div>
                    <div class="text-left hidden md:block">
                        <p class="text-[11px] font-black text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[9px] font-bold text-slate-400 mt-0.5 leading-none">Marketing</p>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-hidden">
            <!-- TAB 1: ANALYTICS -->
            <div x-show="activeTab === 'analytics'" class="h-full p-6 lg:p-8 overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-7">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Promo Aktif</p>
                        <h3 class="text-2xl font-black text-slate-800"><span x-text="activePromosCount"></span> <span class="text-xs font-semibold text-slate-400" x-text="'/ ' + promos.length + ' Kampanye'"></span></h3>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Anggota</p>
                        <h3 class="text-2xl font-black text-slate-800"><span x-text="members.length"></span> <span class="text-xs font-semibold text-slate-400">Orang</span></h3>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Kupon Terpakai</p>
                        <h3 class="text-2xl font-black text-slate-800"><span x-text="totalClaims"></span> <span class="text-xs font-semibold text-slate-400">Transaksi</span></h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-800 text-sm mb-1">Paling Laris (Best Seller)</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-5">Gunakan sebagai pancingan Bundle</p>
                        <div class="space-y-3">
                            <template x-if="bestSellers.length === 0">
                                <p class="text-xs font-bold text-slate-400 text-center py-6 bg-slate-50 rounded-2xl border border-dashed border-slate-200">Belum ada penjualan selesai — selesaikan transaksi di Kasir untuk melihat Best Seller.</p>
                            </template>
                            <template x-for="(item, index) in bestSellers" :key="item.id">
                                <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full bg-white flex items-center justify-center font-black text-xs text-slate-500 shadow-sm" x-text="'#' + (index + 1)"></span>
                                        <div>
                                            <p class="text-[13px] font-bold text-slate-800" x-text="item.name"></p>
                                            <p class="text-[10px] font-bold text-[#FF0055] uppercase" x-text="item.type"></p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg" x-text="(item.sold || 0) + ' Terjual'"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-800 text-sm mb-1">Stok Mati / Tidak Laku</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-5">Rekomendasi untuk diberi Diskon</p>
                        <div class="space-y-3">
                            <template x-for="item in deadStock" :key="item.id">
                                <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                                    <div>
                                        <p class="text-[13px] font-bold text-slate-800" x-text="item.name"></p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase" x-text="'Sisa Stok: ' + item.stock"></p>
                                    </div>
                                    <span class="text-xs font-black text-rose-500 bg-rose-50 px-3 py-1.5 rounded-lg" x-text="'Hanya ' + (item.sold || 0) + ' Terjual'"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                        <div>
                            <h3 class="font-bold text-slate-800 text-sm">Peringkat Performa Kampanye Voucher</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Urutan berdasarkan jumlah klaim terbanyak di kasir</p>
                        </div>
                        <span class="text-[10px] font-black text-[#FF0055] bg-rose-50 px-3 py-1 rounded-full" x-text="totalClaims + ' Total Klaim'"></span>
                    </div>
                    <div class="space-y-3">
                        <template x-if="rankedPromos.length === 0">
                            <p class="text-xs font-bold text-slate-400 py-6 text-center">Belum ada promo terdaftar.</p>
                        </template>
                        <template x-for="(p, idx) in rankedPromos" :key="p.id">
                            <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-full bg-white text-xs font-black text-slate-600 flex items-center justify-center shadow-sm" x-text="'#' + (idx + 1)"></span>
                                        <div>
                                            <p class="text-xs font-extrabold text-slate-800" x-text="p.name + ' (' + p.id + ')'"></p>
                                            <p class="text-[10px] font-bold text-slate-400" x-text="p.value + ' • ' + (p.valid_until ? 's/d ' + p.valid_until : 'Tanpa batas waktu')"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase" :class="p.status === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-500'" x-text="p.status === 'Active' ? 'Aktif' : 'Nonaktif'"></span>
                                        <span class="text-xs font-black text-[#FF0055]" x-text="(p.usage || 0) + (p.quota ? ' / ' + p.quota : '') + ' Klaim'"></span>
                                    </div>
                                </div>
                                <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#FF0055] rounded-full" :style="'width:' + (totalClaims > 0 ? Math.max(4, Math.round(((p.usage || 0) / totalClaims) * 100)) : 0) + '%'"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PROMO & BUNDLING -->
            <div x-show="activeTab === 'promo'" x-cloak class="h-full p-6 lg:p-8 flex flex-col gap-6 overflow-y-auto bg-[#F4F7FA]">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 shrink-0">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-slate-800 text-xs uppercase">Voucher Paling Efektif</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Penggunaan Kupon Tertinggi</p>
                        </div>
                        <div class="text-right">
                            <template x-if="!bestVoucher"><p class="text-xs font-bold text-slate-400">Belum ada klaim</p></template>
                            <template x-if="bestVoucher">
                                <div>
                                    <h3 class="text-sm font-black text-slate-800 uppercase" x-text="bestVoucher.name"></h3>
                                    <p class="text-[10px] font-black text-[#FF0055] uppercase mt-0.5" x-text="bestVoucher.usage + ' Kali Digunakan'"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-slate-800 text-xs uppercase">Total Klaim Promo</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Konversi Kampanye Aktif</p>
                        </div>
                        <h2 class="text-2xl font-black text-emerald-600"><span x-text="totalClaims"></span> <span class="text-[10px] text-slate-400 font-bold">Klaim</span></h2>
                    </div>
                </div>

                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="w-full lg:w-[390px] shrink-0">
                        <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                            <h3 class="font-extrabold text-slate-800 mb-5 text-sm">+ Rilis Promo Baru</h3>
                            <form @submit.prevent="handleAddPromo()" class="space-y-4">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Nama Kampanye</label>
                                    <input type="text" x-model="newPromo.name" required placeholder="Contoh: Flash Sale Gajian" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Kategori</label>
                                        <select x-model="newPromo.type" class="w-full px-3 py-3 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                            <option value="Discount">Diskon</option>
                                            <option value="Package">Paket Bundling</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Jenis Potongan</label>
                                        <select x-model="newPromo.discount_type" class="w-full px-3 py-3 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                            <option value="percent">Persen (%)</option>
                                            <option value="nominal">Nominal (Rp)</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Nilai Potongan</label>
                                    <input type="text" x-model="newPromo.value" required :placeholder="newPromo.discount_type === 'percent' ? 'Contoh: 15%' : 'Contoh: Rp50.000'" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Min. Belanja</label>
                                        <input type="number" min="0" x-model="newPromo.min_purchase" placeholder="0" class="w-full px-2.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Kuota</label>
                                        <input type="number" min="1" x-model="newPromo.quota" placeholder="∞" class="w-full px-2.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Berlaku s/d</label>
                                        <input type="date" x-model="newPromo.valid_until" class="w-full px-2 py-2.5 rounded-xl border border-slate-200 text-[11px] font-bold bg-[#FAFAFA]">
                                    </div>
                                </div>
                                <button type="submit" class="w-full py-3.5 bg-[#FF0055] text-white rounded-2xl font-black text-[11px] tracking-[0.15em] uppercase hover:bg-[#D40048] shadow-md">Terbitkan Promo</button>
                            </form>
                        </div>
                    </div>

                    <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                        <div class="p-6 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3 bg-white">
                            <div class="flex items-center gap-3">
                                <h3 class="font-extrabold text-slate-800 text-sm">Daftar Kampanye Promo</h3>
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase" x-text="activePromosCount + ' Aktif'"></span>
                            </div>
                            <div class="flex gap-1.5 bg-slate-100 p-1 rounded-xl">
                                <button type="button" @click="promoFilter = 'all'" class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase" :class="promoFilter === 'all' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500'">Semua</button>
                                <button type="button" @click="promoFilter = 'active'" class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase" :class="promoFilter === 'active' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500'">Aktif</button>
                                <button type="button" @click="promoFilter = 'inactive'" class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase" :class="promoFilter === 'inactive' ? 'bg-white text-rose-500 shadow-sm' : 'text-slate-500'">Nonaktif</button>
                            </div>
                        </div>
                        <div class="flex-1 overflow-y-auto">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 sticky top-0">
                                    <tr class="text-[10px] font-bold text-slate-400 uppercase border-b border-slate-100">
                                        <th class="px-6 py-4">Detail Kampanye</th>
                                        <th class="px-6 py-4">Syarat &amp; Batas</th>
                                        <th class="px-6 py-4 text-center">Klaim</th>
                                        <th class="px-6 py-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    <template x-if="filteredPromos.length === 0">
                                        <tr><td colspan="4" class="text-center py-10 font-bold text-slate-400 uppercase">Tidak ada promo di filter ini.</td></tr>
                                    </template>
                                    <template x-for="p in filteredPromos" :key="p.id">
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-6 py-4">
                                                <p class="font-bold text-slate-800" x-text="p.name"></p>
                                                <p class="text-[10px] text-[#FF0055] font-black uppercase" x-text="p.id + ' • ' + p.value"></p>
                                            </td>
                                            <td class="px-6 py-4 text-[11px] text-slate-500 font-semibold">
                                                <span class="block" x-text="'Min: ' + (p.min_purchase > 0 ? formatRupiah(p.min_purchase) : 'Tanpa Min.')"></span>
                                                <span class="block" x-text="'Exp: ' + (p.valid_until || 'Selamanya') + (p.quota ? ' • Kuota ' + p.quota : '')"></span>
                                            </td>
                                            <td class="px-6 py-4 text-center font-black text-slate-800" x-text="p.usage"></td>
                                            <td class="px-6 py-4 text-right space-x-1.5">
                                                <button type="button" @click="togglePromo(p.id)" class="px-3 py-1.5 rounded-xl text-[10px] font-bold uppercase border" :class="p.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200'" x-text="p.status === 'Active' ? 'Aktif' : 'Nonaktif'"></button>
                                                <button type="button" @click="handleDeletePromo(p.id)" class="px-3 py-1.5 bg-rose-50 text-[#FF0055] rounded-xl hover:bg-[#FF0055] hover:text-white text-[10px] font-bold uppercase">Hapus</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: CRM & BROADCAST -->
            <div x-show="activeTab === 'broadcast'" x-cloak class="h-full p-6 lg:p-8 flex flex-col lg:flex-row gap-6 bg-[#F4F7FA] overflow-y-auto">
                <div class="w-full lg:w-[400px] shrink-0">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-widest">Komposer Pesan WA</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold text-slate-400" x-text="sentInSegmentCount + '/' + targetMembers.length + ' Terkirim'"></span>
                                <button x-show="sentInSegmentCount > 0" type="button" @click="resetSentWa()" class="text-[9px] font-black text-[#FF0055] hover:underline uppercase">Reset</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3">
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">1. Target Pelanggan</label>
                                <select x-model="broadcastSegment" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                    <option value="all" x-text="'Semua Anggota VIP (' + members.length + ' Orang)'"></option>
                                    <option value="birthday">Ulang Tahun Bulan Ini</option>
                                    <option value="loyal">Pelanggan Loyal (&ge; 5x Kunjungan)</option>
                                    <option value="inactive">Pasif / Baru (0&ndash;1x Kunjungan)</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">2. Lampirkan Promo / Voucher</label>
                                <select x-model="selectedPromoCode" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                    <option value="">Tanpa Lampiran Voucher</option>
                                    <template x-for="p in promos" :key="p.id">
                                        <option :value="p.id" x-text="p.name + ' (' + p.id + ' • ' + p.value + ')'"></option>
                                    </template>
                                </select>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase">3. Template &amp; Isi Pesan</label>
                                <div class="flex gap-1">
                                    <button type="button" @click="applyCampaignTemplate('promo')" class="px-2 py-0.5 rounded-md bg-rose-50 text-[#FF0055] text-[9px] font-bold hover:bg-[#FF0055] hover:text-white">Promo</button>
                                    <button type="button" @click="applyCampaignTemplate('birthday')" class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 text-[9px] font-bold hover:bg-amber-500 hover:text-white">Ultah</button>
                                    <button type="button" @click="applyCampaignTemplate('retention')" class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[9px] font-bold hover:bg-slate-700 hover:text-white">Sapa</button>
                                </div>
                            </div>
                            <textarea rows="3" x-model="campaignMessage" placeholder="Tulis pesan utama..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA] resize-none focus:bg-white focus:border-[#FF0055] outline-none"></textarea>
                        </div>

                        <div class="p-3.5 bg-emerald-50/70 border border-emerald-100 rounded-2xl">
                            <p class="text-[9px] font-black text-emerald-700 uppercase tracking-widest mb-1.5" x-text="'Pratinjau Pesan (' + previewMemberName + ')'"></p>
                            <p class="text-[11px] font-semibold text-slate-700 whitespace-pre-line leading-relaxed" x-text="buildCampaignText(previewMemberName)"></p>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 pt-1">
                            <button type="button" @click="copyCampaignMessage()" class="py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-2xl font-black text-[10px] uppercase">
                                Salin Pesan
                            </button>
                            <button type="button" @click="sendNextWaMember()" :disabled="!nextUnsentMember" class="py-3 bg-emerald-500 hover:bg-emerald-600 disabled:bg-emerald-100 disabled:text-emerald-700 text-white rounded-2xl font-black text-[10px] uppercase shadow-md" x-text="nextUnsentMember ? 'Kirim WA: ' + nextUnsentMember.name.split(' ')[0] : (targetMembers.length > 0 ? 'Semua Terkirim ✓' : 'Kosong')"></button>
                        </div>
                    </div>
                </div>

                <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3 bg-white">
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-sm">Daftar Anggota Sasaran</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5" x-text="'Segmen: ' + (broadcastSegment === 'all' ? 'Semua VIP' : broadcastSegment === 'birthday' ? 'Ultah Bulan Ini' : broadcastSegment === 'loyal' ? 'Pelanggan Loyal' : 'Pasif / Baru')"></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full uppercase" x-text="targetMembers.length + ' Penerima'"></span>
                            <button type="button" @click="showAddMemberModal = true" class="px-3.5 py-2 bg-slate-800 hover:bg-[#FF0055] text-white text-[10px] font-bold uppercase rounded-xl">+ Member VIP</button>
                        </div>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 sticky top-0">
                                <tr class="text-[10px] font-bold text-slate-400 uppercase border-b border-slate-100">
                                    <th class="px-6 py-4">Pelanggan</th>
                                    <th class="px-6 py-4">Total Kunjungan &amp; Belanja</th>
                                    <th class="px-6 py-4 text-center">Segmen</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <template x-if="targetMembers.length === 0">
                                    <tr><td colspan="4" class="text-center py-12 font-bold text-slate-400 uppercase">Tidak ada anggota dalam segmen ini.</td></tr>
                                </template>
                                <template x-for="m in targetMembers" :key="m.phone">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-800" x-text="m.name"></p>
                                            <p class="text-[10px] text-slate-400 font-semibold" x-text="m.phone"></p>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-slate-600">
                                            <span x-text="memberStats(m.phone).count + 'x Kunjungan'"></span>
                                            <span class="block text-[10px] text-emerald-600" x-text="formatRupiah(memberStats(m.phone).total)"></span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 rounded-full text-[9px] font-black border uppercase" :class="isLoyalMember(m.phone) ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-blue-50 text-blue-600 border-blue-100'" x-text="isLoyalMember(m.phone) ? 'Loyal (Setia)' : 'Baru / Biasa'"></span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-1.5">
                                            <button type="button" @click="openMemberDetail(m)" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold uppercase rounded-xl">Detail</button>
                                            <button type="button" @click="sendWaToMember(m)" class="px-3.5 py-2 text-[10px] font-bold uppercase rounded-xl" :class="sentWaPhones.includes(m.phone) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-[#FF0055] hover:bg-[#D40048] text-white'" x-text="sentWaPhones.includes(m.phone) ? 'Terkirim ✓' : 'Kirim WA'"></button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- TAMBAH MEMBER VIP MODAL -->
    <div x-show="showAddMemberModal" x-cloak class="fixed inset-0 bg-slate-900/60 z-[500] flex items-center justify-center p-4" @click="showAddMemberModal = false">
        <div class="bg-white p-7 rounded-[2rem] w-full max-w-md shadow-2xl border border-slate-100" @click.stop>
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-lg font-black text-slate-800">Tambah Anggota VIP Baru</h2>
                <button type="button" @click="showAddMemberModal = false" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>
            <form @submit.prevent="handleAddMember()" class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Nama Lengkap</label>
                    <input type="text" x-model="newMember.name" required placeholder="Nama pelanggan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">No. HP / WhatsApp</label>
                        <input type="text" x-model="newMember.phone" required placeholder="08123456789" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Diskon VIP (%)</label>
                        <input type="number" min="1" max="50" x-model="newMember.discount" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Tanggal Lahir</label>
                    <input type="date" x-model="newMember.dob" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showAddMemberModal = false" class="flex-1 py-3 bg-slate-100 text-slate-500 font-bold text-xs uppercase rounded-xl">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#FF0055] text-white font-bold text-xs uppercase rounded-xl shadow-md">Simpan Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DETAIL RIWAYAT MEMBER MODAL -->
    <div x-show="selectedMemberDetail" x-cloak class="fixed inset-0 bg-slate-900/60 z-[500] flex items-center justify-center p-4" @click="selectedMemberDetail = null">
        <div class="bg-white p-7 rounded-[2rem] w-full max-w-lg shadow-2xl border border-slate-100" @click.stop>
            <div class="flex justify-between items-start mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-lg font-black text-slate-800" x-text="selectedMemberDetail?.member?.name"></h2>
                    <p class="text-xs font-bold text-slate-400" x-text="(selectedMemberDetail?.member?.phone || '') + ' • Lahir: ' + formatDOB(selectedMemberDetail?.member?.dob)"></p>
                </div>
                <span class="px-3 py-1 bg-rose-50 text-[#FF0055] rounded-full text-[10px] font-black" x-text="'Diskon VIP ' + Math.round((selectedMemberDetail?.member?.discount || 0) * 100) + '%'"></span>
            </div>
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div class="p-3 bg-slate-50 rounded-xl"><p class="text-[10px] font-bold text-slate-400 uppercase">Total Kunjungan</p><p class="text-base font-black text-slate-800" x-text="(selectedMemberDetail?.count || 0) + 'x'"></p></div>
                <div class="p-3 bg-emerald-50 rounded-xl"><p class="text-[10px] font-bold text-emerald-600 uppercase">Total Belanja</p><p class="text-base font-black text-emerald-700" x-text="formatRupiah(selectedMemberDetail?.total || 0)"></p></div>
            </div>
            <div class="max-h-56 overflow-y-auto space-y-2 mb-5">
                <template x-if="(selectedMemberDetail?.orders || []).length === 0">
                    <p class="text-xs font-bold text-slate-400 text-center py-6">Belum ada riwayat transaksi selesai.</p>
                </template>
                <template x-for="ord in (selectedMemberDetail?.orders || [])" :key="ord.id">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex justify-between items-center text-xs">
                        <div>
                            <p class="font-bold text-slate-800" x-text="ord.id"></p>
                            <p class="text-[10px] text-slate-400" x-text="(ord.date || '') + ' ' + (ord.time || '')"></p>
                        </div>
                        <span class="font-black text-slate-800" x-text="formatRupiah(ord.grandTotal)"></span>
                    </div>
                </template>
            </div>
            <button type="button" @click="selectedMemberDetail = null" class="w-full py-3 bg-slate-800 text-white rounded-xl text-xs font-bold uppercase">Tutup</button>
        </div>
    </div>

    <!-- LOGOUT MODAL -->
    <div x-show="showLogoutConfirm" x-cloak class="fixed inset-0 bg-slate-900/60 z-[500] flex items-center justify-center p-4" @click="showLogoutConfirm = false">
        <div class="bg-white p-7 rounded-[2rem] w-full max-w-xs shadow-2xl text-center border border-slate-100" @click.stop>
            <h2 class="text-xl font-black text-slate-800 mb-2">Keluar Sesi Marketing?</h2>
            <form method="POST" action="{{ route('logout') }}" class="flex gap-3 mt-5">
                @csrf
                <button type="button" @click="showLogoutConfirm = false" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold">Keluar</button>
            </form>
        </div>
    </div>

    <!-- TOAST -->
    <div x-show="toast" x-cloak x-transition class="fixed bottom-8 right-8 z-[1000]">
        <div class="px-6 py-4 rounded-2xl shadow-2xl min-w-[300px] border" :class="toast?.type === 'error' ? 'bg-rose-50 border-rose-200' : 'bg-slate-900 border-slate-800'">
            <h4 class="font-bold text-[13px] mb-0.5" :class="toast?.type === 'error' ? 'text-rose-700' : 'text-white'" x-text="toast?.title"></h4>
            <p class="text-[11px] font-medium" :class="toast?.type === 'error' ? 'text-rose-500' : 'text-slate-400'" x-text="toast?.subtitle"></p>
        </div>
    </div>
</div>
@endsection
