<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Default discount per student, pre-filled when recording a month's fee
        Schema::table('students', function (Blueprint $table) {
            $table->decimal('fee_discount', 10, 2)->default(0)->after('monthly_fee');
        });
        // Discount actually given for that month; net payable = amount_due - discount
        Schema::table('student_fee_records', function (Blueprint $table) {
            $table->decimal('discount', 10, 2)->default(0)->after('amount_due');
        });
    }
    public function down(): void {
        Schema::table('student_fee_records', function (Blueprint $table) {
            $table->dropColumn('discount');
        });
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('fee_discount');
        });
    }
};
