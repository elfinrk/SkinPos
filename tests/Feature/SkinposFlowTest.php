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

    $manager = User::where('email', 'elfin@skinpos.id')->firstOrFail();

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

test('each seeded role accesses only its portal and unauthorized url or api access is blocked with 403', function () {
    $cashier = User::where('email', 'sahwa@skinpos.id')->firstOrFail();
    $manager = User::where('email', 'elfin@skinpos.id')->firstOrFail();
    $marketing = User::where('email', 'elberth@skinpos.id')->firstOrFail();

    $this->actingAs($cashier)->get('/cashier')
        ->assertOk()
        ->assertSee('KERANJANG')
        ->assertDontSee('BUKA SHIFT KASIR')
        ->assertDontSee('Mutasi &amp; Stok Opname')
        ->assertDontSee('Cetak PDF')
        ->assertDontSee('Unduh Excel');
    $this->actingAs($cashier)->get('/manager')->assertForbidden();
    $this->actingAs($cashier)->get('/marketing')->assertForbidden();
    $this->actingAs($cashier)->getJson('/api/shifts')->assertForbidden();
    $this->actingAs($cashier)->getJson('/api/stock-logs')->assertForbidden();
    $this->actingAs($cashier)->getJson('/api/staff')->assertForbidden();

    $cashierSync = $this->actingAs($cashier)->getJson('/api/sync')->assertOk();
    expect($cashierSync->json('data'))->not->toHaveKeys(['shifts', 'stockLogs', 'staff']);
    expect($cashierSync->json('data.inventory.0'))->not->toHaveKey('cost_price');

    $this->actingAs($manager)->get('/manager')
        ->assertOk()
        ->assertSee('Segmentasi Demografi Pelanggan');
    $this->actingAs($manager)->get('/cashier')->assertForbidden();
    $this->actingAs($manager)->get('/marketing')->assertForbidden();

    $this->actingAs($marketing)->get('/marketing')->assertOk();
    $this->actingAs($marketing)->get('/manager')->assertForbidden();
    $this->actingAs($marketing)->get('/cashier')->assertForbidden();
    $this->actingAs($marketing)->getJson('/api/orders')->assertForbidden();
    $this->actingAs($marketing)->getJson('/api/shifts')->assertForbidden();
    $this->actingAs($marketing)->getJson('/api/stock-logs')->assertForbidden();

    expect(User::where('role', 'AdminIT')->exists())->toBeFalse();
});

test('cashier can open shift, checkout with member, voucher, variant price, split payment, cash movement, and close shift', function () {
    $cashier = User::where('email', 'sahwa@skinpos.id')->firstOrFail();

    $this->actingAs($cashier)
        ->postJson('/api/shifts/open', [
            'cashier_name' => 'Elfin',
            'starting_cash' => 500000,
        ])
        ->assertOk()
        ->assertJsonPath('data.cashierName', 'Elfin');

    // P01 Normal (30ml) = 120000 x 2 = 240000; Natan (10% = 24000) + PRM-01 (20% = 48000) => grandTotal = 168000
    // Split payment: Cash 100000 + QRIS 68000
    $checkoutRes = $this->actingAs($cashier)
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
            'member_phone' => '081294788957',
            'voucher_code' => 'PRM-01',
            'payment_method' => 'Split',
            'payments' => [
                ['method' => 'Cash', 'amount' => 100000],
                ['method' => 'QRIS', 'amount' => 68000],
            ],
        ])
        ->assertCreated()
        ->assertJsonPath('data.subtotal', 240000)
        ->assertJsonPath('data.discountAmount', 72000)
        ->assertJsonPath('data.grandTotal', 168000)
        ->assertJsonPath('data.paymentMethod', 'Split');

    expect($checkoutRes->json('data'))->not->toHaveKey('totalCost')
        ->and(Order::find($checkoutRes->json('data.id'))->total_cost)->toBe(140000);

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
    $cashier = User::where('email', 'sahwa@skinpos.id')->firstOrFail();
    $manager = User::where('email', 'elfin@skinpos.id')->firstOrFail();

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
    $cashier = User::where('email', 'sahwa@skinpos.id')->firstOrFail();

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

