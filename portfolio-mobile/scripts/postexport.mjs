// Для публикации в подпапке сайта: каждому маршруту — свой index.html,
// чтобы прямые ссылки (/habits/today) открывались без серверного fallback.
import { copyFileSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';

const dir = resolve(process.argv[2] ?? 'dist-site');
// Рамка телефона для десктопа: css кладём рядом и подключаем в главный index.html.
copyFileSync(new URL('./phone-frame.css', import.meta.url), join(dir, 'phone-frame.css'));
const indexPath = join(dir, 'index.html');
const base = process.env.EXPO_BASE_URL ?? '/concepts/mobile';
let html = readFileSync(indexPath, 'utf8');
if (!html.includes('phone-frame.css')) {
  html = html.replace('</head>', `<link rel="stylesheet" href="${base}/phone-frame.css"/></head>`);
  writeFileSync(indexPath, html);
}
const routes = [
  'habits', 'habits/welcome', 'habits/today', 'habits/detail', 'habits/add',
  'barber/services', 'barber/masters', 'barber/time', 'barber/confirm',
  'grocery/home', 'grocery/catalog', 'grocery/product', 'grocery/cart',
  'fitness/plan', 'fitness/workout', 'fitness/history', 'fitness/profile',
  'audio/home', 'audio/book', 'audio/player', 'audio/library',
];
for (const route of routes) {
  const target = join(dir, route, 'index.html');
  mkdirSync(dirname(target), { recursive: true });
  copyFileSync(join(dir, 'index.html'), target);
}
console.log(`index.html скопирован для ${routes.length} маршрутов`);
