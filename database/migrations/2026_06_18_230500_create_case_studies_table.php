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
        Schema::create('case_studies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->longText('scenario');
            $table->json('options');
            $table->string('correct_option');
            $table->text('feedback_correct');
            $table->text('feedback_incorrect');
            $table->text('reflection');
            $table->text('recommended_conduct');
            $table->unsignedInteger('points_awarded')->default(25);
            $table->unsignedInteger('order_index')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
