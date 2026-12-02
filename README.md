# Department of Land Title Settlement – Sri Lanka (Web Portal)

A public-facing website for the **Department of Land Title Settlement, Sri Lanka**, built with **Laravel 10**. The portal presents information about the department, its services (Title Registration under the *Registration of Title Act No. 21 of 1998* and Land Settlement under the *Land Settlement Ordinance No. 20 of 1931*), news and events, a land settlement lookup ("Find"), and a contact section with head office / regional office directories and an inquiry form.

> **Status:** Front-end / prototype stage. All page content (news, statistics, office directories, search results) is currently **hard-coded in the controllers** – no database tables are used for site content yet.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Dependencies](#dependencies)
- [System Requirements](#system-requirements)
- [Getting Started](#getting-started)
- [Running the Application](#running-the-application)
- [Routes](#routes)
- [Folder Structure](#folder-structure)
- [Front-end Assets](#front-end-assets)
- [Configuration](#configuration)
- [Testing & Code Style](#testing--code-style)
- [Known Limitations / Roadmap](#known-limitations--roadmap)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Features

| Section | Description |
|---|---|
| **Home** | Hero banner, latest-news background slideshow, key statistics counters, services overview, mission & vision, quick links, news & events. |
| **About Us** | Overview, Aims & Objectives (7 aims), and Organization Chart (divisions and roles). |
| **Services** | Services landing page plus detail pages for **Title Registration** (Bimsaviya) and **Land Settlement**. |
| **Find** | Search form (Map No., Block No., Sheet No., Lot No.) returning the settlement record – owner, extent, current stage, file number, gazette number and date. *(Currently returns mock data.)* |
| **News & Events** | List of news items, public notices and events, each with a category badge. |
| **Contact Us** | Inquiry form with server-side validation and a success message, Head Office directory (divisions, officers, phone, fax, extension, email), Regional Office directory, and an embedded Google Map. |
| **Global UI** | Top info bar, responsive navbar with dropdowns (desktop hover / mobile toggle), related government organizations strip, footer, scroll-reveal animations, back-to-top button. |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP **8.1+** (developed on PHP 8.2) |
| Framework | **Laravel 10.x** (locked at v10.50.3) |
| Templating | **Blade** (layouts, partials, `@yield` / `@section` / `@stack`) |
| Styling | Hand-written **vanilla CSS** – [public/css/app.css](public/css/app.css) |
| Client-side JS | Hand-written **vanilla JavaScript** – [public/js/app.js](public/js/app.js) (IntersectionObserver reveal, navbar, dropdowns, back-to-top) |
| Fonts | Google Fonts – *Playfair Display*, *Inter*, *Outfit* (loaded from CDN) |
| Build tool (scaffolded) | **Vite 4** + `laravel-vite-plugin` (configured but not used by the current layout – see [Front-end Assets](#front-end-assets)) |
| Database (optional) | MySQL (default in `.env.example`); not required for the current pages |
| Package managers | **Composer** (PHP), **npm** (JavaScript) |
| Testing | PHPUnit 10 |

### External services used at runtime

- **Google Fonts** – `fonts.googleapis.com` / `fonts.gstatic.com`
- **Google Maps Embed** – office location map on the contact pages
- **Unsplash** – remote images for the home page slideshow and some sections

An internet connection is required for these to render correctly.

---

## Dependencies

### PHP – production (`composer.json` → `require`)

| Package | Constraint | Purpose |
|---|---|---|
| `php` | `^8.1` | Runtime |
| `laravel/framework` | `^10.0` | Core framework |
| `laravel/sanctum` | `^3.2` | API token authentication (scaffolded; not used yet) |
| `laravel/tinker` | `^2.8` | REPL (`php artisan tinker`) |
| `guzzlehttp/guzzle` | `^7.2` | HTTP client |

### PHP – development (`composer.json` → `require-dev`)

| Package | Constraint | Purpose |
|---|---|---|
| `fakerphp/faker` | `^1.9.1` | Fake data for factories / seeders |
| `laravel/pint` | `^1.0` | Code style fixer |
| `laravel/sail` | `^1.18` | Docker development environment |
| `mockery/mockery` | `^1.4.4` | Mocking in tests |
| `nunomaduro/collision` | `^7.0` | Better CLI error reporting |
| `phpunit/phpunit` | `^10.0` | Testing framework |
| `spatie/laravel-ignition` | `^2.0` | Error page for development |

### JavaScript – development (`package.json` → `devDependencies`)

| Package | Constraint | Purpose |
|---|---|---|
| `vite` | `^4.0.0` | Front-end build tool / dev server |
| `laravel-vite-plugin` | `^0.7.2` | Laravel ↔ Vite integration |
| `axios` | `^1.1.2` | HTTP client (imported in `resources/js/bootstrap.js`) |

### Required PHP extensions

Laravel 10 requires: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml` (plus `pdo_mysql` if you connect to MySQL).

---

## System Requirements

| Tool | Version |
|---|---|
| PHP | 8.1 or higher |
| Composer | 2.x |
| Node.js | 18+ (only needed if you use Vite) |
| npm | 9+ |
| MySQL / MariaDB | Optional – 5.7+ / 10.3+ |
| Git | Any recent version |

On Windows, **XAMPP** (PHP 8.2 + MySQL) and Composer are an easy way to get everything installed.

---

## Getting Started

### 1. Clone the repository

```bash
git clone <repository-url> land-title-settlement
cd land-title-settlement
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file and app key

```bash
# macOS / Linux / Git Bash
cp .env.example .env

# Windows PowerShell
Copy-Item .env.example .env

php artisan key:generate
```

Optionally set a friendlier app name in `.env`:

```env
APP_NAME="Department of Land Title Settlement"
APP_URL=http://127.0.0.1:8000
```

### 4. (Optional) Set up the database

The current pages do **not** need a database (sessions and cache use the `file` driver). If you want to run the default Laravel migrations (users, password reset tokens, failed jobs, personal access tokens):

1. Create a database, e.g. `land_title_settlement`.
2. Update `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=land_title_settlement
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Run the migrations:

   ```bash
   php artisan migrate
   ```

### 5. (Optional) Install JavaScript dependencies

Only needed if you plan to work with the Vite pipeline:

```bash
npm install
```

---

## Running the Application

### Development server

```bash
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser.

To use a different host or port:

```bash
php artisan serve --host=0.0.0.0 --port=8080
```

### Using XAMPP / Apache

Point the virtual host's document root at the project's **`public/`** directory (not the project root). The included [public/.htaccess](public/.htaccess) handles URL rewriting (`mod_rewrite` must be enabled).

### Using Laravel Sail (Docker)

Sail is installed as a dev dependency. To use it, publish a `docker-compose.yml` first:

```bash
php artisan sail:install
./vendor/bin/sail up
```

### Vite (optional)

```bash
npm run dev     # start the Vite dev server with hot reload
npm run build   # build production assets into public/build
```

### Useful Artisan commands

```bash
php artisan route:list      # list all registered routes
php artisan optimize:clear  # clear config, route, view and cache
php artisan view:clear      # clear compiled Blade views
php artisan tinker          # interactive REPL
```

---

## Routes

Defined in [routes/web.php](routes/web.php):

| Method | URI | Route name | Controller@method | View |
|---|---|---|---|---|
| GET | `/` | `home` | `HomeController@index` | `home` |
| GET | `/about` | `about` | `AboutController@index` | `about.index` |
| GET | `/about/overview` | `about.overview` | `AboutController@overview` | `about.overview` |
| GET | `/about/organization-chart` | `about.organization-chart` | `AboutController@organizationChart` | `about.organization-chart` |
| GET | `/about/aims` | `about.aims` | `AboutController@aims` | `about.aims` |
| GET | `/services` | `services` | `ServicesController@index` | `services.index` |
| GET | `/services/title-registration` | `services.title-registration` | `ServicesController@titleRegistration` | `services.title-registration` |
| GET | `/services/land-registration` | `services.land-registration` | `ServicesController@landRegistration` | `services.land-registration` |
| GET, POST | `/find` | `find` | `FindController@index` | `find` |
| GET | `/news` | `news` | `NewsController@index` | `news.index` |
| GET | `/contact/inquiry` | `contact.inquiry` | `ContactController@inquiry` | `contact.inquiry` |
| POST | `/contact/inquiry` | `contact.inquiry.submit` | `ContactController@submitInquiry` | redirect back |
| GET | `/contact/head-office` | `contact.head-office` | `ContactController@headOffice` | `contact.head-office` |
| GET | `/contact/regional-office` | `contact.regional-office` | `ContactController@regionalOffice` | `contact.regional-office` |

### Inquiry form validation

| Field | Rules |
|---|---|
| `full_name` | required, string, max 255 |
| `email` | required, valid email, max 255 |
| `subject` | required, string, max 255 |
| `office` | required, string, max 255 (selected from the office list) |
| `message` | required, string, 10–5000 characters |

On success the user is redirected back with a flash message. Submissions are **not yet stored or emailed**.

---

## Folder Structure

```
land-title-settlement/
├── app/
│   ├── Console/
│   │   └── Kernel.php                 # Scheduled commands
│   ├── Exceptions/
│   │   └── Handler.php                # Global exception handler
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php         # Base controller
│   │   │   ├── HomeController.php     # Home: stats, organizations, latest news
│   │   │   ├── AboutController.php    # About: overview, aims, organization chart
│   │   │   ├── ServicesController.php # Services: title & land registration
│   │   │   ├── FindController.php     # Land settlement search (mock data)
│   │   │   ├── NewsController.php     # News & events listing
│   │   │   └── ContactController.php  # Inquiry form, head & regional office directories
│   │   ├── Middleware/                # Default Laravel middleware (CSRF, auth, etc.)
│   │   └── Kernel.php                 # HTTP middleware stack
│   ├── Models/
│   │   └── User.php                   # Default user model
│   └── Providers/                     # App, Auth, Broadcast, Event, Route providers
│
├── bootstrap/
│   ├── app.php                        # Application bootstrap
│   └── cache/                         # Framework cache (generated)
│
├── config/                            # app, auth, database, mail, session, view, etc.
│
├── database/
│   ├── factories/UserFactory.php
│   ├── migrations/                    # Default Laravel migrations (users, tokens, jobs)
│   └── seeders/DatabaseSeeder.php
│
├── public/                            # Web server document root
│   ├── index.php                      # Front controller
│   ├── .htaccess                      # Apache rewrite rules
│   ├── css/app.css                    # Main site stylesheet (used by the layout)
│   ├── js/app.js                      # Main site script (used by the layout)
│   ├── images/                        # Logo, Bimsaviya, land title, org structure images
│   ├── favicon.ico
│   └── robots.txt
│
├── resources/
│   ├── css/app.css                    # Vite entry (currently empty)
│   ├── js/
│   │   ├── app.js                     # Vite entry (imports bootstrap.js)
│   │   └── bootstrap.js               # Axios setup
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php          # Master layout (meta, fonts, topbar, navbar, footer)
│       ├── partials/
│       │   ├── topbar.blade.php
│       │   ├── navbar.blade.php
│       │   ├── hero.blade.php
│       │   ├── page-banner.blade.php
│       │   ├── latest-news-slideshow.blade.php
│       │   ├── stats.blade.php
│       │   ├── services.blade.php
│       │   ├── mission-vision.blade.php
│       │   ├── quick-links.blade.php
│       │   ├── news-events.blade.php
│       │   ├── organizations.blade.php
│       │   └── footer.blade.php
│       ├── about/
│       │   ├── index.blade.php
│       │   ├── overview.blade.php
│       │   ├── aims.blade.php
│       │   └── organization-chart.blade.php
│       ├── services/
│       │   ├── index.blade.php
│       │   ├── title-registration.blade.php
│       │   └── land-registration.blade.php
│       ├── contact/
│       │   ├── inquiry.blade.php
│       │   ├── head-office.blade.php
│       │   └── regional-office.blade.php
│       ├── news/
│       │   └── index.blade.php
│       ├── home.blade.php
│       └── find.blade.php
│
├── routes/
│   ├── web.php                        # All website routes
│   ├── api.php                        # API routes (default)
│   ├── channels.php                   # Broadcast channels (default)
│   └── console.php                    # Artisan closure commands
│
├── storage/                           # Logs, compiled views, sessions, cache (generated)
├── tests/
│   ├── Feature/ExampleTest.php
│   ├── Unit/ExampleTest.php
│   ├── CreatesApplication.php
│   └── TestCase.php
│
├── .env.example                       # Environment template
├── artisan                            # Laravel CLI
├── composer.json / composer.lock      # PHP dependencies
├── package.json                       # JS dependencies & scripts
├── phpunit.xml                        # PHPUnit configuration
└── vite.config.js                     # Vite configuration
```

`vendor/` and `node_modules/` are created by `composer install` and `npm install`. They are not committed.

---

## Front-end Assets

- The master layout [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php) loads **`public/css/app.css`** and **`public/js/app.js`** directly with `asset()`. **No build step is needed.** Edit these two files to change site styling and behaviour.
- Page-specific CSS/JS can be pushed into the layout with `@push('styles')` and `@push('scripts')`.
- Page titles are set per view with `@section('title', '...')`.
- `vite.config.js` points at `resources/css/app.css` and `resources/js/app.js`, but the layout does not use `@vite(...)`. To move to Vite, move the CSS/JS into `resources/`, add `@vite(['resources/css/app.css', 'resources/js/app.js'])` to the layout, and run `npm run dev` / `npm run build`.

---

## Languages (සිංහල / தமிழ் / English)

The whole public website is available in Sinhala, Tamil and English.

- **First visit:** a full-screen chooser ([partials/language-chooser](resources/views/partials/language-chooser.blade.php)) asks the visitor to pick a language.
- **Switching:** the top bar (desktop) and the slide-out menu (mobile) contain the switcher ([partials/language-switcher](resources/views/partials/language-switcher.blade.php)).
- **How it works:** any URL with `?lang=si|ta|en` sets the language. [SetLocale](app/Http/Middleware/SetLocale.php) saves it in the session and a 1-year `site_language` cookie, then redirects to the same page without `?lang`. The admin panel always stays in English.
- **Text:** every visible string is written in English inside `__('...')`. The Sinhala and Tamil versions live in [lang/si.json](lang/si.json) and [lang/ta.json](lang/ta.json), keyed by the English text. Form validation messages are in `lang/si/validation.php` and `lang/ta/validation.php`.
- **Content from the admin panel:** News & Notices and Events have English / Sinhala / Tamil tabs; FAQs have optional Sinhala and Tamil fields. Each item is shown in the visitor's language, or in English when it has not been translated. On a News or Event page, the "Read in" chips (`?read=xx`) show that one item in another language without changing the site language.
- **Adding or changing text:** wrap the English in `{{ __('Your text') }}` (or `__('...')` in PHP, `@json(__('...'))` in `<script>`), then add the same key with its translation to **both** `lang/si.json` and `lang/ta.json`. A missing key simply shows the English text.
- **Fonts:** [public/css/language.css](public/css/language.css) adds Noto Sans Sinhala / Noto Sans Tamil and small spacing adjustments for longer Sinhala and Tamil words.

---

## Configuration

Key `.env` values:

| Variable | Default | Notes |
|---|---|---|
| `APP_NAME` | `Laravel` | Application name |
| `APP_ENV` | `local` | Use `production` when deploying |
| `APP_KEY` | *(empty)* | Generate with `php artisan key:generate` |
| `APP_DEBUG` | `true` | **Set to `false` in production** |
| `APP_URL` | `http://localhost` | Base URL |
| `DB_*` | MySQL / `laravel` | Only needed for migrations |
| `SESSION_DRIVER` | `file` | Required for CSRF and flash messages |
| `CACHE_DRIVER` | `file` | |
| `MAIL_*` | `smtp` / `mailpit` | For future inquiry e-mail notifications |

### Production deployment checklist

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate        # only on first deploy
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Make sure `storage/` and `bootstrap/cache/` can be written to by the web server.
- Point the document root at `public/`.

---

## Testing & Code Style

```bash
php artisan test        # or: ./vendor/bin/phpunit
./vendor/bin/pint       # format code to Laravel's coding style
```

Only Laravel's default example tests are included so far.

---

## Known Limitations / Roadmap

- [ ] Move hard-coded content (news, offices, statistics, aims) into database tables with Eloquent models, migrations and seeders.
- [ ] Connect **Find** to real land settlement records instead of mock data.
- [ ] Store inquiry submissions and/or send them by email (Laravel Mail).
- [ ] Add an admin panel for managing news, notices and office directories.
- [ ] Multi-language support (Sinhala / Tamil / English).
- [ ] Serve remote Unsplash images locally from `public/images`.
- [ ] Add feature tests for every route and for the inquiry form validation.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| `No application encryption key has been specified` | Run `php artisan key:generate` |
| `419 Page Expired` when submitting a form | Make sure `@csrf` is in the form and `storage/framework/sessions` can be written to |
| Styles not loading | Check that `APP_URL` matches the URL you are using, and that the document root is `public/` |
| Changes to Blade views not showing | `php artisan view:clear` |
| Routes not found after changes | `php artisan route:clear` |
| `could not find driver` (database) | Enable `pdo_mysql` in `php.ini` |

---

## License

This project is built on the [Laravel framework](https://laravel.com), which is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT). Content, names and images belonging to the Department of Land Title Settlement, Sri Lanka, belong to their respective owners.
