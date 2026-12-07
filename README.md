# Company Contact

WordPress-плагин контактной формы: Gutenberg-блок, REST API, письмо администратору, контакт в HubSpot без SDK, лог в своей таблице. В `theme/marvel` лежит тема с лендингом

Подробное описание устройства: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Что умеет

- Блок формы с полями First Name, Last Name, Subject, E-mail и Message с базовым форматированием (жирный, курсив).
- Отправка через `POST /wp-json/company/v1/contact` с nonce и `permission_callback`.
- Проверки на сервере: обязательные поля, e-mail, honeypot, time-trap, rate-limit.
- Письмо администратору. Тема и вступление берутся из настроек, при пустых настройках используется переводимый текст по умолчанию.
- Создание контакта в HubSpot через токен, без SDK, и WP-CLI команда для проверки.
- Лог отправок в таблицу `cc_logs` с ротацией 30 дней.
- Переводы: textdomain `company-contact`, файл `.pot` и русский перевод.

## Установка

Требуется Docker (запущенный Docker Desktop), Node.js, Git.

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

Форма находится на страницах `/electricity/` и `/renewable/`. Плагин активируется сам (его подключает `.wp-env.json`), при активации создаётся таблица логов и ставится ежедневная задача ротации.

Настройки письма: Settings → Company Contact.

## HubSpot

Токен хранится в константе `CC_HUBSPOT_TOKEN`, в репозиторий он не попадает. Локально его удобно положить в `.wp-env.override.json` (файл в `.gitignore`):

```json
{ "config": { "CC_HUBSPOT_TOKEN": "ключ" } }
```

Права ключа: `crm.objects.contacts.read`, `crm.objects.contacts.write`. Используется Service Key (новые Private App не создаются).

Проверка:

```bash
npx wp-env start
npx wp-env run cli wp company-contact hubspot-test ivan@example.com
```

В случае успеха команда выводит `Contact ID: ...`, при ошибке выводит причину (нет токена, ошибка запроса, контакт уже существует).

Без токена форма продолжает работать: письмо уходит, в логе будет пустой `hubspot_id`.

## API

`POST /wp-json/company/v1/contact`, заголовок `X-WP-Nonce` (nonce действия `wp_rest`), тело JSON:

| Поле | Описание |
|---|---|
| `first_name`, `last_name`, `subject` | текст, обязательные |
| `message` | HTML из редактора, обязательное (пустой текст вида `<p><br></p>` считается пустым) |
| `email` | обязательное, должно проходить `FILTER_VALIDATE_EMAIL` |
| `website` | honeypot, у человека всегда пустое |
| `ts` | Unix-время, когда форма была выведена. Отправка раньше чем через 3 секунды отклоняется |

Ответы:

| Статус | Код | Когда |
|---|---|---|
| 200 | — | `{"success": true}` письмо отправлено, `{"success": false}` письмо не отправилось |
| 400 | `cc_spam` | заполнен honeypot |
| 400 | `cc_too_fast` | нет `ts` или форма отправлена быстрее 3 секунд |
| 400 | `cc_missing_field` | пустое обязательное поле |
| 400 | `cc_bad_email` | неверный e-mail |
| 403 | `cc_bad_nonce` | нет или неверный nonce |
| 429 | `cc_rate_limit` | больше 5 запросов за 10 минут с одного IP |

## Тесты и линтер

```bash
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact composer install
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpunit
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpcs
```

Автоисправление стиля: заменить `phpcs` на `phpcbf`.

Что покрывают тесты (`tests/test-contact.php`, 10 тестов):

- запрос без nonce отклоняется (403);
- неверный e-mail (`cc_bad_email`);
- пустое поле и пустое rich-сообщение (`cc_missing_field`);
- слишком быстрая отправка (`cc_too_fast`);
- honeypot (`cc_spam`);
- шестой запрос подряд получает 429;
- успешная отправка пишет строку в лог, отклонённая не пишет;
- дубль контакта в HubSpot возвращает `cc_hubspot_duplicate`.

CI: GitHub Actions (`.github/workflows/ci.yml`) на каждый push и pull request запускает `phpcs` и `phpunit` в `wp-env`.

## Архитектура

