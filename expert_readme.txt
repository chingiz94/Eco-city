EcoCity · установка и проверка

Среда
Проверено на PHP 8.4, Laravel 12 и MySQL 8.4 в Linux. Для Windows используйте Open Server Panel с PHP 8.4, MySQL 8.4 и Composer 2. Нужны Git 2.30+, расширения pdo_mysql, mbstring, gd с WebP, fileinfo, openssl, tokenizer, ctype, dom, xml, xmlwriter, curl и zip. Выполняйте команды в консоли OpenServer с выбранным PHP. Убедитесь через php -v и php -m. Node.js не нужен.

Установка
1. В каталоге проектов выполните
git clone --branch main https://github.com/chingiz94/Eco-city.git
cd Eco-city
git config core.hooksPath .githooks
cd ecocity

2. Через phpMyAdmin или mysql создайте две отдельные базы.
CREATE DATABASE ecocity CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE ecocity_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

3. Выполните из ecocity в cmd.exe
copy .env.example .env
composer install
php artisan key:generate

В Git Bash вместо copy используйте cp. Укажите в .env свои DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD. В OpenServer 6 адрес сервера может быть MySQL-8.4 или IP из настроек модуля. Оставьте DB_DATABASE=ecocity. Пользователю MySQL нужны права на обе базы. В phpunit.xml тесты используют ecocity_test, содержимое этой базы удаляется при тестах. Не используйте рабочую базу для тестов. Оставьте MAIL_MAILER=log, QUEUE_CONNECTION=database, SESSION_DRIVER=database, SESSION_ENCRYPT=true и APP_DEBUG=false.

4. На новой базе выполните
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000

Задайте APP_URL=http://127.0.0.1:8000 и откройте этот адрес. Если используете домен OpenServer, направьте корень сайта на каталог Eco-city/ecocity/public, включите перенаправление на index.php и укажите URL домена в APP_URL. В таком режиме artisan serve не требуется. Для создания символической ссылки Windows может потребоваться включить режим разработчика.

5. В двух дополнительных консолях из ecocity запустите
php artisan schedule:work
php artisan queue:work database --tries=3

Разовое закрытие просроченных регистраций выполняет php artisan events:close-registrations. Планировщик вызывает команду каждую минуту. Письма доступны в storage/logs/laravel.log. В журнале почты есть временные пароли, не публикуйте его. Для реальной эксплуатации замените log на защищённый SMTP и удалите демонстрационные аккаунты.

Проверка
php artisan test
php vendor/bin/pint --test
php artisan route:list --except-vendor

Для сброса только демонстрационной базы используйте php artisan migrate:fresh --seed. Команда удалит все её таблицы. Откат миграций — php artisan migrate:rollback --step=999. Отдельная нагрузочная выборка добавляется один раз командой php artisan db:seed --class=LoadTestSeeder. После проверки заново создайте демоданные. Дамп db/ecocity.sql содержит даты на момент экспорта, для актуальных дат предпочтительны сидеры. Не импортируйте дамп поверх миграций.

Демонстрационные учётные записи
admin@ecocity.wsk / adminpass
admin2@ecocity.wsk / adminpass2
user01@ecocity.wsk … user30@ecocity.wsk / userpass1
Капитаны — user01, user06, user13, user21, user24 и user26. У user27, user28 и user29 нет команды. Вход user30 заблокирован.
Действующая демоссылка — /invite/TESTINVITE0000000000000000000000000000001
Просроченная — /invite/TESTINVITE0000000000000000000000000000002

Демонстрация без JavaScript
Откройте /events/1 гостем и проверьте 12 занятых мест. У user01 на /events/2 регистрация пересекается с первой акцией. У user13 на /events/3 отмените участие, затем у user01 проверьте уведомления и статус. Для проверки отчётов войдите администратором и откройте /reports/events/5. В снимке 12 человек, присутствовали 10. В /applications одобрите заявку №2 и проверьте письмо в журнале.

Ограничения
Сборка проверялась в Linux и Chromium. OpenServer под Windows и Firefox Developer Edition отдельно не проверялись. Проект использует MySQL 8.4 по выбору заказчика. Реальная история работы короче семи дней и не охватывает пять разных дней. Первый общий коммит создаёт основу пустого репозитория. Защиту веток и выбор основной ветки определяют настройки GitHub. Репозиторий на момент разработки публичный. Демоданные не предназначены для публичного рабочего сервера.

Маршруты приложения
GET              /
GET              /about
GET              /applications
POST             /applications/{id}
GET              /audit
GET              /events
POST             /events
GET              /events/new
GET              /events/{id}
POST             /events/{id}
DELETE           /events/{id}
POST             /events/{id}/attendance
GET              /events/{id}/edit
POST             /events/{id}/registrations
DELETE           /events/{id}/registrations/{reg}
POST             /events/{id}/status
GET              /invite/{token}
POST             /invite/{token}
GET              /login
POST             /login
POST             /logout
GET              /notifications
POST             /notifications/read/{id?}
GET              /profile
POST             /profile
GET              /profile/password
POST             /profile/password
GET              /register
POST             /register
GET              /reports
GET              /reports/events/{id}
GET              /reports/events/{id}.csv
GET              /sitemap.xml
GET              /teams
POST             /teams
GET              /teams/new
GET              /teams/{id}
POST             /teams/{id}
GET              /teams/{id}/edit
POST             /teams/{id}/invites
POST             /teams/{id}/invites/{invite}
POST             /teams/{id}/remove/{user}
POST|DELETE      /teams/{id}/requests
POST             /teams/{id}/requests/{item}
POST             /teams/{id}/transfer/{user}
GET              /users
GET              /users/export.csv
POST|DELETE      /users/{id}/block
GET              /volunteer
POST             /volunteer
GET              /volunteer/thanks
GET              /robots.txt (статический файл)
