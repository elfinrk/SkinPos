<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isManager = $request->user()?->role === 'Manager';

        return [
            'id' => $this->order_number,
            'order_number' => $this->order_number,
            'cashierName' => $this->cashier_id,
            'shiftId' => $this->shift_id,
            'therapistName' => $this->therapist_name,
            'therapistCommission' => (int) $this->therapist_commission,
            'memberId' => $this->member_id,
            'billLabel' => $this->bill_label,
            'items' => $this->items_json ?? [],
            'member' => $this->member_json,
            'subtotal' => (int) $this->subtotal,
            'totalCost' => $this->when($isManager, (int) $this->total_cost),
            'discountAmount' => (int) $this->discount_amount,
            'manualDiscountAmount' => (int) $this->manual_discount_amount,
            'taxAmount' => (int) $this->tax_amount,
            'serviceChargeAmount' => (int) $this->service_charge_amount,
            'grandTotal' => (int) $this->total_amount,
            'paymentMethod' => $this->payment_method,
            'payments' => $this->payments_json ?? [],
            'status' => $this->status,
            'voidReason' => $this->cancel_reason,
            'voucher' => $this->voucher_json,
            'amountPaid' => $this->amount_paid !== null ? (int) $this->amount_paid : null,
            'changeDue' => (int) $this->change_due,
            'time' => $this->order_time,
            'date' => $this->order_date,
            'createdAt' => $this->created_at?->toIso8601String(),
        ];
    }
}
