<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->enum('organization_type', ['masjid', 'madrassa']);
            $table->string('category');        // salary, utility, maintenance, grocery, other
            $table->string('subcategory')->nullable(); // school_staff, masjid_staff, tandoor, milk, etc.
            $table->string('custom_description')->nullable(); // for "other" category
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->unsignedTinyInteger('month')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('paid_to')->nullable();         // vendor / staff name
            $table->enum('payment_method', ['cash', 'bank_transfer', 'cheque', 'other'])->default('cash');
            $table->text('notes')->nullable();
            // For salary: link to person
            $table->foreignId('person_id')->nullable()->constrained('persons')->onDelete('set null');
            $table->string('salary_month_year')->nullable(); // "August 2026"
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_voided')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_type', 'category']);
            $table->index(['month', 'year']);
            $table->index('expense_date');
        });

        Schema::create('expense_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained('expenses')->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_attachments');
        Schema::dropIfExists('expenses');
    }
};
