# Crimson API

Laravel 12 REST API powering the Crimson+ streaming app. Proxies and caches TMDB data, and handles all custom user features (auth, watchlist, ratings, and more).

The frontend counterpart lives at [`crimson-frontend`](https://github.com/DanielHdez22/crimson-frontend).

> This is an independent personal project built to practice and showcase backend engineering. It is not affiliated with, endorsed by, or connected to any commercial streaming service.

## Stack

- **Laravel 12** — PHP 8.3
- **MySQL 8** — database `crimson`
- **Laravel Sanctum** — token-based auth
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

All endpoints are prefixed with `/api/v1/`.

| Group | Auth | Description |
|---|---|---|
| `/api/v1/tmdb/*` | No | TMDB proxy (trending, movies, series, search) |
| `/api/v1/auth/*` | No | Login, register, logout |
| `/api/v1/user/*` | Sanctum | Watchlist, ratings, profile |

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
