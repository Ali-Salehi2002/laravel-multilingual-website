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
        Schema::create('machinery_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machinery_id')->constrained('machineries')->onDelete('cascade');
            $table->string('document_name'); // Document name (e.g., "برگ سبز", "کارت خودرو")
            $table->foreignId('document_place_id')->nullable()->constrained('document_places')->onDelete('set null');
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('machinery_documents');
    }
};
