<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->date('date')->nullable()->after('description');
            $table->enum('status', ['penting', 'kurang penting', 'tidak penting'])->default('tidak penting')->after('date');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['date', 'status']);
        });
    }
};
