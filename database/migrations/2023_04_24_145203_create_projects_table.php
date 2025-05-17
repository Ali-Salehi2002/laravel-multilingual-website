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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->boolean('active');
            $table->smallInteger('waiting')->nullable();
            $table->string('title');
            $table->string('mainimg');
            $table->string('secondimg')->nullable();
            $table->string('thirdimg')->nullable();
            $table->string('forthimg')->nullable();
            $table->text('description');
            $table->boolean('pin');
            $table->string('client');
            $table->smallInteger('month');
            $table->smallInteger('year');
            $table->boolean('status');
            $table->boolean('recyclebin')->default(0);
            $table->smallInteger('recyclebincountdown')->default(31);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
