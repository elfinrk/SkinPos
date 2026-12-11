@extends('layouts.portal')

@section('title', 'SkinPOS — Manager Dashboard')

@section('content')
<div
    x-data="managerPortal({
        orders: @js($initialOrders),
        inventory: @js($initialInventory),
        stockLogs: @js($initialStockLogs),
        shiftReports: @js($initialShifts),
        cashMovements: @js($initialCashMovements),
        therapists: @js($initialTherapists),
        settings: @js($initialSettings),
        staff: @js($initialStaff),
    })"
    class="flex h-screen bg-[#F4F7FA] text-slate-800 overflow-hidden"
>
    <!-- SIDEBAR -->
    <aside class="bg-white flex flex-col h-full shrink-0 border-r border-slate-200 z-20 transition-all duration-200" :class="isSidebarOpen ? 'w-[250px]' : 'w-0 opacity-0 overflow-hidden border-none'">
        <div class="h-20 flex items-center px-7 border-b border-slate-100 shrink-0 w-[250px]">
            <div class="w-10 h-10 rounded-2xl bg-[#FF0055] flex items-center justify-center shadow-lg shadow-rose-500/20 mr-3 text-white font-black text-sm">MG</div>
            <span class="font-extrabold text-slate-800 text-xl tracking-tight">Manager<span class="text-[#FF0055]">.</span></span>
        </div>

        <nav class="flex-1 px-4 space-y-1 mt-5 overflow-y-auto scrollbar-hide w-[250px]">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Akses Supervisi</p>

            <button type="button" @click="activeTab = 'dashboard'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'dashboard' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Analisis &amp; Laba</span>
            </button>
            <button type="button" @click="activeTab = 'catalog'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'catalog' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Master Produk</span>
            </button>
            <button type="button" @click="activeTab = 'voids'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'voids' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Live Antrean</span>
                <span x-show="activeQueue.length > 0" x-text="activeQueue.length" class="ml-auto text-[10px] px-2 py-0.5 rounded-full font-black" :class="activeTab === 'voids' ? 'bg-white/30 text-white' : 'bg-rose-50 text-[#FF0055]'"></span>
            </button>
            <button type="button" @click="activeTab = 'history'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'history' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Riwayat &amp; Laporan</span>
            </button>
            <button type="button" @click="activeTab = 'shifts'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'shifts' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Laporan Shift Kasir</span>
            </button>
            <button type="button" @click="activeTab = 'audit'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'audit' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Audit Stok</span>
            </button>
            <button type="button" @click="activeTab = 'settings'" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm" :class="activeTab === 'settings' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                <span>Staf &amp; Pengaturan</span>
            </button>

            <div class="mt-5 mx-1 p-4 rounded-2xl bg-amber-50 border border-amber-100">
                <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-1">Request Batal</p>
                <h2 class="text-2xl font-black text-amber-600" x-text="voidRequests.length"></h2>
                <p class="text-[9px] font-bold uppercase text-amber-500">Menunggu ACC</p>
            </div>

            <div class="pt-2 pb-4 border-t border-slate-100 space-y-1">
                <a href="{{ route('profile.edit') }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-slate-500 hover:bg-slate-50">
                    <span>Profil Akun</span>
                </a>
            </div>
        </nav>

        <div class="p-5 border-t border-slate-100 shrink-0 w-[250px]">
            <button type="button" @click="showLogoutConfirm = true" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-sm font-bold">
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
                    <h1
                        class="text-[18px] lg:text-[20px] font-extrabold text-slate-800 tracking-tight"
                        x-text="activeTab === 'dashboard' ? 'Analisis Bisnis &amp; Laba Kotor' : activeTab === 'catalog' ? 'Master Data Produk &amp; Layanan' : activeTab === 'voids' ? 'Live Antrean Kasir' : activeTab === 'audit' ? 'Audit Inventaris' : activeTab === 'shifts' ? 'Laporan Shift Kasir' : activeTab === 'settings' ? 'Staf, Terapis &amp; Pengaturan Pajak' : 'Riwayat &amp; Laporan'"
                    ></h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5" x-text="settings.clinic_name || 'SkinPOS'"></p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" @click="syncData(); showToast('info', 'Sinkronisasi', 'Data diperbarui dari server.')" class="hidden sm:inline-flex px-3 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-600">
                    Refresh
                </button>
                <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-xl">
                    <select x-model="dateFilter" class="bg-transparent border-0 text-[11px] font-bold text-slate-700 outline-none uppercase tracking-widest cursor-pointer focus:ring-0">
                        <option value="today">Hari Ini</option>
                        <option value="week">7 Hari</option>
                        <option value="month">Bulan Ini</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <div class="flex items-center gap-2 bg-rose-50 border border-rose-100 pl-2.5 pr-3.5 py-1.5 rounded-full">
                    <div class="w-7 h-7 rounded-full bg-[#FF0055] flex items-center justify-center text-white font-black text-xs shrink-0">M</div>
                    <div class="text-left hidden md:block">
                        <p class="text-[11px] font-black text-slate-800 leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[9px] font-bold text-slate-400 mt-0.5 leading-none">Manager</p>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-hidden">
            <!-- TAB 1: DASHBOARD & LABA KOTOR -->
            <div x-show="activeTab === 'dashboard'" class="h-full p-6 lg:p-8 overflow-y-auto bg-[#F4F7FA]">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-2">Penjualan Bersih</h3>
                        <h2 class="text-2xl font-black text-slate-900 mb-3" x-text="formatRupiah(totalRevenue)"></h2>
                        <div class="pt-2 border-t border-slate-100 flex justify-between text-[11px] font-bold text-slate-500">
                            <span>Sukses: <span class="text-emerald-600" x-text="completedOrders.length"></span></span>
                            <span>Batal: <span class="text-rose-500" x-text="voidedOrders.length"></span></span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-2">Laba Kotor (Gross Profit)</h3>
                        <h2 class="text-2xl font-black text-emerald-600 mb-3" x-text="formatRupiah(grossProfit)"></h2>
                        <div class="pt-2 border-t border-slate-100 flex justify-between text-[11px] font-bold text-slate-500">
                            <span>HPP: <span x-text="formatRupiah(totalCost)"></span></span>
                            <span class="text-emerald-600" x-text="'Margin ' + grossMarginPercent + '%'"></span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-2">Rata-rata Transaksi (AOV)</h3>
                        <h2 class="text-2xl font-black text-slate-900 mb-3" x-text="formatRupiah(aov)"></h2>
                        <p class="pt-2 border-t border-slate-100 text-[11px] text-slate-400 font-bold">Rata-rata belanja per struk</p>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-2">Total Komisi Terapis</h3>
                        <h2 class="text-2xl font-black text-[#FF0055] mb-3" x-text="formatRupiah(therapistCommissions.reduce((s, t) => s + t.commission, 0))"></h2>
                        <p class="pt-2 border-t border-slate-100 text-[11px] text-slate-400 font-bold" x-text="therapistCommissions.length + ' terapis menangani layanan'"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <h3 class="font-extrabold text-slate-800 text-sm uppercase">Kontribusi Penjualan</h3>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Layanan vs Produk Retail</p>
                                </div>
                            </div>
                            <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden flex mb-4">
                                <div :style="'width:' + (totalRevenue > 0 ? (serviceRev / totalRevenue) * 100 : 50) + '%'" class="h-full bg-[#FF0055]"></div>
                                <div :style="'width:' + (totalRevenue > 0 ? (productRev / totalRevenue) * 100 : 50) + '%'" class="h-full bg-emerald-500"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-3 bg-slate-50 rounded-xl"><p class="text-[10px] font-bold text-slate-400 uppercase">Layanan</p><p class="text-sm font-black text-slate-800" x-text="formatRupiah(serviceRev)"></p></div>
                                <div class="p-3 bg-slate-50 rounded-xl"><p class="text-[10px] font-bold text-slate-400 uppercase">Produk</p><p class="text-sm font-black text-slate-800" x-text="formatRupiah(productRev)"></p></div>
                            </div>
                        </div>

                        <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                            <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-4">Rekap Metode Pembayaran</h3>
                            <div class="grid grid-cols-2 gap-3 text-xs font-bold">
                                <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-100">
                                    <p class="text-[10px] text-emerald-600 uppercase">Cash (Tunai)</p>
                                    <p class="text-sm font-black text-slate-800 mt-0.5" x-text="formatRupiah(paymentBreakdown.Cash)"></p>
                                </div>
                                <div class="p-3 bg-blue-50/60 rounded-xl border border-blue-100">
                                    <p class="text-[10px] text-blue-600 uppercase">QRIS</p>
                                    <p class="text-sm font-black text-slate-800 mt-0.5" x-text="formatRupiah(paymentBreakdown.QRIS)"></p>
                                </div>
                                <div class="p-3 bg-indigo-50/60 rounded-xl border border-indigo-100">
                                    <p class="text-[10px] text-indigo-600 uppercase">Debit / Kartu</p>
                                    <p class="text-sm font-black text-slate-800 mt-0.5" x-text="formatRupiah(paymentBreakdown.Debit)"></p>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                    <p class="text-[10px] text-slate-500 uppercase">Lainnya</p>
                                    <p class="text-sm font-black text-slate-800 mt-0.5" x-text="formatRupiah(paymentBreakdown.Lainnya)"></p>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between text-[11px] font-bold text-slate-500">
                                <span>Total Diskon: <span class="text-rose-500" x-text="formatRupiah(totalDiscountsGiven)"></span></span>
                                <span>Pajak &amp; Service: <span class="text-slate-800" x-text="formatRupiah(totalTaxCollected)"></span></span>
                            </div>
                        </div>

                        <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                            <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-4">Rekap Komisi Terapis</h3>
                            <template x-if="therapistCommissions.length === 0">
                                <p class="text-xs font-bold text-slate-400 py-4 text-center">Belum ada transaksi dengan penugasan terapis pada periode ini.</p>
                            </template>
                            <div class="space-y-2.5">
                                <template x-for="tc in therapistCommissions" :key="tc.name">
                                    <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-xs font-bold">
                                        <div>
                                            <p class="text-slate-800" x-text="tc.name"></p>
                                            <p class="text-[10px] text-slate-400" x-text="tc.count + ' transaksi ditangani'"></p>
                                        </div>
                                        <span class="text-[#FF0055] font-black" x-text="formatRupiah(tc.commission)"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                            <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-4">Produk &amp; Layanan Terlaris</h3>
                            <div class="space-y-2.5">
                                <template x-for="(item, idx) in topProducts" :key="item.id">
                                    <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-100">
                                        <div class="flex items-center gap-3">
                                            <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 font-black text-xs flex items-center justify-center" x-text="'#' + (idx + 1)"></span>
                                            <div>
                                                <p class="font-bold text-xs text-slate-800" x-text="item.name"></p>
                                                <p class="text-[10px] text-slate-400 font-bold uppercase" x-text="item.type"></p>
                                            </div>
                                        </div>
                                        <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-xs font-bold" x-text="(item.sold || 0) + ' Unit'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                            <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-4">Peringatan Stok Kritis (&lt; 5)</h3>
                            <template x-if="criticalStockItems.length === 0">
                                <p class="text-center py-4 text-xs font-bold text-slate-400 uppercase">Semua stok produk aman.</p>
                            </template>
                            <div class="space-y-2.5 max-h-48 overflow-y-auto scrollbar-thin">
                                <template x-for="item in criticalStockItems" :key="item.id">
                                    <div class="flex items-center justify-between p-3 bg-rose-50/60 rounded-xl border border-rose-100">
                                        <div>
                                            <p class="font-bold text-xs text-slate-800" x-text="item.name"></p>
                                            <p class="text-[9px] text-slate-400 font-bold" x-text="item.id"></p>
                                        </div>
                                        <span class="text-[10px] font-black text-rose-600 bg-rose-100 px-3 py-1 rounded-lg" x-text="'Sisa ' + item.stock"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: MASTER PRODUK & LAYANAN (CRUD) -->
            <div x-show="activeTab === 'catalog'" x-cloak class="h-full p-6 lg:p-8 flex flex-col lg:flex-row gap-6 overflow-y-auto bg-[#F4F7FA]">
                <div class="w-full lg:w-[370px] shrink-0">
                    <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                        <div class="flex justify-between items-center mb-5">
                            <h3 class="font-extrabold text-slate-800 text-sm uppercase" x-text="itemForm.isEditing ? 'Edit Item ' + itemForm.sku : '+ Tambah Item Baru'"></h3>
                            <button x-show="itemForm.isEditing" type="button" @click="resetItemForm()" class="text-[10px] font-bold text-rose-500 uppercase">Batal Edit</button>
                        </div>
                        <form @submit.prevent="saveItem()" class="space-y-3.5">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">SKU</label>
                                    <input type="text" x-model="itemForm.sku" :disabled="itemForm.isEditing" required placeholder="P05 / T03" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold uppercase disabled:bg-slate-100">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Tipe</label>
                                    <select x-model="itemForm.type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                        <option value="Produk">Produk</option>
                                        <option value="Layanan">Layanan</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Nama Produk / Layanan</label>
                                <input type="text" x-model="itemForm.name" required placeholder="Contoh: Collagen Booster" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Harga Jual (Rp)</label>
                                    <input type="number" min="0" x-model="itemForm.price" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Harga Modal / HPP</label>
                                    <input type="number" min="0" x-model="itemForm.cost_price" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                            </div>
                            <div x-show="itemForm.type === 'Produk'" class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Stok</label>
                                    <input type="number" min="0" x-model="itemForm.stock" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Expired (DD/MM/YYYY)</label>
                                    <input type="text" x-model="itemForm.exp" placeholder="31/12/2027" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                            </div>
                            <div x-show="itemForm.type === 'Produk'">
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Harga Travel Size (Opsional)</label>
                                <input type="number" min="0" x-model="itemForm.travelPrice" placeholder="Kosongkan jika tidak ada varian" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                            </div>
                            <button type="submit" class="w-full py-3.5 bg-[#FF0055] text-white rounded-xl font-black text-xs uppercase tracking-wider shadow-md" x-text="itemForm.isEditing ? 'Simpan Perubahan' : 'Tambah Item'"></button>
                        </form>
                    </div>
                </div>

                <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-extrabold text-slate-800 text-sm uppercase">Katalog Produk &amp; Layanan</h3>
                        <span class="text-xs font-bold text-slate-500" x-text="inventory.length + ' Item'"></span>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 sticky top-0 border-b border-slate-100">
                                <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <th class="px-6 py-4">SKU &amp; Nama</th>
                                    <th class="px-6 py-4 text-right">HPP</th>
                                    <th class="px-6 py-4 text-right">Harga Jual</th>
                                    <th class="px-6 py-4 text-center">Stok</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <template x-for="item in inventory" :key="item.id">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <span class="text-[10px] font-black text-[#FF0055]" x-text="item.id + ' • ' + item.type"></span>
                                            <p class="font-bold text-slate-800" x-text="item.name"></p>
                                        </td>
                                        <td class="px-6 py-4 text-right font-semibold text-slate-500" x-text="formatRupiah(item.cost_price)"></td>
                                        <td class="px-6 py-4 text-right font-black text-slate-800" x-text="formatRupiah(item.price)"></td>
                                        <td class="px-6 py-4 text-center font-bold" x-text="isServiceItem(item) ? '∞' : item.stock"></td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <button type="button" @click="editItem(item)" class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 font-bold text-[10px] uppercase">Edit</button>
                                            <button type="button" @click="deleteItem(item.id)" class="px-3 py-1.5 rounded-lg bg-rose-50 text-[#FF0055] font-bold text-[10px] uppercase">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 3: LIVE ANTREAN -->
            <div x-show="activeTab === 'voids'" x-cloak class="h-full p-6 lg:p-8 overflow-y-auto bg-[#F4F7FA]">
                <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden flex flex-col h-full">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-extrabold text-slate-800 text-base">Open Bill &amp; Permintaan Void</h3>
                        <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-3 py-1.5 rounded-full uppercase border border-amber-100">Aktif</span>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <template x-if="activeQueue.length === 0">
                            <div class="flex flex-col items-center justify-center h-full text-slate-300 py-20">
                                <p class="font-bold tracking-[0.2em] uppercase text-xs opacity-70">Tidak ada antrean kasir</p>
                            </div>
                        </template>
                        <table x-show="activeQueue.length > 0" class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-slate-50 border-b border-slate-100">
                                    <th class="px-6 py-4">Waktu &amp; ID</th>
                                    <th class="px-6 py-4">Detail Pesanan</th>
                                    <th class="px-6 py-4 text-right">Total Tagihan</th>
                                    <th class="px-6 py-4 text-center">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="order in activeQueue" :key="order.id">
                                    <tr :class="order.status === 'pending_void' ? 'bg-amber-50/30' : ''">
                                        <td class="px-6 py-5">
                                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black border" :class="order.status === 'pending_void' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-rose-50 text-[#FF0055] border-rose-100'" x-text="order.id"></span>
                                            <p class="text-[11px] font-semibold text-slate-500 mt-1.5" x-text="order.time || ''"></p>
                                        </td>
                                        <td class="px-6 py-5">
                                            <template x-for="(it, idx) in (order.items || [])" :key="idx">
                                                <p class="text-xs font-bold text-slate-700" x-text="it.qty + 'x ' + it.name + ' (' + (it.variant || 'Normal') + ')'"></p>
                                            </template>
                                        </td>
                                        <td class="px-6 py-5 text-right font-black text-slate-800 text-base" x-text="formatRupiah(order.grandTotal)"></td>
                                        <td class="px-6 py-5 text-center">
                                            <template x-if="order.status === 'pending_void'">
                                                <div class="flex flex-col gap-2">
                                                    <span class="text-[10px] font-bold text-amber-600" x-text="'Alasan: &quot;' + (order.voidReason || '') + '&quot;'"></span>
                                                    <div class="flex justify-center gap-2">
                                                        <button type="button" @click="handleRejectVoid(order.id)" class="px-3.5 py-1.5 bg-white border border-slate-200 text-slate-600 text-[10px] font-bold uppercase rounded-xl">Tolak</button>
                                                        <button type="button" @click="handleAccVoid(order.id)" class="px-3.5 py-1.5 bg-[#FF0055] text-white text-[10px] font-bold uppercase rounded-xl">ACC Batal</button>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="order.status !== 'pending_void'">
                                                <button type="button" @click="openForceVoid(order.id)" class="px-3.5 py-2 bg-rose-50 text-[#FF0055] text-[10px] font-bold uppercase rounded-xl border border-rose-100">Batalkan Sepihak</button>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 4: RIWAYAT & LAPORAN -->
            <div x-show="activeTab === 'history'" x-cloak class="h-full p-6 lg:p-8 overflow-y-auto bg-[#F4F7FA]">
                <div class="flex flex-wrap items-center justify-between mb-6 gap-4">
                    <h2 class="text-xl font-extrabold text-slate-800">Database Transaksi</h2>
                    <div class="flex gap-3">
                        <button type="button" @click="handleExportPDF()" class="bg-slate-800 text-white px-4 py-2.5 rounded-xl text-[11px] font-bold uppercase tracking-widest hover:bg-[#FF0055]">Unduh PDF</button>
                        <button type="button" @click="handleExportExcel()" class="bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-[11px] font-bold uppercase tracking-widest hover:bg-emerald-700">Data Excel</button>
                    </div>
                </div>
                <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden h-[70vh] flex flex-col">
                    <div class="overflow-y-auto flex-1">
                        <table class="w-full text-left">
                            <thead class="sticky top-0 bg-slate-50 border-b border-slate-100">
                                <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <th class="px-6 py-4">ID Pesanan</th>
                                    <th class="px-6 py-4">Pelanggan</th>
                                    <th class="px-6 py-4">Metode</th>
                                    <th class="px-6 py-4 text-right">Nilai Tagihan</th>
                                    <th class="px-6 py-4 text-right">Laba Kotor</th>
                                    <th class="px-6 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <template x-if="historyOrders.length === 0">
                                    <tr><td colspan="6" class="px-8 py-16 text-center text-xs font-bold text-slate-400 uppercase">Belum ada riwayat pada periode ini</td></tr>
                                </template>
                                <template x-for="order in historyOrders" :key="order.id">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4"><span class="font-bold text-slate-800" x-text="order.id"></span><p class="text-[10px] text-slate-400" x-text="(order.date || '') + ' ' + (order.time || '')"></p></td>
                                        <td class="px-6 py-4 font-bold text-slate-700" x-text="order.member ? order.member.name : (order.billLabel || 'Umum')"></td>
                                        <td class="px-6 py-4 font-bold text-blue-600" x-text="order.paymentMethod || '-'"></td>
                                        <td class="px-6 py-4 text-right font-black text-slate-800" x-text="formatRupiah(order.grandTotal)"></td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600" x-text="order.status === 'completed' ? formatRupiah((order.grandTotal || 0) - (order.totalCost || 0)) : '-'"></td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase border" :class="order.status === 'completed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-rose-50 text-[#FF0055] border-rose-100'" x-text="order.status === 'completed' ? 'Selesai' : 'Batal'"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 5: LAPORAN SHIFT -->
            <div x-show="activeTab === 'shifts'" x-cloak class="h-full p-6 lg:p-8 overflow-y-auto bg-[#F4F7FA]">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-extrabold text-slate-800">Laporan Shift &amp; Rekonsiliasi Kasir</h2>
                    <span class="text-xs font-bold text-slate-500" x-text="'Total Shift: ' + shiftReports.length"></span>
                </div>
                <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden h-[70vh] flex flex-col">
                    <div class="overflow-y-auto flex-1">
                        <table class="w-full text-left">
                            <thead class="sticky top-0 bg-slate-50 border-b border-slate-100">
                                <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <th class="px-6 py-4">Tanggal &amp; Kasir</th>
                                    <th class="px-6 py-4 text-right">Modal Awal</th>
                                    <th class="px-6 py-4 text-right">Cash</th>
                                    <th class="px-6 py-4 text-right">QRIS / Debit</th>
                                    <th class="px-6 py-4 text-right">Kas +/-</th>
                                    <th class="px-6 py-4 text-right">Harapan vs Fisik</th>
                                    <th class="px-6 py-4 text-center">Selisih</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <template x-if="shiftReports.length === 0">
                                    <tr><td colspan="7" class="px-8 py-12 text-center font-bold text-slate-400 uppercase">Belum ada shift kasir yang ditutup.</td></tr>
                                </template>
                                <template x-for="report in shiftReports" :key="report.id">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4"><span class="font-bold text-slate-800" x-text="report.date"></span><p class="text-[10px] text-slate-500" x-text="report.cashierName + ' (' + report.startTime + '-' + report.endTime + ')'"></p></td>
                                        <td class="px-6 py-4 text-right font-semibold" x-text="formatRupiah(report.initialFloat)"></td>
                                        <td class="px-6 py-4 text-right font-semibold text-emerald-600" x-text="formatRupiah(report.cashSales)"></td>
                                        <td class="px-6 py-4 text-right font-semibold text-blue-600" x-text="formatRupiah((report.qrisSales || 0) + (report.debitSales || 0) + (report.otherSales || 0))"></td>
                                        <td class="px-6 py-4 text-right font-semibold" x-text="'+' + formatRupiah(report.cashIn || 0) + ' / -' + formatRupiah(report.cashOut || 0)"></td>
                                        <td class="px-6 py-4 text-right font-bold" x-text="formatRupiah(report.expectedCash) + ' / ' + formatRupiah(report.actualCash)"></td>
                                        <td class="px-6 py-4 text-center">
                                            <span x-show="report.discrepancy === 0" class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg">Sesuai</span>
                                            <span x-show="report.discrepancy !== 0" class="text-[10px] font-black text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg" x-text="(report.discrepancy > 0 ? '+' : '') + formatRupiah(report.discrepancy)"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 6: AUDIT STOK -->
            <div x-show="activeTab === 'audit'" x-cloak class="h-full p-6 lg:p-8 overflow-y-auto bg-[#F4F7FA]">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 flex items-center justify-between">
                        <div><h4 class="font-bold text-slate-800 text-xs uppercase">Total Stok Masuk</h4></div>
                        <h2 class="text-2xl font-black text-emerald-600" x-text="'+' + totalStockIn + ' unit'"></h2>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-200 flex items-center justify-between">
                        <div><h4 class="font-bold text-slate-800 text-xs uppercase">Total Stok Keluar</h4></div>
                        <h2 class="text-2xl font-black text-[#FF0055]" x-text="'-' + totalStockOut + ' unit'"></h2>
                    </div>
                </div>
                <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden h-[58vh] flex flex-col">
                    <div class="overflow-y-auto flex-1">
                        <table class="w-full text-left">
                            <thead class="sticky top-0 bg-slate-50 border-b border-slate-100">
                                <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                    <th class="px-6 py-4">Waktu &amp; User</th>
                                    <th class="px-6 py-4">Item Produk</th>
                                    <th class="px-6 py-4 text-center">Tipe</th>
                                    <th class="px-6 py-4">Supplier / Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <template x-for="log in stockLogs" :key="log.id">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4"><span class="font-bold text-slate-800" x-text="(log.date || '') + ' ' + (log.time || '')"></span><p class="text-[10px] text-slate-500" x-text="log.user"></p></td>
                                        <td class="px-6 py-4 font-bold text-slate-800" x-text="log.item"></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="text-[10px] font-bold px-3 py-1 rounded-lg uppercase border" :class="log.type === 'masuk' ? 'text-emerald-600 bg-emerald-50 border-emerald-100' : log.type === 'opname' ? 'text-blue-600 bg-blue-50 border-blue-100' : 'text-rose-500 bg-rose-50 border-rose-100'" x-text="log.type === 'opname' ? 'Opname (' + log.qty + ')' : (log.type === 'masuk' ? '+' : '-') + log.qty + ' ' + log.type"></span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            <span x-show="log.supplierName" class="font-bold text-slate-800 block" x-text="'Supplier: ' + log.supplierName"></span>
                                            <span class="italic" x-text="log.reason || '-'"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 7: STAF, TERAPIS & PENGATURAN -->
            <div x-show="activeTab === 'settings'" x-cloak class="h-full p-6 lg:p-8 overflow-y-auto bg-[#F4F7FA] space-y-6">
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <!-- Pengaturan Klinik & Pajak -->
                    <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-5">Pengaturan Klinik, Pajak &amp; Service Charge</h3>
                        <form @submit.prevent="saveSettings()" class="space-y-4">
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Nama Klinik</label>
                                <input type="text" x-model="settings.clinic_name" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Alamat Klinik</label>
                                <input type="text" x-model="settings.clinic_address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Pajak PPN (%)</label>
                                    <input type="number" step="0.5" min="0" max="100" x-model="settings.tax_rate" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Service (%)</label>
                                    <input type="number" step="0.5" min="0" max="100" x-model="settings.service_charge_rate" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Komisi Default (%)</label>
                                    <input type="number" step="0.5" min="0" max="100" x-model="settings.therapist_commission_rate" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                                </div>
                            </div>
                            <button type="submit" class="w-full py-3 bg-[#FF0055] text-white rounded-xl text-xs font-black uppercase">Simpan Pengaturan</button>
                        </form>
                    </div>

                    <!-- Manajemen Terapis -->
                    <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                        <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-4">Daftar Terapis &amp; Beautician</h3>
                        <form @submit.prevent="addTherapist()" class="grid grid-cols-4 gap-2 mb-4">
                            <input type="text" x-model="therapistForm.name" required placeholder="Nama Terapis" class="col-span-2 px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                            <input type="number" min="0" max="100" x-model="therapistForm.commission_rate" required placeholder="Komisi %" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                            <button type="submit" class="bg-slate-800 hover:bg-[#FF0055] text-white rounded-xl text-[10px] font-bold uppercase">Tambah</button>
                        </form>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            <template x-for="t in therapists" :key="t.id">
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl text-xs font-bold">
                                    <div>
                                        <span class="text-slate-800" x-text="t.name"></span>
                                        <span class="text-[10px] text-slate-400 ml-2" x-text="'Komisi ' + t.commissionRate + '%'"></span>
                                    </div>
                                    <button type="button" @click="deleteTherapist(t.id)" class="text-rose-500 text-[10px] font-bold uppercase">Hapus</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Manajemen Akun Karyawan -->
                <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                    <h3 class="font-extrabold text-slate-800 text-sm uppercase mb-4">Manajemen Akun Karyawan (Kasir &amp; Marketing)</h3>
                    <form @submit.prevent="addStaff()" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-5">
                        <input type="text" x-model="staffForm.name" required placeholder="Nama Karyawan" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                        <input type="email" x-model="staffForm.email" required placeholder="email@skinpos.id" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                        <select x-model="staffForm.role" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                            <option value="Cashier">Cashier</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Manager">Manager</option>
                        </select>
                        <input type="password" x-model="staffForm.password" required placeholder="Password (min 6)" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
                        <button type="submit" class="bg-[#FF0055] text-white rounded-xl text-xs font-black uppercase py-2.5">Buat Akun</button>
                    </form>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr class="text-[10px] font-bold text-slate-400 uppercase">
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Role</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="u in staff" :key="u.id">
                                    <tr>
                                        <td class="px-4 py-3 font-bold text-slate-800" x-text="u.name"></td>
                                        <td class="px-4 py-3 text-slate-500" x-text="u.email"></td>
                                        <td class="px-4 py-3 font-bold" x-text="u.role"></td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black" :class="u.is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'" x-text="u.is_active ? 'Aktif' : 'Nonaktif'"></span>
                                        </td>
                                        <td class="px-4 py-3 text-right space-x-2">
                                            <button type="button" @click="toggleStaff(u.id)" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[10px] font-bold uppercase" x-text="u.is_active ? 'Nonaktifkan' : 'Aktifkan'"></button>
                                            <button type="button" @click="deleteStaff(u.id)" class="px-2.5 py-1 rounded-lg bg-rose-50 text-[#FF0055] text-[10px] font-bold uppercase">Hapus</button>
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

    <!-- FORCE VOID MODAL -->
    <div x-show="voidPromptTarget" x-cloak class="fixed inset-0 bg-slate-900/60 z-[900] flex items-center justify-center p-4" @click="voidPromptTarget = null">
        <div class="bg-white rounded-[2rem] w-full max-w-xs p-6 shadow-2xl border border-slate-100" @click.stop>
            <h3 class="text-center font-black text-slate-800 text-md uppercase mb-3">Batal Sepihak</h3>
            <form @submit.prevent="submitForceVoid()" class="space-y-4">
                <input type="text" x-model="voidReasonInput" required placeholder="Alasan batal..." class="w-full text-center text-xs font-bold py-3 bg-[#F8FAFC] rounded-xl border border-slate-200">
                <div class="flex gap-3">
                    <button type="button" @click="voidPromptTarget = null" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold">Batalkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- LOGOUT MODAL -->
    <div x-show="showLogoutConfirm" x-cloak class="fixed inset-0 bg-slate-900/60 z-[500] flex items-center justify-center p-4" @click="showLogoutConfirm = false">
        <div class="bg-white p-7 rounded-[2rem] w-full max-w-xs shadow-2xl text-center border border-slate-100" @click.stop>
            <h2 class="text-xl font-black text-slate-800 mb-2">Keluar Sesi Manager?</h2>
            <form method="POST" action="{{ route('logout') }}" class="flex gap-3 mt-5">
                @csrf
                <button type="button" @click="showLogoutConfirm = false" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold">Keluar</button>
            </form>
        </div>
    </div>

    <!-- TOAST -->
    <div x-show="toast" x-cloak x-transition class="fixed bottom-8 right-8 z-[1000]">
        <div class="px-6 py-4 rounded-2xl shadow-2xl min-w-[300px] border" :class="toast?.type === 'warning' ? 'bg-amber-50 border-amber-200' : 'bg-slate-900 border-slate-800'">
            <h4 class="font-bold text-[13px] mb-0.5" :class="toast?.type === 'warning' ? 'text-amber-900' : 'text-white'" x-text="toast?.title"></h4>
            <p class="text-[11px] font-medium" :class="toast?.type === 'warning' ? 'text-amber-700' : 'text-slate-400'" x-text="toast?.subtitle"></p>
        </div>
    </div>
</div>
@endsection
