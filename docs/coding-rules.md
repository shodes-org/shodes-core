# Coding rules

These rules say how code is written in `shodes`. They apply to people and to AI tools. How a change gets into the project is in the [working rules](working-rules.md). How pages look and behave is in the [design rules](design-rules.md). To install the project, follow the [README](../README.md).

## The parts of the project

| Term | What it means here |
| --- | --- |
| Laravel | The PHP framework that runs on the server. |
| Vue | The library that builds the pages in the browser. |
| Inertia | The link between the two: Laravel chooses a Vue page and sends it its data. |
| TypeScript | JavaScript with types. A type says what kind of value is expected. |
| Tailwind | Style names that are written directly on page elements. |
| Vite | The tool that builds the browser files. |
| Test | Code that checks automatically that other code does what it should. |

## The one check command

The commands and folder paths in this document start at the core folder. That is the folder above `docs/`, which holds `composer.json`.

Run this before you hand over any change, in the core folder:

```bash
composer check
```

It needs the installed packages (the folders `vendor` and `node_modules`). It runs these steps in this order and stops at the first one that fails:

| Step | What it checks |
| --- | --- |
| `npm run build` | The browser files can be built. |
| `npm run types:check` | The TypeScript types in Vue and TypeScript files fit together. |
| `npm run lint:check` | ESLint finds mistakes in JavaScript, TypeScript and Vue files. Warnings count as failures. |
| `npm run format:check` | Prettier confirms the layout of the browser code. |
| `php vendor/bin/pint --test` | Pint confirms the layout of the PHP code. |
| `php vendor/bin/phpstan analyse` | PHPStan looks for mistakes in PHP code without running it. |
| `php vendor/bin/pest` | Pest runs the tests. |

A change is not ready while `composer check` fails. Do not switch off a check or delete a test to make it pass.

If you have ever run `php artisan config:cache`, run this first. Otherwise the tests use the stored settings, which can point to your real database:

```bash
php artisan config:clear
```

Some protected work environments stop PHPStan from starting. The error then mentions a lock file or a network port. This is a limit of the environment, not a mistake in the code. Run `composer check` in a normal terminal.

## Folder structure

Folders that exist now:

| Folder | What belongs there |
| --- | --- |
| `app/Http/Controllers` | Controllers: PHP classes that answer a request. |
| `app/Http/Middleware` | Middleware: code that runs before or after each request. |
| `app/Providers` | Setup that runs when the application starts. |
| `bootstrap` | The start-up of Laravel. |
| `config` | Settings. They read values from `.env`. |
| `database/migrations` | Migrations: step-by-step changes to the database tables. |
| `database/seeders` | Code that fills the database with starting data. |
| `public` | Files that anyone can open in the browser, such as the logo. |
| `resources/css` | Styles. The design values are in `resources/css/app.css`. |
| `resources/fonts` | The fonts stored in the project, with their licence. |
| `resources/js` | Browser code. It starts in `resources/js/app.ts`. |
| `resources/js/pages` | One Vue file for each Inertia page. |
| `resources/js/types` | TypeScript type descriptions. |
| `resources/views` | The HTML frame around the Vue pages. |
| `routes` | Routes: which address leads to which code. |
| `storage` | Files that the application writes while it runs. |
| `tests/Feature` | Tests that start the application. |
| `tests/Unit` | Tests of single pieces of code, without the framework. |

Folders that do **not exist yet**. Create one only when the first file needs it, and use these places:

| Folder (created later) | What will belong there |
| --- | --- |
| `app/Models` | Models: PHP classes that stand for database tables. |
| `app/Http/Requests` | Form requests: classes that check input. |
| `database/factories` | Code that makes sample data for tests. |
| `resources/js/components` | Vue parts that several pages use. |
| `resources/js/layouts` | Frames that several pages share. |

The folders `vendor`, `node_modules` and `public/build` are created by tools. Never edit them and never add them to Git.

## Naming

Write all names, comments and documents in English. Always write the product name as `shodes`, in lowercase, also at the start of a heading, sentence or title.

