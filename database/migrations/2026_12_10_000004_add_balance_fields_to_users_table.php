<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->after('account_type');
            $table->decimal('total_deposits', 15, 2)->default(0)->after('balance');
            $table->decimal('total_withdrawals', 15, 2)->default(0)->after('total_deposits');
            $table->decimal('total_profit', 15, 2)->default(0)->after('total_withdrawals');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['balance', 'total_deposits', 'total_withdrawals', 'total_profit']);
        });
    }
};
