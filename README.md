> **Status: modernization in progress.**
> This is an older project that I'm bringing up to current standards:
> automated tests and CI (done), then backend refactoring (mostly done), then a frontend rebuild.
> Some UI pages may not work as intended until that last step.
> A legacy version is on the
> [`stable`](https://github.com/buczekmatthias/GameSphere/tree/stable) branch (may contain some bugs).

# GameSphere

A community-driven platform where gamers can review games, discover new titles, track progress on upcoming games and discuss games.

## Stack

- PHP 8.4
- Laravel 12, Pest
- Vue 3 with shadcn/vue, VueUse, Lucide Vue and wayfinder (earlier ziggy.js)
- Inertia.js v3 (earlier v2)
- TypeScript
- PostgreSQL 18
- Tailwind v4
- Docker with Compose, nginx, php-fpm

## Quick start

Requires Docker with Compose and git.

```shell
git clone https://github.com/buczekmatthias/GameSphere.git
cd GameSphere
cp .env.example .env
```

Edit `.env` and set `DB_USERNAME` and `DB_PASSWORD` to any value.

Changing those credentials after first run won't have an effect until executing `docker compose down -v` which will reset data volume erasing whole database.

```shell
docker compose up -d --build
```

The first start takes a minute or two while dependencies install and migrations run.

To watch progress, run `docker compose logs -f app` (Ctrl+C stops following; the containers keep running).

When you see “ready to handle connections”, open http://localhost:8000/.

Demo dev account (elevated privileges account, seeded data, local use only): `dev@test.com` / `password`.

Stop everything with `docker compose down`.

## Running tests

Project Docker containers must be running.

```shell
docker compose exec app php artisan test
```
