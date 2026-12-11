<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StockMutationRequest;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Models\StockAuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ItemAPIController extends BaseController
{
    public function index(): JsonResponse
    {
        $items = Item::orderBy('sku')->get();

        return $this->sendResponse(
            ItemResource::collection($items),
            'Data inventaris berhasil diambil.'
        );
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $item = Item::create([
            'sku' => strtoupper($validated['sku']),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'price' => (int) $validated['price'],
            'cost_price' => (int) ($validated['cost_price'] ?? 0),
            'stock' => $validated['type'] === 'Layanan' ? 999 : (int) $validated['stock'],
            'exp' => $validated['type'] === 'Layanan' ? '-' : (($validated['exp'] ?? null) ?: '-'),
            'sold' => 0,
            'is_critical_stock' => $validated['type'] === 'Produk' && (int) $validated['stock'] < 5,
            'variants_json' => $validated['variants'] ?? null,
        ]);

        return $this->sendResponse(new ItemResource($item), 'Item baru berhasil ditambahkan.', 201);
    }

    public function update(UpdateItemRequest $request, Item $item): JsonResponse
    {
        $validated = $request->validated();

        $stock = $validated['type'] === 'Layanan' ? 999 : (int) $validated['stock'];

        $item->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'price' => (int) $validated['price'],
            'cost_price' => (int) ($validated['cost_price'] ?? $item->cost_price),
            'stock' => $stock,
            'exp' => $validated['type'] === 'Layanan' ? '-' : (($validated['exp'] ?? null) ?: $item->exp),
            'is_critical_stock' => $validated['type'] === 'Produk' && $stock < 5,
            'variants_json' => array_key_exists('variants', $validated) ? $validated['variants'] : $item->variants_json,
        ]);

        return $this->sendResponse(new ItemResource($item->fresh()), 'Data item berhasil diperbarui.');
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();

        return $this->sendResponse(null, 'Item berhasil dihapus.');
    }

    public function mutateStock(StockMutationRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $result = DB::transaction(function () use ($validated, $request) {
                $item = Item::where('sku', $validated['sku'])->lockForUpdate()->firstOrFail();

                $systemStock = $item->stock;
                $physicalStock = null;
                $qty = (int) ($validated['qty'] ?? 0);

                if ($validated['type'] === 'opname') {
                    $physicalStock = (int) $validated['physical_stock'];
                    $diff = $physicalStock - $systemStock;
                    $qty = abs($diff);
                    $item->stock = $physicalStock;
                    $reason = (($validated['reason'] ?? null) ?: 'Stok Opname')." (Sistem: {$systemStock} → Fisik: {$physicalStock})";
                } elseif ($validated['type'] === 'keluar') {
                    if ($item->stock < $qty) {
                        return [
                            'error' => true,
                            'message' => 'Jumlah stok keluar melebihi stok fisik yang tersedia.',
                        ];
                    }
                    $item->stock -= $qty;
                    $reason = ($validated['reason'] ?? null) ?: 'rusak';
                } else {
                    $item->stock += $qty;
                    if (! empty($validated['exp_date'])) {
                        $item->exp = $validated['exp_date'];
                    }
                    $reason = ($validated['reason'] ?? null) ?: 'restock';
                }

                $item->is_critical_stock = ! $item->isService() && $item->stock < 5;
                $item->save();

                StockAuditLog::create([
                    'item_id' => $item->sku,
                    'item_name' => $item->name,
                    'user_name' => ($validated['user_name'] ?? null) ?: ($request->user()?->name ?? 'Kasir'),
                    'change_type' => $validated['type'],
                    'quantity' => $qty,
                    'reason' => $reason,
                    'supplier_name' => $validated['supplier_name'] ?? null,
                    'system_stock' => $systemStock,
                    'physical_stock' => $physicalStock,
                    'log_time' => now()->format('H.i'),
                    'log_date' => now()->format('d/m/Y'),
                ]);

                return [
                    'error' => false,
                    'item' => $item,
                ];
            });

            if ($result['error']) {
                return $this->sendError($result['message'], [], 422);
            }

            return $this->sendResponse(
                new ItemResource($result['item']),
                'Mutasi stok berhasil diperbarui.'
            );
        } catch (\Throwable $e) {
            return $this->sendError('Gagal memperbarui mutasi stok.', ['exception' => $e->getMessage()], 500);
        }
    }
}
