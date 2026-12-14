# HS Creations — Commercial Print, Signage & Vehicle Wraps

A full-stack e-commerce storefront, custom quote wizard, and enterprise admin dashboard built for **HS Creations Sydney** (serving Rockdale, Riverwood, St George, and Greater Sydney).

---

## Tech Stack & Frameworks

### Backend
| Technology | Version | Role |
|---|---|---|
| **PHP** | `^8.2` | Server-side runtime |
| **Laravel** | `^11.0` | Core MVC framework, routing, Eloquent ORM, migrations, caching, and queues |
| **Livewire** | `^3.5` | Reactive full-stack UI components (catalog filtering, cart, checkout, quote wizard) |
| **Filament** | `^3.2` | Admin panel framework (`/admin`) with custom Clean Enterprise Light theme |
| **SQLite / MySQL** | — | Zero-config SQLite for local dev; MySQL/MariaDB supported for production |
| **PHPUnit** | `^10.5` | Unit & feature testing (`phpunit.xml`) |
| **Laravel Pint** | `^1.13` | Opinionated PHP code style fixer |

### Frontend
| Technology | Version | Role |
|---|---|---|
| **Blade** | Laravel 11 | Server-rendered templates & layout components (`resources/views`) |
| **Alpine.js** | Bundled (Livewire 3) | Lightweight client-side interactivity (mobile drawer transitions, UI state) |
| **Tailwind CSS** | `^3.4.17` | Utility-first styling with custom HS Creations brand palette (`#c8102e` Red, `#f37021` Orange) |
| **Tailwind Plugins** | `@tailwindcss/forms` `^0.5.11`, `@tailwindcss/typography` `^0.5.20` | Form control normalization and rich-text/blog prose styling |
| **Vite** | `^5.0` | Frontend asset bundler (`laravel-vite-plugin ^1.0`, `postcss ^8.5.28`, `autoprefixer ^10.6.0`) |
| **Axios** | `^1.6.4` | HTTP client (`resources/js/bootstrap.js`) |
| **Typography** | — | `Plus Jakarta Sans` & `Inter` via Google Fonts |

### Frontend Motion & Design System
- Defined in `resources/css/app.css` and `resources/views/components/layouts/app.blade.php`:
  - **Tactile CTA feedback** (`.btn-tactile`): `scale(0.972)` press response at `120ms` using `cubic-bezier(0.23, 1, 0.32, 1)`.
  - **Cart Badge Pop** (`.animate-badge-pop`): Spring scale animation (`220ms`, `cubic-bezier(0.34, 1.56, 0.64, 1)`) on cart count updates.
  - **Wizard Step Transitions** (`.step-entrance`): Smooth vertical slide-fade (`220ms`) across multi-step quote forms and toast notifications.
  - **Mobile Drawer**: Alpine.js `x-transition` slide/fade enter (`200ms`) and leave (`150ms`).
  - **Accessibility**: Full `@media (prefers-reduced-motion: reduce)` support.

---

## Core Features

### 1. Public Storefront & E-Commerce
- **Product Catalog (`/products`, `/products/{categorySlug}`)**: Livewire-powered category browsing and search (`App\Livewire\ProductCatalog`).
- **Product Detail & Pricing (`/products/{categorySlug}/{productSlug}`)**: Variant selector, live Australian GST (10%) calculation, and animated Add-to-Cart confirmation (`App\Livewire\ProductDetail`).
- **Shopping Cart & Checkout (`/cart`, `/checkout`)**: Session-persisted `App\Services\CartService` supporting Rockdale/Riverwood workshop pickup or courier delivery, with Stripe payment integration hooks.
- **Multi-Step Custom Quote Wizard (`/quote`)**: 3-step Livewire wizard (`Service` &rarr; `Specs & Files` &rarr; `Contact`) for custom signage, 3D lettering, and vehicle wraps (`App\Livewire\QuoteRequestForm`).
- **Customer Order Tracking (`/account`, `/account/orders`)** & **Order Confirmation (`/order-confirmation/{order_number}`)**.
- **SEO & AI Engine Optimization**:
  - Dynamic XML Sitemap (`/sitemap.xml` via `SitemapController`)
  - Dynamic `/robots.txt` and `/llms.txt` managed from site settings
  - JSON-LD `PrintingService` local business schema for Rockdale & Riverwood workshops
  - Custom animated `404` fallback page (`resources/views/errors/404.blade.php`) with integrated product search

