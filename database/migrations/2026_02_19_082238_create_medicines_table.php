<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['Prescription', 'OTC', 'Vitamin', 'Supplement']);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->unsignedInteger('sales_count')->default(0);
            $table->boolean('requires_rx')->default(false);
            $table->string('tag', 50)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('type');
            $table->index('sales_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};