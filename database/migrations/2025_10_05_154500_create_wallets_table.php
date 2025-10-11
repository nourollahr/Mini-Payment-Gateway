<?php

use App\SharedKernel\Enums\CurrencyEnums;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique()->default(new Expression('(gen_random_uuid())'));
            $table->foreignId('user_id')->constrained('users');
            $table->double('balance')->unsigned()->default(0);
            $table->double('balance_lock')->unsigned()->default(0);
            $table->string('currency', 8)->default(CurrencyEnums::IRR);
            $table->unsignedTinyInteger('status'); // WalletStatusEnum
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
