<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixSalesColumns extends Command
{
    protected $signature = 'sales:fix-columns';
    protected $description = 'Fix sales table columns for large amounts';

    public function handle()
    {
        $this->info('Fixing sales table columns...');

        DB::statement('ALTER TABLE sales MODIFY COLUMN total_price BIGINT UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE sales MODIFY COLUMN paid_amount BIGINT UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE sales MODIFY COLUMN change_amount BIGINT UNSIGNED NOT NULL DEFAULT 0');

        $this->info('Fixed sales table columns successfully!');

        return 0;
    }
}
