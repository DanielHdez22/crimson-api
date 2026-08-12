# Persons Module

## Overview

Actor and director profiles with filmography.

## Key Actions

### GetPersonDetails
Fetch person profile with filmography.

## Models

### Person
- `tmdb_id` — TMDB ID
- `name` — Full name
- `biography` — Career description
- `profile_path` — Image path
- `birthday` — Birth date
- `place_of_birth` — Birthplace
- `filmography` — Credits (cached)

## API Endpoints

- `GET /api/person/{id}` — Person detail with filmography

## Response Includes

- Personal info
- Filmography (movies/series they appeared in)
- Character names
- Profile image

## See Also

- [Movies](../movies/README.md) — Cast info
- [Series](../series/README.md) — Cast info
