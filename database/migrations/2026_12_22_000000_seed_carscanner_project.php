<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private const TITLE = 'CarScanner OBD2 AI';

    public function up(): void
    {
        if (DB::table('projects')->where('title', self::TITLE)->exists()) {
            return;
        }

        DB::table('projects')->insert([
            'title' => self::TITLE,
            'url' => null,
            'screenshot_path' => '/images/portfolio/carscanner-obd2.jpg',
            'stack' => 'Android, Kotlin, Jetpack Compose, Navigation Compose',
            'description' => 'Вёрстка Android-приложения для автодиагностики по готовым макетам Figma: выбор языка, онбординг, подписка, подключение адаптера по Wi-Fi и Bluetooth, панель приборов со стрелочными датчиками, чтение и очистка кодов неисправностей, Freeze Frame, тест эмиссии, профиль и терминал. Нативный интерфейс без WebView, адаптация под разные экраны. Только интерфейс на тестовых данных.',
            'sort_order' => 7,
            'is_active' => true,
            'is_featured' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('projects')->where('title', self::TITLE)->delete();
    }
};
