<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\JsonResponse;

class MemberAPIController extends BaseController
{
    public function index(): JsonResponse
    {
        $members = Member::orderBy('phone')->get();

        return $this->sendResponse(
            MemberResource::collection($members),
            'Data anggota VIP berhasil diambil.'
        );
    }

    public function store(StoreMemberRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $member = Member::create([
            'phone' => $validated['phone'],
            'name' => $validated['name'],
            'birth_date' => $validated['dob'],
            'discount_rate' => round(((float) $validated['discount']) / 100, 4),
        ]);

        return $this->sendResponse(
            new MemberResource($member),
            'Data Anggota VIP berhasil ditambahkan.',
            201
        );
    }
}
