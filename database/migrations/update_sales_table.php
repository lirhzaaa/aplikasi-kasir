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
            if (!Schema::hasColumn('sales', 'total_price')) {
                $existingColumn = $this->findExistingTotalColumn();

                if ($existingColumn) {
                    $table->renameColumn($existingColumn, 'total_price');
                } else {
                    $table->decimal('total_price', 10, 2)->after('sale_date')->default(0);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }

    /**
     * Cari kolom yang mungkin berisi total harga
     */
    private function findExistingTotalColumn()
    {
        $possibleColumns = ['total_amount', 'amount', 'grand_total'];

        foreach ($possibleColumns as $column) {
            if (Schema::hasColumn('sales', $column)) {
                return $column;
            }
        }

        return null;
    }
};
