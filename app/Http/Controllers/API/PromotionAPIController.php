<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StorePromotionRequest;
use App\Http\Resources\PromotionResource;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;

class PromotionAPIController extends BaseController
{
    public function index(): JsonResponse
    {
        $promotions = Promotion::orderByDesc('created_at')->orderBy('code')->get();

        return $this->sendResponse(
            PromotionResource::collection($promotions),
            'Data promo berhasil diambil.'
        );
    }

    public function store(StorePromotionRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $prefix = $validated['type'] === 'Discount' ? 'PRM-' : 'BND-';

        do {
            $code = $prefix.random_int(100, 999);
        } while (Promotion::where('code', $code)->exists());

        $discountType = $validated['discount_type']
            ?? (str_ends_with(trim($validated['value']), '%') ? 'percent' : 'nominal');

        $promo = Promotion::create([
            'code' => $code,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'discount_type' => $discountType,
            'value_detail' => $validated['value'],
            'min_purchase' => (int) ($validated['min_purchase'] ?? 0),
            'valid_until' => $validated['valid_until'] ?? null,
            'quota' => $validated['quota'] ?? null,
            'claims_count' => 0,
            'is_active' => true,
        ]);

        return $this->sendResponse(
            new PromotionResource($promo),
            'Promo baru berhasil diterbitkan.',
            201
        );
    }

    public function toggle(Promotion $promotion): JsonResponse
    {
        $promotion->update(['is_active' => ! $promotion->is_active]);

        return $this->sendResponse(
            new PromotionResource($promotion->fresh()),
            $promotion->is_active ? 'Promo diaktifkan.' : 'Promo dijeda (nonaktif).'
        );
    }

    public function destroy(Promotion $promotion): JsonResponse
    {
        $promotion->delete();

        return $this->sendResponse(null, 'Promo telah dihapus dari sistem.');
    }
}
