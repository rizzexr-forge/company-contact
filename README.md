# Company contact

WordPress плагин: контактная форма в виде Gutenberg-блока

## Установка
Нужны Docker Desktop, Node.js и Git

```bash
git clone https://github.com/rizzexr-forge/company-contact.git
cd company-contact
npm install
npx wp-env start
```

Сайт: http://localhost:8888/wp-admin (логин `admin`, пароль `password`)

1. Добавить на страницу блок **Contact Form**.
2. Тема и вступление письма: **Настройки > Company Contact**.

### HubSpot
Создать в корне файл `.wp-env.override.json`, в терминале `npx wp-env start`:
 
```json
{ "config": { "CC_HUBSPOT_TOKEN": "ваш_ключ" } }
```

### Тесты и линтер
 
```bash
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact composer install
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpunit
npx wp-env run tests-cli --env-cwd=wp-content/plugins/company-contact vendor/bin/phpcs
```
 
Те же проверки запускает GitHub Actions (`.github/workflows/ci.yml`)

## Архитектура
 
```mermaid
flowchart TD
    A[Gutenberg-блок: render.php + view.js] -->|POST /wp-json/company/v1/contact| B{Nonce}
    B -->|нет| X1[403]
    B --> C[Sanitize]
    C --> D{Honeypot, time-trap, e-mail}
    D -->|не прошёл| X2[400]
    D --> E{Rate-limit: 5 за 10 минут}
    E -->|превышен| X3[429]
    E --> F[CC_Mailer: письмо админу]
    F --> G[CC_HubSpot: создание контакта]
    G --> H[CC_Logger: таблица cc_logs]
```
 
| Файл | Роль |
|---|---|
| `company-contact.php` | подключение классов и хуков |
| `includes/class-cc-rest.php` | REST endpoint, проверки |
| `includes/class-cc-mailer.php` | письмо администратору |
| `includes/class-cc-hubspot.php` | запрос к HubSpot через `wp_remote_post` |
| `includes/class-cc-logger.php` | таблица логов, ротация 30 дней (WP-Cron) |
| `includes/class-cc-settings.php` | страница настроек |
| `includes/class-cc-cli.php` | команда WP-CLI |
| `blocks/contact-form/` | блок формы |

## Безопасность
 
- nonce в `permission_callback`;
- очистка входных данных и экранирование вывода;
- `$wpdb->insert` и `$wpdb->prepare` для запросов с данными;
- настройки доступны только с правом `manage_options`;
- ключ HubSpot хранится вне репозитория.

## Ограничения
 
- Интеграция с HubSpot проверена с Service Key; тесты используют имитацию ответа
- В локальном окружении нет почтового сервера, поэтому форма показывает «Письмо не отправлено», а в логе стоит `mail_failed`.
- Текст сообщения в базе не хранится: если не сработают и почта, и HubSpot, он будет потерян.
- Отклонённые запросы (спам, неверный e-mail) в лог не пишутся.
- Ошибка HubSpot, в том числе для уже существующего контакта, видна только по пустому `hubspot_id`.
- `filter_var` не принимает часть допустимых по RFC адресов, например с кириллицей.
- Надписи на странице настроек и в редакторе блока переведены не полностью.
- Мультисайт и double opt-in не реализованы.
- При удалении плагина таблица и настройки остаются.

## Trade-offs
 
| Решение | Плюс | Минус |
|---|---|---|
| Блок без сборки (без JSX и webpack) | проще запуск | в редакторе только заглушка |
| `contenteditable` и `execCommand` | форматирование без библиотек | `execCommand` считается устаревшим |
| Time-trap по полю `ts` из браузера | просто | бот может подделать значение |
| Rate-limit по IP в транзиентах | без своей таблицы | общий лимит для всех за одним IP, счётчик не атомарный |
| Nonce выводится в HTML | стандартный механизм WordPress | при кэшировании страницы устаревает |
| Синхронный запрос к HubSpot | простой код | пользователь ждёт ответа HubSpot |
| E-mail и IP в логе, хранение 30 дней | удобно разбирать проблемы | это персональные данные |