```mermaid
flowchart TD
    A[Форма: render.php + view.js] -->|POST /wp-json/company/v1/contact| B{Nonce}
    B -->|нет| X1[403]
    B --> C[Sanitize]
    C --> D{Honeypot, time-trap}
    D -->|ошибка| X2[400]
    D --> M{Обязательные поля, e-mail}
    M -->|ошибка| X2
    M --> E{Rate-limit: 5 за 10 минут}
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
| `tests/` | PHPUnit-тесты |
| `languages/` | `.pot`, русский перевод |
| `theme/marvel/` | тема лендинга |

Архитектура: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Безопасность

- nonce проверяется в `permission_callback`
- sanitize входных данных (`sanitize_text_field`, `sanitize_email`, `wp_kses_post`), escape вывода
- `$wpdb->insert`, `$wpdb->prepare`
- страница настроек доступна только с правом `manage_options`
- ключ HubSpot вне репозитория
- сообщение в письме пропускается через `wp_kses_post`, остальные поля экранируются `esc_html`

## Ограничения

- Локально нет почтового сервера: в логе `mail_failed`.
- Текст сообщения в базе не хранится.
- Отклонённые запросы (спам, неверные данные, превышение лимита) в лог не пишутся.
- Ошибка HubSpot видна в логе только по пустому `hubspot_id`. Дубль контакта в коде имеет отдельный код `cc_hubspot_duplicate`, но в лог он не попадает.
- Тесты не обращаются к настоящему HubSpot, ответ подменяется.
- `filter_var` не принимает часть адресов, например с кириллицей.
- Нет ограничения длины полей и размера сообщения.
- Переведены не все строки (например, страница настроек).
- Форма PowerPlay / ReFueler на главной является вёрсткой и данные не отправляет.
- Мультисайт и double opt-in не реализованы.
- При удалении плагина таблица и настройки остаются.
- Блок в редакторе показывает только заглушку.

## Trade-offs

| Решение | Плюс | Минус |
|---|---|---|
| Блок без сборки | простой запуск | в редакторе только заглушка |
| `contenteditable` + `execCommand` | без библиотек | `execCommand` устарел |
| Time-trap по полю из браузера | просто | значение можно подделать |
| Rate-limit по IP в транзиентах | без своей таблицы | общий лимит за одним IP, счётчик не атомарный |
| Nonce в HTML | стандарт WordPress | устаревает при кэшировании |
| Синхронный запрос в HubSpot (таймаут 10 с) | простой код | пользователь ждёт ответа |
| E-mail и IP в логе 30 дней | удобная диагностика | персональные данные |
| Проверка e-mail через `filter_var` | встроено в PHP, без зависимостей | не полностью RFC |

## Демо

[docs/demo.mp4](docs/demo.mp4)# Company Contact

WordPress-плагин контактной формы: Gutenberg-блок, REST API, письмо администратору, контакт в HubSpot без SDK, лог в своей таблице. В `theme/marvel` лежит тема с лендингом

Подробное описание устройства: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Что умеет

- Блок формы с полями First Name, Last Name, Subject, E-mail и Message с базовым форматированием (жирный, курсив).
- Отправка через `POST /wp-json/company/v1/contact` с nonce и `permission_callback`.
- Проверки на сервере: обязательные поля, e-mail, honeypot, time-trap, rate-limit.
- Письмо администратору. Тема и вступление берутся из настроек, при пустых настройках используется переводимый текст по умолчанию.
- Создание контакта в HubSpot через токен, без SDK, и WP-CLI команда для проверки.
- Лог отправок в таблицу `cc_logs` с ротацией 30 дней.
- Переводы: textdomain `company-contact`, файл `.pot` и русский перевод.

## Установка

Требуется Docker (запущенный Docker Desktop), Node.js, Git.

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

Форма находится на страницах `/electricity/` и `/renewable/`. Плагин активируется сам (его подключает `.wp-env.json`), при активации создаётся таблица логов и ставится ежедневная задача ротации.

Настройки письма: Settings → Company Contact.

## HubSpot

Токен хранится в константе `CC_HUBSPOT_TOKEN`, в репозиторий он не попадает. Локально его удобно положить в `.wp-env.override.json` (файл в `.gitignore`):

```json
{ "config": { "CC_HUBSPOT_TOKEN": "ключ" } }
```

Права ключа: `crm.objects.contacts.read`, `crm.objects.contacts.write`. Используется Service Key (новые Private App не создаются).

Проверка:

```bash
npx wp-env start
npx wp-env run cli wp company-contact hubspot-test ivan@example.com
```

В случае успеха команда выводит `Contact ID: ...`, при ошибке выводит причину (нет токена, ошибка запроса, контакт уже существует).

Без токена форма продолжает работать: письмо уходит, в логе будет пустой `hubspot_id`.

## API

`POST /wp-json/company/v1/contact`, заголовок `X-WP-Nonce` (nonce действия `wp_rest`), тело JSON:

| Поле | Описание |
|---|---|
| `first_name`, `last_name`, `subject` | текст, обязательные |
| `message` | HTML из редактора, обязательное (пустой текст вида `<p><br></p>` считается пустым) |
| `email` | обязательное, должно проходить `FILTER_VALIDATE_EMAIL` |
| `website` | honeypot, у человека всегда пустое |
| `ts` | Unix-время, когда форма была выведена. Отправка раньше чем через 3 секунды отклоняется |

Ответы:

| Статус | Код | Когда |
|---|---|---|
| 200 | — | `{"success": true}` письмо отправлено, `{"success": false}` письмо не отправилось |
| 400 | `cc_spam` | заполнен honeypot |
| 400 | `cc_too_fast` | нет `ts` или форма отправлена быстрее 3 секунд |
| 400 | `cc_missing_field` | пустое обязательное поле |
| 400 | `cc_bad_email` | неверный e-mail |
| 403 | `cc_bad_nonce` | нет или неверный nonce |
| 429 | `cc_rate_limit` | больше 5 запросов за 10 минут с одного IP |

## Тесты и линтер

```bash
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact composer install
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpunit
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpcs
```

Автоисправление стиля: заменить `phpcs` на `phpcbf`.

Что покрывают тесты (`tests/test-contact.php`, 10 тестов):

- запрос без nonce отклоняется (403);
- неверный e-mail (`cc_bad_email`);
- пустое поле и пустое rich-сообщение (`cc_missing_field`);
- слишком быстрая отправка (`cc_too_fast`);
- honeypot (`cc_spam`);
- шестой запрос подряд получает 429;
- успешная отправка пишет строку в лог, отклонённая не пишет;
- дубль контакта в HubSpot возвращает `cc_hubspot_duplicate`.

CI: GitHub Actions (`.github/workflows/ci.yml`) на каждый push и pull request запускает `phpcs` и `phpunit` в `wp-env`.

## Архитектура

```mermaid
flowchart TD
    A[Форма: render.php + view.js] -->|POST /wp-json/company/v1/contact| B{Nonce}
    B -->|нет| X1[403]
    B --> C[Sanitize]
    C --> D{Honeypot, time-trap}
    D -->|ошибка| X2[400]
    D --> M{Обязательные поля, e-mail}
    M -->|ошибка| X2
    M --> E{Rate-limit: 5 за 10 минут}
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
| `tests/` | PHPUnit-тесты |
| `languages/` | `.pot`, русский перевод |
| `theme/marvel/` | тема лендинга |

