<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('special_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('organization_type', ['masjid', 'madrassa', 'both'])->default('both');
            $table->text('description')->nullable();
            $table->decimal('target_amount', 12, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'completed', 'paused'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('project_fundings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('special_projects')->onDelete('cascade');
            $table->foreignId('person_id')->nullable()->constrained('persons')->onDelete('set null');
            $table->string('donor_name')->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('funding_date');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('project_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('special_projects')->onDelete('cascade');
            $table->string('category');
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->string('paid_to')->nullable();
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable(); // free-text note for each entry
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('project_expenses');
        Schema::dropIfExists('project_fundings');
        Schema::dropIfExists('special_projects');
    }
};
