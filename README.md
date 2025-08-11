# Laravel + Redis (Docker)

A minimal setup for running **Redis** in Docker and connecting it to a locally running **Laravel 12** application.

This repository contains a `docker-compose.yml` for Redis only, so Laravel runs on your local PHP environment (e.g., `composer run dev`) while Redis runs in a container.

---

## Features
- 🐳 Minimal Docker config — only Redis container
- ⚡ Works with Laravel cache, session, and queue drivers
- 🔌 Compatible with Redis GUI clients (RedisInsight, TablePlus, PhpStorm, etc.)
- 🔄 Customizable port mapping to avoid conflicts

---

## Getting Started

### 1. Clone the repository
```bash
git clone git@github.com:Raman41k/laravel-redis.git
cd laravel-redis
```

### 2. Start Redis with Docker
```bash
docker compose up -d
```
> If you get a port conflict error (`address already in use`), edit `docker-compose.yml` and change:
> ```yaml
> ports:
>   - "6380:6379"
> ```
> Then update `.env` in Laravel with `REDIS_PORT=6380`.

### 3. Configure Laravel
In your Laravel project's `.env`:
```env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### 4. Run Laravel locally
```bash
composer run dev
```

---

## Connecting from an IDE or Redis Client
If using default config:
```
Host: 127.0.0.1
Port: 6379
Password: (leave empty)
```
If you changed the port (e.g., 6380):
```
Host: 127.0.0.1
Port: 6380
```

---

## Stopping Redis
```bash
docker compose down
```

---

## License
MIT License
