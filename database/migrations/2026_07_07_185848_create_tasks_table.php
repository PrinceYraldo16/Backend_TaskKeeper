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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('title');
        $table->text('description')
              ->nullable();

        $table->date('due_date')
              ->nullable();

        $table->enum('priority', [
            'low',
            'medium',
            'high'
        ])
        ->default('medium');

        $table->enum('status',[
            'todo',
            'in_progress',
            'completed'
        ])
        ->default('todo');

        $table->json('tags')
              ->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
