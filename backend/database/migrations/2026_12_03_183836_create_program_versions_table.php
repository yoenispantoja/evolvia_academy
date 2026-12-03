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
        Schema::create('program_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_program_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('name');
            $table->text('description');
            $table->unsignedInteger('estimated_minutes')->default(0);
            $table->json('objectives')->nullable();
            $table->json('certification_requirements')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->unique(['training_program_id', 'version']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_versions');
    }
};
