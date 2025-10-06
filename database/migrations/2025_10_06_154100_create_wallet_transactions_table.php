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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('wallet_uuid')->constrained('wallets');
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->morphs('owner');
            $table->unsignedTinyInteger('type'); // WalletTransactionTypeEnum
            $table->decimal('amount');
            $table->unsignedTinyInteger('status'); // WalletTransactionStatusEnum
            $table->string('tracking_code')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
