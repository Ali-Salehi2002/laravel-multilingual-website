<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('document_custody_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machinery_document_id')->constrained('machinery_documents')->onDelete('cascade');
            $table->string('delivered_to'); // تحویل به - Person/entity receiving the document
            $table->date('delivery_date'); // تاریخ تحویل
            $table->date('return_date')->nullable(); // تاریخ برگشت
            $table->enum('status', ['تحویل شده', 'برگشت داده شده'])->default('تحویل شده'); // وضعیت
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_custody_records');
    }
};
