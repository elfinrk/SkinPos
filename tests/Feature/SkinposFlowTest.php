<?php

use App\Models\Item;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\User;
use Database\Seeders\SkinposSeeder;

beforeEach(function () {
    $this->seed(SkinposSeeder::class);
});

test('health endpoint returns ok and sync endpoint returns unified payload', function () {
    $this->getJson('/api/health')
        ->assertOk()
        ->assertJsonPath('ok', true);

    $manager = User::where('email', 'manager@skinpos.id')->firstOrFail();

    $this->actingAs($manager)
        ->getJson('/api/sync')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data' => [
                'inventory',
                'orders',
                'members',
                'promotions',
                'therapists',
                'settings',
                'stockLogs',
                'cashMovements',
                'shifts',
                'staff',
            ],
        ]);
});

test('each seeded role redirects to its portal and blocks unauthorized portals', function () {
    $cashier = User::where('email', 'cashier@skinpos.id')->firstOrFail();
    $manager = User::where('email', 'manager@skinpos.id')->firstOrFail();
    $marketing = User::where('email', 'marketing@skinpos.id')->firstOrFail();

    $this->actingAs($cashier)->get('/cashier')
        ->assertOk()
        ->assertSee('KERANJANG')
        ->assertDontSee('BUKA SHIFT KASIR');
    $this->actingAs($cashier)->get('/manager')->assertRedirect('/cashier');
    $this->actingAs($cashier)->get('/marketing')->assertRedirect('/cashier');

    $this->actingAs($manager)->get('/manager')->assertOk();
    $this->actingAs($manager)->get('/cashier')->assertRedirect('/manager');

    $this->actingAs($marketing)->get('/marketing')->assertOk();
    $this->actingAs($marketing)->get('/manager')->assertRedirect('/marketing');

    expect(User::where('role', 'AdminIT')->exists())->toBeFalse();
});

test('cashier can open shift, checkout with member, voucher, variant price, split payment, cash movement, and close shift', function () {
    $cashier = User::where('email', 'cashier@skinpos.id')->firstOrFail();

    $this->actingAs($cashier)
        ->postJson('/api/shifts/open', [
            'cashier_name' => 'Sarah Amelia',
            'starting_cash' => 500000,
        ])
        ->assertOk()
        ->assertJsonPath('data.cashierName', 'Sarah Amelia');

    // P01 Normal (30ml) = 120000 x 2 = 240000; Nanda (10% = 24000) + PRM-01 (20% = 48000) => grandTotal = 168000
    // Split payment: Cash 100000 + QRIS 68000
    $this->actingAs($cashier)
        ->postJson('/api/orders', [
            'items' => [
                [
                    'id' => 'P01',
                    'name' => 'Serum Vitamin C',
                    'price' => 120000,
                    'qty' => 2,
                    'variant' => 'Normal (30ml)',
                ],
            ],
            'member_phone' => '08123456789',
            'voucher_code' => 'PRM-01',
            'payment_method' => 'Split',
            'payments' => [
                ['method' => 'Cash', 'amount' => 100000],
                ['method' => 'QRIS', 'amount' => 68000],
            ],
        ])
        ->assertCreated()
        ->assertJsonPath('data.subtotal', 240000)
        ->assertJsonPath('data.totalCost', 140000)
        ->assertJsonPath('data.discountAmount', 72000)
        ->assertJsonPath('data.grandTotal', 168000)
        ->assertJsonPath('data.paymentMethod', 'Split');

    $item = Item::find('P01');
    expect($item->stock)->toBe(8)
        ->and($item->sold)->toBe(2);

    // Petty cash out Rp 25.000
    $this->actingAs($cashier)
        ->postJson('/api/cash-movements', [
            'type' => 'out',
            'amount' => 25000,
            'reason' => 'Beli perlengkapan tisu',
        ])
        ->assertCreated();

    // Expected cash = 500000 + 100000 - 25000 = 575000
    $this->actingAs($cashier)
        ->postJson('/api/shifts/close', [
            'actual_cash' => 575000,
            'notes' => 'Sesuai laci',
        ])
        ->assertCreated()
        ->assertJsonPath('data.cashSales', 100000)
        ->assertJsonPath('data.qrisSales', 68000)
        ->assertJsonPath('data.cashOut', 25000)
        ->assertJsonPath('data.expectedCash', 575000)
        ->assertJsonPath('data.discrepancy', 0);
});

