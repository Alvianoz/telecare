<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('medical_field');
            $table->text('description')->nullable();
            $table->string('avatar')->nullable();
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->unsignedSmallInteger('years_of_experience')->default(0);
            $table->boolean('is_available')->default(false);
            $table->unsignedInteger('consultation_fee')->default(0);
            $table->timestamps();

            $table->index('medical_field');
            $table->index('is_available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};