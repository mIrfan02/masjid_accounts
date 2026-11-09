<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number')->nullable();
            $table->string('designation')->nullable(); // imam, teacher, cleaner, etc.
            $table->enum('organization_type', ['masjid', 'madrassa', 'both'])->default('madrassa');
            $table->decimal('monthly_salary', 12, 2)->nullable();
            $table->date('joining_date')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_type', 'is_active']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('staff_id')->nullable()->after('person_id')->constrained('staff')->onDelete('set null');
        });
    }
    public function down(): void {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('staff_id');
        });
        Schema::dropIfExists('staff');
    }
};
