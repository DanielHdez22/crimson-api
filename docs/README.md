# Crimson API — Documentation

Backend API for Crimson streaming UI. Built with Laravel 13, Sanctum SPA auth, Spatie Data objects, and TMDB integration.

## Contents

- **[ARCHITECTURE.md](./ARCHITECTURE.md)** — Project structure, layering, and design patterns
- **[MODULES.md](./MODULES.md)** — Module types (Models, Actions, Routes, DataObjects) and patterns
- **[CONVENTIONS.md](./CONVENTIONS.md)** — Code conventions, naming rules, and best practices
- **[EXAMPLES.md](./EXAMPLES.md)** — Step-by-step examples for creating new features
- **[API-SPEC.md](./API-SPEC.md)** — REST API endpoints, request/response schemas, authentication

## Quick Start

### For Backend Developers

1. Read [ARCHITECTURE.md](./ARCHITECTURE.md) for project layout
2. Read [MODULES.md](./MODULES.md) for architecture patterns
3. Read [CONVENTIONS.md](./CONVENTIONS.md) for code standards
4. Check [API-SPEC.md](./API-SPEC.md) for endpoint contracts

### For Adding Features

1. Review [EXAMPLES.md](./EXAMPLES.md) for templates
2. Follow patterns in [MODULES.md](./MODULES.md)
3. Update [API-SPEC.md](./API-SPEC.md) with new endpoints

## Key Architecture

### Layering

```
Routes (HTTP endpoints)
  ↓
Controllers (request handling)
  ↓
Actions (business logic)
  ↓
Models (data persistence)
  ↓
Database
```

### Data Flow

```
Frontend Request
  ↓
Route (api.php)
  ↓
Controller (handle request)
  ↓
Action (execute business logic)
  ↓
Model (query/update database)
  ↓
DataObject (serialize response)
  ↓
JSON Response to Frontend
```

## Technology Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| Framework | Laravel | ^13.8 |
| Auth | Sanctum | ^4.3 |
| Data Validation | Spatie Data | ^4.23 |
| Query Builder | Spatie QueryBuilder | ^7.3 |
| Search | nicolaslopezj/searchable | ^1.13 |
| HTTP Client | Saloon | ^4.0 |
| Database | MySQL | (via Sail) |
| Testing | Pest | (feature tests) |

## Running the API

```bash
# Start containers
./vendor/bin/sail up -d

# Run migrations
./vendor/bin/sail artisan migrate

# Seed database (optional)
./vendor/bin/sail artisan db:seed
```

**API Base URL:** `http://localhost`

## Modules Documented

- **movies** — Movie discovery, filtering, details
- **series** — TV series, seasons, episodes
- **library** — Local file streaming and management
- **watchlist** — User watchlist and custom lists
- **user** — User profile, settings, progress tracking
- **settings** — User preferences and configuration
- **search** — Global content search
- **trending** — Daily/weekly trending rankings
- **persons** — Actor/director profiles
- **auth** — Sanctum SPA authentication

## Authentication

All API endpoints (except `/auth/*`) require Sanctum SPA authentication:

1. Frontend requests `GET /sanctum/csrf-cookie` to get XSRF token
2. Frontend sends XSRF token in `X-XSRF-TOKEN` header
3. API validates session cookie and XSRF token
4. Response includes `Set-Cookie` with session token

See [auth module docs](./modules/auth/README.md) for details.

## Security Notes

- No secrets in documentation (API keys, passwords, tokens)
- Environment variables used for sensitive config
- HTTPS enforced in production
- CORS configured for frontend origin only
- Rate limiting applied to auth endpoints
