<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private const URL = 'https://en-sys.ru';

    public function up(): void
    {
        if (DB::table('projects')->where('url', self::URL)->exists()) {
            return;
        }

        DB::table('projects')->insert([
            'title' => 'ЭНСИС',
            'url' => self::URL,
            'screenshot_path' => '/images/portfolio/en-sys.jpg',
            'stack' => 'React, Vite, JavaScript, CSS, Onest и IBM Plex Mono, Schema.org, SEO',
            'description' => 'Сайт инженерной компании «ЭНСИС» (Иркутск): поставка оборудования, строительно-монтажные работы и пусконаладка для подстанций и распределительных сетей до 500 кВ. Одностраничник с разделами: услуги, системы (РЗА, ПА, УПАСК, АСУ ТП, АИИСКУЭ), этапы работы, допуски и лицензии, контакты. Форма запроса предложения с согласием на обработку персональных данных, история компании в модальном окне, анимированный главный экран с паузой, адаптивная вёрстка, SEO-разметка и микроразметка организации.',
            'sort_order' => 6,
            'is_active' => true,
            'is_featured' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('projects')->where('url', self::URL)->delete();
    }
};
