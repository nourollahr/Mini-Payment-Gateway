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
        Schema::create('invoice_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->index();
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->foreignId('wallet_id')->nullable()->constrained('wallets');
            $table->decimal('amount');
            $table->string('status'); // InvoiceTransactionStatusEnum
            $table->timestamp('confirmed_at')->nullable(); // for 2FA
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_transactions');
    }
};
