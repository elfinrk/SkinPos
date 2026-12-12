@extends('layouts.portal')

@section('title', 'SkinPOS — Terminal Kasir')

@section('content')
<div
    x-data="cashierPortal({
        inventory: @js($initialInventory),
        orders: @js($initialOrders),
        members: @js($initialMembers),
        promos: @js($initialPromos),
        cashMovements: @js($initialCashMovements),
        therapists: @js($initialTherapists),
        settings: @js($initialSettings),
        activeShift: @js($activeShift),
        userName: @js(auth()->user()->name),
    })"
    class="h-screen overflow-hidden"
>
    <!-- MAIN TERMINAL LAYOUT (LANGSUNG MASUK TANPA BLOKIR BUKA SHIFT) -->
    <div class="flex h-screen bg-[#F8FAFC] text-slate-800 overflow-hidden">
            <!-- SIDEBAR -->
            <aside class="bg-white flex flex-col h-full shrink-0 border-r border-slate-200 z-20 transition-all duration-200" :class="isSidebarOpen ? 'w-[250px]' : 'w-0 opacity-0 overflow-hidden border-none'">
                <div class="h-20 flex items-center px-6 border-b border-slate-100 shrink-0 w-[250px] gap-3">
                    <x-brand-logo variant="mark" />
                    <div>
                        <span class="font-extrabold text-slate-800 text-lg tracking-tight block leading-none">cemamut <span class="text-[#FF0055]">pos</span></span>
                        <span class="text-[8px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-1 block">Terminal Kasir</span>
                    </div>
                </div>

                <nav class="flex-1 px-4 space-y-1.5 mt-6 overflow-y-auto w-[250px]">
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Menu Utama</p>

                    <button type="button" @click="activeTab = 'kasir'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'kasir' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" /></svg>
                        <span>Terminal Kasir</span>
                    </button>

                    <button type="button" @click="activeTab = 'openbills'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'openbills' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" /></svg>
                        <span>Open Bill</span>
                        <span x-show="openBills.length > 0" x-text="openBills.length" class="ml-auto text-[10px] px-2.5 py-0.5 rounded-full font-black" :class="activeTab === 'openbills' ? 'bg-white/30 text-white' : 'bg-amber-100 text-amber-700'"></span>
                    </button>

                    <button type="button" @click="activeTab = 'stok'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'stok' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" /></svg>
                        <span>Cek Stok</span>
                    </button>

                    <button type="button" @click="activeTab = 'void'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'void' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span>Riwayat Transaksi</span>
                    </button>

                    <button type="button" @click="activeTab = 'members'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'members' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                        <span>Data Anggota</span>
                    </button>

                    <div class="pt-4 mt-4 border-t border-slate-100 space-y-1">
                        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Operasional</p>
                        <button type="button" @click="showCashDrawerModal = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" /></svg>
                            <span>Kas Masuk / Keluar</span>
                        </button>
                        <button type="button" @click="showHelpCenter = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" /></svg>
                            <span>Pusat Bantuan</span>
                        </button>
                    </div>
                </nav>

                <div class="p-5 border-t border-slate-100 shrink-0 w-[250px]">
                    <button type="button" @click="showLogoutConfirm = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-all text-sm font-bold">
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
                            <h1 class="text-[18px] lg:text-[20px] font-extrabold text-slate-800 tracking-tight" x-text="settings.clinic_name || 'SkinPOS Terminal'"></h1>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5" x-text="todayText"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="syncData(); showToast('info', 'Sinkronisasi', 'Data diperbarui dari server.')" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                            <span>Refresh</span>
                        </button>
                        <button type="button" @click="openShiftInput = { cashierName: cashierName, initialFloat: initialFloat > 0 ? formatInputRibuan(initialFloat) : '' }; showOpenShiftModal = true" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-700">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" /></svg>
                            <span x-text="'Modal: ' + formatRupiah(initialFloat)"></span>
                        </button>
                        <div class="hidden lg:flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span class="text-[12px] font-bold text-slate-600 tabular-nums" x-text="currentTime"></span>
                        </div>
                        <button type="button" @click="closeShiftInput = { actualCash: '', note: '' }; showCloseShiftModal = true" class="px-4 py-2 bg-rose-50 text-[#FF0055] hover:bg-[#FF0055] hover:text-white rounded-xl text-xs font-bold transition-all border border-rose-100 inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                            <span>Tutup Shift</span>
                        </button>
                        <div class="flex items-center gap-2 bg-rose-50 border border-rose-100 pl-2 pr-3.5 py-1.5 rounded-full">
                            <div class="w-7 h-7 rounded-full bg-[#FF0055] flex items-center justify-center text-white shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                            </div>
                            <div class="text-left hidden md:block">
                                <p class="text-[11px] font-black text-slate-800 leading-none" x-text="cashierName || '{{ auth()->user()->name }}'"></p>
                                <p class="text-[9px] font-bold text-slate-400 mt-0.5 leading-none" x-text="'Shift: ' + (shiftStartTime || '-')"></p>
                            </div>
                        </div>
                    </div>
                </header>

                <div class="flex-1 overflow-hidden">
                    <!-- TAB: KASIR -->
                    <div x-show="activeTab === 'kasir'" class="flex h-full">
                        <div class="flex-1 flex flex-col bg-[#F4F7FA] min-w-0">
                            <div class="p-6 pb-2">
                                <div class="flex flex-col md:flex-row gap-3 mb-3 items-stretch">
                                    <div class="flex-1 relative">
                                        <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                                        <input type="text" x-model="searchQuery" placeholder="Cari layanan atau produk (SKU / Nama)..." class="w-full pl-11 pr-10 py-3.5 rounded-2xl bg-white border border-slate-200 outline-none text-sm font-bold focus:border-[#FF0055] text-slate-700">
                                        <button x-show="searchQuery" type="button" @click="searchQuery = ''" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 text-xs font-bold">✕</button>
                                    </div>

                                    <div class="w-full md:w-[290px] relative">
                                        <svg class="w-4 h-4 text-[#FF0055] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                                        <input
                                            type="text"
                                            x-model="memberPhone"
                                            @focus="showMemberDropdown = true"
                                            @input="showMemberDropdown = true; if (activeMember && memberPhone !== activeMember.name) activeMember = null;"
                                            placeholder="Cari Nama / No. Telp VIP..."
                                            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border text-[13px] font-bold outline-none border-slate-200 bg-white focus:border-[#FF0055] text-slate-700"
                                        >
                                        <div x-show="showMemberDropdown && memberPhone.trim()" @click.outside="showMemberDropdown = false" class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 overflow-hidden max-h-48 overflow-y-auto">
                                            <template x-for="m in filteredMembers" :key="m.phone">
                                                <button type="button" @click="selectMember(m)" class="w-full px-4 py-3 hover:bg-rose-50/50 text-left flex flex-col border-b border-slate-50 last:border-0">
                                                    <span class="font-extrabold text-slate-800 text-xs" x-text="m.name"></span>
                                                    <span class="text-[10px] text-slate-400 font-bold mt-0.5 flex justify-between w-full">
                                                        <span x-text="m.phone"></span>
                                                        <span class="text-[#FF0055] font-black" x-text="'Diskon ' + Math.round(m.discount * 100) + '%'"></span>
                                                    </span>
                                                </button>
                                            </template>
                                            <div x-show="filteredMembers.length === 0" class="px-4 py-3 text-center text-xs font-bold text-slate-400">Tidak ditemukan anggota VIP</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex gap-2">
                                        <template x-for="cat in ['Semua', 'Produk', 'Layanan']" :key="cat">
                                            <button type="button" @click="selectedCategory = cat" x-text="cat" class="px-4 py-1.5 rounded-full text-xs font-bold border transition-colors" :class="selectedCategory === cat ? 'bg-[#FF0055] text-white border-[#FF0055]' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'"></button>
                                        </template>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span x-show="editingOrderNumber" class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-[11px] font-black" x-text="'Open Bill: ' + editingOrderNumber"></span>
                                        <div x-show="activeMember" class="px-3 py-1 bg-emerald-50 border border-emerald-100 rounded-full flex items-center gap-2">
                                            <span class="text-[11px] font-bold text-emerald-900" x-text="'VIP: ' + (activeMember?.name || '')"></span>
                                            <span class="bg-emerald-500 text-white px-2 py-0.5 rounded-full text-[9px] font-black" x-text="'-' + Math.round((activeMember?.discount || 0) * 100) + '%'"></span>
                                            <button type="button" @click="activeMember = null; memberPhone = ''" class="text-emerald-600 hover:text-rose-500 text-xs font-bold">✕</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-1 overflow-y-auto p-6 pt-3 scrollbar-thin">
                                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                                    <template x-for="item in filteredInventory" :key="item.id">
                                        <button
                                            type="button"
                                            @click="handleProductClick(item)"
                                            class="w-full min-h-[145px] bg-white border border-slate-200 rounded-2xl p-4 text-left transition-colors flex flex-col justify-between"
                                            :class="!isServiceItem(item) && item.stock <= 0 ? 'opacity-50 grayscale' : 'hover:border-[#FF0055] hover:shadow-md'"
                                        >
                                            <div class="mb-2 flex items-center justify-between w-full">
                                                <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase" :class="isServiceItem(item) ? 'bg-violet-50 text-violet-600' : 'bg-rose-50 text-[#FF0055]'" x-text="item.id"></span>
                                                <span x-show="!isServiceItem(item) && item.stock <= 0" class="bg-rose-100 text-rose-600 px-2 py-0.5 rounded text-[8px] font-black uppercase">Habis</span>
                                                <span x-show="!isServiceItem(item) && item.stock > 0 && item.stock <= 5" class="bg-rose-50 text-[#FF0055] px-2 py-0.5 rounded text-[8px] font-black uppercase border border-rose-100" x-text="'Kritis (' + item.stock + ')'"></span>
                                                <span x-show="item.variants && item.variants.length > 0" class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-[8px] font-bold" x-text="item.variants.length + ' Varian'"></span>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-0.5" x-text="isServiceItem(item) ? 'Layanan' : 'Produk'"></p>
                                                <h3 class="text-[13px] font-bold text-slate-800 leading-tight" x-text="item.name"></h3>
                                            </div>
                                            <div class="mt-3 flex items-end justify-between">
                                                <p class="text-[15px] font-black text-slate-900" x-text="formatRupiah(item.price)"></p>
                                                <span class="text-[10px] text-slate-400 font-bold" x-text="isServiceItem(item) ? '∞' : ('Stok: ' + item.stock)"></span>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- CART SIDEBAR -->
                        <div class="w-[380px] xl:w-[420px] bg-white border-l border-slate-200 flex flex-col h-full shrink-0">
                            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                                <h2 class="font-extrabold text-slate-800 text-sm tracking-widest uppercase">KERANJANG</h2>
                                <div class="flex items-center gap-2">
                                    <button x-show="cart.length > 0" type="button" @click="resetCartState()" class="text-[10px] font-bold text-rose-500 hover:underline">Reset</button>
                                    <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full" x-text="cart.length + ' Item'"></span>
                                </div>
                            </div>

                            <!-- Label Pelanggan & Terapis -->
                            <div x-show="cart.length > 0" class="px-5 py-3 bg-slate-50 border-b border-slate-100 grid grid-cols-2 gap-2">
                                <input type="text" x-model="billLabel" placeholder="Label / Nama Tamu..." class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white outline-none focus:border-[#FF0055]">
                                <select x-model="selectedTherapist" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white outline-none focus:border-[#FF0055]">
                                    <option value="">-- Terapis (Opsional) --</option>
                                    <template x-for="t in therapists" :key="t.id">
                                        <option :value="t.name" x-text="t.name + ' (' + t.commissionRate + '%)'"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="flex-1 overflow-y-auto p-4 space-y-2.5 bg-[#F4F7FA] scrollbar-thin">
                                <template x-if="cart.length === 0">
                                    <div class="h-full flex flex-col items-center justify-center text-slate-300">
                                        <p class="text-[11px] font-bold tracking-[0.2em] uppercase opacity-70">Keranjang Kosong</p>
                                    </div>
                                </template>

                                <template x-for="item in cart" :key="item.cartId">
                                    <div class="flex flex-col gap-2.5 p-3.5 bg-white border border-slate-200 rounded-2xl shadow-sm">
                                        <div class="flex justify-between items-start gap-2">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-extrabold text-slate-800 text-[13px] leading-tight" x-text="item.name"></h4>
                                                <p class="text-[9px] font-black text-slate-400 uppercase mt-0.5" x-text="item.type + (item.variant !== 'Normal' ? ' • ' + item.variant : '')"></p>
                                            </div>
                                            <button type="button" @click="handleRemoveFromCart(item.cartId)" class="text-slate-400 hover:text-rose-500 text-xs font-bold px-1.5 py-0.5 rounded-full bg-slate-50">✕</button>
                                        </div>
                                        <input type="text" x-model="item.note" placeholder="Tambah catatan..." class="w-full bg-slate-50 focus:bg-white border border-slate-100 focus:border-[#FF0055] px-2.5 py-1 rounded-lg text-[11px] font-medium outline-none text-slate-600">
                                        <div class="flex justify-between items-center">
                                            <span class="text-[15px] font-black text-[#FF0055]" x-text="formatRupiah(item.price * item.qty)"></span>
                                            <div class="flex items-center gap-2 border border-slate-100 rounded-xl p-1 bg-slate-50">
                                                <button type="button" @click="updateCartItemQty(item.cartId, item.qty - 1, item.id)" class="w-6 h-6 flex items-center justify-center rounded-lg bg-white text-slate-500 hover:text-rose-600 shadow-sm font-black">-</button>
                                                <span class="text-[12px] font-bold w-5 text-center text-slate-800 tabular-nums" x-text="item.qty"></span>
                                                <button type="button" @click="updateCartItemQty(item.cartId, item.qty + 1, item.id)" class="w-6 h-6 flex items-center justify-center rounded-lg bg-white text-slate-500 hover:text-emerald-600 shadow-sm font-black">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="p-5 bg-white border-t border-slate-200">
                                <div x-show="cart.length > 0" class="mb-4 space-y-2">
                                    <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200">
                                        <template x-if="appliedVoucher">
                                            <div class="flex justify-between items-center bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-700">
                                                <span x-text="appliedVoucher.name + ' (-' + appliedVoucher.value + ')'"></span>
                                                <button type="button" @click="appliedVoucher = null" class="text-rose-500 font-extrabold uppercase text-[9px]">Hapus</button>
                                            </div>
                                        </template>
                                        <template x-if="!appliedVoucher">
                                            <div class="flex gap-2">
                                                <input type="text" x-model="voucherCodeInput" placeholder="Kode Voucher (PRM-01 / BND-01)" class="flex-1 px-3 py-2 border border-slate-200 rounded-xl outline-none text-xs font-bold focus:border-[#FF0055] bg-white uppercase text-slate-700">
                                                <button type="button" @click="applyVoucher()" class="px-3.5 py-2 bg-slate-800 hover:bg-[#FF0055] text-white rounded-xl text-[10px] font-bold uppercase">Terapkan</button>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 px-1">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase">Diskon Tambahan (%)</span>
                                        <div class="relative w-28">
                                            <input
                                                type="number"
                                                min="0"
                                                max="100"
                                                step="1"
                                                x-model="manualDiscountInput"
                                                @input="if (Number(manualDiscountInput) > 100) manualDiscountInput = '100'; if (Number(manualDiscountInput) < 0) manualDiscountInput = '0';"
                                                placeholder="0"
                                                class="w-full pl-3 pr-7 py-1.5 border border-slate-200 rounded-xl text-xs font-bold text-right bg-slate-50 focus:bg-white focus:border-[#FF0055] outline-none"
                                            >
                                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-black text-slate-400 pointer-events-none">%</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-1.5 text-[11px] font-bold mb-3">
                                    <div class="flex justify-between text-slate-400 uppercase"><span>Subtotal</span><span class="text-slate-700" x-text="formatRupiah(subtotal)"></span></div>
                                    <div x-show="activeMember" class="flex justify-between text-emerald-500 uppercase"><span>Diskon VIP</span><span x-text="'-' + formatRupiah(memberDiscountAmount)"></span></div>
                                    <div x-show="appliedVoucher" class="flex justify-between text-emerald-500 uppercase"><span x-text="'Voucher (' + (appliedVoucher?.name || '') + ')'"></span><span x-text="'-' + formatRupiah(voucherDiscountAmount)"></span></div>
                                    <div x-show="manualDiscountAmount > 0" class="flex justify-between text-emerald-500 uppercase"><span x-text="'Diskon Tambahan (' + manualDiscountPercent + '%)'"></span><span x-text="'-' + formatRupiah(manualDiscountAmount)"></span></div>
                                    <div x-show="serviceChargeAmount > 0" class="flex justify-between text-slate-500 uppercase"><span x-text="'Service (' + settings.service_charge_rate + '%)'"></span><span x-text="formatRupiah(serviceChargeAmount)"></span></div>
                                    <div x-show="taxAmount > 0" class="flex justify-between text-slate-500 uppercase"><span x-text="'Pajak PPN (' + settings.tax_rate + '%)'"></span><span x-text="formatRupiah(taxAmount)"></span></div>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex justify-between items-end mb-4">
                                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Total Tagihan</span>
                                    <span class="text-2xl font-black text-slate-900 tracking-tighter tabular-nums" x-text="formatRupiah(grandTotal)"></span>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    <button
                                        type="button"
                                        @click="handleHoldOrder()"
                                        :disabled="cart.length === 0 || isProcessingOrder"
                                        class="py-4 rounded-2xl font-black text-[10px] tracking-wider uppercase border transition-all"
                                        :class="cart.length === 0 ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed' : 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100'"
                                    >
                                        Open Bill
                                    </button>
                                    <button
                                        type="button"
                                        @click="showPaymentModal = true"
                                        :disabled="cart.length === 0 || isProcessingOrder"
                                        class="col-span-2 py-4 rounded-2xl font-black text-[11px] tracking-[0.15em] uppercase transition-all"
                                        :class="cart.length === 0 ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-[#FF0055] text-white hover:bg-[#D40048] shadow-lg'"
                                        x-text="isProcessingOrder ? 'MEMPROSES...' : 'BAYAR SEKARANG'"
                                    ></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB: OPEN BILLS -->
                    <div x-show="activeTab === 'openbills'" x-cloak class="h-full p-6 lg:p-10 overflow-y-auto bg-[#F4F7FA]">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-extrabold text-slate-800">Antrean Open Bill (Hold Transaksi)</h2>
                                <p class="text-xs text-slate-400 font-bold mt-1">Klik "Lanjutkan / Bayar" untuk menambah item atau menyelesaikan pembayaran.</p>
                            </div>
                            <span class="px-4 py-2 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-black" x-text="openBills.length + ' Bill Aktif'"></span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            <template x-if="openBills.length === 0">
                                <div class="col-span-full py-24 text-center bg-white rounded-[2rem] border border-slate-200 border-dashed">
                                    <p class="font-bold text-slate-400 text-sm uppercase tracking-widest">Tidak ada Open Bill tertunda</p>
                                </div>
                            </template>
                            <template x-for="bill in openBills" :key="bill.id">
                                <div class="bg-white rounded-[2rem] border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start pb-4 mb-4 border-b border-slate-100">
                                            <div>
                                                <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[10px] font-black" x-text="bill.id"></span>
                                                <h3 class="font-extrabold text-slate-800 text-base mt-2" x-text="bill.billLabel || (bill.member ? bill.member.name : 'Tamu')"></h3>
                                                <p class="text-[11px] text-slate-400 font-bold" x-text="'Jam: ' + (bill.time || '-') + (bill.therapistName ? ' • Terapis: ' + bill.therapistName : '')"></p>
                                            </div>
                                            <p class="text-lg font-black text-[#FF0055]" x-text="formatRupiah(bill.grandTotal)"></p>
                                        </div>
                                        <div class="space-y-1.5 mb-5 max-h-28 overflow-y-auto scrollbar-thin">
                                            <template x-for="(it, idx) in (bill.items || [])" :key="idx">
                                                <p class="text-xs font-bold text-slate-600" x-text="it.qty + 'x ' + it.name + ' (' + (it.variant || 'Normal') + ')'"></p>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <button type="button" @click="cancelOpenBill(bill.id)" class="px-4 py-3 rounded-xl bg-rose-50 text-[#FF0055] hover:bg-rose-100 text-xs font-black uppercase">
                                            Batal
                                        </button>
                                        <button type="button" @click="loadOpenBillToCart(bill)" class="flex-1 py-3 rounded-xl bg-[#FF0055] hover:bg-[#D40048] text-white text-xs font-black uppercase tracking-wider shadow-md">
                                            Lanjutkan / Bayar
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- TAB: CEK STOK (READ-ONLY) -->
                    <div x-show="activeTab === 'stok'" x-cloak class="h-full p-6 lg:p-10 flex flex-col bg-[#F4F7FA] overflow-y-auto">
                        <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 overflow-hidden flex flex-col shadow-sm">
                            <div class="p-7 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3 bg-white">
                                <div>
                                    <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-widest">Status Inventaris (Read-Only)</h3>
                                    <p class="text-[11px] font-semibold text-slate-400 mt-1">Mutasi stok masuk/keluar, opname, dan tanggal kedaluwarsa hanya dikelola oleh Manager.</p>
                                </div>
                                <span class="text-[9px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full uppercase border border-emerald-100">Aktif / Terkini</span>
                            </div>
                            <div class="flex-1 overflow-y-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] bg-slate-50 border-b border-slate-100">
                                            <th class="px-8 py-4">Detail Item</th>
                                            <th class="px-8 py-4">Exp.</th>
                                            <th class="px-8 py-4 text-center">Status</th>
                                            <th class="px-8 py-4 text-right">Stok Fisik</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <template x-for="i in inventory" :key="i.id">
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="px-8 py-5">
                                                    <p class="text-[10px] font-black text-[#FF0055] mb-0.5" x-text="i.id"></p>
                                                    <p class="text-[13px] font-bold text-slate-800" x-text="i.name"></p>
                                                </td>
                                                <td class="px-8 py-5 text-[12px] font-semibold text-slate-500" x-text="i.exp || '-'"></td>
                                                <td class="px-8 py-5 text-center">
                                                    <span x-show="isServiceItem(i)" class="text-[9px] font-bold bg-violet-50 text-violet-600 px-3 py-1 rounded-lg border border-violet-100 uppercase">Layanan</span>
                                                    <span x-show="!isServiceItem(i) && i.stock < 10" class="text-[9px] font-bold bg-rose-50 text-rose-600 px-3 py-1 rounded-lg border border-rose-100 uppercase">Menipis</span>
                                                    <span x-show="!isServiceItem(i) && i.stock >= 10" class="text-[9px] font-bold bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg border border-emerald-100 uppercase">Aman</span>
                                                </td>
                                                <td class="px-8 py-5 text-right font-black text-slate-800 text-lg" x-text="i.stock > 900 ? '∞' : i.stock"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- TAB: RIWAYAT & VOID -->
                    <div x-show="activeTab === 'void'" x-cloak class="h-full p-6 lg:p-10 overflow-y-auto bg-[#F4F7FA]">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">Riwayat Penjualan Shift &amp; Hari Ini</h2>
                                <p class="text-[11px] font-semibold text-slate-400 mt-0.5">Cetak ulang struk atau ajukan void. Export laporan lengkap hanya tersedia di Dashboard Manager.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            <template x-if="orders.length === 0">
                                <div class="col-span-full py-24 text-center bg-white rounded-[2rem] border border-slate-200 border-dashed">
                                    <p class="font-bold text-slate-400 text-sm uppercase">Belum ada riwayat transaksi</p>
                                </div>
                            </template>

                            <template x-for="order in orders" :key="order.id">
                                <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start mb-4 pb-3 border-b border-slate-100">
                                            <div>
                                                <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md" x-text="order.id"></span>
                                                <p class="text-[10px] font-semibold text-slate-400 mt-1.5" x-text="(order.date || '') + ' ' + (order.time || '')"></p>
                                                <p x-show="order.paymentMethod" class="text-[9px] font-bold text-blue-500 mt-0.5 uppercase" x-text="order.paymentMethod"></p>
                                            </div>
                                            <p class="text-lg font-black text-slate-800" x-text="formatRupiah(order.grandTotal)"></p>
                                        </div>
                                        <div class="space-y-1.5 mb-4 max-h-24 overflow-y-auto scrollbar-thin">
                                            <template x-for="(it, idx) in (order.items || [])" :key="idx">
                                                <p class="text-[12px] font-bold text-slate-600" x-text="it.qty + 'x ' + it.name + ' (' + (it.variant || 'Normal') + ')'"></p>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="pt-3 border-t border-slate-100">
                                        <template x-if="order.status === 'completed'">
                                            <div class="flex gap-2">
                                                <button type="button" @click="showReceipt = order" class="flex-1 text-[11px] font-bold py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">Struk</button>
                                                <button type="button" @click="openVoidModal(order)" class="flex-1 text-[11px] font-bold py-2 rounded-xl border border-rose-200 text-[#FF0055] hover:bg-rose-50">Ajukan Void</button>
                                            </div>
                                        </template>
                                        <template x-if="order.status === 'pending'">
                                            <button type="button" @click="loadOpenBillToCart(order)" class="w-full py-2.5 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold uppercase">Lanjutkan Open Bill</button>
                                        </template>
                                        <template x-if="order.status === 'pending_void'">
                                            <div class="text-center py-2 rounded-xl text-[10px] font-bold uppercase border bg-amber-50 text-amber-600 border-amber-100">Menunggu ACC Batal</div>
                                        </template>
                                        <template x-if="order.status === 'voided'">
                                            <div class="text-center py-2 rounded-xl text-[10px] font-bold uppercase border bg-rose-50 text-rose-600 border-rose-100">Batal</div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- TAB: MEMBERS -->
                    <div x-show="activeTab === 'members'" x-cloak class="h-full p-6 lg:p-10 overflow-y-auto bg-[#F4F7FA] flex flex-col lg:flex-row gap-8">
                        <div class="w-full lg:w-[360px] shrink-0">
                            <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                                <h3 class="font-extrabold text-slate-800 mb-5">Tambah Anggota VIP</h3>
                                <form @submit.prevent="handleAddMember()" class="space-y-4">
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Nama Anggota</label>
                                        <input type="text" x-model="newMember.name" placeholder="Masukkan nama" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold">
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Nomor HP</label>
                                        <input type="text" x-model="newMember.phone" @input="newMember.phone = newMember.phone.replace(/\D/g, '')" placeholder="08..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold">
                                    </div>
                                    <div class="relative">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Tanggal Lahir</label>
                                        <div class="flex gap-2">
                                            <input type="text" x-model="dobInput" @input="dobInput = formatDOBInput($event.target.value)" placeholder="DD / MM / YYYY" class="flex-1 px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold">
                                            <button type="button" @click="showDobPicker = !showDobPicker" class="px-4 bg-slate-50 border border-slate-200 rounded-xl">📅</button>
                                        </div>
                                        <div x-show="showDobPicker" @click.outside="showDobPicker = false" class="absolute top-full mt-2 left-0 w-full bg-white border border-slate-200 rounded-2xl shadow-xl p-4 z-50 space-y-3">
                                            <div class="grid grid-cols-3 gap-2">
                                                <select x-model="dobPickerDay" class="px-2 py-2 rounded-xl border border-slate-200 text-xs font-bold"><option value="">Hari</option><template x-for="d in 31" :key="d"><option :value="String(d).padStart(2, '0')" x-text="String(d).padStart(2, '0')"></option></template></select>
                                                <select x-model="dobPickerMonth" class="px-2 py-2 rounded-xl border border-slate-200 text-xs font-bold"><option value="">Bulan</option><template x-for="m in 12" :key="m"><option :value="String(m).padStart(2, '0')" x-text="String(m).padStart(2, '0')"></option></template></select>
                                                <select x-model="dobPickerYear" class="px-2 py-2 rounded-xl border border-slate-200 text-xs font-bold"><option value="">Tahun</option><template x-for="idx in 80" :key="idx"><option :value="String(new Date().getFullYear() - idx + 1)" x-text="new Date().getFullYear() - idx + 1"></option></template></select>
                                            </div>
                                            <button type="button" @click="showDobPicker = false" class="w-full py-2 bg-[#FF0055] text-white rounded-lg text-[10px] font-bold uppercase">Terapkan</button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Diskon Standar (%)</label>
                                        <input type="number" min="0" max="100" x-model="newMember.discount" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold">
                                    </div>
                                    <button type="submit" class="w-full py-3.5 bg-slate-800 text-white rounded-xl font-bold text-[11px] uppercase hover:bg-[#FF0055]">Simpan Data</button>
                                </form>
                            </div>
                        </div>

                        <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                            <div class="p-7 border-b border-slate-100 flex justify-between items-center bg-white">
                                <h3 class="font-extrabold text-slate-800">Data Anggota (Klik untuk Riwayat Kunjungan)</h3>
                                <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full uppercase" x-text="'Total: ' + members.length"></span>
                            </div>
                            <div class="flex-1 overflow-y-auto">
                                <table class="w-full text-left">
                                    <thead class="sticky top-0 bg-slate-50 border-b border-slate-100">
                                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                                            <th class="px-8 py-4">Nama Anggota</th>
                                            <th class="px-8 py-4">Nomor HP</th>
                                            <th class="px-8 py-4">Tanggal Lahir</th>
                                            <th class="px-8 py-4 text-center">Hak Diskon</th>
                                            <th class="px-8 py-4 text-right">Riwayat</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <template x-for="m in members" :key="m.phone">
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="px-8 py-4 font-bold text-slate-800 text-[13px]" x-text="m.name"></td>
                                                <td class="px-8 py-4 font-semibold text-slate-500 text-[12px]" x-text="m.phone"></td>
                                                <td class="px-8 py-4 font-semibold text-slate-500 text-[12px]" x-text="formatDOB(m.dob)"></td>
                                                <td class="px-8 py-4 text-center"><span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-[11px] font-black border border-emerald-100" x-text="Math.round(m.discount * 100) + '%'"></span></td>
                                                <td class="px-8 py-4 text-right">
                                                    <button type="button" @click="openMemberHistory(m)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#FF0055] hover:text-white text-[10px] font-bold uppercase">Lihat</button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                @include('cashier.partials._modals')
            </main>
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
