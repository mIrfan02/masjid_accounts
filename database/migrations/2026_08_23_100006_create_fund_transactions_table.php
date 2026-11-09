<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('fund_transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('organization_type', ['masjid', 'madrassa']);
            $table->string('fund_type'); // friday, welfare, box, other, ramadan_zakat
            $table->string('donation_type')->nullable(); // For ramadan: zakat, sadaqah, fitrana, ramadan_donation, other
            $table->foreignId('person_id')->nullable()->constrained('persons')->onDelete('set null');
            $table->foreignId('group_id')->nullable()->constrained('groups')->onDelete('set null');
            $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('set null');
            $table->foreignId('box_location_id')->nullable()->constrained('box_locations')->onDelete('set null');
            $table->decimal('amount', 12, 2);
            $table->date('transaction_date');
            $table->unsignedTinyInteger('month')->nullable(); // 1-12
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_voided')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_type', 'fund_type']);
            $table->index(['month', 'year']);
            $table->index('transaction_date');
        });
    }
    public function down(): void { Schema::dropIfExists('fund_transactions'); }
};