| What | Rule | Example |
| --- | --- | --- |
| PHP class and its file | Each word starts with a capital letter. The file has the class name. | `HandleInertiaRequests` in `HandleInertiaRequests.php` |
| PHP and TypeScript methods, functions and variables | The first word is lowercase, each later word starts with a capital letter. | `createInertiaApp` |
| Controller | The name ends in `Controller`. | `Controller.php` |
| Inertia page | Each word starts with a capital letter. The name in the route is the file name without `.vue`. | `Inertia::render('Home')` opens `resources/js/pages/Home.vue` |
| Test file | The name ends in `Test.php`. | `HomePageTest.php` |
| Database table and column | Lowercase words joined with `_`. Table names are plural. | `cache_locks` |

## Code style

The tools decide the layout. Do not arrange code by hand against them. These commands fix most layout problems and some mistakes. They change your files:

```bash
vendor/bin/pint
npm run lint
npm run format
```

- PHP follows the `laravel` style of Pint (`pint.json`).
- PHPStan runs at level 6 (`phpstan.neon`). It checks `app`, `bootstrap/app.php`, `config`, `database` and `routes`, but not `tests`.
- Browser code is written in TypeScript. In Vue files, use `<script setup lang="ts">` when the file needs code.
- Prettier uses single quotes, semicolons and lines of up to 80 characters (`.prettierrc`).
- `.editorconfig` sets the basics for your editor, such as indenting with 4 spaces in PHP.
- In browser code, `@/` is a short way to write `resources/js/`.
- Style pages with Tailwind. Use the colours, text sizes and corner radii from `resources/css/app.css`. The standard Tailwind colours, text sizes and radii are switched off. Do not write colour values into pages. See the [design rules](design-rules.md).
- A comment explains why something is done, not what the line already says.

## Tests

- Every change in behaviour comes with a test. A fixed bug gets a test that failed before the fix.
- Write tests with Pest. Tests that need the application go into `tests/Feature`. Plain tests go into `tests/Unit`.
- To run only the tests, use `php vendor/bin/pest`. This does not replace `composer check`.
- **Tests run without MySQL.** `phpunit.xml` gives them an SQLite database that lives only in memory. SQLite is a small database that needs no server. PHP needs the `pdo_sqlite` extension for it. SQLite and MySQL do not behave the same in every case, so try database work on MySQL too.
- Tests need no `.env` file and no built browser files. `tests/TestCase.php` takes care of this.
- A test must not depend on the internet or on data from your own computer.

## Security

### Input is always checked on the server

Input is everything that comes from outside: form fields, addresses, uploaded files and request headers. Anyone can change it, or send it without using your page.

- Check every input on the server, with a form request or with `$request->validate()`.
- A check in the browser only helps the user. It never replaces the check on the server.
- Use only the checked values afterwards.
- Read and write the database with Laravel's models or query builder. Never join input into an SQL command.
- Do not use `v-html` or `{!! !!}` with input. Both show it as real HTML, so it could run code in the browser.
- Keep Laravel's protection against forged requests (CSRF) switched on.

The project has no forms yet. These rules apply from the first one.

### Secrets

A secret is a password, a key or a token.

- **Secrets belong only in `.env`.** Git ignores this file. Never add it to Git.
- **`.env.example` must hold no real values.** Use only empty or harmless example values in it.
- Never write a secret into code, tests, documents, commit messages or screenshots.
- Read settings with `env()` only inside `config`. Everywhere else, use `config()`.
- Never give a secret a name that starts with `VITE_`. Values with that start can end up in the browser files, where anyone can read them.
- Do not write secrets or personal data into log files.
- On a server that others can reach, `APP_DEBUG` must be `false`. Otherwise error pages show internal details.
- If a secret reached Git, replace it with a new one. Deleting the line is not enough, because Git keeps the history.

### Packages

- Add a package only when it is needed. Commit `composer.lock` or `package-lock.json` with it.
- `.npmrc` stops packages from running their own scripts during installation. Do not switch this off.
- To look for known security problems, run `composer audit` and `npm audit`.
