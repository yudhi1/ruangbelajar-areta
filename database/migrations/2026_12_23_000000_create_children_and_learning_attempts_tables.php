<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nickname', 40);
            $table->string('avatar', 12)->default('🐢');
            $table->string('pin_hash');
            $table->unsignedTinyInteger('grade')->default(2);
            $table->timestamps();
        });

        Schema::create('learning_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->string('subject', 30);
            $table->string('topic', 50);
            $table->unsignedTinyInteger('score');
            $table->unsignedTinyInteger('question_count');
            $table->unsignedTinyInteger('stars');
            $table->json('answers');
            $table->timestamps();

            $table->index(['child_id', 'subject', 'topic']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_attempts');
        Schema::dropIfExists('children');
    }
};
