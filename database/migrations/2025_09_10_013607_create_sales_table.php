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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('company_name')->nullable();
            $table->string('responsible_name')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();

            // negotiations
            $table->enum('negotiation_start', [
                'تماس ورودی',
                'تماس خروجی',
                'حضوری',
                'سایت',
                'سایر'
            ])->nullable();
            $table->text('main_negotiation')->nullable();

            // dates
            $table->date('negotiation_date')->nullable();   // تاریخ مذاکره
            $table->date('next_negotiation_date')->nullable(); // تاریخ مذاکره بعدی

            // final step
            $table->enum('final_result', ['lost', 'sold'])->nullable();
            $table->string('reason')->nullable();
            $table->decimal('total_price', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
