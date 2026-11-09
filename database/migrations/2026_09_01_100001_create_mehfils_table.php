<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mehfils', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('organization_type', ['masjid', 'madrassa', 'both'])->default('both');
            $table->date('event_date');
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('mehfil_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mehfil_id')->constrained('mehfils')->onDelete('cascade');
            $table->foreignId('person_id')->nullable()->constrained('persons')->onDelete('set null');
            $table->string('donor_name')->nullable(); // for walk-in donors not in system
            $table->decimal('amount', 12, 2);
            $table->date('donation_date');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('mehfil_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mehfil_id')->constrained('mehfils')->onDelete('cascade');
            $table->string('category'); // food, sound_system, decoration, transport, other
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->string('paid_to')->nullable();
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('mehfil_expenses');
        Schema::dropIfExists('mehfil_donations');
        Schema::dropIfExists('mehfils');
    }
};
