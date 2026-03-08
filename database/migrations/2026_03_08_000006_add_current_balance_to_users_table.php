<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('current_balance', 15, 2)->default(0)->after('payday_day_of_month');
        });

        // Set existing users' balance from their transactions (income - expense)
        DB::table('users')->orderBy('id')->chunk(100, function ($users) {
            foreach ($users as $user) {
                $income = DB::table('transactions')
                    ->where('user_id', $user->id)
                    ->where('type', 'income')
                    ->sum('amount');
                $expense = DB::table('transactions')
                    ->where('user_id', $user->id)
                    ->where('type', 'expense')
                    ->sum('amount');
                DB::table('users')->where('id', $user->id)->update([
                    'current_balance' => $income - $expense,
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('current_balance');
        });
    }
};
