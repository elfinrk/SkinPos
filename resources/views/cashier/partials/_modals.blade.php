<!-- MODAL PILIHAN METODE PEMBAYARAN (SINGLE & SPLIT PAYMENT) -->
<div x-show="showPaymentModal" x-cloak class="fixed inset-0 bg-slate-900/60 z-[700] flex items-center justify-center p-4" @click="showPaymentModal = false">
    <div class="bg-white rounded-[2rem] w-full max-w-md p-7 shadow-2xl border border-slate-100" @click.stop>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-black text-slate-800 text-lg tracking-tight">PEMBAYARAN</h3>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total: <span class="text-[#FF0055]" x-text="formatRupiah(grandTotal)"></span></p>
            </div>
            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                <input type="checkbox" x-model="isSplitPayment" class="rounded text-[#FF0055] focus:ring-[#FF0055]">
                <span>Split Payment</span>
            </label>
        </div>

        <!-- SINGLE PAYMENT -->
        <div x-show="!isSplitPayment">
            <div class="grid grid-cols-4 gap-2 mb-5">
                <template x-for="method in ['Cash', 'QRIS', 'Debit', 'Lainnya']" :key="method">
                    <button
                        type="button"
                        @click="paymentMethod = method; if (method !== 'Cash') amountPaid = '';"
                        class="py-3 rounded-xl text-[12px] font-bold border-2 transition-colors"
                        :class="paymentMethod === method ? 'border-[#FF0055] bg-rose-50 text-[#FF0055]' : 'border-slate-100 text-slate-500'"
                        x-text="method"
                    ></button>
                </template>
            </div>

            <div x-show="paymentMethod === 'Cash'" class="mb-5 p-4 bg-slate-50 border border-slate-100 rounded-2xl space-y-3">
                <div>
                    <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Uang Diterima (Rp)</label>
                    <input type="text" placeholder="Masukkan nominal uang..." x-model="amountPaid" @input="amountPaid = formatInputRibuan($event.target.value)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold bg-white text-right">
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="amountPaid = formatInputRibuan(String(grandTotal))" class="px-2.5 py-1 bg-white border border-slate-200 hover:border-[#FF0055] rounded-lg text-[10px] font-bold">Uang Pas</button>
                    <template x-for="preset in [50000, 100000, 150000, 200000, 500000]" :key="preset">
                        <button type="button" @click="amountPaid = formatInputRibuan(String(preset))" class="px-2.5 py-1 bg-white border border-slate-200 hover:border-[#FF0055] rounded-lg text-[10px] font-bold" x-text="formatRupiah(preset)"></button>
                    </template>
                </div>
                <div x-show="amountPaid" class="pt-2 border-t border-slate-200 flex justify-between text-xs font-bold">
                    <span :class="parseInputRibuan(amountPaid) >= grandTotal ? 'text-emerald-600' : 'text-rose-500'" x-text="parseInputRibuan(amountPaid) >= grandTotal ? 'Uang Kembalian' : 'Uang Kurang'"></span>
                    <span class="font-black" :class="parseInputRibuan(amountPaid) >= grandTotal ? 'text-emerald-600' : 'text-rose-500'" x-text="formatRupiah(Math.abs(parseInputRibuan(amountPaid) - grandTotal))"></span>
                </div>
            </div>
        </div>

        <!-- SPLIT PAYMENT -->
        <div x-show="isSplitPayment" class="mb-5 space-y-3 bg-slate-50 p-4 rounded-2xl border border-slate-100">
            <template x-for="(sp, idx) in splitPayments" :key="idx">
                <div class="flex gap-2 items-center">
                    <select x-model="sp.method" class="w-28 px-2.5 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white">
                        <option value="Cash">Cash</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Debit">Debit</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <input type="text" x-model="sp.amount" @input="sp.amount = formatInputRibuan($event.target.value)" placeholder="Nominal..." class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white text-right">
                    <button x-show="splitPayments.length > 2" type="button" @click="removeSplitRow(idx)" class="text-rose-500 font-bold text-xs px-2">✕</button>
                </div>
            </template>
            <div class="flex justify-between items-center pt-1">
                <button type="button" @click="addSplitRow()" class="text-[10px] font-black text-[#FF0055] uppercase">+ Tambah Metode</button>
                <span class="text-xs font-bold" :class="splitPaidTotal >= grandTotal ? 'text-emerald-600' : 'text-rose-500'" x-text="'Terbayar: ' + formatRupiah(splitPaidTotal)"></span>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="button" @click="showPaymentModal = false; amountPaid = ''" class="flex-1 py-3 rounded-2xl font-bold text-slate-500 bg-slate-100 text-[11px] uppercase">Batal</button>
            <button
                type="button"
                @click="handleCheckout()"
                :disabled="(!isSplitPayment && paymentMethod === 'Cash' && (!amountPaid || parseInputRibuan(amountPaid) < grandTotal)) || (isSplitPayment && splitPaidTotal < grandTotal)"
                class="flex-1 py-3 rounded-2xl font-bold text-white text-[11px] uppercase shadow-md"
                :class="((!isSplitPayment && paymentMethod === 'Cash' && (!amountPaid || parseInputRibuan(amountPaid) < grandTotal)) || (isSplitPayment && splitPaidTotal < grandTotal)) ? 'bg-slate-300 cursor-not-allowed' : 'bg-[#FF0055] hover:bg-[#D40048]'"
            >
                Konfirmasi
            </button>
        </div>
    </div>
</div>

<!-- MODAL PILIH VARIAN -->
<div x-show="selectedProduct" x-cloak class="fixed inset-0 bg-slate-900/60 z-[700] flex items-center justify-center p-4" @click="selectedProduct = null">
    <div class="bg-white rounded-[2rem] w-full max-w-sm p-7 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="font-extrabold text-slate-800 text-lg mb-1">Pilih Varian Item</h3>
        <p class="text-[12px] font-bold text-slate-400 mb-5" x-text="selectedProduct?.name"></p>
        <div class="space-y-2.5 mb-6">
            <template x-for="v in (selectedProduct?.variants || [])" :key="v.name">
                <button
                    type="button"
                    @click="selectedVariant = v"
                    class="w-full py-3 px-4 rounded-xl border-2 text-xs font-bold flex justify-between items-center"
                    :class="selectedVariant?.name === v.name ? 'border-[#FF0055] bg-rose-50 text-[#FF0055]' : 'border-slate-100 text-slate-600'"
                >
                    <span x-text="v.name"></span>
                    <span x-text="formatRupiah(v.price)"></span>
                </button>
            </template>
        </div>
        <div class="flex gap-3">
            <button type="button" @click="selectedProduct = null" class="flex-1 py-3.5 rounded-xl font-bold text-slate-500 bg-slate-100 text-[11px] uppercase">Batal</button>
            <button type="button" @click="processAddToCart(selectedProduct, selectedVariant?.name || 'Normal', selectedVariant?.price ?? selectedProduct?.price)" class="flex-1 py-3.5 rounded-xl font-bold bg-[#FF0055] text-white text-[11px] uppercase shadow-md">Masuk Keranjang</button>
        </div>
    </div>
</div>

<!-- RECEIPT MODAL -->
<div x-show="showReceipt" x-cloak class="fixed inset-0 bg-slate-900/60 z-[600] flex items-center justify-center p-4" @click="showReceipt = null">
    <div class="bg-white rounded-[2rem] w-full max-w-sm p-7 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="text-center font-black text-slate-800 text-lg mb-1">TRANSAKSI SUKSES</h3>
        <p class="text-center text-[9px] font-bold text-slate-400 mb-4 uppercase tracking-widest" x-text="'Metode: ' + (showReceipt?.paymentMethod || '')"></p>

        <div class="bg-[#F8FAFC] p-4 rounded-2xl font-mono text-[11px] border border-slate-200 space-y-2 mb-5 text-slate-600">
            <p class="text-center font-bold border-b border-dashed border-slate-300 pb-2 uppercase text-slate-400" x-text="settings.clinic_name || 'ESTHETIC ROSEREVE JAPAN'"></p>
            <template x-for="(c, i) in (showReceipt?.items || [])" :key="i">
                <div class="border-b border-slate-100 pb-1.5">
                    <div class="flex justify-between font-bold">
                        <span x-text="c.qty + 'x ' + c.name + ' (' + (c.variant || 'Normal') + ')'"></span>
                        <span x-text="formatRupiah(c.price * c.qty)"></span>
                    </div>
                    <p x-show="c.note" class="text-[10px] text-slate-400 italic" x-text="'* ' + c.note"></p>
                </div>
            </template>
            <div x-show="(showReceipt?.discountAmount || 0) > 0" class="flex justify-between font-bold text-emerald-600">
                <span>Diskon</span><span x-text="'-' + formatRupiah(showReceipt?.discountAmount || 0)"></span>
            </div>
            <div x-show="(showReceipt?.serviceChargeAmount || 0) > 0" class="flex justify-between">
                <span>Service</span><span x-text="formatRupiah(showReceipt?.serviceChargeAmount || 0)"></span>
            </div>
            <div x-show="(showReceipt?.taxAmount || 0) > 0" class="flex justify-between">
                <span>Pajak</span><span x-text="formatRupiah(showReceipt?.taxAmount || 0)"></span>
            </div>
            <div class="border-t border-dashed border-slate-300 pt-2 flex justify-between font-black text-slate-800 text-sm">
                <span>TOTAL</span><span x-text="formatRupiah(showReceipt?.grandTotal || 0)"></span>
            </div>
            <div x-show="showReceipt?.amountPaid !== null" class="border-t border-slate-200 pt-2 space-y-1 text-slate-500 font-semibold text-[10px]">
                <div class="flex justify-between"><span>Dibayar</span><span x-text="formatRupiah(showReceipt?.amountPaid || 0)"></span></div>
                <div class="flex justify-between font-bold text-slate-700"><span>Kembalian</span><span x-text="formatRupiah(showReceipt?.changeDue || 0)"></span></div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="button" @click="handlePrintReceipt(showReceipt)" class="flex-1 bg-slate-800 text-white py-3 rounded-2xl font-black text-[11px] uppercase">CETAK</button>
            <button type="button" @click="showReceipt = null" class="flex-1 bg-[#FF0055] text-white py-3 rounded-2xl font-black text-[11px] uppercase">TUTUP</button>
        </div>
    </div>
</div>

<!-- CASH DRAWER MODAL (KAS MASUK / KELUAR) -->
<div x-show="showCashDrawerModal" x-cloak class="fixed inset-0 bg-slate-900/60 z-[750] flex items-center justify-center p-4" @click="showCashDrawerModal = false">
    <div class="bg-white rounded-[2rem] w-full max-w-md p-7 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="font-black text-slate-800 text-lg mb-1">KAS MASUK / KELUAR LACI</h3>
        <p class="text-[10px] font-bold text-slate-400 uppercase mb-4">Catat pengeluaran atau setoran tunai non-penjualan</p>
        <form @submit.prevent="handleAddCashMovement()" class="space-y-3 mb-5">
            <div class="grid grid-cols-2 gap-2">
                <button type="button" @click="cashMovementForm.type = 'in'" class="py-2.5 rounded-xl text-xs font-bold border" :class="cashMovementForm.type === 'in' ? 'bg-emerald-50 border-emerald-400 text-emerald-700' : 'border-slate-200 text-slate-500'">Kas Masuk (+)</button>
                <button type="button" @click="cashMovementForm.type = 'out'" class="py-2.5 rounded-xl text-xs font-bold border" :class="cashMovementForm.type === 'out' ? 'bg-rose-50 border-rose-400 text-rose-700' : 'border-slate-200 text-slate-500'">Kas Keluar (-)</button>
            </div>
            <input type="text" x-model="cashMovementForm.amount" @input="cashMovementForm.amount = formatInputRibuan($event.target.value)" placeholder="Nominal (Rp)" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-right">
            <input type="text" x-model="cashMovementForm.reason" placeholder="Keterangan (misal: Beli Galon / Setor Bank)" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold">
            <button type="submit" class="w-full py-3 rounded-xl bg-[#FF0055] text-white text-xs font-black uppercase">Simpan Mutasi Kas</button>
        </form>
        <div class="max-h-40 overflow-y-auto space-y-2 border-t border-slate-100 pt-3">
            <template x-for="cm in cashMovements.slice(0, 6)" :key="cm.id">
                <div class="flex justify-between text-xs font-bold bg-slate-50 px-3 py-2 rounded-xl">
                    <span x-text="cm.reason + ' (' + cm.time + ')'"></span>
                    <span :class="cm.type === 'in' ? 'text-emerald-600' : 'text-rose-600'" x-text="(cm.type === 'in' ? '+' : '-') + formatRupiah(cm.amount)"></span>
                </div>
            </template>
        </div>
    </div>
</div>

<!-- ATUR MODAL AWAL / SHIFT MODAL (OPSIONAL) -->
<div x-show="showOpenShiftModal" x-cloak class="fixed inset-0 bg-slate-900/60 z-[800] flex items-center justify-center p-4" @click="showOpenShiftModal = false">
    <div class="bg-white rounded-[2rem] w-full max-w-sm p-7 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="text-center font-black text-slate-800 text-lg mb-1">ATUR MODAL SHIFT</h3>
        <p class="text-center text-[10px] font-bold text-slate-400 mb-5 uppercase tracking-widest">Opsional — ubah nama petugas atau modal laci</p>
        <form @submit.prevent="handleOpenShift()" class="space-y-4">
            <div>
                <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Nama Kasir</label>
                <input type="text" x-model="openShiftInput.cashierName" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
            </div>
            <div>
                <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Uang Kas Awal (Rp)</label>
                <input type="text" x-model="openShiftInput.initialFloat" @input="openShiftInput.initialFloat = formatInputRibuan($event.target.value)" placeholder="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-right bg-[#FAFAFA]">
                <div class="flex flex-wrap gap-1.5 mt-2">
                    <template x-for="preset in [0, 200000, 500000, 1000000]" :key="preset">
                        <button type="button" @click="openShiftInput.initialFloat = preset === 0 ? '' : formatInputRibuan(String(preset))" class="px-2.5 py-1 bg-slate-50 border border-slate-200 hover:border-[#FF0055] rounded-lg text-[10px] font-bold" x-text="preset === 0 ? 'Rp0' : formatRupiah(preset)"></button>
                    </template>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showOpenShiftModal = false" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold shadow-md">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- CLOSE SHIFT MODAL (DENGAN REKAP NON-TUNAI & KAS MASUK/KELUAR) -->
<div x-show="showCloseShiftModal" x-cloak class="fixed inset-0 bg-slate-900/60 z-[800] flex items-center justify-center p-4" @click="showCloseShiftModal = false">
    <div class="bg-white rounded-[2rem] w-full max-w-sm p-7 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="text-center font-black text-slate-800 text-lg mb-1">AKHIRI SHIFT KASIR</h3>
        <p class="text-center text-[10px] font-bold text-slate-400 mb-5 uppercase tracking-widest">Rekonsiliasi laci &amp; metode bayar</p>

        <div class="space-y-2 mb-5 text-xs text-slate-600 font-bold bg-slate-50 p-4 rounded-2xl border border-slate-100">
            <div class="flex justify-between"><span>Kasir:</span><span class="text-slate-800 font-black" x-text="cashierName"></span></div>
            <div class="flex justify-between"><span>Modal Awal:</span><span class="text-slate-800 font-black" x-text="formatRupiah(initialFloat)"></span></div>
            <div class="flex justify-between"><span>Penjualan Cash:</span><span class="text-emerald-600 font-black" x-text="formatRupiah(shiftPaymentBreakdown.Cash)"></span></div>
            <div class="flex justify-between"><span>QRIS / Debit / Lain:</span><span class="text-blue-600 font-black" x-text="formatRupiah(shiftPaymentBreakdown.QRIS + shiftPaymentBreakdown.Debit + shiftPaymentBreakdown.Lainnya)"></span></div>
            <div class="flex justify-between"><span>Kas Masuk / Keluar:</span><span x-text="'+' + formatRupiah(todayCashIn) + ' / -' + formatRupiah(todayCashOut)"></span></div>
            <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-black text-slate-800">
                <span>Kas Laci Harapan:</span><span x-text="formatRupiah(expectedCash)"></span>
            </div>
        </div>

        <form @submit.prevent="handleCloseShift()" class="space-y-3">
            <div>
                <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Uang Kas Fisik Aktual (Rp)</label>
                <input type="text" required x-model="closeShiftInput.actualCash" @input="closeShiftInput.actualCash = formatInputRibuan($event.target.value)" placeholder="Masukkan nominal uang kas..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-right bg-[#FAFAFA]">
            </div>
            <div>
                <label class="text-[9px] font-bold text-slate-400 uppercase block mb-1">Catatan</label>
                <input type="text" x-model="closeShiftInput.note" placeholder="Catatan opsional..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-[#FAFAFA]">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="showCloseShiftModal = false" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold shadow-md">Tutup Shift</button>
            </div>
        </form>
    </div>
</div>

<!-- MEMBER HISTORY MODAL -->
<div x-show="selectedMemberHistory" x-cloak class="fixed inset-0 bg-slate-900/60 z-[750] flex items-center justify-center p-4" @click="selectedMemberHistory = null">
    <div class="bg-white rounded-[2rem] w-full max-w-md p-7 shadow-2xl border border-slate-100" @click.stop>
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="font-black text-slate-800 text-lg" x-text="selectedMemberHistory?.member?.name"></h3>
                <p class="text-xs font-bold text-slate-400" x-text="selectedMemberHistory?.member?.phone + ' • Total Belanja: ' + formatRupiah(selectedMemberHistory?.totalSpent || 0)"></p>
            </div>
            <button type="button" @click="selectedMemberHistory = null" class="text-slate-400 font-bold">✕</button>
        </div>
        <div class="max-h-64 overflow-y-auto space-y-2.5">
            <template x-if="(selectedMemberHistory?.orders || []).length === 0">
                <p class="text-center py-8 text-xs font-bold text-slate-400">Belum ada riwayat transaksi selesai.</p>
            </template>
            <template x-for="ord in (selectedMemberHistory?.orders || [])" :key="ord.id">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                    <div class="flex justify-between font-bold text-slate-800 mb-1">
                        <span x-text="ord.id + ' (' + (ord.date || '') + ')'"></span>
                        <span class="text-[#FF0055]" x-text="formatRupiah(ord.grandTotal)"></span>
                    </div>
                    <p class="text-[11px] text-slate-500" x-text="(ord.items || []).map(i => i.qty + 'x ' + i.name).join(', ')"></p>
                </div>
            </template>
        </div>
    </div>
</div>

<!-- VOID REQUEST MODAL -->
<div x-show="voidTarget" x-cloak class="fixed inset-0 bg-slate-900/60 z-[500] flex items-center justify-center p-4" @click="voidTarget = null">
    <div class="bg-white rounded-[2rem] w-full max-w-xs p-6 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="text-center font-black text-slate-800 text-md uppercase mb-3" x-text="'Batal ' + (voidTarget?.id || '')"></h3>
        <form @submit.prevent="submitVoidRequest()" class="space-y-4">
            <input type="text" x-model="voidReason" placeholder="Alasan Batal..." class="w-full text-center text-xs font-bold py-3 bg-[#F8FAFC] rounded-xl border border-slate-200 outline-none focus:border-[#FF0055]">
            <div class="flex gap-3">
                <button type="button" @click="voidTarget = null" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold">Kirim</button>
            </div>
        </form>
    </div>
</div>

<!-- HIGH VALUE DELETE CONFIRM -->
<div x-show="highValueDeleteTarget" x-cloak class="fixed inset-0 bg-slate-900/60 z-[800] flex items-center justify-center p-4" @click="highValueDeleteTarget = null">
    <div class="bg-white rounded-[2rem] w-full max-w-sm p-7 shadow-2xl border border-slate-100 text-center" @click.stop>
        <h3 class="font-black text-slate-800 text-base mb-2 uppercase">Hapus Item Bernilai Tinggi?</h3>
        <p class="text-xs text-slate-500 mb-5">
            <span class="font-extrabold text-slate-700 block mt-2" x-text="(highValueTargetItem?.name || '') + ' (' + (highValueTargetItem?.variant || '') + ')'"></span>
            <span class="font-black text-[#FF0055] block mt-1 text-[15px]" x-text="formatRupiah((highValueTargetItem?.price || 0) * (highValueTargetItem?.qty || 0))"></span>
        </p>
        <div class="flex gap-3">
            <button type="button" @click="highValueDeleteTarget = null" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
            <button type="button" @click="confirmRemoveHighValueItem()" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold">Hapus Item</button>
        </div>
    </div>
</div>

<!-- HELP CENTER MODAL -->
<div x-show="showHelpCenter" x-cloak class="fixed inset-0 bg-slate-900/60 z-[800] flex items-center justify-center p-4" @click="showHelpCenter = false">
    <div class="bg-white rounded-[2rem] w-full max-w-sm p-7 shadow-2xl border border-slate-100" @click.stop>
        <h3 class="text-center font-black text-slate-800 text-lg mb-4">SOP Singkat Kasir</h3>
        <div class="space-y-2.5 mb-5 text-[11px] text-slate-600">
            <div class="p-3 bg-slate-50 rounded-xl"><strong>Open Bill:</strong> Gunakan tombol <em>Open Bill</em> di keranjang untuk menyimpan transaksi tamu yang sedang treatment.</div>
            <div class="p-3 bg-slate-50 rounded-xl"><strong>Split Payment:</strong> Centang <em>Split Payment</em> di modal bayar untuk kombinasi Cash + QRIS/Debit.</div>
            <div class="p-3 bg-slate-50 rounded-xl"><strong>Stok Opname:</strong> Buka tab <em>Stok &amp; Opname</em> lalu pilih mode Opname untuk penyesuaian fisik.</div>
        </div>
        <button type="button" @click="showHelpCenter = false" class="w-full py-2.5 bg-slate-800 hover:bg-[#FF0055] text-white rounded-xl text-xs font-bold">Tutup</button>
    </div>
</div>

<!-- LOGOUT CONFIRM MODAL -->
<div x-show="showLogoutConfirm" x-cloak class="fixed inset-0 bg-slate-900/60 z-[500] flex items-center justify-center p-4" @click="showLogoutConfirm = false">
    <div class="bg-white p-7 rounded-[2rem] w-full max-w-xs shadow-2xl text-center border border-slate-100" @click.stop>
        <h2 class="text-xl font-black text-slate-800 mb-2">Keluar Sesi Kasir?</h2>
        <form method="POST" action="{{ route('logout') }}" class="flex gap-3 mt-5">
            @csrf
            <button type="button" @click="showLogoutConfirm = false" class="flex-1 py-2.5 rounded-xl text-slate-500 bg-slate-100 text-xs font-bold">Batal</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#FF0055] text-white text-xs font-bold">Keluar</button>
        </form>
    </div>
</div>
