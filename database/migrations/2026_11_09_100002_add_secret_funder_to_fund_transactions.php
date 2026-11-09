<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->boolean('is_secret')->default(false)->after('box_location_id');
            $table->string('secret_nickname')->nullable()->after('is_secret'); // shown instead of the real name
        });
    }
    public function down(): void {
        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->dropColumn(['is_secret', 'secret_nickname']);
        });
    }
};
