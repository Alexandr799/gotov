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
        Schema::create('charity_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('slug', 128)->unique();
            $table->text('short_description'); // до 5000 символов
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            $table->dateTime('start_date');
            $table->text('full_description')->nullable(); // до 50000 символов
            $table->decimal('total_donations', 15, 2)->default(0)->unsigned();
            $table->integer('sort_order')->default(1000000)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charity_projects');
    }
};
