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
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // creator
            $table->string('title'); // عنوان
            $table->string('employer'); // کارفرما
            $table->decimal('amount', 15, 2)->nullable(); // مبلغ
            $table->boolean('is_two_stage')->default(false); // تک مرحله ای یا دو مرحله ای
            $table->date('document_receive_date'); // تاریخ دریافت اسناد
            $table->date('proposal_deadline'); // مهلت ارایه پیشنهاد قیمت
            $table->enum('status', ['in_progress', 'concluded'])->default('in_progress'); // وضعیت
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
