# Course Store

Простой интернет-магазин на Laravel для учебных целей.

## 🚀 Функционал

- Каталог товаров (CRUD)
- Корзина и оформление заказа
- Пользователь и админская роли
- REST API с Sanctum

## 📦 Стек

- Laravel 10+
- PHP 8.2+
- MySQL
- Sanctum
- Eloquent
- Git, GitHub

## 📁 Как запустить

```bash
git clone https://github.com/34ebh34bh/-course-store.git
cd course-store
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
