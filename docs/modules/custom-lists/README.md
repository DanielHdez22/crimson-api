# Custom Lists Module

## Overview

User-created lists for organizing media collections.

## Key Actions

### CreateCustomList
Create new list.

### UpdateCustomList
Rename, recolor, or change visibility.

### DeleteCustomList
Remove list (cascade delete items).

### AddToCustomList
Add media item to list.

### RemoveFromCustomList
Remove media item from list.

## Models

### CustomList
- `uuid` — Unique identifier
- `user_id` — Owner
- `name` — List title
- `description` — Notes
- `color` — Display color (hex)
- `is_public` — Visibility

### CustomListItem
- `custom_list_id` — List reference
- `media_id` — Media reference
- `created_at` — Added timestamp

## API Endpoints

- `GET /api/custom-lists` — List user's lists
- `POST /api/custom-lists` — Create list
- `PATCH /api/custom-lists/{id}` — Update list
- `DELETE /api/custom-lists/{id}` — Delete list
- `POST /api/custom-lists/{id}/items` — Add item
- `DELETE /api/custom-lists/{id}/items/{itemId}` — Remove item

## Policies

- Only owner can update/delete
- Only owner can add/remove items

## See Also

- [Watchlist](../watchlist/README.md) — Global watchlist
