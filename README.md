# EcoCity

Сайт и платформа волонтёрских мероприятий Астаны на Laravel 12, PHP 8.4 и MySQL 8.4. Интерфейс работает без JavaScript.

![Волонтёры EcoCity](ecocity/public/images/hero.jpg)

**[Установка в OpenServer и демоаккаунты](expert_readme.txt)** · [Схема базы](db/er-diagram.pdf) · [Архитектура](decisions.md) · [Версии](CHANGELOG.md)

## Быстрый старт

Создайте пустые базы `ecocity` и `ecocity_test`. Скопируйте `ecocity/.env.example` в `ecocity/.env` и заполните настройки MySQL. В корне клона выполните команды

```sh
git config core.hooksPath .githooks
cd ecocity
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Откройте [localhost:8000](http://localhost:8000). В отдельных терминалах из каталога `ecocity` запустите `php artisan schedule:work` и `php artisan queue:work database`. Тесты запускаются командой `php artisan test` и пересоздают таблицы в `ecocity_test`.

## Что проверить

- Гость может выбрать акцию и отправить анкету на странице «Как стать волонтёром».
- Волонтёр может вступить в команду, капитан — управлять составом и регистрировать команду на мероприятия.
- Администратор рассматривает заявки, редактирует акции, отмечает посещаемость и выгружает отчёты.
- Учебная почта пишется в локальный журнал. Используйте только демонстрационные данные.
