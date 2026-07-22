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
        Schema::create('leads', function (Blueprint $table) {
    $table->id();
    $table->string('name')->nullable();
    $table->string('email');
    $table->string('company')->nullable();
    $table->string('project_type')->nullable();
    $table->json('features')->nullable();
    $table->string('tech_stack')->nullable();
    $table->integer('timeline_weeks')->nullable();
    $table->string('budget_range')->nullable();
    $table->enum('status', ['new', 'processing', 'proposal_sent', 'follow_up', 'won', 'lost'])->default('new');
    $table->json('raw_conversation')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