test('only manager can mutate stock or opname, cashier is blocked, and void approval restores stock properly', function () {
    $cashier = User::where('email', 'sahwa@skinpos.id')->firstOrFail();
    $manager = User::where('email', 'elfin@skinpos.id')->firstOrFail();

    // Cashier is strictly forbidden from mutating stock or changing expiry date
    $this->actingAs($cashier)
        ->postJson('/api/inventory/mutate', [
            'sku' => 'P02',
            'type' => 'masuk',
            'qty' => 5,
            'exp_date' => '31/12/2029',
        ])
        ->assertForbidden();

    // Manager mutates stock in with supplier and expiry date
    $this->actingAs($manager)
        ->postJson('/api/inventory/mutate', [
            'sku' => 'P02',
            'type' => 'masuk',
            'qty' => 5,
            'supplier_name' => 'PT Rosereve',
            'exp_date' => '31/12/2027',
        ])
        ->assertOk()
        ->assertJsonPath('data.stock', 20);

    // Manager stok opname adjusts physical stock directly
    $this->actingAs($manager)
        ->postJson('/api/inventory/mutate', [
            'sku' => 'P02',
            'type' => 'opname',
            'physical_stock' => 18,
            'reason' => 'Opname Bulanan',
        ])
        ->assertOk()
        ->assertJsonPath('data.stock', 18);

    // Manager mutate stock out exceeding current stock should fail
    $this->actingAs($manager)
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
    $manager = User::where('email', 'elfin@skinpos.id')->firstOrFail();
    $marketing = User::where('email', 'elberth@skinpos.id')->firstOrFail();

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

    // Manager creates staff with username and toggles inactive
    $staffRes = $this->actingAs($manager)
        ->postJson('/api/staff', [
            'name' => 'Kasir Baru',
            'username' => 'kasir2',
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

    // Marketing can also register new VIP member and load Marketing analytics UI
    $this->actingAs($marketing)
        ->postJson('/api/members', [
            'name' => 'VIP Marketing Test',
            'phone' => '08111222333',
            'dob' => '1999-03-14',
            'discount' => 15,
        ])
        ->assertCreated();

    $this->actingAs($marketing)->get('/marketing')
        ->assertOk()
        ->assertSee('Peringkat Performa Kampanye Voucher')
        ->assertSee('Tambah Anggota VIP Baru');
});

test('two shifts on the same day are isolated and open bills can be cancelled with manual discount support', function () {
    $cashier = User::where('email', 'sahwa@skinpos.id')->firstOrFail();

    // Shift 1
    $this->actingAs($cashier)->postJson('/api/shifts/open', [
        'cashier_name' => 'Elfin Pagi',
        'starting_cash' => 200000,
    ])->assertOk();

    // P03 = 65000, manual_discount_percent = 10% (6500) => grandTotal = 58500
    $o1 = $this->actingAs($cashier)->postJson('/api/orders', [
        'items' => [['id' => 'P03', 'name' => 'Facial Wash Acne', 'price' => 65000, 'qty' => 1, 'variant' => 'Normal']],
        'manual_discount_percent' => 10,
        'payment_method' => 'Cash',
        'amount_paid' => 58500,
    ])->assertCreated()
        ->assertJsonPath('data.discountAmount', 6500)
        ->assertJsonPath('data.grandTotal', 58500);

    expect($o1->json('data.id'))->toStartWith('INV-'.now()->format('Ymd').'-');

    $this->actingAs($cashier)->postJson('/api/shifts/close', [
        'actual_cash' => 258500,
    ])->assertCreated()
        ->assertJsonPath('data.cashSales', 58500)
        ->assertJsonPath('data.expectedCash', 258500);

    // Shift 2 on same day must NOT include Shift 1's 58500 cash sales
    $this->actingAs($cashier)->postJson('/api/shifts/open', [
        'cashier_name' => 'Henny Silvia',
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

test('deactivated staff cannot log in via breeze and active sessions are blocked immediately', function () {
    $inactive = User::factory()->create([
        'username' => 'nonaktif',
        'email' => 'nonaktif@skinpos.id',
        'role' => 'Cashier',
        'is_active' => false,
    ]);

    $this->post('/login', [
        'username' => $inactive->username,
        'password' => 'password',
    ])->assertSessionHasErrors('username');

    $this->assertGuest();

    $this->actingAs($inactive)->getJson('/api/sync')->assertForbidden();
    $this->actingAs($inactive)->get('/cashier')->assertRedirect('/login');
});

test('expired csrf token on login recovers smoothly without 419 dead-end page', function () {
    $this->app['env'] = 'local';

    $this->withSession(['_token' => 'valid-token'])
        ->post('/login', [
            '_token' => 'stale-token',
            'username' => 'sahwa',
            'password' => 'cashier123',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('username');
});

test('each logged-in cashier gets an isolated shift under their own account name', function () {
    $sahwa = User::where('username', 'sahwa')->firstOrFail();
    $henny = User::where('username', 'henny')->firstOrFail();

    $this->actingAs($sahwa)->get('/cashier')
        ->assertOk()
        ->assertSee('Sahwa Fidya');

    $this->actingAs($henny)->get('/cashier')
        ->assertOk()
        ->assertSee('Henny Silvia');

    $sahwaSync = $this->actingAs($sahwa)->getJson('/api/sync')->assertOk();
    $hennySync = $this->actingAs($henny)->getJson('/api/sync')->assertOk();

    expect($sahwaSync->json('data.activeShift.cashierName'))->toBe('Sahwa Fidya')
        ->and($hennySync->json('data.activeShift.cashierName'))->toBe('Henny Silvia')
        ->and($sahwaSync->json('data.activeShift.id'))->not->toBe($hennySync->json('data.activeShift.id'));
});