Архитектура: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Безопасность

- nonce проверяется в `permission_callback`
- sanitize входных данных (`sanitize_text_field`, `sanitize_email`, `wp_kses_post`), escape вывода
- `$wpdb->insert`, `$wpdb->prepare`
- страница настроек доступна только с правом `manage_options`
- ключ HubSpot вне репозитория
- сообщение в письме пропускается через `wp_kses_post`, остальные поля экранируются `esc_html`

## Ограничения

- Локально нет почтового сервера: в логе `mail_failed`.
- Текст сообщения в базе не хранится.
- Отклонённые запросы (спам, неверные данные, превышение лимита) в лог не пишутся.
- Ошибка HubSpot видна в логе только по пустому `hubspot_id`. Дубль контакта в коде имеет отдельный код `cc_hubspot_duplicate`, но в лог он не попадает.
- Тесты не обращаются к настоящему HubSpot, ответ подменяется.
- `filter_var` не принимает часть адресов, например с кириллицей.
- Нет ограничения длины полей и размера сообщения.
- Переведены не все строки (например, страница настроек).
- Форма PowerPlay / ReFueler на главной является вёрсткой и данные не отправляет.
- Мультисайт и double opt-in не реализованы.
- При удалении плагина таблица и настройки остаются.
- Блок в редакторе показывает только заглушку.

## Trade-offs

| Решение | Плюс | Минус |
|---|---|---|
| Блок без сборки | простой запуск | в редакторе только заглушка |
| `contenteditable` + `execCommand` | без библиотек | `execCommand` устарел |
| Time-trap по полю из браузера | просто | значение можно подделать |
| Rate-limit по IP в транзиентах | без своей таблицы | общий лимит за одним IP, счётчик не атомарный |
| Nonce в HTML | стандарт WordPress | устаревает при кэшировании |
| Синхронный запрос в HubSpot (таймаут 10 с) | простой код | пользователь ждёт ответа |
| E-mail и IP в логе 30 дней | удобная диагностика | персональные данные |
| Проверка e-mail через `filter_var` | встроено в PHP, без зависимостей | не полностью RFC |

## Демо

[docs/demo.mp4](docs/demo.mp4)