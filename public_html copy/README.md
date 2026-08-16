# RemZona10 – Сеть автосервисов с фотоотчётом

Полнофункциональный веб-сервис для записи на ремонт, с личными кабинетами клиентов, мастеров, филиалов и глобальной админ-панелью.

## Технологии
- PHP 8+ (чистый PHP, без фреймворков)
- MySQL/MariaDB
- HTML5, CSS3, JavaScript (jQuery)
- AJAX (поллинг для чата и уведомлений)

## Установка

1. Склонируйте репозиторий в корневую папку веб-сервера.
2. Настройте веб-сервер так, чтобы **DocumentRoot** указывал на папку `public/`.
3. Создайте базу данных MySQL и импортируйте схему из `sql/schema.sql`.
4. Скопируйте `.env.example` в `.env` и заполните параметры подключения к БД и SMTP.
5. Убедитесь, что папки `public/assets/uploads/cars/`, `public/assets/uploads/reports/`, `public/assets/uploads/products/`, `public/assets/uploads/temp/` существуют и доступны для записи.
6. Настройте cron-задачи (опционально):
   - `php cron/remind_requests.php` – каждые 15 минут
   - `php cron/send_mileage_reminders.php` – раз в день
   - `php cron/clean_temp_files.php` – раз в день

## Настройка

- Все основные параметры в `config/config.php` и `.env`.
- Маршруты в `config/routes.php`.
- Для тестирования в БД создайте пользователя с ролью `admin` (можно прямо вставкой).

## Разработка

- Фронтенд: `public/assets/css/` и `public/assets/js/`
- Бэкенд: `app/Controllers/`, `app/Models/`, `app/Helpers/`
- Шаблоны: `app/Views/`

## Лицензия
MIT