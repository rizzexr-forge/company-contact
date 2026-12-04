# Company Contact

WordPress-плагин контактной формы: Gutenberg-блок, REST API, письмо администратору, HubSpot без SDK. В `theme/marvel` лежит тема с лендингом.

## Установка

Требуется Docker, Node.js, Git.

```bash
git clone https://github.com/rizzexr-forge/company-contact.git
cd company-contact
npm install
npx wp-env start
npx wp-env run cli wp theme activate marvel
npx wp-env run cli wp rewrite structure '/%postname%/'
npx wp-env run cli wp post create --post_type=page --post_title=Electricity --post_name=electricity --post_status=publish
npx wp-env run cli wp post create --post_type=page --post_title=Renewable --post_name=renewable --post_status=publish
```

Сайт: http://localhost:8888. Админка: `/wp-admin`, `admin` / `password`.

Настройки письма: Settings → Company Contact.

## HubSpot

`.wp-env.override.json`:

```json
{ "config": { "CC_HUBSPOT_TOKEN": "ключ" } }
```

Права ключа: `crm.objects.contacts.read`, `crm.objects.contacts.write`. Используется Service Key (новые Private App [не создаются](https://developers.hubspot.com/changelog/legacy-private-app-creation-sunset)).

```bash
npx wp-env start
npx wp-env run cli wp company-contact hubspot-test ivan@example.com
```

## Тесты и линтер

```bash
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact composer install
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpunit
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpcs
```

## Архитектура

```mermaid
flowchart TD
    A[Форма: render.php + view.js] -->|POST /wp-json/company/v1/contact| B{Nonce}
    B -->|нет| X1[403]
    B --> C[Sanitize]
    C --> D{Honeypot, time-trap, e-mail}
    D -->|ошибка| X2[400]
    D --> E{Rate-limit: 5 за 10 минут}
    E -->|превышен| X3[429]
    E --> F[Письмо админу]
    F --> G[Контакт в HubSpot]
    G --> H[Лог в таблицу cc_logs]
```

| Путь | Назначение |
|---|---|
| `company-contact.php` | подключение классов и хуков |
| `includes/class-cc-rest.php` | endpoint и проверки |
| `includes/class-cc-mailer.php` | письмо |
| `includes/class-cc-hubspot.php` | HubSpot |
| `includes/class-cc-logger.php` | лог, ротация 30 дней |
| `includes/class-cc-settings.php` | настройки |
| `includes/class-cc-cli.php` | WP-CLI |
| `blocks/contact-form/` | блок формы |
| `theme/marvel/` | тема лендинга |

## Безопасность

- nonce в `permission_callback`
- sanitize входных данных, escape вывода
- `$wpdb->insert`, `$wpdb->prepare`
- настройки только с правом `manage_options`
- ключ HubSpot вне репозитория

## Ограничения

- Локально нет почтового сервера: в логе `mail_failed`.
- Текст сообщения в базе не хранится.
- Отклонённые запросы в лог не пишутся.
- Ошибка HubSpot (в том числе дубль контакта) видна только по пустому `hubspot_id`.
- Тесты используют имитацию HubSpot.
- `filter_var` не принимает часть адресов, например с кириллицей.
- Переведены не все строки.
- Форма PowerPlay / ReFueler является вёрсткой и данные не отправляет.
- Мультисайт и double opt-in не реализованы.
- При удалении плагина таблица и настройки остаются.

## Trade-offs

| Решение | Плюс | Минус |
|---|---|---|
| Блок без сборки | простой запуск | в редакторе только заглушка |
| `contenteditable` + `execCommand` | без библиотек | `execCommand` устарел |
| Time-trap по полю из браузера | просто | значение можно подделать |
| Rate-limit по IP в транзиентах | без своей таблицы | общий лимит за одним IP, счётчик не атомарный |
| Nonce в HTML | стандарт WordPress | устаревает при кэшировании |
| Синхронный запрос в HubSpot | простой код | пользователь ждёт ответа |
| E-mail и IP в логе 30 дней | удобная диагностика | персональные данные |

## Демо

[docs/demo.mp4](docs/demo.mp4)
