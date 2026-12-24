<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject', 30);
            $table->string('topic', 50);
            $table->unsignedTinyInteger('level');
            $table->string('prompt', 500);
            $table->json('options');
            $table->string('answer', 100);
            $table->timestamps();

            $table->index(['user_id', 'subject', 'topic', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_questions');
    }
};
