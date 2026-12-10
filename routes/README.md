# HTTP route ownership

HTTP routes are loaded from the enabled `nwidart/laravel-modules` modules. Keep route
definitions with the responsible area:

- `Modules/Core/routes`: authentication, shared account/dashboard routes, common files,
  SKRD/permit routes, and the QRIS webhook.
- `Modules/Merchant/routes`: merchant-facing workflows.
- `Modules/MarketAdmin/routes`: market-admin workflows.
- `Modules/SuperAdmin/routes`: super-admin workflows.

Controllers, models, services, and views remain in `App\` and `resources/views` for now;
this is the incremental migration boundary. New feature code should live with its
module, and existing `App\` code can be extracted as a feature is migrated. The module
route providers apply the `web` or `api` middleware groups; API routes are also prefixed
with `/api` and `api.` in their route names. Each API route file adds the `/v1` prefix.

`bootstrap/app.php` keeps console routes in `routes/console.php`. Add modules with
`php artisan module:make <Name>`; the Composer merge plugin loads each module's
`composer.json`. Module enablement is tracked in `modules_statuses.json`.

## API v1

The JSON API is available under `/api/v1`; all endpoints return JSON except private-file
and PDF downloads. Auth endpoints:

- `POST /auth/register` (multipart; include `nama`, `email`, `password`,
  `password_confirmation`, `nik`, `alamat`, and image `foto_ktp`)
- `POST /auth/login` (`login`, `password`; optional `device_name`)
- `POST /auth/forgot-password` (`login`) and `POST /auth/reset-password`
  (`token`, `email`, `password`, `password_confirmation`)
- `GET /auth/me`, `POST /auth/logout`, and `POST /auth/logout-all`



## API v1

The JSON API is available under `/api/v1`; all endpoints return JSON except private-file
and PDF downloads. Auth endpoints:

### Usage examples

Replace `https://example.com` with the application URL. Registration uses multipart
form data:

```bash
curl -X POST https://example.com/api/v1/auth/register \
  -F 'nama=Contoh Pedagang' \
  -F 'email=pedagang@example.com' \
  -F 'password=secret123' \
  -F 'password_confirmation=secret123' \
  -F 'nik=1234567890123456' \
  -F 'alamat=Jl. Contoh No. 1' \
  -F 'foto_ktp=@/path/to/ktp.jpg'
```

Log in and retain the returned token for authenticated requests:

```bash
curl -X POST https://example.com/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"login":"pedagang@example.com","password":"secret123","device_name":"curl"}'
```

Request a password-reset link, then submit the received token to reset the password:

```bash
curl -X POST https://example.com/api/v1/auth/forgot-password \
  -H 'Content-Type: application/json' \
  -d '{"login":"pedagang@example.com"}'

curl -X POST https://example.com/api/v1/auth/reset-password \
  -H 'Content-Type: application/json' \
  -d '{"token":"RESET_TOKEN","email":"pedagang@example.com","password":"new-secret123","password_confirmation":"new-secret123"}'
```

Use the login token to inspect the current user, revoke the current token, or revoke
all tokens:

```bash
curl https://example.com/api/v1/auth/me \
  -H 'Authorization: Bearer YOUR_TOKEN'

curl -X POST https://example.com/api/v1/auth/logout \
  -H 'Authorization: Bearer YOUR_TOKEN'

curl -X POST https://example.com/api/v1/auth/logout-all \
  -H 'Authorization: Bearer YOUR_TOKEN'
```

Authenticated routes use `Authorization: Bearer <token>`. Tokens are stored hashed,
expire after 30 days, and can be individually or collectively revoked. Role-specific
routes mirror the merchant, market-admin, and super-admin web workflows. Browse the
named `api.*` routes with `php artisan route:list --path=api` for the complete endpoint
list. JSON responses wrap results in `data`; validation failures use Laravel's standard
422 response format.
named `api.*` routes with `php artisan route:list --path=api` for the complete endpoint
list. JSON responses wrap results in `data`; validation failures use Laravel's standard
422 response format.
