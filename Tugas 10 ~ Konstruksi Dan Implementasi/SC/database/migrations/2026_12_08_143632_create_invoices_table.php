<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('invoice_number')->unique();

            $table->string('client_name');
            $table->string('client_company')->nullable();
            $table->string('client_phone')->nullable();
            $table->string('client_address')->nullable();

            $table->unsignedInteger('sub_total')->default(0);
            $table->boolean('tax')->default(false);
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('grand_total')->default(0);

            $table->unsignedInteger('down_payment')->default(0);
            $table->unsignedInteger('remaining_balance')->default(0);

            $table->enum('status', ['paid', 'unpaid'])->default('paid');
            $table->date('order_at')->nullable();
            $table->date('expire_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
