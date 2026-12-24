<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_attempts', function (Blueprint $table) {
            $table->unsignedInteger('duration_seconds')->nullable()->after('question_count');
        });
    }

    public function down(): void
    {
        Schema::table('learning_attempts', function (Blueprint $table) {
            $table->dropColumn('duration_seconds');
        });
    }
};
