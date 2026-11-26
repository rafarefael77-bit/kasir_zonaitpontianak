<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transactions')
            && Schema::hasColumn('transactions', 'total_prince')
            && ! Schema::hasColumn('transactions', 'total_price')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->renameColumn('total_prince', 'total_price');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transactions')
            && Schema::hasColumn('transactions', 'total_price')
            && ! Schema::hasColumn('transactions', 'total_prince')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->renameColumn('total_price', 'total_prince');
            });
        }
    }
};