### 2. Enterprise Admin Dashboard (`/admin`)
Configured in `App\Providers\Filament\AdminPanelProvider` with a **Clean Enterprise Light** theme (frosted topbar, crisp hairline borders, tactile buttons, and custom `AdminWelcomeWidget`):
- **Resources (`app/Filament/Resources`)**:
  - `ProductResource`, `CategoryResource`, `OrderResource`, `QuoteRequestResource`, `BlogPostResource`, `PageResource`, `ReviewResource`, `UserResource`
- **CMS & Settings Pages (`app/Filament/Pages`)**:
  - `ManageSiteSettings`, `ManageHomePage`, `ManageCatalogPage`, `ManageServicesPage`, `ManageLocationsPage`, `ManagePortfolioPage`, `ManageBlogPage`, `ManageAboutPage`, `ManageContactPage`, `ManageFooterPage`
- **Dashboard Widgets (`app/Filament/Widgets`)**:
  - `AdminWelcomeWidget`, `StatsOverview`, `RevenueChart`, `QuotePipelineChart`, `LatestOrders`, `LatestQuoteRequests`

---

## Project Structure

```text
├── app/
│   ├── Filament/
│   │   ├── Forms/          # Custom Filament form components
│   │   ├── Pages/          # Site settings & CMS page managers
│   │   ├── Resources/      # CRUD resources (Products, Orders, Quotes, Blog, etc.)
│   │   └── Widgets/        # Dashboard KPIs, charts, and welcome banner
│   ├── Helpers/            # settings_helper.php (global setting() helper)
│   ├── Http/Controllers/   # PageController, OrderConfirmationController, SitemapController
│   ├── Livewire/           # ProductCatalog, ProductDetail, CartBadge, CartPage, CheckoutPage, QuoteRequestForm
│   ├── Models/             # Category, Product, ProductVariant, ProductImage, Order, OrderItem, QuoteRequest, Address, Review, BlogPost, Page, Setting, User
│   ├── Providers/          # AppServiceProvider, Filament/AdminPanelProvider
│   └── Services/           # CartService
├── database/
│   ├── migrations/         # Core Laravel + HS Creations schema & settings migrations
│   └── seeders/            # DatabaseSeeder, SettingSeeder, IndustryCategorySeeder
├── resources/
│   ├── css/app.css         # Tailwind CSS + custom motion system
│   ├── js/app.js           # Vite entry point
│   └── views/
│       ├── blog/           # Blog index & article views
│       ├── components/     # Layouts (app.blade.php) & industry category grid
│       ├── errors/         # Custom animated 404.blade.php
│       ├── filament/       # Custom Filament brand logo, pages & welcome widget
│       ├── livewire/       # Livewire component templates
│       └── pages/          # Home, Services, Locations, Portfolio, About, Contact, Account
├── routes/web.php          # Application routes & 404 fallback
├── tailwind.config.js      # Brand color palette & typography config
└── vite.config.js          # Vite + Laravel plugin config
```

---

## Local Development Setup

### Prerequisites
- **PHP** >= 8.2 (with `pdo_sqlite` or `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**
- **Node.js** & **npm**

### Installation Steps

```bash
# 1. Clone the repository
git clone https://github.com/simantp/hscreations.git
cd hscreations

# 2. Install PHP & JS dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Run database migrations & seed initial catalog/settings/admin user
php artisan migrate --seed

# 5. Build frontend assets (or run `npm run dev` for HMR)
npm run build

# 6. Start the local development server
php artisan serve
```

Visit:
- **Storefront**: `http://127.0.0.1:8000`
- **Admin Panel**: `http://127.0.0.1:8000/admin/login`

### Default Seeded Admin Credentials
Defined in `database/seeders/DatabaseSeeder.php`:
- **Email**: `admin@hscreations.com.au`
- **Password**: `password`

> Change the default password immediately in production or create a new user via `php artisan make:filament-user`.

---

## Key Environment Variables

Refer to `.env.example` for all supported variables:
- `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `APP_TIMEZONE`
- `DB_CONNECTION` (`sqlite` or `mysql`), `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK`
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`
- `STRIPE_KEY`, `STRIPE_SECRET`

---

## Testing & Code Quality

```bash
# Run PHPUnit test suite
php artisan test

# Format PHP code with Laravel Pint
./vendor/bin/pint
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
