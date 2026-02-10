# Movie App (Laravel + OMDb)

A simple movie search app powered by the **OMDb API**, built with **Laravel 5.8**.  
Includes **Favorites**, **EN/ID language switching**, and **toast popups** for login feedback.

## Libraries used

Backend (Composer):
- **Laravel Framework**: `laravel/framework` `5.8.*`
- **HTTP client**: `guzzlehttp/guzzle` `^6.3` (calls OMDb)
- **Proxy support**: `fideloper/proxy` `^4.0`
- **Dev/Test**: `phpunit/phpunit` `^7.5`, `filp/whoops` `^2.0`, `mockery/mockery` `^1.0`, `nunomaduro/collision` `^3.0`

Frontend tooling (NPM / optional for asset builds):
- `laravel-mix` `^4.0.7`, `vue` `^2.5.17`, `axios` `^0.19`, `sass` + `sass-loader`

UI (runtime):
- **Bootstrap 5** via CDN in Blade views
- Google Font: **Inter** via CDN

## Architecture

- **MVC (Laravel)**:
  - Controllers in `app/Http/Controllers/` (e.g. `MovieController`, `FavoriteController`, `AuthController`)
  - Views in `resources/views/` (Blade templates)
  - Routes in `routes/web.php`

- **Service layer**:
  - `app/Services/OmdbService.php`: wraps OMDb API calls using **Guzzle**

- **Middleware**:
  - `app/Http/Middleware/CustomAuth.php`: session-based guard for protected routes (`auth.custom`)
  - `app/Http/Middleware/SetLocale.php`: sets locale from `session('locale')`

- **State & storage**:
  - Session keys:
    - `logged_in` (simple demo auth)
    - `favorites` (stored as an array in session)
    - `locale` (`en` / `id`)

- **Localization (i18n)**:
  - `resources/lang/en/app.php`
  - `resources/lang/id/app.php`

## Screenshots

> These are lightweight SVG “screenshots” committed to the repo. Replace them with real PNG/JPG screenshots anytime by overwriting the files in `docs/screenshots/`.

**Login**

![Login](docs/screenshots/login.svg)

**Movies**

![Movies](docs/screenshots/movies.svg)

**Favorites**

![Favorites](docs/screenshots/favorites.svg)

**Movie detail**

![Movie detail](docs/screenshots/movie-detail.svg)

## Routes overview

- **Guest**
  - `GET /login`
  - `POST /login`
  - `GET /lang/{lang}` (switch language)
- **Protected (requires session login)**
  - `GET /movies`
  - `GET /movies/{imdbID}`
  - `GET /favorites`
  - `POST /favorites`
  - `DELETE /favorites/{imdbID}`
  - `GET /logout`

## Getting started

Prereqs:
- PHP `^7.1.3`
- Composer

Setup:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Optional (only if you want to build JS/CSS with Mix):

```bash
npm install
npm run dev
```

## Demo credentials

The login is a simple demo check in `AuthController`:
- **Username**: `aldmic`
- **Password**: `123abc123`

## Notes

- OMDb API key is currently hardcoded in `app/Services/OmdbService.php`. For production, move it to `.env` (e.g. `OMDB_API_KEY=...`) and read it via `env()`.
