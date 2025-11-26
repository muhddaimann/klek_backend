# Klek – Backend

API backend for Klek – personal finance and fronts tracker.

Provides REST endpoints for budgets, claims, settlements, wishlists, activities, and auth.

## Tech Stack

- PHP 8+
- MySQL
- PDO
- Simple custom routing (no framework for now)

## Features (Planned)

- User auth (email + password)
- Budget API (monthly caps, spend vs budget)
- Claim API (fronts, split bills, who owes you)
- Settlement API (recurring commitments and due dates)
- Wishlist API (goals and saving progress)
- Activity feed API (timeline of all money movements)
- Notification logic (pending to claim, to pay, hit limit)

## Project Structure

klek/
├─ config/
│ └─ database.php
├─ controllers/
│ └─ authController.php
├─ docs/
├─ middlewares/
├─ routes/
│ └─ api.php
├─ scripts/
│ └─ db.php
├─ tables/
│ ├─ auth_tokens.sql
│ └─ users.sql
└─ README.md

klek_prod/
├─ users  
├─ budgets  
├─ claims
├─ settlements
├─ wishlist_items
├─ activities  
└─ notifications

klek_prod/
├─ users
│ └─ (accounts & login)
├─ budgets
│ └─ (per user, per month, per category)
├─ claims
│ └─ (fronts / split bills by user)
├─ settlements
│ └─ (recurring bills & commitments)
├─ wishlist_items
│ └─ (saving goals)
├─ activities
│ └─ (log events: expense / lent / received / paid)
└─ notifications
└─ (stored reminders / alerts)

```

```
