@extends('layouts.portal')

@section('title', 'SkinPOS — Terminal Kasir')

@section('content')
<div
    x-data="cashierPortal({
        inventory: @js($initialInventory),
        orders: @js($initialOrders),
        members: @js($initialMembers),
        promos: @js($initialPromos),
        stockLogs: @js($initialStockLogs),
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
                <div class="h-20 flex items-center px-7 border-b border-slate-100 shrink-0 w-[250px]">
                    <div class="w-10 h-10 rounded-2xl bg-[#FF0055] flex items-center justify-center shadow-lg shadow-rose-500/20 mr-3 text-white font-black text-sm">POS</div>
                    <div>
                        <span class="font-extrabold text-slate-800 text-xl tracking-tight block leading-none">Kasir<span class="text-[#FF0055]">.</span></span>
                        <span class="text-[8px] font-bold text-slate-400 uppercase tracking-[0.2em]">SkinPOS Terminal</span>
                    </div>
                </div>

                <nav class="flex-1 px-4 space-y-1.5 mt-6 overflow-y-auto w-[250px]">
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Menu Utama</p>

                    <button type="button" @click="activeTab = 'kasir'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'kasir' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <span>Terminal Kasir</span>
                    </button>

                    <button type="button" @click="activeTab = 'openbills'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'openbills' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <span>Open Bill</span>
                        <span x-show="openBills.length > 0" x-text="openBills.length" class="ml-auto text-[10px] px-2.5 py-0.5 rounded-full font-black" :class="activeTab === 'openbills' ? 'bg-white/30 text-white' : 'bg-amber-100 text-amber-700'"></span>
                    </button>

                    <button type="button" @click="activeTab = 'stok'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'stok' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <span>Stok &amp; Opname</span>
                    </button>

                    <button type="button" @click="activeTab = 'void'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'void' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <span>Riwayat &amp; Laporan</span>
                    </button>

                    <button type="button" @click="activeTab = 'members'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-bold text-sm" :class="activeTab === 'members' ? 'bg-[#FF0055] text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'">
                        <span>Data Anggota</span>
                    </button>

                    <div class="pt-4 mt-4 border-t border-slate-100 space-y-1">
                        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Operasional</p>
                        <button type="button" @click="showCashDrawerModal = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50">
                            <span>Kas Masuk / Keluar</span>
                        </button>
                        <button type="button" @click="showHelpCenter = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50">
                            <span>Pusat Bantuan</span>
                        </button>
                        <a href="{{ route('profile.edit') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm text-slate-500 hover:bg-slate-50">
                            <span>Profil Akun</span>
                        </a>
                    </div>
                </nav>

                <div class="p-5 border-t border-slate-100 shrink-0 w-[250px]">
                    <button type="button" @click="showLogoutConfirm = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-all text-sm font-bold">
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
                        <button type="button" @click="syncData(); showToast('info', 'Sinkronisasi', 'Data diperbarui dari server.')" class="hidden sm:inline-flex px-3 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-600">
                            Refresh
                        </button>
                        <button type="button" @click="openShiftInput = { cashierName: cashierName, initialFloat: initialFloat > 0 ? formatInputRibuan(initialFloat) : '' }; showOpenShiftModal = true" class="hidden md:inline-flex px-3.5 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold text-slate-700" x-text="'Modal: ' + formatRupiah(initialFloat)">
                        </button>
                        <div class="hidden lg:flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl">
                            <span class="text-[12px] font-bold text-slate-600 tabular-nums" x-text="currentTime"></span>
                        </div>
                        <button type="button" @click="closeShiftInput = { actualCash: '', note: '' }; showCloseShiftModal = true" class="px-4 py-2 bg-rose-50 text-[#FF0055] hover:bg-[#FF0055] hover:text-white rounded-xl text-xs font-bold transition-all border border-rose-100">
                            Tutup Shift
                        </button>
                        <div class="flex items-center gap-2 bg-rose-50 border border-rose-100 pl-2.5 pr-3.5 py-1.5 rounded-full">
                            <div class="w-7 h-7 rounded-full bg-[#FF0055] flex items-center justify-center text-white font-black text-xs shrink-0">K</div>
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
                                        <input type="text" x-model="searchQuery" placeholder="Cari layanan atau produk (SKU / Nama)..." class="w-full pl-4 pr-10 py-3.5 rounded-2xl bg-white border border-slate-200 outline-none text-sm font-bold focus:border-[#FF0055] text-slate-700">
                                        <button x-show="searchQuery" type="button" @click="searchQuery = ''" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 text-xs font-bold">✕</button>
                                    </div>

                                    <div class="w-full md:w-[290px] relative">
                                        <input
                                            type="text"
                                            x-model="memberPhone"
                                            @focus="showMemberDropdown = true"
                                            @input="showMemberDropdown = true; if (activeMember && memberPhone !== activeMember.name) activeMember = null;"
                                            placeholder="Cari Nama / No. Telp VIP..."
                                            class="w-full px-4 py-3.5 rounded-2xl border text-[13px] font-bold outline-none border-slate-200 bg-white focus:border-[#FF0055] text-slate-700"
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
                                        <span class="text-[10px] font-bold text-slate-400 uppercase">Diskon Tambahan (Rp)</span>
                                        <input type="text" x-model="manualDiscountInput" @input="manualDiscountInput = formatInputRibuan($event.target.value)" placeholder="0" class="w-32 px-3 py-1.5 border border-slate-200 rounded-xl text-xs font-bold text-right bg-slate-50 focus:bg-white focus:border-[#FF0055] outline-none">
                                    </div>
                                </div>

                                <div class="space-y-1.5 text-[11px] font-bold mb-3">
                                    <div class="flex justify-between text-slate-400 uppercase"><span>Subtotal</span><span class="text-slate-700" x-text="formatRupiah(subtotal)"></span></div>
                                    <div x-show="activeMember" class="flex justify-between text-emerald-500 uppercase"><span>Diskon VIP</span><span x-text="'-' + formatRupiah(memberDiscountAmount)"></span></div>
                                    <div x-show="appliedVoucher" class="flex justify-between text-emerald-500 uppercase"><span x-text="'Voucher (' + (appliedVoucher?.name || '') + ')'"></span><span x-text="'-' + formatRupiah(voucherDiscountAmount)"></span></div>
                                    <div x-show="manualDiscountAmount > 0" class="flex justify-between text-emerald-500 uppercase"><span>Diskon Tambahan</span><span x-text="'-' + formatRupiah(manualDiscountAmount)"></span></div>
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

                    <!-- TAB: STOK & OPNAME -->
                    <div x-show="activeTab === 'stok'" x-cloak class="h-full p-6 lg:p-10 flex flex-col lg:flex-row gap-8 bg-[#F4F7FA] overflow-y-auto">
                        <div class="w-full lg:w-[390px] shrink-0">
                            <div class="bg-white p-7 rounded-[2rem] border border-slate-200 shadow-sm">
                                <h3 class="font-extrabold text-slate-800 mb-5 text-sm uppercase tracking-widest">Mutasi &amp; Stok Opname</h3>
                                <div class="grid grid-cols-3 p-1 bg-slate-50 border border-slate-100 rounded-2xl mb-5 gap-1">
                                    <button type="button" @click="stockType = 'masuk'" class="py-2.5 rounded-xl text-[11px] font-bold uppercase" :class="stockType === 'masuk' ? 'bg-white text-emerald-600 shadow-sm border border-slate-200' : 'text-slate-400'">Masuk</button>
                                    <button type="button" @click="stockType = 'keluar'" class="py-2.5 rounded-xl text-[11px] font-bold uppercase" :class="stockType === 'keluar' ? 'bg-white text-rose-600 shadow-sm border border-slate-200' : 'text-slate-400'">Keluar</button>
                                    <button type="button" @click="stockType = 'opname'" class="py-2.5 rounded-xl text-[11px] font-bold uppercase" :class="stockType === 'opname' ? 'bg-white text-blue-600 shadow-sm border border-slate-200' : 'text-slate-400'">Opname</button>
                                </div>
                                <form @submit.prevent="handleStockMutation()" class="space-y-4">
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Item Produk</label>
                                        <select x-model="stockInput.id" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold bg-[#FAFAFA]">
                                            <option value="">-- Pilih SKU --</option>
                                            <template x-for="i in inventory.filter(x => !isServiceItem(x))" :key="i.id">
                                                <option :value="i.id" x-text="i.name + ' (' + i.id + ' • Stok: ' + i.stock + ')'"></option>
                                            </template>
                                        </select>
                                    </div>

                                    <div x-show="stockType !== 'opname'">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Jumlah Produk / Pcs</label>
                                        <input type="number" min="1" x-model="stockInput.qty" placeholder="0" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold bg-[#FAFAFA]">
                                    </div>

                                    <div x-show="stockType === 'opname'" class="space-y-3">
                                        <div x-show="opnameSelectedItem" class="p-3 bg-blue-50 border border-blue-100 rounded-xl text-xs font-bold text-blue-800 flex justify-between">
                                            <span>Stok Tercatat di Sistem:</span>
                                            <span x-text="(opnameSelectedItem?.stock ?? 0) + ' unit'"></span>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Stok Fisik Aktual (Hasil Hitung Rak)</label>
                                            <input type="number" min="0" x-model="stockInput.physicalStock" placeholder="Masukkan stok fisik..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold bg-[#FAFAFA]">
                                        </div>
                                    </div>

                                    <div x-show="stockType === 'masuk'" class="space-y-3">
                                        <div>
                                            <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Nama Supplier (Opsional)</label>
                                            <input type="text" x-model="stockInput.supplierName" placeholder="Contoh: PT Rosereve Indonesia" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold bg-[#FAFAFA]">
                                        </div>
                                        <div class="relative">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Tanggal Kedaluwarsa</label>
                                            <button type="button" @click="showStockExpPicker = !showStockExpPicker" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#FAFAFA] text-[13px] font-bold flex items-center justify-between text-left">
                                                <span :class="stockInput.expDate ? 'text-slate-800' : 'text-slate-400'" x-text="stockInput.expDate || 'Pilih Tanggal (DD/MM/YYYY)'"></span>
                                                <span>📅</span>
                                            </button>
                                            <div x-show="showStockExpPicker" @click.outside="showStockExpPicker = false" class="absolute top-full mt-2 left-0 w-full bg-white border border-slate-200 rounded-2xl shadow-xl p-4 z-50 space-y-3">
                                                <div class="grid grid-cols-3 gap-2">
                                                    <select x-model="stockExpDay" class="px-2 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]"><option value="">Hari</option><template x-for="d in 31" :key="d"><option :value="String(d).padStart(2, '0')" x-text="String(d).padStart(2, '0')"></option></template></select>
                                                    <select x-model="stockExpMonth" class="px-2 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]"><option value="">Bulan</option><template x-for="m in 12" :key="m"><option :value="String(m).padStart(2, '0')" x-text="String(m).padStart(2, '0')"></option></template></select>
                                                    <select x-model="stockExpYear" class="px-2 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]"><option value="">Tahun</option><template x-for="y in 10" :key="y"><option :value="String(new Date().getFullYear() + y - 1)" x-text="new Date().getFullYear() + y - 1"></option></template></select>
                                                </div>
                                                <button type="button" @click="showStockExpPicker = false" class="w-full py-2 bg-[#FF0055] text-white rounded-lg text-[10px] font-bold uppercase">Terapkan</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div x-show="stockType === 'keluar'">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase mb-1.5 block">Alasan Keluar</label>
                                        <select x-model="stockInput.reason" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-[13px] font-bold bg-[#FAFAFA]">
                                            <option value="rusak">Barang Rusak</option>
                                            <option value="expired">Expired</option>
                                            <option value="tester">Tester</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="w-full py-4 bg-[#FF0055] text-white rounded-xl font-bold text-[11px] tracking-[0.2em] uppercase hover:bg-[#D40048] shadow-lg">
                                        Simpan Perubahan
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="flex-1 bg-white rounded-[2rem] border border-slate-200 overflow-hidden flex flex-col shadow-sm">
                            <div class="p-7 border-b border-slate-100 flex justify-between items-center bg-white">
                                <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-widest">Status Inventaris</h3>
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
                            <h2 class="text-xl font-bold text-slate-800">Riwayat Penjualan</h2>
                            <div class="flex gap-3">
                                <button type="button" @click="handleDownloadPDF()" class="bg-slate-800 text-white px-4 py-2.5 rounded-xl text-[11px] font-bold uppercase tracking-widest hover:bg-[#FF0055]">Cetak PDF</button>
                                <button type="button" @click="handleDownloadExcel()" class="bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-[11px] font-bold uppercase tracking-widest hover:bg-emerald-700">Unduh Excel</button>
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
