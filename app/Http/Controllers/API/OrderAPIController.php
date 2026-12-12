<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\CashierShift;
use App\Models\Item;
use App\Models\Member;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\Therapist;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderAPIController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Order::orderByDesc('created_at')->orderByDesc('order_number');

        if ($user?->role === 'Cashier') {
            $shift = CashierShift::currentOpen($user);
            $query->where(function ($q) use ($shift) {
                $q->where('shift_id', $shift->id)
                    ->orWhere('status', 'pending')
                    ->orWhereDate('created_at', today());
            });
        }

        $orders = $query->get();

        return $this->sendResponse(
            OrderResource::collection($orders),
            'Data transaksi berhasil diambil.'
        );
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $targetStatus = $validated['status'] ?? 'completed';

        try {
            $result = DB::transaction(function () use ($validated, $request, $targetStatus) {
                $existingOrder = ! empty($validated['existing_order_number'])
                    ? Order::where('order_number', $validated['existing_order_number'])->lockForUpdate()->first()
                    : null;

                $previousItemsQty = [];
                if ($existingOrder) {
                    foreach ($existingOrder->items_json ?? [] as $prevLine) {
                        $sku = $prevLine['id'] ?? '';
                        if ($sku) {
                            $previousItemsQty[$sku] = ($previousItemsQty[$sku] ?? 0) + (int) ($prevLine['qty'] ?? 0);
                        }
                    }
                }

                $subtotal = 0;
                $totalCost = 0;
                $serviceSubtotal = 0;
                $normalizedItems = [];
                $newItemsQty = [];

                foreach ($validated['items'] as $cartItem) {
                    $item = Item::where('sku', $cartItem['id'])->lockForUpdate()->firstOrFail();
                    $qty = (int) $cartItem['qty'];
                    $variantName = $cartItem['variant'] ?? 'Normal';

                    // Resolve authoritative price from item or its configured variants
                    $unitPrice = $item->price;
                    if (! empty($item->variants_json) && is_array($item->variants_json)) {
                        foreach ($item->variants_json as $v) {
                            if (($v['name'] ?? '') === $variantName && isset($v['price'])) {
                                $unitPrice = (int) $v['price'];
                                break;
                            }
                        }
                    }

                    $newItemsQty[$item->sku] = ($newItemsQty[$item->sku] ?? 0) + $qty;
                    $deltaQty = $newItemsQty[$item->sku] - ($previousItemsQty[$item->sku] ?? 0);

                    if (! $item->isService()) {
                        if ($item->exp && $item->exp !== '-' && $item->exp !== '∞') {
                            try {
                                $expDate = Carbon::createFromFormat('d/m/Y', $item->exp)->startOfDay();
                                if (now()->startOfDay()->gt($expDate)) {
                                    return [
                                        'error' => true,
                                        'message' => "{$item->name} sudah kadaluwarsa dan tidak boleh ditransaksikan.",
                                    ];
                                }
                            } catch (\Throwable) {
                                // Ignore non-standard expiry string
                            }
                        }

                        if ($deltaQty > 0 && $item->stock < $deltaQty) {
                            return [
                                'error' => true,
                                'message' => "Stok {$item->name} tidak mencukupi (tersisa {$item->stock}).",
                            ];
                        }
                    }

                    $lineTotal = $unitPrice * $qty;
                    $subtotal += $lineTotal;
                    $totalCost += ((int) $item->cost_price) * $qty;
                    if ($item->isService()) {
                        $serviceSubtotal += $lineTotal;
                    }

                    $normalizedItems[] = [
                        'id' => $item->sku,
                        'cartId' => "{$item->sku}-{$variantName}",
                        'name' => $item->name,
                        'type' => $item->type,
                        'price' => $unitPrice,
                        'cost_price' => (int) $item->cost_price,
                        'qty' => $qty,
                        'variant' => $variantName,
                        'note' => $cartItem['note'] ?? '',
                    ];
                }

                // Member discount
                $member = null;
                $memberJson = null;
                $memberDiscount = 0;
                if (! empty($validated['member_phone'])) {
                    $member = Member::find($validated['member_phone']);
                    if ($member) {
                        $memberDiscount = (int) round($subtotal * $member->discount_rate);
                        $memberJson = [
                            'phone' => $member->phone,
                            'name' => $member->name,
                            'discount' => (float) $member->discount_rate,
                            'dob' => $member->birth_date?->format('Y-m-d'),
                        ];
                    }
                }

                // Promo discount with rules validation
                $promo = null;
                $voucherJson = null;
                $voucherDiscount = 0;
                if (! empty($validated['voucher_code'])) {
                    $promo = Promotion::where('code', $validated['voucher_code'])
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->first();
                    if ($promo) {
                        if ($promo->valid_until && now()->startOfDay()->gt($promo->valid_until->startOfDay())) {
                            return ['error' => true, 'message' => "Promo {$promo->code} sudah kedaluwarsa."];
                        }
                        if ($promo->quota !== null && $promo->claims_count >= $promo->quota) {
                            return ['error' => true, 'message' => "Kuota promo {$promo->code} sudah habis."];
                        }
                        if ($promo->min_purchase > 0 && $subtotal < $promo->min_purchase) {
                            return ['error' => true, 'message' => "Minimal belanja untuk promo {$promo->code} adalah Rp".number_format($promo->min_purchase, 0, ',', '.').'.'];
                        }

                        $valStr = trim($promo->value_detail);
                        if ($promo->discount_type === 'percent' || str_ends_with($valStr, '%')) {
                            $pct = (float) rtrim($valStr, '%') / 100;
                            $voucherDiscount = (int) round($subtotal * $pct);
                        } else {
                            $voucherDiscount = (int) preg_replace('/\D/', '', $valStr);
                        }

                        $voucherJson = [
                            'id' => $promo->code,
                            'name' => $promo->name,
                            'value' => $promo->value_detail,
                        ];
                    }
                }

                if (isset($validated['manual_discount_percent']) && $validated['manual_discount_percent'] !== null) {
                    $manualPct = min(100, max(0, (float) $validated['manual_discount_percent']));
                    $manualDiscount = (int) round($subtotal * ($manualPct / 100));
                } else {
                    $manualDiscount = max(0, (int) ($validated['manual_discount_amount'] ?? 0));
                }
                $discountAmount = min($subtotal, $memberDiscount + $voucherDiscount + $manualDiscount);
                $netAfterDiscount = max(0, $subtotal - $discountAmount);

                // Tax & Service Charge from StoreSetting
                $settings = StoreSetting::current();
                $serviceChargeAmount = $settings->service_charge_rate > 0
                    ? (int) round($netAfterDiscount * ($settings->service_charge_rate / 100))
                    : 0;
                $taxAmount = $settings->tax_rate > 0
                    ? (int) round(($netAfterDiscount + $serviceChargeAmount) * ($settings->tax_rate / 100))
                    : 0;

                $grandTotal = $netAfterDiscount + $serviceChargeAmount + $taxAmount;

                // Therapist commission
                $therapistName = $validated['therapist_name'] ?? null;
                $therapistCommission = 0;
                if ($therapistName && $serviceSubtotal > 0) {
                    $therapist = Therapist::where('name', $therapistName)->first();
                    $commRate = $therapist ? $therapist->commission_rate : $settings->therapist_commission_rate;
                    $therapistCommission = (int) round($serviceSubtotal * ($commRate / 100));
                }

                // Payment & Split Payment validation
                $payments = $validated['payments'] ?? null;
                $paymentMethod = $validated['payment_method'] ?? 'Cash';
                $amountPaid = $grandTotal;
                $changeDue = 0;

                if ($targetStatus === 'completed') {
                    if (! empty($payments) && is_array($payments)) {
                        $totalSplit = collect($payments)->sum('amount');
                        if ($totalSplit < $grandTotal) {
                            return [
                                'error' => true,
                                'message' => 'Total nominal split payment kurang dari total tagihan.',
                            ];
                        }
                        $paymentMethod = count($payments) > 1 ? 'Split' : $payments[0]['method'];
                        $amountPaid = (int) $totalSplit;
                        $changeDue = max(0, $amountPaid - $grandTotal);
                    } else {
                        $amountPaid = $paymentMethod === 'Cash'
                            ? (int) ($validated['amount_paid'] ?? $grandTotal)
                            : $grandTotal;

                        if ($paymentMethod === 'Cash' && $amountPaid < $grandTotal) {
                            return [
                                'error' => true,
                                'message' => 'Nominal uang tunai yang diterima kurang dari total tagihan.',
                            ];
                        }

                        $changeDue = $paymentMethod === 'Cash' ? max(0, $amountPaid - $grandTotal) : 0;
                        $payments = [['method' => $paymentMethod, 'amount' => $grandTotal]];
                    }
                } else {
                    $paymentMethod = 'Open Bill';
                    $amountPaid = null;
                    $changeDue = 0;
                    $payments = [];
                }

                $activeShift = CashierShift::currentOpen($request->user());
                $cashierName = ($validated['cashier_name'] ?? null)
                    ?: $activeShift->cashier_id;

                $orderData = [
                    'cashier_id' => $cashierName,
                    'shift_id' => $existingOrder?->shift_id ?? $activeShift->id,
                    'therapist_name' => $therapistName,
                    'therapist_commission' => $therapistCommission,
                    'member_id' => $member?->phone,
                    'bill_label' => ($validated['bill_label'] ?? null) ?: ($member?->name ?? 'Pelanggan Umum'),
                    'items_json' => $normalizedItems,
                    'member_json' => $memberJson,
                    'subtotal' => $subtotal,
                    'total_cost' => $totalCost,
                    'discount_amount' => $discountAmount,
                    'manual_discount_amount' => $manualDiscount,
                    'tax_amount' => $taxAmount,
                    'service_charge_amount' => $serviceChargeAmount,
                    'total_amount' => $grandTotal,
                    'payment_method' => $paymentMethod,
                    'payments_json' => $payments,
                    'status' => $targetStatus,
                    'voucher_json' => $voucherJson,
                    'amount_paid' => $amountPaid,
                    'change_due' => $changeDue,
                    'order_time' => now()->format('H.i'),
                    'order_date' => now()->format('d/m/Y'),
                ];

                if ($existingOrder) {
                    $existingOrder->update($orderData);
                    $order = $existingOrder->fresh();
                } else {
                    $datePrefix = 'INV-'.now()->format('Ymd').'-';
                    $lastOrder = Order::where('order_number', 'like', $datePrefix.'%')
                        ->lockForUpdate()
                        ->orderByDesc('order_number')
                        ->first();
                    $nextSeq = $lastOrder
                        ? ((int) substr($lastOrder->order_number, strlen($datePrefix))) + 1
                        : 1;
                    $orderNumber = $datePrefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

                    $order = Order::create(array_merge(['order_number' => $orderNumber], $orderData));
                }

                // Adjust stock & sold delta cleanly
                $allSkus = array_unique(array_merge(array_keys($previousItemsQty), array_keys($newItemsQty)));
                foreach ($allSkus as $sku) {
                    $delta = ($newItemsQty[$sku] ?? 0) - ($previousItemsQty[$sku] ?? 0);
                    if ($delta === 0) {
                        continue;
                    }
                    $item = Item::where('sku', $sku)->lockForUpdate()->first();
                    if ($item) {
                        if (! $item->isService()) {
                            $item->stock = max(0, $item->stock - $delta);
                            $item->is_critical_stock = $item->stock < 5;
                        }
                        $item->sold = max(0, $item->sold + $delta);
                        $item->save();
                    }
                }

                if ($promo && $targetStatus === 'completed' && ! $existingOrder) {
                    $promo->increment('claims_count');
                }

                return ['error' => false, 'order' => $order];
            });

            if ($result['error']) {
                return $this->sendError($result['message'], [], 422);
            }

            $msg = $targetStatus === 'pending'
                ? "Open Bill {$result['order']->order_number} disimpan."
                : "Transaksi {$result['order']->order_number} berhasil.";

            return $this->sendResponse(new OrderResource($result['order']), $msg, 201);
        } catch (\Throwable $e) {
            return $this->sendError('Gagal memproses transaksi.', ['exception' => $e->getMessage()], 500);
        }
    }

    public function complete(Order $order): JsonResponse
    {
        $order->update(['status' => 'completed']);

        return $this->sendResponse(new OrderResource($order), 'Transaksi diselesaikan.');
    }

    public function cancelOpenBill(Order $order): JsonResponse
    {
        if ($order->status !== 'pending') {
            return $this->sendError('Hanya Open Bill yang belum dibayar yang dapat dibatalkan langsung.', [], 422);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items_json ?? [] as $line) {
                $item = Item::where('sku', $line['id'] ?? '')->lockForUpdate()->first();
                if ($item) {
                    $qty = (int) ($line['qty'] ?? 0);
                    if (! $item->isService()) {
                        $item->stock += $qty;
                        $item->is_critical_stock = $item->stock < 5;
                    }
                    $item->sold = max(0, $item->sold - $qty);
                    $item->save();
                }
            }

            $order->update([
                'status' => 'voided',
                'cancel_reason' => 'Open Bill dibatalkan kasir',
            ]);
        });

        return $this->sendResponse(
            new OrderResource($order->fresh()),
            'Open Bill berhasil dibatalkan dan stok dikembalikan.'
        );
    }

    public function requestVoid(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Alasan pembatalan harus diisi.',
        ]);

        $order->update([
            'status' => 'pending_void',
            'cancel_reason' => $validated['reason'],
        ]);

        return $this->sendResponse(
            new OrderResource($order),
            'Permintaan void telah dikirim, menunggu ACC Manager.'
        );
    }

    public function approveVoid(Order $order): JsonResponse
    {
        if ($order->status === 'voided') {
            return $this->sendResponse(new OrderResource($order), 'Pesanan sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items_json ?? [] as $line) {
                $item = Item::where('sku', $line['id'] ?? '')->lockForUpdate()->first();
                if ($item) {
                    $qty = (int) ($line['qty'] ?? 0);
                    if (! $item->isService()) {
                        $item->stock += $qty;
                        $item->is_critical_stock = $item->stock < 5;
                    }
                    $item->sold = max(0, $item->sold - $qty);
                    $item->save();
                }
            }

            $order->update(['status' => 'voided']);
        });

        return $this->sendResponse(
            new OrderResource($order->fresh()),
            'Pesanan resmi dibatalkan dan stok telah kembali.'
        );
    }

    public function rejectVoid(Order $order): JsonResponse
    {
        $restoredStatus = (! empty($order->payments_json) || $order->amount_paid !== null)
            ? 'completed'
            : 'pending';

        $order->update([
            'status' => $restoredStatus,
            'cancel_reason' => null,
        ]);

        return $this->sendResponse(
            new OrderResource($order),
            'Permintaan pembatalan ditolak; status transaksi dipulihkan.'
        );
    }

    public function forceVoid(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        if ($order->status !== 'voided') {
            DB::transaction(function () use ($order, $validated) {
                foreach ($order->items_json ?? [] as $line) {
                    $item = Item::where('sku', $line['id'] ?? '')->lockForUpdate()->first();
                    if ($item) {
                        $qty = (int) ($line['qty'] ?? 0);
                        if (! $item->isService()) {
                            $item->stock += $qty;
                            $item->is_critical_stock = $item->stock < 5;
                        }
                        $item->sold = max(0, $item->sold - $qty);
                        $item->save();
                    }
                }

                $order->update([
                    'status' => 'voided',
                    'cancel_reason' => $validated['reason'],
                ]);
            });
        }

        return $this->sendResponse(
            new OrderResource($order->fresh()),
            'Status diubah menjadi Batal dan stok dikembalikan.'
        );
    }
}