test('cashier can hold open bill, assign therapist with tax and service charge, and settle open bill without double stock deduction', function () {
    $cashier = User::where('email', 'cashier@skinpos.id')->firstOrFail();
    $manager = User::where('email', 'manager@skinpos.id')->firstOrFail();

    // Configure 10% tax and 5% service charge
    $this->actingAs($manager)
        ->putJson('/api/settings', [
            'clinic_name' => 'Esthetic Rosereve Japan',
            'clinic_address' => 'Jakarta',
            'tax_rate' => 10,
            'service_charge_rate' => 5,
            'therapist_commission_rate' => 10,
        ])
        ->assertOk();

    // Hold open bill with T01 (250000) + P03 (65000) => subtotal 315000
    $holdRes = $this->actingAs($cashier)
        ->postJson('/api/orders', [
            'status' => 'pending',
            'bill_label' => 'Ruang VIP 1',
            'therapist_name' => 'Sinta',
            'items' => [
                ['id' => 'T01', 'name' => 'Treatment Glowing', 'price' => 250000, 'qty' => 1, 'variant' => 'Normal'],
                ['id' => 'P03', 'name' => 'Facial Wash Acne', 'price' => 65000, 'qty' => 1, 'variant' => 'Normal'],
            ],
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.therapistCommission', 25000);

    $billId = $holdRes->json('data.id');
    expect(Item::find('P03')->stock)->toBe(4);

    // Settle open bill with BND-01 (Rp50.000 nominal discount)
    // Net = 315000 - 50000 = 265000; Service 5% = 13250; Tax 10% of (265000+13250=278250) = 27825 => GrandTotal = 306075
    $this->actingAs($cashier)
        ->postJson('/api/orders', [
            'existing_order_number' => $billId,
            'status' => 'completed',
            'therapist_name' => 'Sinta',
            'voucher_code' => 'BND-01',
            'items' => [
                ['id' => 'T01', 'name' => 'Treatment Glowing', 'price' => 250000, 'qty' => 1, 'variant' => 'Normal'],
                ['id' => 'P03', 'name' => 'Facial Wash Acne', 'price' => 65000, 'qty' => 1, 'variant' => 'Normal'],
            ],
            'payment_method' => 'QRIS',
        ])
        ->assertCreated()
        ->assertJsonPath('data.id', $billId)
        ->assertJsonPath('data.status', 'completed')
        ->assertJsonPath('data.discountAmount', 50000)
        ->assertJsonPath('data.serviceChargeAmount', 13250)
        ->assertJsonPath('data.taxAmount', 27825)
        ->assertJsonPath('data.grandTotal', 306075);

    // Stock of P03 must still be 4 (not double-deducted)
    expect(Item::find('P03')->stock)->toBe(4);
});

test('cashier cannot checkout expired product', function () {
    $cashier = User::where('email', 'cashier@skinpos.id')->firstOrFail();

    $this->actingAs($cashier)
        ->postJson('/api/orders', [
            'items' => [
                [
                    'id' => 'P04',
                    'name' => 'Skincare Cream Expired',
                    'price' => 95000,
                    'qty' => 1,
                    'variant' => 'Normal',
                ],
            ],
            'payment_method' => 'Cash',
            'amount_paid' => 100000,
        ])
        ->assertStatus(422)
        ->assertJsonPath('success', false);
});

test('cashier stock mutation, stock opname, and void approval restore stock properly', function () {
    $cashier = User::where('email', 'cashier@skinpos.id')->firstOrFail();
    $manager = User::where('email', 'manager@skinpos.id')->firstOrFail();

    // Mutate stock in with supplier
    $this->actingAs($cashier)
        ->postJson('/api/inventory/mutate', [
            'sku' => 'P02',
            'type' => 'masuk',
            'qty' => 5,
            'supplier_name' => 'PT Rosereve',
            'exp_date' => '31/12/2027',
        ])
        ->assertOk()
        ->assertJsonPath('data.stock', 20);

    // Stok opname adjusts physical stock directly
    $this->actingAs($cashier)
        ->postJson('/api/inventory/mutate', [
            'sku' => 'P02',
            'type' => 'opname',
            'physical_stock' => 18,
            'reason' => 'Opname Bulanan',
        ])
        ->assertOk()
        ->assertJsonPath('data.stock', 18);

    // Mutate stock out exceeding current stock should fail
    $this->actingAs($cashier)
        ->postJson('/api/inventory/mutate', [
            'sku' => 'P02',
            'type' => 'keluar',
            'qty' => 999,
            'reason' => 'rusak',
        ])
        ->assertStatus(422);

    // Create order then request void & approve void
    $orderRes = $this->actingAs($cashier)
        ->postJson('/api/orders', [
            'items' => [
                ['id' => 'P02', 'name' => 'Sunscreen SPF 50', 'price' => 85000, 'qty' => 2, 'variant' => 'Normal (50ml)'],
            ],
            'payment_method' => 'QRIS',
        ])
        ->assertCreated();

    $orderId = $orderRes->json('data.id');
    expect(Item::find('P02')->stock)->toBe(16);

    $this->actingAs($cashier)
        ->postJson("/api/orders/{$orderId}/request-void", ['reason' => 'Salah input item'])
        ->assertOk()
        ->assertJsonPath('data.status', 'pending_void');

    $this->actingAs($manager)
        ->postJson("/api/orders/{$orderId}/approve-void")
        ->assertOk()
        ->assertJsonPath('data.status', 'voided');

    expect(Item::find('P02')->stock)->toBe(18)
        ->and(Order::find($orderId)->status)->toBe('voided');
});

test('manager can manage master catalog items and staff accounts, and marketing manages promotions', function () {
    $manager = User::where('email', 'manager@skinpos.id')->firstOrFail();
    $marketing = User::where('email', 'marketing@skinpos.id')->firstOrFail();

    // Manager creates & updates catalog item
    $this->actingAs($manager)
        ->postJson('/api/inventory', [
            'sku' => 'P99',
            'name' => 'Collagen Mist',
            'type' => 'Produk',
            'price' => 150000,
            'cost_price' => 90000,
            'stock' => 25,
            'exp' => '31/12/2027',
        ])
        ->assertCreated()
        ->assertJsonPath('data.sku', 'P99');

    $this->actingAs($manager)
        ->putJson('/api/inventory/P99', [
            'name' => 'Collagen Mist Pro',
            'type' => 'Produk',
            'price' => 165000,
            'cost_price' => 95000,
            'stock' => 30,
        ])
        ->assertOk()
        ->assertJsonPath('data.price', 165000);

    // Manager creates staff and toggles inactive
    $staffRes = $this->actingAs($manager)
        ->postJson('/api/staff', [
            'name' => 'Kasir Baru',
            'email' => 'kasir2@skinpos.id',
            'role' => 'Cashier',
            'password' => 'secret123',
        ])
        ->assertCreated();

    $staffId = $staffRes->json('data.id');
    $this->actingAs($manager)->patchJson("/api/staff/{$staffId}/toggle")->assertOk();
    expect(User::find($staffId)->is_active)->toBeFalse();

    // Marketing creates promo with min_purchase and deletes it
    $promoRes = $this->actingAs($marketing)
        ->postJson('/api/promotions', [
            'name' => 'Flash Sale Akhir Tahun',
            'type' => 'Discount',
            'discount_type' => 'nominal',
            'value' => 'Rp30.000',
            'min_purchase' => 100000,
        ])
        ->assertCreated()
        ->assertJsonPath('data.discount_type', 'nominal');

    $code = $promoRes->json('data.code');
    $this->actingAs($marketing)->patchJson("/api/promotions/{$code}/toggle")
        ->assertOk()
        ->assertJsonPath('data.status', 'Inactive');
    $this->actingAs($marketing)->deleteJson("/api/promotions/{$code}")->assertOk();
    expect(Promotion::find($code))->toBeNull();
});

test('two shifts on the same day are isolated and open bills can be cancelled with manual discount support', function () {
    $cashier = User::where('email', 'cashier@skinpos.id')->firstOrFail();

    // Shift 1
    $this->actingAs($cashier)->postJson('/api/shifts/open', [
        'cashier_name' => 'Kasir Pagi',
        'starting_cash' => 200000,
    ])->assertOk();

    $o1 = $this->actingAs($cashier)->postJson('/api/orders', [
        'items' => [['id' => 'P03', 'name' => 'Facial Wash Acne', 'price' => 65000, 'qty' => 1, 'variant' => 'Normal']],
        'manual_discount_amount' => 5000,
        'payment_method' => 'Cash',
        'amount_paid' => 60000,
    ])->assertCreated()
        ->assertJsonPath('data.grandTotal', 60000);

    expect($o1->json('data.id'))->toStartWith('INV-'.now()->format('Ymd').'-');

    $this->actingAs($cashier)->postJson('/api/shifts/close', [
        'actual_cash' => 260000,
    ])->assertCreated()
        ->assertJsonPath('data.cashSales', 60000)
        ->assertJsonPath('data.expectedCash', 260000);

    // Shift 2 on same day must NOT include Shift 1's 60000 cash sales
    $this->actingAs($cashier)->postJson('/api/shifts/open', [
        'cashier_name' => 'Kasir Sore',
        'starting_cash' => 100000,
    ])->assertOk();

    $this->actingAs($cashier)->postJson('/api/orders', [
        'items' => [['id' => 'P03', 'name' => 'Facial Wash Acne', 'price' => 65000, 'qty' => 1, 'variant' => 'Normal']],
        'payment_method' => 'Cash',
        'amount_paid' => 65000,
    ])->assertCreated();

    $this->actingAs($cashier)->postJson('/api/shifts/close', [
        'actual_cash' => 165000,
    ])->assertCreated()
        ->assertJsonPath('data.cashSales', 65000)
        ->assertJsonPath('data.expectedCash', 165000)
        ->assertJsonPath('data.discrepancy', 0);

    // Hold Open Bill then cancel it directly -> stock restored
    $stockBefore = Item::find('P03')->stock;
    $hold = $this->actingAs($cashier)->postJson('/api/orders', [
        'status' => 'pending',
        'items' => [['id' => 'P03', 'name' => 'Facial Wash Acne', 'price' => 65000, 'qty' => 1, 'variant' => 'Normal']],
    ])->assertCreated();

    expect(Item::find('P03')->stock)->toBe($stockBefore - 1);

    $this->actingAs($cashier)
        ->deleteJson('/api/orders/'.$hold->json('data.id').'/open-bill')
        ->assertOk()
        ->assertJsonPath('data.status', 'voided');

    expect(Item::find('P03')->stock)->toBe($stockBefore);
});

test('deactivated staff cannot log in via breeze', function () {
    $inactive = User::factory()->create([
        'email' => 'nonaktif@skinpos.id',
        'role' => 'Cashier',
        'is_active' => false,
    ]);

    $this->post('/login', [
        'email' => $inactive->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});
