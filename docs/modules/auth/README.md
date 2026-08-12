# Auth Module

## Overview

Sanctum SPA authentication for session-based login.

## Flow

1. Frontend requests `/sanctum/csrf-cookie`
2. Frontend sends credentials to `/login`
3. Server sets session cookie
4. Frontend uses session for authenticated requests

## Key Features

- Session-based auth (not tokens)
- XSRF protection
- Password hashing with bcrypt
- Middleware: `auth:sanctum`

## Middleware

### EnsureActiveProfile
Some requests require an active profile to be set.

## API Endpoints

- `GET /sanctum/csrf-cookie` — Get XSRF token
- `POST /login` — Login
- `POST /register` — Create account
- `POST /logout` — Logout
- `GET /user` — Current user info

## See Also

- [User](../user/README.md) — User data
