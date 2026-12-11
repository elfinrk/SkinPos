<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\TherapistResource;
use App\Models\StoreSetting;
use App\Models\Therapist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingAPIController extends BaseController
{
    public function show(): JsonResponse
    {
        return $this->sendResponse([
            'settings' => StoreSetting::current(),
            'therapists' => TherapistResource::collection(Therapist::orderBy('name')->get()),
        ], 'Pengaturan toko berhasil diambil.');
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'clinic_name' => ['required', 'string', 'max:255'],
            'clinic_address' => ['nullable', 'string', 'max:255'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'service_charge_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'therapist_commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $settings = StoreSetting::current();
        $settings->update($validated);

        return $this->sendResponse($settings->fresh(), 'Pengaturan klinik & pajak berhasil disimpan.');
    }

    public function storeTherapist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'specialty' => ['nullable', 'string', 'max:100'],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'name.required' => 'Nama terapis wajib diisi.',
        ]);

        $therapist = Therapist::create([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'] ?: 'Beautician',
            'commission_rate' => (float) $validated['commission_rate'],
            'is_active' => true,
        ]);

        return $this->sendResponse(new TherapistResource($therapist), 'Data terapis berhasil ditambahkan.', 201);
    }

    public function destroyTherapist(Therapist $therapist): JsonResponse
    {
        $therapist->delete();

        return $this->sendResponse(null, 'Data terapis berhasil dihapus.');
    }
}
