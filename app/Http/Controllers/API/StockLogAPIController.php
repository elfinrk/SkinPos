<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\StockLogResource;
use App\Models\StockAuditLog;
use Illuminate\Http\JsonResponse;

class StockLogAPIController extends BaseController
{
    public function index(): JsonResponse
    {
        $logs = StockAuditLog::orderByDesc('id')->get();

        return $this->sendResponse(
            StockLogResource::collection($logs),
            'Log audit stok berhasil diambil.'
        );
    }
}
