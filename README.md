# Your House

A Laravel 12 property discovery website for homes, apartments, villas and land across Gujarat. Property search and filters query the database; accounts use Laravel session authentication and password reset notifications.

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm

## Run locally

From the project directory:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. The default configuration uses SQLite. To deliver password-reset emails, configure a mail transport in `.env`; Laravel's local default writes them to the application log.

## Deploy the Laravel app

This project includes server-rendered Laravel pages, authentication, and database-backed forms, so a standard Netlify static-site deployment cannot run the full app. Use a PHP-capable host such as Render and connect the private GitHub repository.

The `Dockerfile` builds the Vite assets, serves Laravel with Apache on port `10000`, and runs database migrations at startup. For a production deployment:

1. Create a PostgreSQL database and a Docker web service from the `main` branch. Use a region shared by both services.
2. Configure these web-service environment variables: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` (the deployed URL), `APP_KEY`, `DB_CONNECTION=pgsql`, `DB_URL` (the database's internal connection string), `FILESYSTEM_DISK=public`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, `LOG_CHANNEL=stderr`, and `SESSION_SECURE_COOKIE=true`.
3. Generate `APP_KEY` with `php artisan key:generate --show` and add it as a secret environment variable. Do not commit it.
4. Attach persistent storage mounted at `/var/www/html/storage/app/public` so uploaded property photos survive deploys and restarts.
5. After the first deploy, optionally run `php artisan db:seed --force` once to add the six sample listings. The seeder updates those sample records, so do not rerun it after editing them in production.
6. Configure SMTP environment variables if contact and password-reset emails must be delivered. The default mailer logs messages instead of delivering them.

Production databases and persistent storage may incur charges. Review the host's current pricing before creating services. No hosting services or billing settings are created by this repository.

## Included flows

- Search by city, village, area or locality, with filters for sale/rent, property type, budget and bedrooms.
- About Us page describing the platform and its property discovery approach.
- Three-step property submission with image previews, cover selection, upload progress, server-side validation and persistent public-disk photos.
- Property detail pages with galleries, specifications, owner-controlled contact visibility and privacy-aware address display.
- Contact and property enquiry forms stored in the database and emailed to the listing owner or configured contact inbox.
- Account signup, email-or-phone login, logout, and Laravel password reset.
- Responsive layouts for desktop and mobile.

`php artisan db:seed` adds six sample listings for local development. Replace the sample records and contact details with verified listings before deployment. Seed listing photos are loaded from Unsplash; submitted photos are stored in `storage/app/public/properties`.

The submission page is public. When an authenticated user submits a property, it is linked to their account; guest submissions retain the owner details provided in the form. New listings become searchable immediately. Phone numbers and full street addresses are hidden on new listings unless the owner opts to display them.

Set `CONTACT_EMAIL` to the inbox that should receive general enquiries, and configure a real mail transport in `.env` to deliver email. The default local mailer writes messages to the Laravel log. For image uploads, configure PHP with `upload_max_filesize=8M` and `post_max_size=70M`.

## Tests

```powershell
php artisan test
```
