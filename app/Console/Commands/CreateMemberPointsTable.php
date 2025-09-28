<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateMemberPointsTable extends Command
{
    protected $signature = 'make:member-points-table';
    protected $description = 'Create member_points table if it does not exist';

    public function handle()
    {
        if (!Schema::hasTable('member_points')) {
            $this->info('Creating member_points table...');
            
            try {
                Schema::create('member_points', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('customer_id');
                    $table->integer('points')->default(0);
                    $table->timestamps();
                    
                    $table->foreign('customer_id')
                          ->references('id')
                          ->on('customers')
                          ->onDelete('cascade');
                });
                
                $this->info('member_points table created successfully!');
            } catch (\Exception $e) {
                $this->error('Failed to create table: ' . $e->getMessage());
            }
        } else {
            $this->info('member_points table already exists.');
        }
    }
}
