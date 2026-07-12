<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {

    public function up(): void
    {

        Schema::create('projects', function (Blueprint $table) {


            $table->id();

            // Owner du projet
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');

            $table->text('description')
                ->nullable();

            $table->enum('status', [

                'planning',
                'active',
                'completed',
                'cancelled'

            ])
                ->default('planning');


            $table->enum('priority', [

                'low',
                'medium',
                'high',
                'urgent'

            ])
                ->default('medium');


            $table->date('start_date')
                ->nullable();

            $table->date('end_date')
                ->nullable();

            $table->timestamps();

        });

    }



    public function down(): void
    {

        Schema::dropIfExists('projects');

    }

};