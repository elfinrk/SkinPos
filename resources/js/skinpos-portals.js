function formatRupiah(num) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(Number(num) || 0);
}

function formatInputRibuan(val) {
    const clean = String(val ?? '').replace(/\D/g, '');
    if (!clean) return '';
    return new Intl.NumberFormat('id-ID').format(parseInt(clean, 10));
}

function parseInputRibuan(val) {
    return parseInt(String(val ?? '').replace(/\D/g, ''), 10) || 0;
}

function formatDOB(dobStr) {
    if (!dobStr) return '-';
    const parts = String(dobStr).split('-');
    if (parts.length !== 3) return dobStr;
    const [year, month, day] = parts;
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const mIndex = parseInt(month, 10) - 1;
    return `${parseInt(day, 10)} ${months[mIndex] || month} ${year}`;
}

function formatDOBInput(value) {
    const clean = String(value ?? '').replace(/\D/g, '');
    if (clean.length === 0) return '';
    if (clean.length <= 2) return clean;
    if (clean.length <= 4) return `${clean.slice(0, 2)} / ${clean.slice(2)}`;
    return `${clean.slice(0, 2)} / ${clean.slice(2, 4)} / ${clean.slice(4, 8)}`;
}

function isServiceItem(item) {
    return item && (item.type === 'Layanan' || item.type === 'Service' || item.type === 'Treatment');
}

function isProductExpired(expDateStr) {
    if (!expDateStr || expDateStr === '-' || expDateStr === '∞') return false;
    const parts = String(expDateStr).split('/');
    if (parts.length !== 3) return false;
    const day = parseInt(parts[0], 10);
    const month = parseInt(parts[1], 10) - 1;
    const year = parseInt(parts[2], 10);
    const expDate = new Date(year, month, day);
    const today = new Date();
    expDate.setHours(0, 0, 0, 0);
    today.setHours(0, 0, 0, 0);
    return today > expDate;
}

function parseOrderDate(order) {
    if (order.createdAt) {
        const d = new Date(order.createdAt);
        if (!Number.isNaN(d.getTime())) return d;
    }
    if (order.date) {
        const parts = String(order.date).split('/');
        if (parts.length === 3) {
            return new Date(Number(parts[2]), Number(parts[1]) - 1, Number(parts[0]));
        }
    }
    return new Date();
}

function playSound(type) {
    if (typeof window === 'undefined') return;
    try {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;
        const ctx = new AudioContextClass();
        if (type === 'cengkring') {
            [850, 1075, 2200].forEach((f, idx) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(f, ctx.currentTime);
                gain.gain.setValueAtTime(0.0, ctx.currentTime);
                gain.gain.linearRampToValueAtTime(0.12, ctx.currentTime + 0.01);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.55 + idx * 0.05);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.7);
            });
        } else if (type === 'alert') {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'triangle';
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.setValueAtTime(220, ctx.currentTime);
            gain.gain.setValueAtTime(0.18, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.25);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.25);
        }
    } catch {
        // Ignore audio restrictions
    }
}

function extractApiError(err, fallback = 'Terjadi kesalahan pada server.') {
    const data = err?.response?.data;
    if (data?.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && data.errors[firstKey]?.[0]) {
            return data.errors[firstKey][0];
        }
    }
    return data?.message || fallback;
}

function printOrdersReportHtml(orders, title = 'ESTHETIC ROSEREVE JAPAN') {
    const printWindow = window.open('', '_blank', 'width=850,height=650');
    if (!printWindow) return;

    const rowsHtml = orders.map((order) => {
        const badgeStyle = order.status === 'completed'
            ? 'background:#e6f4ea; color:#137333'
            : order.status === 'pending'
                ? 'background:#fef3c7; color:#b45309'
                : 'background:#fce8e6; color:#c5221f';
        const statusText = order.status === 'completed'
            ? 'Selesai'
            : order.status === 'pending'
                ? 'Open Bill'
                : order.status === 'pending_void'
                    ? 'Menunggu Batal'
                    : 'Batal';
        return `
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 10px; font-weight: bold;">${order.id}</td>
                <td style="padding: 10px;">${order.date || ''} ${order.time || ''}</td>
                <td style="padding: 10px;">${order.member ? order.member.name : (order.billLabel || 'Umum')}</td>
                <td style="padding: 10px;">${order.paymentMethod || '-'}</td>
                <td style="padding: 10px; font-weight: bold;">${formatRupiah(order.grandTotal)}</td>
                <td style="padding: 10px;">
                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; ${badgeStyle}">
                        ${statusText}
                    </span>
                    ${order.voidReason ? `<span style="font-size: 10px; color: #888; display: block; margin-top: 4px;">"${order.voidReason}"</span>` : ''}
                </td>
            </tr>
        `;
    }).join('');

    printWindow.document.write(`
        <html>
            <head>
                <title>Laporan Transaksi SkinPOS</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 36px; color: #1f2937; }
                    h1 { text-align: center; font-size: 22px; margin-bottom: 4px; }
                    .subtitle { text-align: center; color: #6b7280; font-size: 12px; margin-bottom: 24px; }
                    table { width: 100%; border-collapse: collapse; font-size: 12px; }
                    th { background: #f9fafb; padding: 10px; font-weight: bold; text-align: left; border-bottom: 2px solid #d1d5db; }
                </style>
            </head>
            <body>
                <h1>${title}</h1>
                <div class="subtitle">Laporan Transaksi Penjualan — Dicetak ${new Date().toLocaleString('id-ID')}</div>
                <table>
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Waktu</th>
                            <th>Pelanggan</th>
                            <th>Metode</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { window.close(); }, 500);
                    }
                <\/script>
            </body>
        </html>
    `);
    printWindow.document.close();
}

