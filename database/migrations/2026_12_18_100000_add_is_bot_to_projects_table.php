<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Бот: Telegram-бот, а не сайт; нужен для фильтра на странице «Портфолио»
            $table->boolean('is_bot')->default(false)->after('is_concept');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('is_bot');
        });
    }
};
