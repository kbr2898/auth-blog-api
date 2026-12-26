# Auth Blog API (Laravel 12)

A RESTful Blog API built with **Laravel 12** featuring bearer-token authentication, protected CRUD endpoints, and ownership authorization on posts.

## Features

- **Token Authentication:** Register, login (issues bearer token), fetch authenticated profile (`/api/user`), and logout (invalidates token).
- **Protected Blog CRUD:** Full `apiResource` endpoints for `/api/posts` guarded by custom `token.auth` middleware.
- **Authorization & Security:** Ownership checks prevent users from updating or deleting another user's posts; `api_token` is hidden from JSON serialization.
- **Testing:** Feature tests for auth lifecycle, token privacy, CRUD, and 403 ownership enforcement.

## API Endpoints

| Method | Endpoint | Auth | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Register a new user |
| `POST` | `/api/login` | Public | Authenticate and receive bearer token |
| `GET` | `/api/user` | Bearer | Get current authenticated user |
| `POST` | `/api/logout` | Bearer | Invalidate current token |
| `GET` | `/api/posts` | Bearer | List all posts |
| `POST` | `/api/posts` | Bearer | Create a new post |
| `GET` | `/api/posts/{id}` | Bearer | Show a single post |
| `PUT/PATCH` | `/api/posts/{id}` | Bearer | Update own post |
| `DELETE` | `/api/posts/{id}` | Bearer | Delete own post |

## Getting Started

```bash
git clone https://github.com/kbr2898/auth-blog-api.git
cd auth-blog-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Run tests:

```bash
php artisan test
```

## License

This project is licensed under the [MIT License](LICENSE).
