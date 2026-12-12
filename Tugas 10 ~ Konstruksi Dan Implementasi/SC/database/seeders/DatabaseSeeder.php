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
            'name' => 'Admin Test',
            'email' => 'admin@gmail.com',
            'password' => 'Password123',
            'role' => "admin",
        ]);






        // 
        // 
        // 
        // 
        // 
        // 

        DB::transaction(function () {

            $firstUser = User::factory()->create([
                'name' => 'User Test',
                'email' => 'user@gmail.com',
                'password' => 'Password123',
                'role' => "user",
            ]);

            // 1. USERS
            $userIds = [];

            $userIds[] = $firstUser->id;


            for ($i = 1; $i <= 10; $i++) {

                $name = fake()->name();

                $userIds[] = DB::table('users')->insertGetId([
                    'name' => $name,
                    'company' => fake()->company(),
                    'email' => "user{$i}@example.com",
                    'phone' => fake()->numerify('08##########'),
                    'role' => 'user',
                    'payment_account_name' => $name,
                    'payment_account_holder' => fake()->randomElement([
                        'BCA',
                        'BRI',
                        'BNI',
                        'Mandiri',
                        'BSI'
                    ]),
                    'payment_account_number' => fake()->numerify('############'),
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

                // Setiap user memiliki 0-4 produk
                $productCount = rand(0, 4);

                $selectedProducts = collect($productData)
                    ->shuffle()
                    ->take($productCount);

                foreach ($selectedProducts as $product) {
                    DB::table('products')->insert([
                        ...$product,
                        'user_id' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Ambil produk milik user
                $products = DB::table('products')
                    ->where('user_id', $userId)
                    ->get();

                // Produk alternatif jika user tidak memiliki produk
                $fallbackProducts = [
                    ['name' => 'Jasa Pembuatan Website', 'unit' => 'Project', 'price' => 3000000],
                    ['name' => 'Jasa Desain UI/UX', 'unit' => 'Project', 'price' => 2000000],
                    ['name' => 'Maintenance Website', 'unit' => 'Bulan', 'price' => 500000],
                    ['name' => 'Jasa SEO', 'unit' => 'Bulan', 'price' => 1000000],
                    ['name' => 'Instalasi Website', 'unit' => 'Project', 'price' => 750000],
                ];

                // 3. INVOICES
                // Setiap user memiliki minimal 3 invoice
                $invoiceCount = rand(3, 6);

                for ($i = 1; $i <= $invoiceCount; $i++) {

                    // Setiap invoice memiliki 1-5 item
                    $itemCount = rand(1, 5);

                    $subtotal = 0;
                    $items = [];

                    // 4. INVOICE ITEMS
                    for ($j = 0; $j < $itemCount; $j++) {

                        // Gunakan produk milik user jika tersedia
                        if ($products->isNotEmpty()) {
                            $product = $products->random();
                        } else {
                            $product = (object) fake()->randomElement($fallbackProducts);
                        }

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

                    // 5. PERHITUNGAN INVOICE

                    // Diskon maksimal 10% subtotal
                    $discount = rand(0, (int) ($subtotal * 0.10));

                    // Pajak
                    $tax = rand(0, 1);
                    $taxAmount = $tax ? round(($subtotal - $discount) * 0.11) : 0;


                    $grandTotal = $subtotal + $taxAmount - $discount;

                    // Down Payment
                    $downPayment = fake()->randomElement([
                        0,
                        (int) ($grandTotal * 0.5),
                        $grandTotal,
                    ]);

                    $remainingBalance = $grandTotal - $downPayment;

                    // Tanggal invoice
                    $orderAt = now()
                        ->subDays(rand(1, 60))
                        ->startOfDay();

                    $expireAt = (clone $orderAt)->addDays(14);

                    // Status pembayaran
                    $status = $remainingBalance === 0
                        ? 'paid'
                        : 'unpaid';

                    // 6. SIMPAN INVOICE
                    $invoiceId = DB::table('invoices')->insertGetId([
                        'user_id' => $userId,
                        'invoice_number' => strtoupper(Str::random(3)) . fake()->numerify('###'),
                        'client_name' => fake()->name(),
                        'client_company' => fake()->company(),
                        'client_phone' => fake()->numerify('08##########'),
                        'client_address' => fake()->address(),

                        'sub_total' => $subtotal,
                        'tax' => $tax,
                        'discount' => $discount,
                        'grand_total' => $grandTotal,

                        'down_payment' => $downPayment,
                        'remaining_balance' => $remainingBalance,

                        'status' => $status,
                        'order_at' => $orderAt->toDateString(),
                        'expire_at' => $expireAt->toDateString(),

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // 7. SIMPAN INVOICE ITEMS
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
