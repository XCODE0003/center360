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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type'); // intensive, annual
            $table->text('description');
            $table->text('target_audience')->nullable();
            $table->json('included_items')->nullable(); // техники, встречи и т.д.
            $table->json('pricing')->nullable(); // тарифы с ценами
            $table->date('start_date')->nullable();
            $table->integer('available_slots')->nullable();
            $table->integer('duration_months')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
