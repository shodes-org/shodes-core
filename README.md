# shodes

<img src="public/logo.svg" alt="shodes" width="320">

`shodes` is an empty web project that is ready to build on. So far it has one page, the start page, with the `shodes` logo.

This folder is the core of `shodes`: the basic part that modules are planned to add features to. It works on its own and needs no file from outside. Run all commands in these documents in this folder, unless a document names another one.

It uses Laravel (PHP, on the server) and Vue (pages in the browser), linked by Inertia. The pages are styled with Tailwind.

## The future of shodes

Everything in this section is only planned, and nothing of it is built yet.

`shodes` is planned to become an open-source platform for online shops. **Open source** means that everyone may read, use and change the code. In this section, the **platform owner** is whoever runs `shodes` as a whole. A **shop owner** is someone who uses `shodes` to run a shop.

### A small core and modules

The platform is meant to have a small **core**, which is the basic part that every shop needs. The core has no shop features of its own. These come as **modules**. A module is an add-on, and each one adds a feature to the shop. Some modules belong to every shop, and others are optional. Other projects can also use single modules without the whole shop.

The main planned features are:

- **Products:** products and categories with pictures, prices and stock, and options such as size or colour
- **Buying:** a shopping cart and a checkout, where shoppers complete their order, also without an account. Discount codes are optional.
- **Orders and invoices:** an overview of all orders, emails about them, and invoices as PDF files
- **Payment and shipping:** paying by invoice and one fixed shipping price to begin with. PayPal, card payment and more shipping methods are optional.
- **Look of the shop:** a home page that the shop owner puts together from ready-made blocks, and different designs
- **Being found:** a product search inside the shop, and help for the shop to be found in search engines
- **Visitor statistics:** they count only visitors who agree. A cookie notice asks for this consent. Cookies are small files that a website stores in the browser.
- **Files:** one place for pictures and documents, such as terms and conditions as a PDF. Shop owners see how much storage they use, remove files that are not needed, and choose which files visitors can download.
- **Legal pages and backups:** pages for the required legal texts, and safety copies of the shop

### Free and paid

The core and all modules are planned to be free, with all their features. There are no paid modules, and a shop does not need a licence key (a code that unlocks software). Anyone with the technical knowledge can set up and run a shop on their own.

Only services that save time or work are planned to cost money:

- having a shop set up and configured, as a one-time payment
- renting a server for the shop
- getting personal support

### Users, roles and permissions

Several people can work on one shop, each with their own user account. A **permission** allows one particular action. A **role** is a named group of permissions. There are three default roles:

- **superadmin:** may do everything
- **admin:** does the daily work, but cannot manage other admins or change roles
- **normal user:** the role for new accounts, without access to the admin area

Shoppers are separate from these users. They can have their own customer accounts, which are optional.

### Languages

A shop is planned to work in several languages, including languages that are written from right to left, such as Arabic. English is the **fallback language**: if a text is missing in the chosen language and in the main language of the shop, it appears in English. Legal and checkout texts are an exception. They must be ready in every language that the shop offers.

### Hosting

Hosting means running the shop on a server, which is a computer that is always online. There are two planned ways, and both use the same modules:

- **On your own server:** the shop owner runs the shop and takes care of updates and backups.
- **On a rented server from us:** we prepare the server and take care of updates and backups. This is meant for people who are not programmers. A few questions help them to get started, and they can connect their own domain (web address).

### Control area

The platform owner is to get a control area to manage the services: orders, shop setups, rented servers, domains and the team. It shows whether a rented shop is running well. The content of a shop, such as its orders and customers, stays private unless the shop owner allows access for support.

## What you need

Install these programs first:

| Program | What it is | Version |
| --- | --- | --- |
| PHP | The language that runs the server | 8.3 or newer |
| Composer | Installs the PHP packages | 2.2 or newer |
| Node.js (with npm) | Builds the browser files and installs their packages | 22.13 or a newer 22 version, or 24 or newer |

To see which versions you have:

```bash
php -v
composer -V
node -v
```

PHP also needs some extensions (add-ons). `composer install` names any that are missing. The tests need the extension `pdo_sqlite`, and a MySQL database later needs `pdo_mysql`.

## Install

A terminal is the window in which you type commands. Open one in this folder (the one that holds this `README.md`) and run these steps in this order.

1. Install the PHP packages:

   ```bash
   composer install
   ```

2. Install the JavaScript packages:

   ```bash
   npm ci
   ```

3. Create your settings file `.env`. This command copies `.env.example`. It does nothing if `.env` already exists:

   ```bash
   php -r "file_exists('.env') || copy('.env.example', '.env');"
   ```

4. Open `.env` in a text editor. Replace its whole content with the block in [the example settings](env.example.md), and save it. If you had your own `.env` before, do not replace it. Compare it with the example instead, and keep your key and your passwords.

5. Create the application key. This is a secret that Laravel uses to protect data. The command writes it into `.env`:

   ```bash
   php artisan key:generate
   ```

## Start

```bash
composer dev
```

This starts two programs: the PHP server and Vite, which prepares the browser files. Open <http://127.0.0.1:8000> in your browser. You see the start page with the logo.

If port 8000 is already in use, the server takes another one. The terminal shows the address. Use the address of the PHP server, not the one of Vite.

To stop, press `Ctrl+C` in the terminal.

## Test

```bash
composer check
```

This builds the browser files, checks the code and runs all tests. Every step must pass. The steps are explained in [the coding rules](docs/coding-rules.md#the-one-check-command).

## Database

You do **not** need MySQL to see the start page or to run the tests.

When you need the database later:

1. Start a MySQL server and create an empty database named `shodes`.
2. In `.env`, enter the settings of your server in the lines `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD`.
3. Create the tables:

   ```bash
   php artisan migrate
   ```

`.env` holds your passwords and keys. Never add it to Git.

## Rules

- [Coding rules](docs/coding-rules.md): how code is written, tested and kept secure
- [Working rules](docs/working-rules.md): how a change gets into the project
- [Design rules](docs/design-rules.md): how pages look and behave
- [Rules for AI tools](AGENTS.md): what AI tools must read, do and never do
