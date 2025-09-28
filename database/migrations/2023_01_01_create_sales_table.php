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
        if (!Schema::hasTable('sales')) {
            Schema::create('sales', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained();
                $table->foreignId('user_id')->constrained();
                $table->decimal('total_amount', 10, 2);
                $table->decimal('paid_amount', 10, 2);
                $table->decimal('change_amount', 10, 2);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Don't drop the sales table here, as it might be used by another migration
        // Schema::dropIfExists('sales');
    }
};
