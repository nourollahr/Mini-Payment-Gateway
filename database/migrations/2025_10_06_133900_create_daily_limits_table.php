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
        Schema::create('daily_limits', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('scope');
            $table->string('type'); // DailyLimitTypeEnum
            $table->date('date');
            $table->decimal('limit_amount', 15, 2); // can be config, but create custom per user // total daily amount
            $table->decimal('spent_amount', 15, 2)->default(0); // total spent daily amount
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_limits');
    }
};
