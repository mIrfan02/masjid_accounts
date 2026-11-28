<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Unregistered (walk-in) donor: name typed by hand, optional phone for the WhatsApp receipt
        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->string('manual_donor_name', 150)->nullable()->after('person_id');
            $table->string('manual_donor_phone', 30)->nullable()->after('manual_donor_name');
        });

        // Secret donor is set once on the person, not on every transaction
        Schema::table('persons', function (Blueprint $table) {
            $table->boolean('is_secret')->default(false)->after('notes');
            $table->string('secret_nickname', 100)->nullable()->after('is_secret');
        });
    }

    public function down(): void
    {
        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->dropColumn(['manual_donor_name', 'manual_donor_phone']);
        });
        Schema::table('persons', function (Blueprint $table) {
            $table->dropColumn(['is_secret', 'secret_nickname']);
        });
    }
};
