<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'admin@gmail.com',
            'password' => 'admin@gmail.com',
        ]);



        // 
        // 
        // 
        // 
        // 
        // 


        DB::transaction(function () {

            // 1. USERS
            $userIds = [];

            $users = [
                [
                    'name' => 'Dion Zebua',
                    'company' => 'Dion Digital',
                    'email' => 'dion@example.com',
                    'phone' => '081234567890',
                    'role' => 'user',
                    'payment_account_name' => 'Dion Zebua',
                    'payment_account_holder' => 'BCA',
                    'payment_account_number' => '1234567890',
                ],
                [
                    'name' => 'Budi Santoso',
                    'company' => 'Budi Teknologi',
                    'email' => 'budi@example.com',
                    'phone' => '082345678901',
                    'role' => 'user',
                    'payment_account_name' => 'Budi Santoso',
                    'payment_account_holder' => 'BRI',
                    'payment_account_number' => '9876543210',
                ],
            ];

            foreach ($users as $user) {
                $userIds[] = DB::table('users')->insertGetId([
                    ...$user,
                    'password' => Hash::make('password'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 2. PRODUCTS
            $productData = [
                ['name' => 'Website Company Profile', 'unit' => 'Project', 'price' => 5000000],
                ['name' => 'Website E-Commerce', 'unit' => 'Project', 'price' => 8000000],
                ['name' => 'Landing Page', 'unit' => 'Project', 'price' => 1500000],
                ['name' => 'Maintenance Website', 'unit' => 'Bulan', 'price' => 500000],
                ['name' => 'Domain dan Hosting', 'unit' => 'Tahun', 'price' => 750000],
            ];

            foreach ($userIds as $userId) {
                foreach ($productData as $product) {
                    DB::table('products')->insert([
                        ...$product,
                        'user_id' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // 3. INVOICES
            foreach ($userIds as $userId) {

                // Ambil produk milik user
                $products = DB::table('products')
                    ->where('user_id', $userId)
                    ->get();

                for ($i = 1; $i <= 3; $i++) {

                    $selectedProducts = $products->random(3);

                    $subtotal = 0;
                    $items = [];

                    // 4. INVOICE ITEMS
                    foreach ($selectedProducts as $product) {

                        $quantity = rand(1, 3);
                        $amount = $product->price * $quantity;

                        $subtotal += $amount;

                        $items[] = [
                            'name' => $product->name,
                            'unit' => $product->unit,
                            'price' => $product->price,
                            'quantity' => $quantity,
                            'amount' => $amount,
                        ];
                    }

                    // Perhitungan invoice
                    $tax = rand(0, 1);
                    $taxAmount = $tax ? $subtotal * 0.11 : 0;

                    $discount = rand(0, 100000);
                    $grandTotal = $subtotal + $taxAmount - $discount;

                    $downPayment = [0, (int) ($grandTotal * 0.5), $grandTotal][$i - 1];

                    $remainingBalance = $grandTotal - $downPayment;

                    $invoiceId = DB::table('invoices')->insertGetId([
                        'user_id' => $userId,
                        'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
                        'client_name' => fake()->name(),
                        'client_company' => fake()->company(),
                        'client_phone' => fake()->phoneNumber(),
                        'client_address' => fake()->address(),
                        'sub_total' => $subtotal,
                        'tax' => $tax,
                        'discount' => $discount,
                        'grand_total' => $grandTotal,
                        'down_payment' => $downPayment,
                        'remaining_balance' => $remainingBalance,
                        'status' => $remainingBalance == 0 ? 'paid' : 'unpaid',
                        'order_at' => now()->subDays(rand(1, 30))->toDateString(),
                        'expire_at' => now()->addDays(14)->toDateString(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // Simpan item berdasarkan invoice_id
                    foreach ($items as $item) {
                        DB::table('invoice_items')->insert([
                            ...$item,
                            'invoice_id' => $invoiceId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        });
    }
}
