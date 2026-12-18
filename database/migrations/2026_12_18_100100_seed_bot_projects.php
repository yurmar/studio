<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private function items(): array
    {
        return [
            [
                'slug' => 'barber-bot',
                'title' => 'Запись к парикмахеру — Telegram-бот',
                'stack' => 'Python, aiogram, PostgreSQL, asyncpg, Telegram Bot API, systemd',
                'description' => 'Бот записи клиентов к мастеру. Работает как приложение в одном обновляемом сообщении: клиент выбирает услугу, длительность (1 или 2 часа), дату в календаре и свободный час, видит свои записи, отменяет и переносит их. Недоступные дни отмечены точкой, двойное бронирование одного часа исключено. Напоминания за сутки и за 2 часа с кнопками «Подтверждаю» и «Отменить». Панель мастера: записи по дням, запись по телефону, закрытие дней и часов, отметка «не пришёл», список услуг и цен, уведомления о новых записях. Резервное копирование базы и автоперезапуск на сервере.',
                'sort_order' => 7,
            ],
            [
                'slug' => 'plusuy-studio-bot',
                'title' => 'Заявки в студию — Telegram-бот',
                'stack' => 'Python, aiogram, aiohttp, Telegram Bot API, REST API',
                'description' => 'Бот студии «Плюсуй» для приёма заявок на разработку. Пошаговый диалог: контакт, задача, бюджет и сроки, команды /order и /cancel. Заявка уходит в API сайта студии, клиент получает ссылку на бриф с уже подставленными данными, а владелец — уведомление о новой заявке.',
                'sort_order' => 8,
            ],
            [
                'slug' => 'plusuy-bot',
                'title' => 'Подтверждение регистрации «Плюсуй» — Telegram-бот',
                'stack' => 'Python, aiogram, aiohttp, Telegram Bot API, REST API',
                'description' => 'Служебный бот экосистемы «Плюсуй». Пользователь переходит из приложения по ссылке с одноразовым токеном, бот привязывает Telegram-аккаунт к профилю через внутренний API и присылает код подтверждения. Код действует 10 минут, затем сообщение с ним удаляется. Понятные ответы для устаревшей ссылки и аккаунта, уже привязанного к другому профилю.',
                'sort_order' => 9,
            ],
            [
                'slug' => 'aisoc-bot',
                'title' => 'YMAISoc — Telegram-бот агента соцсетей',
                'stack' => 'Python, aiogram, aiohttp, Telegram Bot API, HTTP API',
                'description' => 'Бот-помощник приложения YMAISoc для ведения соцсетей. Присылает черновики постов для Telegram, ВКонтакте, Facebook и Instagram на согласование, принимает решения кнопками «Одобрить», «Править», «Отклонить», в том числе с автопубликацией в Telegram. Показывает контент-план на сегодня и на неделю, посты без решения, принимает картинки, ролики и карусели, напоминает о публикациях. С приложением общается через защищённый HTTP API.',
                'sort_order' => 10,
            ],
            [
                'slug' => 'ymmonitor-bot',
                'title' => 'YMMonitor — Telegram-бот оповещений',
                'stack' => 'Python, Telegram Bot API, HTTPS, HMAC',
                'description' => 'Ретранслятор Telegram для приложения YMMonitor, написанный на одной стандартной библиотеке Python. Присылает оповещения о падении VPN, утечках адреса и итогах недели, принимает команды и кнопки: пауза на 15 минут или час, проверка сейчас, разрешить адрес или страну, настройка видов уведомлений. Приложение обращается к серверу по HTTPS с подписью запросов HMAC.',
                'sort_order' => 11,
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->items() as $item) {
            $slug = $item['slug'];
            unset($item['slug']);
            if (DB::table('projects')->where('title', $item['title'])->exists()) {
                continue;
            }
            DB::table('projects')->insert($item + [
                'url' => null,
                'screenshot_path' => "/images/portfolio/bot-{$slug}.jpg",
                'is_active' => true,
                'is_featured' => false,
                'is_concept' => false,
                'is_bot' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('projects')->where('is_bot', true)->whereIn('title', array_column($this->items(), 'title'))->delete();
    }
};
