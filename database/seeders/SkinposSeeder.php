<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Member;
use App\Models\Promotion;
use App\Models\StockAuditLog;
use App\Models\StoreSetting;
use App\Models\Therapist;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SkinposSeeder extends Seeder
{
    public function run(): void
    {
        User::whereIn('email', ['cashier@skinpos.id', 'manager@skinpos.id', 'marketing@skinpos.id'])->delete();

        $users = [
            [
                'name' => 'Elfin',
                'username' => 'elfin',
                'email' => 'elfin@skinpos.id',
                'role' => 'Manager',
                'is_active' => true,
                'password' => Hash::make('manager123'),
            ],
            [
                'name' => 'Sahwa Fidya',
                'username' => 'sahwa',
                'email' => 'sahwa@skinpos.id',
                'role' => 'Cashier',
                'is_active' => true,
                'password' => Hash::make('cashier123'),
            ],
            [
                'name' => 'Elberth Natan',
                'username' => 'elberth',
                'email' => 'elberth@skinpos.id',
                'role' => 'Marketing',
                'is_active' => true,
                'password' => Hash::make('marketing123'),
            ],
            [
                'name' => 'Henny Silvia',
                'username' => 'henny',
                'email' => 'henny@skinpos.id',
                'role' => 'Cashier',
                'is_active' => true,
                'password' => Hash::make('cashier123'),
            ],
            [
                'name' => 'Kayla Azhwa',
                'username' => 'kayla',
                'email' => 'kayla@skinpos.id',
                'role' => 'Marketing',
                'is_active' => true,
                'password' => Hash::make('marketing123'),
            ],
            [
                'name' => 'Naura Zulfa',
                'username' => 'naura',
                'email' => 'naura@skinpos.id',
                'role' => 'Manager',
                'is_active' => true,
                'password' => Hash::make('manager123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['username' => $user['username']], $user);
        }

        $items = [
            [
                'sku' => 'P01',
                'name' => 'Serum Vitamin C',
                'type' => 'Produk',
                'price' => 120000,
                'cost_price' => 70000,
                'stock' => 10,
                'exp' => '15/12/2027',
                'sold' => 0,
                'variants_json' => [
                    ['name' => 'Normal (30ml)', 'price' => 120000],
                    ['name' => 'Travel Size (15ml)', 'price' => 70000],
                ],
            ],
            [
                'sku' => 'P02',
                'name' => 'Sunscreen SPF 50',
                'type' => 'Produk',
                'price' => 85000,
                'cost_price' => 50000,
                'stock' => 15,
                'exp' => '20/05/2027',
                'sold' => 0,
                'variants_json' => [
                    ['name' => 'Normal (50ml)', 'price' => 85000],
                    ['name' => 'Travel Size (20ml)', 'price' => 45000],
                ],
            ],
            [
                'sku' => 'P03',
                'name' => 'Facial Wash Acne',
                'type' => 'Produk',
                'price' => 65000,
                'cost_price' => 38000,
                'stock' => 5,
                'exp' => '25/10/2027',
                'sold' => 0,
                'variants_json' => null,
            ],
            [
                'sku' => 'P04',
                'name' => 'Skincare Cream Expired',
                'type' => 'Produk',
                'price' => 95000,
                'cost_price' => 55000,
                'stock' => 8,
                'exp' => '10/01/2024',
                'sold' => 0,
                'variants_json' => null,
            ],
            [
                'sku' => 'T01',
                'name' => 'Treatment Glowing',
                'type' => 'Layanan',
                'price' => 250000,
                'cost_price' => 60000,
                'stock' => 999,
                'exp' => '-',
                'sold' => 0,
                'variants_json' => null,
            ],
            [
                'sku' => 'T02',
                'name' => 'Acne Peeling',
                'type' => 'Layanan',
                'price' => 350000,
                'cost_price' => 85000,
                'stock' => 999,
                'exp' => '-',
                'sold' => 0,
                'variants_json' => null,
            ],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, ['is_critical_stock' => $item['type'] === 'Produk' && $item['stock'] < 5])
            );
        }

        Member::whereIn('phone', ['08123456789', '08987654321'])->delete();

        $members = [
            ['phone' => '081294788957', 'name' => 'Natan', 'birth_date' => '1998-05-12', 'discount_rate' => 0.1000],
            ['phone' => '0895324947770', 'name' => 'Fidya', 'birth_date' => '2001-11-23', 'discount_rate' => 0.1500],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(['phone' => $member['phone']], $member);
        }

        $promotions = [
            [
                'code' => 'PRM-01',
                'name' => 'Ramadan Glow Up',
                'type' => 'Discount',
                'discount_type' => 'percent',
                'value_detail' => '20%',
                'min_purchase' => 0,
                'claims_count' => 145,
                'is_active' => true,
            ],
            [
                'code' => 'BND-01',
                'name' => 'Acne Clear Bundle',
                'type' => 'Package',
                'discount_type' => 'nominal',
                'value_detail' => 'Rp50.000',
                'min_purchase' => 150000,
                'claims_count' => 82,
                'is_active' => true,
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(['code' => $promo['code']], $promo);
        }

        StoreSetting::firstOrCreate([], [
            'clinic_name' => 'Esthetic Rosereve Japan',
            'clinic_address' => 'Jakarta Selatan',
            'tax_rate' => 0,
            'service_charge_rate' => 0,
            'therapist_commission_rate' => 10,
        ]);

        if (Therapist::count() === 0) {
            Therapist::create(['name' => 'Dr. Aya Tanaka', 'specialty' => 'Esthetic Doctor', 'commission_rate' => 15, 'is_active' => true]);
            Therapist::create(['name' => 'Sinta', 'specialty' => 'Senior Beautician', 'commission_rate' => 10, 'is_active' => true]);
            Therapist::create(['name' => 'Maya', 'specialty' => 'Facial Therapist', 'commission_rate' => 10, 'is_active' => true]);
        }

        if (StockAuditLog::count() === 0) {
            StockAuditLog::create([
                'item_id' => 'P01',
                'item_name' => 'Serum Vitamin C',
                'user_name' => 'Sahwa Fidya',
                'change_type' => 'masuk',
                'quantity' => 50,
                'reason' => 'Restock Mingguan',
                'supplier_name' => 'PT Rosereve Indonesia',
                'log_time' => '08:15',
                'log_date' => '08/11/2026',
            ]);
            StockAuditLog::create([
                'item_id' => 'P03',
                'item_name' => 'Facial Wash Acne',
                'user_name' => 'Elberth Natan',
                'change_type' => 'keluar',
                'quantity' => 2,
                'reason' => 'Barang Rusak (Bocor)',
                'log_time' => '10:30',
                'log_date' => '08/11/2026',
            ]);
        }
    }
}
