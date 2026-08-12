# Crimson API

Laravel 13 REST API powering the Crimson+ streaming app. Proxies and caches TMDB data, and handles all custom user features (auth, watchlist, custom lists, personal media library, and more).

The frontend counterpart lives at [`crimson-frontend`](https://github.com/DanielHdez22/crimson-frontend).

> This is an independent personal project built to practice and showcase backend engineering. It is not affiliated with, endorsed by, or connected to any commercial streaming service.

## Stack

- **Laravel 13** — PHP 8.3
- **MySQL 8** — database `crimson`
- **Laravel Sanctum** — token-based auth
- **Filament** — admin panel
- **Laravel Sail** — Docker environment
- **Laravel Pint** — code style

## Getting started

```bash
# 1. Clone and install dependencies
git clone https://github.com/DanielHdez22/crimson-api.git
cd crimson-api
composer install

# 2. Set up environment
cp .env.example .env
php artisan key:generate

# 3. Fill in your credentials in .env
#    TMDB_ACCESS_TOKEN=your_token_here

# 4. Start Docker stack
./vendor/bin/sail up -d

# 5. Run migrations
./vendor/bin/sail artisan migrate
```

## Environment variables

| Variable | Description |
|---|---|
| `DB_DATABASE` | `crimson` |
| `DB_USERNAME` | `sail` |
| `DB_PASSWORD` | Sail's default local dev password (change for any non-local use) |
| `TMDB_ACCESS_TOKEN` | Bearer token from [TMDB API](https://www.themoviedb.org/settings/api) |

## API

| Group | Auth | Description |
|---|---|---|
| `/movies/*` | No | TMDB proxy — trending, popular, genres, detail |
| `/series/*` | No | TMDB proxy — trending, popular, genres, detail |
| `/trending/*` | No | Day/week trending for movies and series |
| `/search/*` | No | Search across movies, series, and people |
| `/person/*` | No | Actor/director/crew details |
| `/backdrops` | No | Cached backdrop collection for the hero carousel |
| `/user/*` | Sanctum | Profile management |
| `/settings/*` | Sanctum + active profile | User settings |
| `/system-settings/*` | Sanctum | Admin-managed global settings |
| `/watchlist/*` | Sanctum + active profile | Add, remove, update watchlist status |
| `/custom-lists/*` | Sanctum + active profile | Create, edit, and manage custom lists |
| `/library/*` | Sanctum | Personal media library — items, streaming, progress tracking |

## Commands

```bash
./vendor/bin/sail up -d        # start stack
./vendor/bin/sail down         # stop stack
./vendor/bin/sail artisan ...  # artisan commands
./vendor/bin/pint              # code style
```

## License

MIT — see [LICENSE](./LICENSE).

## Author

**Daniel Alberto Hernández Alonso**
[GitHub](https://github.com/DanielHdez22) · [LinkedIn](https://www.linkedin.com/in/daniel-alberto-hernández-alonso-594141430/)
