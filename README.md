# B2B Template

Laravel 9 starter app for a B2B customer portal and admin panel.

## Included

- Fresh Laravel-style project structure
- Session-based authentication
- Forgot password and reset password flow
- Role-aware redirect after login
- Customer portal for `Customer` or `Customers` users
- Admin panel for non-customer users
- Real models and migrations for:
  - users
  - business categories
  - customer profiles
  - products
  - product price tiers
  - carts
  - cart items
  - orders
  - order items
  - invoices
  - activity logs
- Seeded demo data
- PDF invoice download scaffold

## Demo credentials

- Customer login: `customer@b2b-template.test`
- Admin login: `admin@b2b-template.test`
- Password for both: `password`

## Install

1. Open a terminal in [B2B Template](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template>)
2. Run `composer install`
3. Copy `.env.example` to `.env` if needed
4. Run `php artisan key:generate`
5. Run `php artisan migrate --seed`
6. Run `php artisan storage:link`
7. Run `php artisan serve`

## Role redirect behavior

- If the authenticated user role is `Customer` or `Customers`, they are redirected to `/customer-portal`
- Otherwise they are redirected to `/admin-portal`

## Main files

- [routes/web.php](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template/routes/web.php>)
- [CustomerPortalController.php](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template/app/Http/Controllers/Portal/CustomerPortalController.php>)
- [CustomerPortalActionController.php](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template/app/Http/Controllers/Portal/CustomerPortalActionController.php>)
- [AdminPortalController.php](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template/app/Http/Controllers/Portal/AdminPortalController.php>)
- [PortalAccess.php](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template/app/Support/PortalAccess.php>)
- [DemoDataSeeder.php](</C:/Users/robin/OneDrive/Documents/Playground/B2B Template/database/seeders/DemoDataSeeder.php>)

## What is wired already

- Customer category restricted catalog
- Tier-based pricing lookup for cart and reorder flows
- Persistent cart rows in the database
- Daily order checkout with cut-off locking
- Order history and reorder
- Invoice records and PDF export
- Activity logging for login, support, and preference changes
- Admin dashboard metrics from real tables

## Good next steps

- Add customer-specific price matrix CRUD in admin
- Add holiday / disabled ordering days
- Add split order fulfillment tables
- Add invoice email sending
- Add CSV/Excel export and reports
- Add policy-based permissions per admin role
