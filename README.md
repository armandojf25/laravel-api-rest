# Laravel REST API

RESTful API built with Laravel 5.6, Passport authentication, and API Resources.

## Endpoints

### Auth
- `POST /api/v1/register` — Register
- `POST /api/v1/login` — Login
- `GET /api/v1/user` — Current user (auth)
- `POST /api/v1/logout` — Logout (auth)

### Posts
- `GET /api/v1/posts` — List posts (public)
- `GET /api/v1/posts/{id}` — Show post (public)
- `POST /api/v1/posts` — Create post (auth)
- `PUT /api/v1/posts/{id}` — Update post (auth)
- `DELETE /api/v1/posts/{id}` — Delete post (auth)

### Comments
- `GET /api/v1/posts/{id}/comments` — List comments
- `POST /api/v1/posts/{id}/comments` — Add comment (auth)

## Stack
- Laravel 5.6
- Passport (OAuth2)
- Eloquent ORM
- API Resources
- PHPUnit 7

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan passport:install
php artisan db:seed
php artisan serve
```
