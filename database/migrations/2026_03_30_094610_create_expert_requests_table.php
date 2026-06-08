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
        Schema::create('expert_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('academic_degree')->nullable();
            $table->string('expertise_area');
            $table->string('email');
            $table->string('phone');
            $table->text('research_interests')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new'); // new, reviewed, approved, rejected
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expert_requests');
    }
};
