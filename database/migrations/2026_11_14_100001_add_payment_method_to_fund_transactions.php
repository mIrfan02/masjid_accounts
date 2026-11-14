<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // How the donation was received: cash, bank transfer, JazzCash, Easypaisa... (see payment_methods())
    public function up(): void {
        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->string('payment_method', 30)->nullable()->default('cash')->after('amount');
        });
    }
    public function down(): void {
        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
    }
};