export function registerSkinposPortals(Alpine) {
    Alpine.data('cashierPortal', (initial) => ({
        activeTab: 'kasir',
        isSidebarOpen: true,
        inventory: initial.inventory || [],
        orders: initial.orders || [],
        members: initial.members || [],
        promos: initial.promos || [],
        cashMovements: initial.cashMovements || [],
        therapists: initial.therapists || [],
        settings: initial.settings || { clinic_name: 'Esthetic Rosereve Japan', tax_rate: 0, service_charge_rate: 0 },

        isShiftOpen: true,
        activeShiftId: initial.activeShift?.id || null,
        cashierName: initial.activeShift?.cashierName || initial.userName || 'Kasir',
        initialFloat: Number(initial.activeShift?.initialFloat || 0),
        shiftStartTime: initial.activeShift?.startTime || '',
        shiftDate: initial.activeShift?.date || '',
        openShiftInput: {
            cashierName: initial.activeShift?.cashierName || initial.userName || 'Kasir',
            initialFloat: Number(initial.activeShift?.initialFloat || 0) > 0
                ? formatInputRibuan(initial.activeShift.initialFloat)
                : '',
        },
        closeShiftInput: { actualCash: '', note: '' },
        showOpenShiftModal: false,
        showCloseShiftModal: false,

        searchQuery: '',
        selectedCategory: 'Semua',
        cart: [],
        editingOrderNumber: null,
        billLabel: '',
        selectedTherapist: '',
        memberPhone: '',
        showMemberDropdown: false,
        activeMember: null,
        voucherCodeInput: '',
        appliedVoucher: null,
        manualDiscountInput: '',

        paymentMethod: 'Cash',
        isSplitPayment: false,
        splitPayments: [
            { method: 'Cash', amount: '' },
            { method: 'QRIS', amount: '' },
        ],
        amountPaid: '',
        showPaymentModal: false,
        isProcessingOrder: false,
        showReceipt: null,

        selectedProduct: null,
        selectedVariant: null,
        highValueDeleteTarget: null,

        showCashDrawerModal: false,
        cashMovementForm: { type: 'in', amount: '', reason: '' },

        voidTarget: null,
        voidReason: '',

        newMember: { name: '', phone: '', dob: '', discount: 10 },
        dobInput: '',
        showDobPicker: false,
        dobPickerDay: '',
        dobPickerMonth: '',
        dobPickerYear: '',
        selectedMemberHistory: null,

        showHelpCenter: false,
        showLogoutConfirm: false,
        currentTime: '',
        todayText: new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }),
        toast: null,
        _toastTimer: null,

        init() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);
            setInterval(() => {
                if (!document.hidden) {
                    this.syncData();
                }
            }, 20000);

            this.$watch('dobPickerDay', () => this.syncDobFromPicker());
            this.$watch('dobPickerMonth', () => this.syncDobFromPicker());
            this.$watch('dobPickerYear', () => this.syncDobFromPicker());
            this.$watch('dobInput', (val) => {
                const parts = String(val).split(' / ');
                if (parts.length === 3 && parts[0].length === 2 && parts[1].length === 2 && parts[2].length === 4) {
                    this.newMember.dob = `${parts[2]}-${parts[1]}-${parts[0]}`;
                } else {
                    this.newMember.dob = '';
                }
            });
        },

        updateClock() {
            this.currentTime = new Date().toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            });
        },

        syncDobFromPicker() {
            if (this.dobPickerDay && this.dobPickerMonth && this.dobPickerYear) {
                this.dobInput = `${this.dobPickerDay} / ${this.dobPickerMonth} / ${this.dobPickerYear}`;
            }
        },

        async syncData() {
            try {
                const res = await window.axios.get('/api/sync');
                const d = res.data.data || {};
                this.inventory = d.inventory || [];
                this.orders = d.orders || [];
                this.members = d.members || [];
                this.promos = d.promotions || [];
                this.cashMovements = d.cashMovements || [];
                this.therapists = d.therapists || [];
                if (d.settings) this.settings = d.settings;
                if (d.activeShift) {
                    this.activeShiftId = d.activeShift.id;
                    this.cashierName = d.activeShift.cashierName;
                    this.initialFloat = Number(d.activeShift.initialFloat || 0);
                    this.shiftStartTime = d.activeShift.startTime;
                    this.shiftDate = d.activeShift.date;
                }
            } catch {
                // Silent polling fallback
            }
        },

        showToast(type, title, subtitle) {
            this.toast = { type, title, subtitle };
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => {
                this.toast = null;
            }, 3500);
        },

        formatRupiah,
        formatInputRibuan,
        parseInputRibuan,
        formatDOB,
        formatDOBInput,
        isServiceItem,

        get filteredInventory() {
            const q = this.searchQuery.toLowerCase();
            return this.inventory.filter((i) => {
                const matchSearch = i.name.toLowerCase().includes(q) || i.id.toLowerCase().includes(q);
                const matchCat = this.selectedCategory === 'Semua' || i.type === this.selectedCategory;
                return matchSearch && matchCat;
            });
        },

        get filteredMembers() {
            if (!this.memberPhone) return [];
            const q = this.memberPhone.toLowerCase().trim();
            return this.members.filter((m) => m.name.toLowerCase().includes(q) || m.phone.includes(q));
        },

        get openBills() {
            return this.orders.filter((o) => o.status === 'pending');
        },

        get hasServiceInCart() {
            return this.cart.some((c) => isServiceItem(c));
        },

        get subtotal() {
            return this.cart.reduce((s, i) => s + i.price * i.qty, 0);
        },

        get voucherDiscountAmount() {
            if (!this.appliedVoucher) return 0;
            const valStr = String(this.appliedVoucher.value);
            if (this.appliedVoucher.discount_type === 'percent' || valStr.endsWith('%')) {
                const pct = parseFloat(valStr.replace('%', '')) / 100;
                return Math.round(this.subtotal * pct);
            }
            return parseInt(valStr.replace(/\D/g, ''), 10) || 0;
        },

        get memberDiscountAmount() {
            return this.activeMember ? Math.round(this.subtotal * this.activeMember.discount) : 0;
        },

        get manualDiscountPercent() {
            const pct = Number(String(this.manualDiscountInput || '').replace(/[^\d.]/g, '')) || 0;
            return Math.min(100, Math.max(0, pct));
        },

        get manualDiscountAmount() {
            return Math.round(this.subtotal * (this.manualDiscountPercent / 100));
        },

        get discountAmount() {
            return Math.min(this.subtotal, this.memberDiscountAmount + this.voucherDiscountAmount + this.manualDiscountAmount);
        },

        get netAfterDiscount() {
            return Math.max(0, this.subtotal - this.discountAmount);
        },

        get serviceChargeAmount() {
            const rate = Number(this.settings?.service_charge_rate || 0);
            return rate > 0 ? Math.round(this.netAfterDiscount * (rate / 100)) : 0;
        },

        get taxAmount() {
            const rate = Number(this.settings?.tax_rate || 0);
            return rate > 0 ? Math.round((this.netAfterDiscount + this.serviceChargeAmount) * (rate / 100)) : 0;
        },

        get grandTotal() {
            return this.netAfterDiscount + this.serviceChargeAmount + this.taxAmount;
        },

        get splitPaidTotal() {
            return this.splitPayments.reduce((s, p) => s + parseInputRibuan(p.amount), 0);
        },

        get pendingCount() {
            return this.orders.filter((o) => o.status === 'pending').length;
        },

        get completedCount() {
            return this.orders.filter((o) => o.status === 'completed').length;
        },

        get activeShiftDateStr() {
            if (this.shiftDate) return this.shiftDate;
            const today = new Date();
            return `${String(today.getDate()).padStart(2, '0')}/${String(today.getMonth() + 1).padStart(2, '0')}/${today.getFullYear()}`;
        },

        get shiftPaymentBreakdown() {
            const list = this.orders.filter((o) => {
                if (o.status !== 'completed') return false;
                if (this.activeShiftId && o.shiftId) {
                    return o.shiftId === this.activeShiftId;
                }
                return !o.date || o.date === this.activeShiftDateStr;
            });
            const totals = { Cash: 0, QRIS: 0, Debit: 0, Lainnya: 0 };
            list.forEach((o) => {
                if (Array.isArray(o.payments) && o.payments.length > 0) {
                    o.payments.forEach((p) => {
                        const k = totals[p.method] !== undefined ? p.method : 'Lainnya';
                        totals[k] += Number(p.amount || 0);
                    });
                } else {
                    const k = totals[o.paymentMethod] !== undefined ? o.paymentMethod : 'Lainnya';
                    totals[k] += Number(o.grandTotal || 0);
                }
            });
            return totals;
        },

        get todayCashIn() {
            return this.cashMovements
                .filter((m) => m.type === 'in' && (!this.activeShiftId || !m.shiftId || m.shiftId === this.activeShiftId))
                .reduce((s, m) => s + Number(m.amount || 0), 0);
        },

        get todayCashOut() {
            return this.cashMovements
                .filter((m) => m.type === 'out' && (!this.activeShiftId || !m.shiftId || m.shiftId === this.activeShiftId))
                .reduce((s, m) => s + Number(m.amount || 0), 0);
        },

        get todayCashSales() {
            return this.shiftPaymentBreakdown.Cash;
        },

        get expectedCash() {
            return this.initialFloat + this.todayCashSales + this.todayCashIn - this.todayCashOut;
        },

        async handleOpenShift() {
            const name = (this.openShiftInput.cashierName || this.cashierName || 'Kasir').trim();
            const startingCash = parseInputRibuan(this.openShiftInput.initialFloat || '0');
            try {
                const res = await window.axios.post('/api/shifts/open', {
                    cashier_name: name,
                    starting_cash: startingCash,
                });
                const shift = res.data.data;
                this.activeShiftId = shift.id;
                this.cashierName = shift.cashierName;
                this.initialFloat = shift.initialFloat;
                this.shiftStartTime = shift.startTime;
                this.shiftDate = shift.date;
                this.showOpenShiftModal = false;
                this.showToast('success', 'Modal Shift Diperbarui', `Kasir ${this.cashierName} • Modal ${formatRupiah(this.initialFloat)}`);
            } catch (err) {
                this.showToast('error', 'Gagal Mengatur Modal', extractApiError(err));
            }
        },

        async handleCloseShift() {
            const actualCash = parseInputRibuan(this.closeShiftInput.actualCash);
            try {
                const res = await window.axios.post('/api/shifts/close', {
                    actual_cash: actualCash,
                    notes: this.closeShiftInput.note || 'Tutup shift normal',
                });
                const saved = res.data.data;
                await this.syncData();
                this.showCloseShiftModal = false;
                this.openShiftInput = { cashierName: this.cashierName, initialFloat: '' };
                this.closeShiftInput = { actualCash: '', note: '' };
                this.showToast('info', 'Shift Ditutup', `Laporan shift disimpan. Selisih: ${formatRupiah(saved.discrepancy)}`);
            } catch (err) {
                this.showToast('error', 'Gagal Tutup Shift', extractApiError(err));
            }
        },

        async handleAddCashMovement() {
            const amount = parseInputRibuan(this.cashMovementForm.amount);
            if (!amount || !this.cashMovementForm.reason.trim()) {
                return this.showToast('error', 'Data Kurang', 'Isi nominal dan keterangan kas.');
            }
            try {
                await window.axios.post('/api/cash-movements', {
                    type: this.cashMovementForm.type,
                    amount,
                    reason: this.cashMovementForm.reason.trim(),
                    cashier_name: this.cashierName || null,
                });
                await this.syncData();
                this.cashMovementForm = { type: 'in', amount: '', reason: '' };
                this.showToast('success', 'Kas Dicatat', 'Mutasi kas laci berhasil disimpan.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        handleProductClick(item) {
            if (!isServiceItem(item) && isProductExpired(item.exp)) {
                this.showToast('error', 'Produk Kadaluwarsa!', `${item.name} sudah kadaluwarsa dan tidak boleh ditransaksikan.`);
                playSound('alert');
                return;
            }
            if (!isServiceItem(item) && item.stock <= 0) {
                this.showToast('error', 'Stok Habis!', `${item.name} tidak tersedia.`);
                playSound('alert');
                return;
            }
            if (Array.isArray(item.variants) && item.variants.length > 0) {
                this.selectedProduct = item;
                this.selectedVariant = item.variants[0];
            } else {
                this.processAddToCart(item, 'Normal', item.price);
            }
        },

        processAddToCart(item, variantName, variantPrice) {
            const unitPrice = Number(variantPrice ?? item.price);
            const cartId = `${item.id}-${variantName}`;
            const existing = this.cart.find((c) => c.cartId === cartId);
            if (existing) {
                if (!isServiceItem(item) && existing.qty >= item.stock) {
                    this.showToast('error', 'Batas Stok', 'Stok fisik tidak mencukupi.');
                    playSound('alert');
                    return;
                }
                existing.qty += 1;
            } else {
                this.cart.unshift({
                    ...item,
                    price: unitPrice,
                    cartId,
                    variant: variantName,
                    qty: 1,
                    note: '',
                });
            }
            this.selectedProduct = null;
            this.selectedVariant = null;
        },

        updateCartItemQty(cartId, newQty, originalId) {
            if (newQty <= 0) return this.handleRemoveFromCart(cartId);
            const itemInInv = this.inventory.find((i) => i.id === originalId);
            if (!itemInInv) return this.showToast('error', 'Error', 'Item tidak ditemukan di inventaris.');
            if (!isServiceItem(itemInInv) && newQty > itemInInv.stock) {
                return this.showToast('error', 'Batas Stok', 'Stok tidak mencukupi.');
            }
            const target = this.cart.find((c) => c.cartId === cartId);
            if (target) target.qty = newQty;
        },

        handleRemoveFromCart(cartId) {
            const item = this.cart.find((c) => c.cartId === cartId);
            if (item && item.price * item.qty >= 300000) {
                this.highValueDeleteTarget = cartId;
                return;
            }
            this.cart = this.cart.filter((c) => c.cartId !== cartId);
        },

        get highValueTargetItem() {
            return this.cart.find((c) => c.cartId === this.highValueDeleteTarget) || null;
        },

        confirmRemoveHighValueItem() {
            if (this.highValueDeleteTarget) {
                this.cart = this.cart.filter((c) => c.cartId !== this.highValueDeleteTarget);
                this.highValueDeleteTarget = null;
                this.showToast('info', 'Terhapus', 'Item bernilai tinggi telah dihapus.');
            }
        },

        selectMember(m) {
            this.activeMember = m;
            this.memberPhone = m.name;
            this.showMemberDropdown = false;
            this.showToast('success', 'Anggota VIP Aktif', `${m.name} (${m.phone})`);
        },

        applyVoucher() {
            const code = this.voucherCodeInput.trim().toUpperCase();
            if (!code) return;
            const matched = this.promos.find((p) => p.id === code && p.status === 'Active');
            if (!matched) {
                return this.showToast('error', 'Gagal', 'Kode voucher tidak valid atau tidak aktif.');
            }
            if (matched.min_purchase > 0 && this.subtotal < matched.min_purchase) {
                return this.showToast('error', 'Syarat Promo', `Minimal belanja ${formatRupiah(matched.min_purchase)} untuk promo ini.`);
            }
            this.appliedVoucher = matched;
            this.voucherCodeInput = '';
            this.showToast('success', 'Voucher Diterapkan', matched.name);
        },

        loadOpenBillToCart(order) {
            this.cart = (order.items || []).map((it) => ({
                ...it,
                cartId: it.cartId || `${it.id}-${it.variant || 'Normal'}`,
            }));
            this.editingOrderNumber = order.id;
            this.billLabel = order.billLabel || '';
            this.selectedTherapist = order.therapistName || '';
            if (order.member) {
                this.activeMember = order.member;
                this.memberPhone = order.member.name;
            } else {
                this.activeMember = null;
                this.memberPhone = '';
            }
            this.activeTab = 'kasir';
            this.showToast('info', 'Open Bill Dimuat', `Melanjutkan transaksi ${order.id}.`);
        },

        resetCartState() {
            this.cart = [];
            this.editingOrderNumber = null;
            this.billLabel = '';
            this.selectedTherapist = '';
            this.activeMember = null;
            this.appliedVoucher = null;
            this.voucherCodeInput = '';
            this.manualDiscountInput = '';
            this.memberPhone = '';
            this.amountPaid = '';
            this.isSplitPayment = false;
            this.splitPayments = [
                { method: 'Cash', amount: '' },
                { method: 'QRIS', amount: '' },
            ];
        },

        async handleHoldOrder() {
            if (this.cart.length === 0 || this.isProcessingOrder) return;
            this.isProcessingOrder = true;
            try {
                const res = await window.axios.post('/api/orders', {
                    existing_order_number: this.editingOrderNumber,
                    status: 'pending',
                    bill_label: this.billLabel || (this.activeMember ? this.activeMember.name : 'Open Bill'),
                    therapist_name: this.selectedTherapist || null,
                    items: this.cart.map((c) => ({
                        id: c.id,
                        name: c.name,
                        price: c.price,
                        qty: c.qty,
                        variant: c.variant,
                        note: c.note || '',
                    })),
                    member_phone: this.activeMember ? this.activeMember.phone : null,
                    voucher_code: this.appliedVoucher ? this.appliedVoucher.id : null,
                    manual_discount_percent: this.manualDiscountPercent,
                    manual_discount_amount: this.manualDiscountAmount,
                    cashier_name: this.cashierName || null,
                });
                const saved = res.data.data;
                await this.syncData();
                this.resetCartState();
                this.showToast('info', 'Open Bill Disimpan', `Bill ${saved.id} masuk ke daftar tunggu.`);
            } catch (err) {
                this.showToast('error', 'Gagal Simpan Open Bill', extractApiError(err));
            } finally {
                this.isProcessingOrder = false;
            }
        },

        async cancelOpenBill(orderId) {
            if (!confirm(`Batalkan Open Bill ${orderId}? Stok item akan dikembalikan.`)) return;
            try {
                await window.axios.delete(`/api/orders/${orderId}/open-bill`);
                await this.syncData();
                if (this.editingOrderNumber === orderId) {
                    this.resetCartState();
                }
                this.showToast('info', 'Open Bill Dibatalkan', `Bill ${orderId} dibatalkan dan stok dikembalikan.`);
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        addSplitRow() {
            this.splitPayments.push({ method: 'Debit', amount: '' });
        },

        removeSplitRow(idx) {
            if (this.splitPayments.length > 2) {
                this.splitPayments.splice(idx, 1);
            }
        },

        async handleCheckout() {
            if (this.cart.length === 0 || this.isProcessingOrder) return;

            let payloadPayments = null;
            let parsedPaid = parseInputRibuan(this.amountPaid);

            if (this.isSplitPayment) {
                payloadPayments = this.splitPayments
                    .map((p) => ({ method: p.method, amount: parseInputRibuan(p.amount) }))
                    .filter((p) => p.amount > 0);
                const sumSplit = payloadPayments.reduce((s, p) => s + p.amount, 0);
                if (payloadPayments.length === 0 || sumSplit < this.grandTotal) {
                    return this.showToast('error', 'Split Payment Kurang', 'Total pembayaran split masih kurang dari tagihan.');
                }
                parsedPaid = sumSplit;
            }

            this.showPaymentModal = false;
            this.isProcessingOrder = true;

            try {
                const res = await window.axios.post('/api/orders', {
                    existing_order_number: this.editingOrderNumber,
                    status: 'completed',
                    bill_label: this.billLabel || null,
                    therapist_name: this.selectedTherapist || null,
                    items: this.cart.map((c) => ({
                        id: c.id,
                        name: c.name,
                        price: c.price,
                        qty: c.qty,
                        variant: c.variant,
                        note: c.note || '',
                    })),
                    member_phone: this.activeMember ? this.activeMember.phone : null,
                    voucher_code: this.appliedVoucher ? this.appliedVoucher.id : null,
                    manual_discount_percent: this.manualDiscountPercent,
                    manual_discount_amount: this.manualDiscountAmount,
                    payment_method: this.isSplitPayment ? 'Split' : this.paymentMethod,
                    payments: payloadPayments,
                    amount_paid: this.isSplitPayment
                        ? parsedPaid
                        : (this.paymentMethod === 'Cash' ? (parsedPaid || this.grandTotal) : this.grandTotal),
                    cashier_name: this.cashierName || null,
                });

                const newOrder = res.data.data;
                await this.syncData();
                this.resetCartState();
                this.showToast('success', 'Pembayaran Sukses', `Transaksi ${newOrder.id} berhasil.`);
                playSound('cengkring');
                this.showReceipt = newOrder;
            } catch (err) {
                this.showToast('error', 'Pembayaran Gagal', extractApiError(err));
            } finally {
                this.isProcessingOrder = false;
            }
        },

        handlePrintReceipt(order) {
            const printWindow = window.open('', '_blank', 'width=320,height=640');
            if (!printWindow) return;

            const itemsHtml = (order.items || []).map((c) => `
                <div style="border-bottom: 1px dashed #eee; padding-bottom: 4px; margin-bottom: 4px;">
                    <div style="display:flex; justify-content:space-between; font-weight:bold;">
                        <span>${c.qty}x ${c.name} (${c.variant || 'Normal'})</span>
                        <span>${formatRupiah(c.price * c.qty)}</span>
                    </div>
                    ${c.note ? `<div style="font-size:9px; color:#555; font-style:italic;">* Catatan: ${c.note}</div>` : ''}
                </div>
            `).join('');

            const discountHtml = order.discountAmount > 0 ? `
                <div style="display:flex; justify-content:space-between; font-weight:bold; margin-top:6px; color:#10b981;">
                    <span>Diskon</span>
                    <span>-${formatRupiah(order.discountAmount)}</span>
                </div>
            ` : '';

            const serviceHtml = order.serviceChargeAmount > 0 ? `
                <div style="display:flex; justify-content:space-between; font-size:10px;">
                    <span>Service Charge</span>
                    <span>${formatRupiah(order.serviceChargeAmount)}</span>
                </div>
            ` : '';

            const taxHtml = order.taxAmount > 0 ? `
                <div style="display:flex; justify-content:space-between; font-size:10px;">
                    <span>Pajak (PPN)</span>
                    <span>${formatRupiah(order.taxAmount)}</span>
                </div>
            ` : '';

            const paymentsHtml = Array.isArray(order.payments) && order.payments.length > 1
                ? order.payments.map((p) => `
                    <div style="display:flex; justify-content:space-between; font-size:10px;">
                        <span>${p.method}</span>
                        <span>${formatRupiah(p.amount)}</span>
                    </div>
                `).join('')
                : '';

            printWindow.document.write(`
                <html>
                    <head>
                        <title>Struk Pembayaran - ${order.id}</title>
                        <style>
                            body { font-family: 'Courier New', monospace; padding: 20px; width: 280px; font-size: 11px; line-height: 1.4; color: #000; }
                            .header { text-align: center; font-weight: bold; margin-bottom: 12px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
                            .footer { text-align: center; margin-top: 16px; border-top: 1px dashed #000; padding-top: 10px; font-size: 10px; }
                        </style>
                    </head>
                    <body>
                        <div class="header">
                            ${(this.settings?.clinic_name || 'ESTHETIC ROSEREVE JAPAN').toUpperCase()}<br>
                            No. Struk: ${order.id}<br>
                            Waktu: ${order.date || ''} ${order.time || ''}<br>
                            Metode: ${order.paymentMethod || ''}
                            ${order.therapistName ? `<br>Terapis: ${order.therapistName}` : ''}
                        </div>
                        <div>${itemsHtml}</div>
                        ${discountHtml}
                        ${serviceHtml}
                        ${taxHtml}
                        <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:12px; border-top:1px dashed #000; margin-top:8px; padding-top:8px;">
                            <span>TOTAL</span>
                            <span>${formatRupiah(order.grandTotal)}</span>
                        </div>
                        ${paymentsHtml}
                        ${order.amountPaid !== null ? `
                            <div style="margin-top:6px; border-top:1px dashed #ccc; padding-top:4px; font-size:10px;">
                                <div style="display:flex; justify-content:space-between;"><span>Dibayar</span><span>${formatRupiah(order.amountPaid)}</span></div>
                                <div style="display:flex; justify-content:space-between; font-weight:bold;"><span>Kembalian</span><span>${formatRupiah(order.changeDue || 0)}</span></div>
                            </div>
                        ` : ''}
                        <div class="footer">
                            Terima kasih atas kunjungan Anda!<br>
                            SkinPOS System
                        </div>
                        <script>
                            window.onload = function() {
                                window.print();
                                setTimeout(function() { window.close(); }, 500);
                            }
                        <\/script>
                    </body>
                </html>
            `);
            printWindow.document.close();
        },

        openVoidModal(order) {
            this.voidTarget = order;
            this.voidReason = '';
        },

        async submitVoidRequest() {
            if (!this.voidReason.trim()) {
                return this.showToast('error', 'Data Diperlukan', 'Alasan pembatalan harus diisi.');
            }
            try {
                await window.axios.post(`/api/orders/${this.voidTarget.id}/request-void`, {
                    reason: this.voidReason.trim(),
                });
                await this.syncData();
                this.voidTarget = null;
                this.showToast('success', 'Request Terkirim', 'Permintaan void telah dikirim, menunggu ACC Manager.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async handleAddMember() {
            if (!this.newMember.name || !this.newMember.phone || !this.newMember.dob) {
                return this.showToast('error', 'Data Tidak Lengkap', 'Nama, No. HP, dan Tanggal Lahir wajib diisi.');
            }
            try {
                await window.axios.post('/api/members', {
                    name: this.newMember.name,
                    phone: this.newMember.phone,
                    dob: this.newMember.dob,
                    discount: Number(this.newMember.discount),
                });
                await this.syncData();
                this.newMember = { name: '', phone: '', dob: '', discount: 10 };
                this.dobInput = '';
                this.dobPickerDay = '';
                this.dobPickerMonth = '';
                this.dobPickerYear = '';
                this.showToast('success', 'Berhasil', 'Data Anggota VIP berhasil ditambahkan.');
            } catch (err) {
                this.showToast('error', 'Gagal Simpan Member', extractApiError(err));
            }
        },

        openMemberHistory(member) {
            const memberOrders = this.orders.filter((o) => o.status === 'completed' && o.member && o.member.phone === member.phone);
            const totalSpent = memberOrders.reduce((s, o) => s + Number(o.grandTotal || 0), 0);
            this.selectedMemberHistory = {
                member,
                orders: memberOrders,
                totalSpent,
            };
        },
    }));

    Alpine.data('managerPortal', (initial) => ({
        activeTab: 'dashboard',
        dateFilter: 'today',
        isSidebarOpen: true,
        orders: initial.orders || [],
        inventory: initial.inventory || [],
        stockLogs: initial.stockLogs || [],
        shiftReports: initial.shiftReports || [],
        cashMovements: initial.cashMovements || [],
        therapists: initial.therapists || [],
        settings: initial.settings || { clinic_name: 'Esthetic Rosereve Japan', clinic_address: '', tax_rate: 0, service_charge_rate: 0, therapist_commission_rate: 10 },
        staff: initial.staff || [],

        itemForm: { isEditing: false, sku: '', name: '', type: 'Produk', price: '', cost_price: '', stock: '', exp: '', travelPrice: '' },
        stockType: 'masuk',
        stockInput: { id: '', qty: '', physicalStock: '', reason: 'rusak', supplierName: '', expDate: '' },
        showStockExpPicker: false,
        stockExpDay: '',
        stockExpMonth: '',
        stockExpYear: String(new Date().getFullYear()),
        therapistForm: { name: '', specialty: '', commission_rate: 10 },
        staffForm: { name: '', username: '', role: 'Cashier', password: '' },

        voidPromptTarget: null,
        voidReasonInput: 'Dibatalkan sepihak oleh Manager',
        showHelpCenter: false,
        showLogoutConfirm: false,
        toast: null,
        _toastTimer: null,

        init() {
            setInterval(() => {
                if (!document.hidden) {
                    this.syncData();
                }
            }, 20000);

            this.$watch('stockExpDay', () => this.syncStockExpFromPicker());
            this.$watch('stockExpMonth', () => this.syncStockExpFromPicker());
            this.$watch('stockExpYear', () => this.syncStockExpFromPicker());
        },

        syncStockExpFromPicker() {
            if (this.stockExpDay && this.stockExpMonth && this.stockExpYear) {
                this.stockInput.expDate = `${this.stockExpDay}/${this.stockExpMonth}/${this.stockExpYear}`;
            } else {
                this.stockInput.expDate = '';
            }
        },

        async syncData() {
            try {
                const res = await window.axios.get('/api/sync');
                const d = res.data.data || {};
                this.orders = d.orders || [];
                this.inventory = d.inventory || [];
                this.stockLogs = d.stockLogs || [];
                this.shiftReports = d.shifts || [];
                this.cashMovements = d.cashMovements || [];
                this.therapists = d.therapists || [];
                if (d.settings) this.settings = d.settings;
                if (d.staff) this.staff = d.staff;
            } catch {
                // Silent polling fallback
            }
        },

        showToast(type, title, subtitle) {
            this.toast = { type, title, subtitle };
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => {
                this.toast = null;
            }, 3000);
        },

        formatRupiah,
        isServiceItem,

        get filteredOrdersByDate() {
            if (this.dateFilter === 'all') return this.orders;
            const now = new Date();
            const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            const startOfWeek = new Date(startOfToday);
            startOfWeek.setDate(startOfToday.getDate() - 7);
            const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);

            return this.orders.filter((o) => {
                const d = parseOrderDate(o);
                const dDay = new Date(d.getFullYear(), d.getMonth(), d.getDate());
                if (this.dateFilter === 'today') return dDay.getTime() === startOfToday.getTime();
                if (this.dateFilter === 'week') return dDay >= startOfWeek;
                if (this.dateFilter === 'month') return dDay >= startOfMonth;
                return true;
            });
        },

        get completedOrders() {
            return this.filteredOrdersByDate.filter((o) => o.status === 'completed');
        },

        get voidedOrders() {
            return this.filteredOrdersByDate.filter((o) => o.status === 'voided');
        },

        get pendingOrders() {
            return this.orders.filter((o) => o.status === 'pending');
        },

        get voidRequests() {
            return this.orders.filter((o) => o.status === 'pending_void');
        },

        get activeQueue() {
            return [...this.pendingOrders, ...this.voidRequests];
        },

        get historyOrders() {
            return [...this.completedOrders, ...this.voidedOrders];
        },

        get totalRevenue() {
            return this.completedOrders.reduce((s, o) => s + (o.grandTotal || 0), 0);
        },

        get paymentBreakdown() {
            const totals = { Cash: 0, QRIS: 0, Debit: 0, Lainnya: 0 };
            this.completedOrders.forEach((o) => {
                if (Array.isArray(o.payments) && o.payments.length > 0) {
                    o.payments.forEach((p) => {
                        const k = totals[p.method] !== undefined ? p.method : 'Lainnya';
                        totals[k] += Number(p.amount || 0);
                    });
                } else {
                    const k = totals[o.paymentMethod] !== undefined ? o.paymentMethod : 'Lainnya';
                    totals[k] += Number(o.grandTotal || 0);
                }
            });
            return totals;
        },

        get totalTaxCollected() {
            return this.completedOrders.reduce((s, o) => s + Number(o.taxAmount || 0) + Number(o.serviceChargeAmount || 0), 0);
        },

        get totalDiscountsGiven() {
            return this.completedOrders.reduce((s, o) => s + Number(o.discountAmount || 0), 0);
        },

        get totalCost() {
            return this.completedOrders.reduce((s, o) => s + (o.totalCost || 0), 0);
        },

        get grossProfit() {
            return this.totalRevenue - this.totalCost;
        },

        get grossMarginPercent() {
            return this.totalRevenue > 0 ? Math.round((this.grossProfit / this.totalRevenue) * 100) : 0;
        },

        get therapistCommissions() {
            const map = {};
            this.completedOrders.forEach((o) => {
                if (o.therapistName) {
                    if (!map[o.therapistName]) {
                        map[o.therapistName] = { name: o.therapistName, count: 0, commission: 0 };
                    }
                    map[o.therapistName].count += 1;
                    map[o.therapistName].commission += Number(o.therapistCommission || 0);
                }
            });
            return Object.values(map);
        },

        get productRev() {
            return this.completedOrders.reduce((sum, o) => {
                const factor = o.member ? (1 - o.member.discount) : 1;
                return sum + (o.items || [])
                    .filter((it) => !isServiceItem(it))
                    .reduce((s, it) => s + it.price * it.qty * factor, 0);
            }, 0);
        },

        get serviceRev() {
            return Math.max(0, this.totalRevenue - this.productRev);
        },

        get vipSales() {
            return this.completedOrders.filter((o) => o.member).reduce((s, o) => s + (o.grandTotal || 0), 0);
        },

        get umumSales() {
            return Math.max(0, this.totalRevenue - this.vipSales);
        },

        get vipOrderCount() {
            return this.completedOrders.filter((o) => o.member).length;
        },

        get umumOrderCount() {
            return Math.max(0, this.completedOrders.length - this.vipOrderCount);
        },

        get opnameSelectedItem() {
            return this.inventory.find((i) => i.id === this.stockInput.id) || null;
        },

        get aov() {
            return this.completedOrders.length > 0 ? Math.round(this.totalRevenue / this.completedOrders.length) : 0;
        },

        get topProducts() {
            return [...this.inventory]
                .filter((i) => (i.sold || 0) > 0)
                .sort((a, b) => (b.sold || 0) - (a.sold || 0))
                .slice(0, 5);
        },

        get criticalStockItems() {
            return this.inventory.filter((i) => !isServiceItem(i) && i.stock < 5);
        },

        get totalStockIn() {
            return this.stockLogs.filter((l) => l.type === 'masuk').reduce((s, l) => s + (Number(l.qty) || 0), 0);
        },

        get totalStockOut() {
            return this.stockLogs.filter((l) => l.type === 'keluar').reduce((s, l) => s + (Number(l.qty) || 0), 0);
        },

        async handleStockMutation() {
            if (!this.stockInput.id) {
                return this.showToast('error', 'Error', 'Silakan pilih item produk.');
            }
            if (this.stockType === 'opname') {
                if (this.stockInput.physicalStock === '' || Number(this.stockInput.physicalStock) < 0) {
                    return this.showToast('error', 'Error', 'Masukkan stok fisik aktual untuk opname.');
                }
            } else if (!this.stockInput.qty || Number(this.stockInput.qty) <= 0) {
                return this.showToast('error', 'Error', 'Jumlah mutasi stok tidak valid.');
            }

            try {
                await window.axios.post('/api/inventory/mutate', {
                    sku: this.stockInput.id,
                    type: this.stockType,
                    qty: this.stockType === 'opname' ? null : Number(this.stockInput.qty),
                    physical_stock: this.stockType === 'opname' ? Number(this.stockInput.physicalStock) : null,
                    reason: this.stockType === 'keluar' ? this.stockInput.reason : (this.stockType === 'opname' ? 'Stok Opname' : 'restock'),
                    supplier_name: this.stockType === 'masuk' ? (this.stockInput.supplierName || null) : null,
                    exp_date: this.stockType === 'masuk' ? this.stockInput.expDate : null,
                });
                await this.syncData();
                this.stockInput = { id: '', qty: '', physicalStock: '', reason: 'rusak', supplierName: '', expDate: '' };
                this.stockExpDay = '';
                this.stockExpMonth = '';
                this.stockExpYear = String(new Date().getFullYear());
                this.showToast('success', 'Tersimpan', 'Mutasi stok & audit log berhasil diperbarui.');
            } catch (err) {
                this.showToast('error', 'Gagal Update Stok', extractApiError(err));
            }
        },

        editItem(item) {
            const travel = (item.variants || []).find((v) => v.name.toLowerCase().includes('travel'));
            this.itemForm = {
                isEditing: true,
                sku: item.sku,
                name: item.name,
                type: item.type,
                price: String(item.price),
                cost_price: String(item.cost_price || 0),
                stock: String(item.stock),
                exp: item.exp || '-',
                travelPrice: travel ? String(travel.price) : '',
            };
        },

        resetItemForm() {
            this.itemForm = { isEditing: false, sku: '', name: '', type: 'Produk', price: '', cost_price: '', stock: '', exp: '', travelPrice: '' };
        },

        async saveItem() {
            const variants = this.itemForm.travelPrice && Number(this.itemForm.travelPrice) > 0
                ? [
                    { name: 'Normal', price: Number(this.itemForm.price) },
                    { name: 'Travel Size', price: Number(this.itemForm.travelPrice) },
                ]
                : null;

            const payload = {
                sku: this.itemForm.sku,
                name: this.itemForm.name,
                type: this.itemForm.type,
                price: Number(this.itemForm.price),
                cost_price: Number(this.itemForm.cost_price || 0),
                stock: this.itemForm.type === 'Layanan' ? 999 : Number(this.itemForm.stock || 0),
                exp: this.itemForm.type === 'Layanan' ? '-' : (this.itemForm.exp || '-'),
                variants,
            };

            try {
                if (this.itemForm.isEditing) {
                    await window.axios.put(`/api/inventory/${this.itemForm.sku}`, payload);
                    this.showToast('success', 'Item Diperbarui', `${payload.name} berhasil disimpan.`);
                } else {
                    await window.axios.post('/api/inventory', payload);
                    this.showToast('success', 'Item Ditambahkan', `${payload.name} berhasil ditambahkan.`);
                }
                await this.syncData();
                this.resetItemForm();
            } catch (err) {
                this.showToast('error', 'Gagal Simpan Item', extractApiError(err));
            }
        },

        async deleteItem(sku) {
            if (!confirm(`Hapus item ${sku} dari katalog?`)) return;
            try {
                await window.axios.delete(`/api/inventory/${sku}`);
                await this.syncData();
                this.showToast('info', 'Item Dihapus', `SKU ${sku} dihapus.`);
            } catch (err) {
                this.showToast('error', 'Gagal Hapus', extractApiError(err));
            }
        },

        async saveSettings() {
            try {
                await window.axios.put('/api/settings', this.settings);
                await this.syncData();
                this.showToast('success', 'Pengaturan Disimpan', 'Pajak & profil klinik berhasil diperbarui.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async addTherapist() {
            try {
                await window.axios.post('/api/therapists', this.therapistForm);
                await this.syncData();
                this.therapistForm = { name: '', specialty: '', commission_rate: 10 };
                this.showToast('success', 'Terapis Ditambahkan', 'Data terapis aktif di POS kasir.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async deleteTherapist(id) {
            try {
                await window.axios.delete(`/api/therapists/${id}`);
                await this.syncData();
                this.showToast('info', 'Terapis Dihapus', 'Data terapis dihapus.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async addStaff() {
            try {
                await window.axios.post('/api/staff', this.staffForm);
                await this.syncData();
                this.staffForm = { name: '', username: '', role: 'Cashier', password: '' };
                this.showToast('success', 'Akun Dibuat', 'Karyawan baru bisa langsung login.');
            } catch (err) {
                this.showToast('error', 'Gagal Buat Akun', extractApiError(err));
            }
        },

        async toggleStaff(id) {
            try {
                await window.axios.patch(`/api/staff/${id}/toggle`);
                await this.syncData();
                this.showToast('info', 'Status Diubah', 'Status aktif karyawan diperbarui.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async deleteStaff(id) {
            if (!confirm('Hapus akun karyawan ini?')) return;
            try {
                await window.axios.delete(`/api/staff/${id}`);
                await this.syncData();
                this.showToast('info', 'Akun Dihapus', 'Karyawan dihapus dari sistem.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        openForceVoid(orderId) {
            this.voidPromptTarget = orderId;
            this.voidReasonInput = 'Dibatalkan sepihak oleh Manager';
        },

        async submitForceVoid() {
            if (!this.voidPromptTarget) return;
            try {
                await window.axios.post(`/api/orders/${this.voidPromptTarget}/force-void`, {
                    reason: this.voidReasonInput,
                });
                await this.syncData();
                this.voidPromptTarget = null;
                this.showToast('success', 'Pesanan Dibatalkan', 'Status diubah menjadi Batal dan stok dikembalikan.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async handleAccVoid(orderId) {
            try {
                await window.axios.post(`/api/orders/${orderId}/approve-void`);
                await this.syncData();
                this.showToast('success', 'Permintaan Disetujui', 'Pesanan resmi dibatalkan dan stok telah kembali.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async handleRejectVoid(orderId) {
            try {
                await window.axios.post(`/api/orders/${orderId}/reject-void`);
                await this.syncData();
                this.showToast('warning', 'Permintaan Ditolak', 'Pesanan dikembalikan ke antrean Kasir.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        handleExportPDF() {
            if (this.historyOrders.length === 0) return this.showToast('error', 'Data Kosong', 'Belum ada transaksi untuk dicetak.');
            printOrdersReportHtml(this.historyOrders, this.settings?.clinic_name || 'ESTHETIC ROSEREVE JAPAN');
            this.showToast('success', 'Print PDF', 'Tab cetak laporan telah dibuka.');
        },

        handleExportExcel() {
            const allHistory = this.historyOrders;
            if (allHistory.length === 0) return this.showToast('error', 'Data Kosong', 'Belum ada transaksi untuk diexport.');
            let csvContent = 'data:text/csv;charset=utf-8,ID Pesanan,Tanggal,Waktu,Pelanggan,Metode,Subtotal,Diskon,Pajak,Nilai Tagihan,HPP,Laba Kotor,Status,Keterangan\n';
            allHistory.forEach((order) => {
                const memberName = order.member ? order.member.name : 'Umum';
                const status = order.status === 'completed' ? 'Selesai' : 'Batal';
                const reason = order.voidReason ? `"${String(order.voidReason).replace(/"/g, '""')}"` : '';
                const profit = (order.grandTotal || 0) - (order.totalCost || 0);
                csvContent += `${order.id},${order.date || ''},${order.time || ''},${memberName},${order.paymentMethod || ''},${order.subtotal},${order.discountAmount},${order.taxAmount || 0},${order.grandTotal},${order.totalCost || 0},${profit},${status},${reason}\n`;
            });
            const link = document.createElement('a');
            link.setAttribute('href', encodeURI(csvContent));
            link.setAttribute('download', `Laporan_Transaksi_SkinPOS_${new Date().toISOString().slice(0, 10)}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            this.showToast('success', 'Export Excel', 'File Excel (.csv) berhasil diunduh.');
        },
    }));

    Alpine.data('marketingPortal', (initial) => ({
        activeTab: 'analytics',
        isSidebarOpen: true,
        promos: initial.promos || [],
        inventory: initial.inventory || [],
        members: initial.members || [],
        orders: initial.orders || [],

        newPromo: { name: '', type: 'Discount', discount_type: 'percent', value: '', min_purchase: '', valid_until: '', quota: '' },
        promoFilter: 'all',
        broadcastSegment: 'all',
        selectedPromoCode: (initial.promos && initial.promos.find((p) => p.status === 'Active')?.id) || (initial.promos?.[0]?.id || ''),
        campaignMessage: 'Nikmati perawatan dan produk terbaik dari Esthetic Rosereve Japan bulan ini. Yuk reservasi jadwal Anda sekarang!',
        sentWaPhones: [],
        showAddMemberModal: false,
        newMember: { name: '', phone: '', dob: '', discount: 10 },
        selectedMemberDetail: null,
        showLogoutConfirm: false,
        toast: null,
        _toastTimer: null,

        init() {
            setInterval(() => {
                if (!document.hidden) {
                    this.syncData();
                }
            }, 20000);
        },

        async syncData() {
            try {
                const res = await window.axios.get('/api/sync');
                const d = res.data.data || {};
                this.inventory = d.inventory || [];
                this.members = d.members || [];
                this.promos = d.promotions || [];
                this.orders = d.orders || [];
                if (!this.selectedPromoCode && this.promos.length > 0) {
                    this.selectedPromoCode = (this.promos.find((p) => p.status === 'Active') || this.promos[0]).id;
                }
            } catch {
                // Silent polling fallback
            }
        },

        showToast(type, title, subtitle) {
            this.toast = { type, title, subtitle };
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => {
                this.toast = null;
            }, 3000);
        },

        formatRupiah,
        formatDOB,

        get activePromosCount() {
            return this.promos.filter((p) => p.status === 'Active').length;
        },

        get filteredPromos() {
            if (this.promoFilter === 'active') return this.promos.filter((p) => p.status === 'Active');
            if (this.promoFilter === 'inactive') return this.promos.filter((p) => p.status !== 'Active');
            return this.promos;
        },

        get rankedPromos() {
            return [...this.promos].sort((a, b) => (b.usage || 0) - (a.usage || 0));
        },

        get totalClaims() {
            return this.promos.reduce((s, p) => s + (p.usage || 0), 0);
        },

        get bestVoucher() {
            const sorted = this.rankedPromos;
            return sorted[0] && sorted[0].usage > 0 ? sorted[0] : null;
        },

        get bestSellers() {
            return [...this.inventory]
                .filter((i) => (i.sold || 0) > 0)
                .sort((a, b) => (b.sold || 0) - (a.sold || 0))
                .slice(0, 3);
        },

        get deadStock() {
            const bestIds = new Set(this.bestSellers.map((b) => b.id));
            return [...this.inventory]
                .filter((i) => (i.type === 'Produk' || i.type === 'Product') && !bestIds.has(i.id))
                .sort((a, b) => (a.sold || 0) - (b.sold || 0))
                .slice(0, 3);
        },

        get targetMembers() {
            if (this.broadcastSegment === 'birthday') {
                const currentMonthStr = String(new Date().getMonth() + 1).padStart(2, '0');
                return this.members.filter((m) => {
                    if (!m.dob) return false;
                    return String(m.dob).split('-')[1] === currentMonthStr;
                });
            }
            if (this.broadcastSegment === 'loyal') {
                return this.members.filter((m) => this.isLoyalMember(m.phone));
            }
            if (this.broadcastSegment === 'inactive') {
                return this.members.filter((m) => this.memberStats(m.phone).count <= 1);
            }
            return this.members;
        },

        memberStats(phone) {
            const list = this.orders.filter((o) => o.status === 'completed' && o.member && o.member.phone === phone);
            return {
                count: list.length,
                total: list.reduce((s, o) => s + Number(o.grandTotal || 0), 0),
                orders: list,
            };
        },

        isLoyalMember(phone) {
            return this.memberStats(phone).count >= 5;
        },

        openMemberDetail(member) {
            const stats = this.memberStats(member.phone);
            this.selectedMemberDetail = {
                member,
                ...stats,
            };
        },

        async handleAddMember() {
            if (!this.newMember.name || !this.newMember.phone || !this.newMember.dob) {
                return this.showToast('error', 'Data Tidak Lengkap', 'Nama, No. HP, dan Tanggal Lahir wajib diisi.');
            }
            try {
                await window.axios.post('/api/members', {
                    name: this.newMember.name,
                    phone: this.newMember.phone,
                    dob: this.newMember.dob,
                    discount: Number(this.newMember.discount),
                });
                await this.syncData();
                this.newMember = { name: '', phone: '', dob: '', discount: 10 };
                this.showAddMemberModal = false;
                this.showToast('success', 'Berhasil', 'Anggota VIP baru berhasil ditambahkan.');
            } catch (err) {
                this.showToast('error', 'Gagal Simpan Member', extractApiError(err));
            }
        },

        async handleAddPromo() {
            if (!this.newPromo.name || !this.newPromo.value) {
                return this.showToast('error', 'Data Tidak Lengkap', 'Silakan isi semua field promo.');
            }
            try {
                await window.axios.post('/api/promotions', {
                    name: this.newPromo.name,
                    type: this.newPromo.type,
                    discount_type: this.newPromo.discount_type,
                    value: this.newPromo.value,
                    min_purchase: this.newPromo.min_purchase ? Number(this.newPromo.min_purchase) : 0,
                    valid_until: this.newPromo.valid_until || null,
                    quota: this.newPromo.quota ? Number(this.newPromo.quota) : null,
                });
                await this.syncData();
                this.newPromo = { name: '', type: 'Discount', discount_type: 'percent', value: '', min_purchase: '', valid_until: '', quota: '' };
                this.showToast('success', 'Promo Diterbitkan', 'Kode promo baru kini tersedia di sistem kasir.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async handleDeletePromo(code) {
            try {
                await window.axios.delete(`/api/promotions/${code}`);
                await this.syncData();
                this.showToast('info', 'Promo Dihapus', 'Promo telah dihapus dari sistem.');
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        async togglePromo(code) {
            try {
                await window.axios.patch(`/api/promotions/${code}/toggle`);
                await this.syncData();
                this.showToast('info', 'Status Diperbarui', `Status promo ${code} diperbarui.`);
            } catch (err) {
                this.showToast('error', 'Gagal', extractApiError(err));
            }
        },

        applyCampaignTemplate(kind) {
            if (kind === 'birthday') {
                this.campaignMessage = 'Selamat ulang tahun! Khusus di bulan spesial ini, kami berikan penawaran spesial untuk perawatan favorit Anda di Esthetic Rosereve Japan.';
            } else if (kind === 'retention') {
                this.campaignMessage = 'Sudah lama tidak berkunjung ke Esthetic Rosereve Japan! Yuk manjakan kulit Anda lagi dengan penawaran khusus minggu ini.';
            } else {
                this.campaignMessage = 'Nikmati perawatan dan produk terbaik dari Esthetic Rosereve Japan bulan ini. Yuk reservasi jadwal Anda sekarang!';
            }
        },

        get selectedPromoObj() {
            if (!this.selectedPromoCode) return null;
            return this.promos.find((p) => p.id === this.selectedPromoCode) || null;
        },

        get previewMemberName() {
            return this.nextUnsentMember?.name || this.targetMembers[0]?.name || 'Pelanggan';
        },

        get nextUnsentMember() {
            return this.targetMembers.find((m) => !this.sentWaPhones.includes(m.phone)) || null;
        },

        get sentInSegmentCount() {
            return this.targetMembers.filter((m) => this.sentWaPhones.includes(m.phone)).length;
        },

        resetSentWa() {
            this.sentWaPhones = [];
            this.showToast('info', 'Status Direset', 'Semua daftar penerima siap dikirim ulang.');
        },

        buildCampaignText(memberName) {
            const promo = this.selectedPromoObj;
            const promoLabel = promo ? `${promo.name} (Kode: ${promo.id} • Potongan ${promo.value})` : '';
            let text = String(this.campaignMessage || '').trim();

            if (/\[Nama\]/i.test(text)) {
                text = text.replace(/\[Nama\]/gi, memberName);
            } else {
                text = `Halo Kak ${memberName},\n\n${text}`;
            }

            if (promoLabel) {
                if (/\[Promo\]/i.test(text)) {
                    text = text.replace(/\[Promo\]/gi, promoLabel);
                } else {
                    text += `\n\nPromo Spesial: ${promoLabel}`;
                }
            } else {
                text = text.replace(/\[Promo\]/gi, 'Promo Spesial');
            }

            return text;
        },

        async copyCampaignMessage() {
            const text = this.buildCampaignText(this.previewMemberName);
            try {
                await navigator.clipboard.writeText(text);
                this.showToast('success', 'Tersalin', 'Pesan & detail promo berhasil disalin ke clipboard.');
            } catch {
                this.showToast('info', 'Salin Manual', 'Silakan salin teks dari kotak pratinjau pesan.');
            }
        },

        sendNextWaMember() {
            const target = this.nextUnsentMember;
            if (!target) {
                return this.showToast('error', 'Daftar Kosong', 'Tidak ada anggota pada segmen ini.');
            }
            this.sendWaToMember(target);
        },

        sendWaToMember(member) {
            const msg = this.buildCampaignText(member.name);
            let phone = String(member.phone).replace(/\D/g, '');
            if (phone.startsWith('0')) phone = '62' + phone.slice(1);
            else if (!phone.startsWith('62')) phone = '62' + phone;
            if (!this.sentWaPhones.includes(member.phone)) {
                this.sentWaPhones.push(member.phone);
            }
            window.open(`https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(msg)}`, '_blank');
            this.showToast('success', 'WhatsApp Dibuka', `Mengirim pesan ke ${member.name} (${member.phone}).`);
        },
    }));
}
