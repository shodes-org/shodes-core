# Example settings

This is an example of the settings file `.env` for work on your own computer. How to use it is part of [the installation steps](README.md#install).

```ini
APP_NAME=shodes
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=en
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shodes
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

VITE_APP_NAME="${APP_NAME}"
```

- `APP_KEY` stays empty here. The command `php artisan key:generate` writes the key into `.env`. Run it in the core folder, which holds this file.
- `DB_PASSWORD` is empty here. If your MySQL server needs a password, enter it only in `.env`.
- `APP_DEBUG=true` shows details of errors. On a server that others can reach, it must be `false`.

Never write a real password or key into this file. It is stored in Git.
