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
        <div class="h-20 flex items-center px-7 border-b border-slate-100 shrink-0 w-[250px]">
            <div class="w-10 h-10 rounded-2xl bg-[#FF0055] flex items-center justify-center shadow-lg shadow-rose-500/20 mr-3 text-white font-black text-sm">MK</div>
            <span class="font-extrabold text-slate-800 text-xl tracking-tight">Marketing<span class="text-[#FF0055]">.</span></span>
        </div>

        <nav class="flex-1 px-4 space-y-1.5 mt-6 overflow-y-auto w-[250px]">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Menu Utama</p>
            <button type="button" @click="activeTab = 'analytics'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm" :class="activeTab === 'analytics' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"><span>Analisis Bisnis</span></button>
            <button type="button" @click="activeTab = 'promo'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm" :class="activeTab === 'promo' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"><span>Promo &amp; Bundling</span></button>
            <button type="button" @click="activeTab = 'broadcast'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm" :class="activeTab === 'broadcast' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"><span>Hubungan Pelanggan</span></button>
            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('profile.edit') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50"><span>Profil Akun</span></a>
            </div>
        </nav>

        <div class="p-5 border-t border-slate-100 shrink-0 w-[250px]">
            <button type="button" @click="showLogoutConfirm = true" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-sm font-bold"><span>Keluar</span></button>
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
                <button type="button" @click="syncData(); showToast('info', 'Sinkronisasi', 'Data diperbarui dari server.')" class="hidden sm:inline-flex px-3 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-600">Refresh</button>
                <div class="flex items-center gap-2 bg-rose-50 border border-rose-100 pl-2.5 pr-3.5 py-1.5 rounded-full">
                    <div class="w-7 h-7 rounded-full bg-[#FF0055] flex items-center justify-center text-white font-black text-xs shrink-0">MK</div>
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
                        <h3 class="text-2xl font-black text-slate-800"><span x-text="promos.length"></span> <span class="text-xs font-semibold text-slate-400">Kampanye</span></h3>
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
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                            <h3 class="font-extrabold text-slate-800 text-sm">Daftar Promo Aktif</h3>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full uppercase">Aktif</span>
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
                                    <template x-for="p in promos" :key="p.id">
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
                <div class="w-full lg:w-[370px] shrink-0">
                    <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm space-y-5">
                        <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-widest">Komposer Pesan</h3>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase mb-2 block">Sasaran Pelanggan</label>
                            <select x-model="broadcastSegment" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
                                <option value="all" x-text="'Semua Anggota VIP (' + members.length + ' Orang)'"></option>
                                <option value="birthday">Ulang Tahun Bulan Ini</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase mb-2 block">Isi Pesan Promosi</label>
                            <textarea rows="5" x-model="campaignMessage" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA] resize-none"></textarea>
                            <p class="text-[9px] text-slate-400 font-semibold mt-1.5">* Gunakan <code class="bg-slate-100 px-1 rounded text-rose-500">[Nama]</code> &amp; <code class="bg-slate-100 px-1 rounded text-rose-500">[Promo]</code>.</p>
                        </div>
                        <button type="button" @click="handleShareMultiWA()" class="w-full py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-2xl font-black text-[11px] uppercase shadow-md">
                            Bagikan Pesan (Share WA)
                        </button>
                    </div>
                </div>

                <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-sm">Daftar Anggota Sasaran</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5" x-text="'Segmen: ' + (broadcastSegment === 'all' ? 'Semua VIP' : 'Ultah Bulan Ini')"></p>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full uppercase" x-text="targetMembers.length + ' Penerima'"></span>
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
                                        <td class="px-6 py-4 text-right">
                                            <button type="button" @click="sendWaToMember(m)" class="px-3.5 py-2 bg-[#FF0055] hover:bg-[#D40048] text-white text-[10px] font-bold uppercase rounded-xl">Kirim WA</button>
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
