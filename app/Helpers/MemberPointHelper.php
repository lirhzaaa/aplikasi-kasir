<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;

class MemberPointHelper
{
    /**
     * Ensure that member_points table exists in the database.
     * Creates the table if it does not exist.
     */
    public static function ensureTableExists()
    {
        if (!Schema::hasTable('member_points')) {
            Schema::create('member_points', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('customer_id');
                $table->integer('points')->default(0);
                $table->timestamps();
                
                $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            });
        }
    }

    /**
     * Get points for a customer
     */
    public static function getCustomerPoints($customerId)
    {
        self::ensureTableExists();
        return DB::table('member_points')->where('customer_id', $customerId)->value('points') ?? 0;
    }
}
