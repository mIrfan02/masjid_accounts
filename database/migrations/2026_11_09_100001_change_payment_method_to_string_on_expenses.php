<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // The enum blocked new methods (JazzCash, Easypaisa). Allowed values now live in payment_methods().
    public function up(): void {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('payment_method', 30)->nullable()->default('cash')->change();
        });
    }
    public function down(): void {
        Schema::table('expenses', function (Blueprint $table) {
            $table->enum('payment_method', ['cash', 'bank_transfer', 'cheque', 'other'])->default('cash')->change();
        });
    }
};
