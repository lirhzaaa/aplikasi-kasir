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
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'paid_amount')) {
                $table->bigInteger('paid_amount')->change();
            } else {
                $table->bigInteger('paid_amount')->default(0)->after('total_price');
            }

            if (Schema::hasColumn('sales', 'total_price')) {
                $table->bigInteger('total_price')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'paid_amount')) {
                $table->decimal('paid_amount', 15, 2)->change();
            }
            if (Schema::hasColumn('sales', 'total_price')) {
                $table->decimal('total_price', 15, 2)->change();
            }
        });
    }
};
