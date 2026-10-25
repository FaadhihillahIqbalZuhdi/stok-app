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
        Schema::create('eoq_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();

            $table->string('periode');
            $table->integer('demand')->nullable();
            $table->decimal('avg_daily_usage', 10, 2)->nullable();
            $table->decimal('max_daily_usage', 10, 2)->nullable();

            // hasil perhitungan
            $table->decimal('eoq', 10, 2)->nullable();
            $table->decimal('order_frequency', 10, 2)->nullable();
            $table->integer('safety_stock')->nullable();
            $table->integer('reorder_point')->nullable();

            $table->timestamps();
            $table->index('periode');
            $table->unique(['material_id', 'periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eoq_calculations');
    }
};
