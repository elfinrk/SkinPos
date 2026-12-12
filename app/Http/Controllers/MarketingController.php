<?php

namespace App\Http\Controllers;

use App\Http\Resources\ItemResource;
use App\Http\Resources\MemberResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PromotionResource;
use App\Models\Item;
use App\Models\Member;
use App\Models\Order;
use App\Models\Promotion;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function index(): View
    {
        $memberOrders = Order::whereNotNull('member_id')
            ->where('status', 'completed')
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        return view('marketing.index', [
            'initialPromos' => PromotionResource::collection(Promotion::orderByDesc('created_at')->orderBy('code')->get())->resolve(),
            'initialInventory' => ItemResource::collection(Item::orderBy('sku')->get())->resolve(),
            'initialMembers' => MemberResource::collection(Member::orderBy('phone')->get())->resolve(),
            'initialOrders' => OrderResource::collection($memberOrders)->resolve(),
        ]);
    }
}
