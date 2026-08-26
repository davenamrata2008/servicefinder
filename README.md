# Local Service Finder

Local Service Finder is a Laravel web application that connects customers with local service providers. Customers can discover provider-managed services, request bookings, and access invoices; providers can maintain their profiles, services, and booking workflow; administrators oversee the marketplace.

## Key features

- Customer registration, login, email OTP verification, password reset, profile management, and a protected dashboard.
- Service directory with service and location search.
- Booking requests with preferred dates, customer contact details, status tracking, and provider approval/completion actions.
- Provider registration, authentication, profile management, service listings, availability, service areas, prices, and booking management.
- Administrator authentication and dashboards for categories, users, providers, services, provider services, bookings, and reports.
- CSV-style report export for administrator reporting.
- PDF invoice generation using `barryvdh/laravel-dompdf`.
- Email notifications for new, approved, and completed bookings.
- Optional Twilio SMS integration when Twilio environment variables are configured.
- Experimental passkey endpoint routes are present for future biometric/FIDO2 authentication work.

## User roles

| Role | Capabilities |
| --- | --- |
| Customer | Register and sign in, browse services, make bookings, manage profile, view bookings, and download invoices. |
| Provider | Register and sign in, maintain provider profile and services, approve bookings, and mark work as finished. |
| Administrator | Sign in through the admin area and manage categories, customers, providers, services, provider services, bookings, and reports. |

## Technology stack

- PHP 8.2+ and Laravel 12
- MySQL (the active local environment is configured for MySQL)
- Eloquent ORM, migrations, seeders, and session/database-backed Laravel services
- Blade templates
- Vite, JavaScript, Axios, and Tailwind CSS 4
- Laravel DOMPDF for invoice PDFs
- SMTP mail notifications and optional Twilio REST API SMS notifications

## Main modules

- **Authentication:** customer, provider, and administrator authentication; OTP verification and password reset flows.
- **Directory:** public service directory with filtering by service and location.
- **Bookings:** booking creation, provider approval/completion workflow, customer booking history, and invoices.
- **Provider portal:** provider registration, dashboard, profile, service catalog, and booking management.
- **Admin portal:** category, user, provider, global service, provider-service, and booking management, plus reports.

## Requirements

- PHP 8.2 or later with the extensions required by Laravel and your database driver
- Composer
- Node.js and npm
- MySQL 8+ (or a compatible MySQL/MariaDB server)

## Installation and local setup

1. Clone or download the project, then open a terminal in the project folder.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create your local environment file from the safe template:

   ```powershell
   Copy-Item .env.example .env
   ```

   On macOS/Linux, use `cp .env.example .env`.

4. Generate an application key:

   ```bash
   php artisan key:generate
   ```

5. Configure the database as described below, then run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

6. Install frontend dependencies and run the Vite development server:

   ```bash
   npm install
   npm run dev
   ```

7. In a separate terminal, start Laravel:

   ```bash
   php artisan serve
   ```

   Open the URL printed by Laravel (normally `http://127.0.0.1:8000`).

## Database setup

The checked local environment is configured for MySQL. Create an empty database (for example, `service_finder`) and set only your own local values in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=service_finder
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Then run:

```bash
php artisan migrate --seed
```

The project also contains a SQL dump for local reference. Do not upload a dump that contains real data, users, password hashes, or personal information to a public repository. Prefer migrations and seeders for a reproducible installation.

## Environment configuration

- Never commit `.env`. Use `.env.example` as the shareable template and add no real credentials to it.
- Set `APP_URL` to the address used locally.
- Configure `MAIL_*` variables with a local mail catcher or your own SMTP account if email notifications are needed.
- Twilio SMS is optional. When enabling it, add `TWILIO_SID`, `TWILIO_TOKEN`, and `TWILIO_FROM` only to your untracked `.env` file.
- Use a production-safe `APP_ENV`, `APP_DEBUG=false`, secure database credentials, and appropriate mail settings when deploying.

## Project structure

```text
app/
  Http/Controllers/       Customer, provider, and administrator workflows
  Models/                 Admin, User, Provider, Service, Category, Booking
  Services/               Booking email notifications and optional SMS
database/
  migrations/             Database schema
  seeders/                Initial data, including the admin seeder
resources/
  views/                  Blade interfaces for admin, provider, and customer portals
  js/ and css/            Vite frontend assets
routes/web.php            Web routes for all roles and workflows
config/                   Laravel, auth, database, mail, and service configuration
```

## Important routes

- `/` - public home page
- `/services-directory` - service directory
- `/login`, `/register`, `/dashboard` - customer access
- `/provider/login`, `/provider/register`, `/provider/dashboard` - provider portal
- `/admin/login`, `/admin/dashboard` - administrator portal

## Security notes

- Keep credentials, application keys, mail settings, API tokens, database dumps, runtime caches, session files, and user-uploaded personal images out of public repositories.
- Change the demonstration administrator credentials created by the development seeder before any production deployment.
- Do not expose the development-only `/make-password` route outside a local environment.

## Author

Namrata Dave
