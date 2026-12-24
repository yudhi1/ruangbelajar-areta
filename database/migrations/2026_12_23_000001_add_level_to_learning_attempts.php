<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_attempts', function (Blueprint $table) {
            $table->unsignedTinyInteger('level')->default(1)->after('topic');
            $table->index(['child_id', 'subject', 'topic', 'level']);
        });
    }

    public function down(): void
    {
        Schema::table('learning_attempts', function (Blueprint $table) {
            $table->dropIndex(['child_id', 'subject', 'topic', 'level']);
            $table->dropColumn('level');
        });
    }
};
