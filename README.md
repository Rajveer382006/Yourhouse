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
