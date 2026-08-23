# Patek Philippe E-Commerce ⌚

A full-featured luxury watch e-commerce storefront built with core PHP and MySQL — browsing by collection, cart, checkout, order tracking, and a complete admin panel for managing products, orders, users, and sales analytics.

## Features

### Storefront
- 🏠 Home / landing page with banners and featured collections
- ⌚ Product listing by **collection** (`shop.php`, `collection.php`) and individual product pages (`product.php`)
- 🛒 Cart (`cart.php`) with quantity management
- 💳 Checkout (`checkout.php`) with customer info + card details (demo payment flow — stores only masked/last-4 card info, no real gateway)
- 📦 Order history and order success page (`orders.php`, `order_success.php`)
- 🧾 Downloadable/viewable invoices (`invoice.php`)
- 👤 User accounts — register, login, profile, change password (`register.php`, `login.php`, `profile.php`, `change_password.php`)
- 📍 Saved addresses
- 📬 Contact form with backend processing (`contact.php`, `contact_process.php`)

### Admin Panel (`/admin`)
- 🔐 Session-based admin auth (`admin_auth.php`, `login.php`)
- 📊 Dashboard with KPIs — total products, collections, users, and a 30-day user registration chart
- 📈 Analytics page — total revenue, best-selling products, monthly revenue breakdown
- 🛍️ Product & collection management (add/edit/delete, with image uploads)
- 📋 Order management and invoice generation
- 👥 User management

## Tech Stack

- **Backend:** Core PHP (procedural + mysqli/OOP mix), session-based auth
- **Database:** MySQL (schema in `patek_philippe.sql`)
- **Frontend:** HTML, CSS, vanilla JS
- **Environment:** Built/tested with XAMPP

## Database Schema

Key tables (see `patek_philippe.sql` for full definitions):

| Table | Purpose |
|---|---|
| `users` | Customer accounts |
| `admin` | Admin login |
| `products` | Watch catalog |
| `collecations` | Product collections/categories |
| `cart` | Per-user cart items |
| `orders` / `order_items` | Order records and line items |
| `payments` | Payment records (demo card data) |
| `addresses` | Saved shipping addresses |
| `contact` / `feedback` | Contact form submissions and feedback |

## Project Structure

```
patek-philippe-ecommerce/
├── index.php                  # Landing / login entry point
├── home.php / homepage.php    # Home pages
├── shop.php / collection.php  # Browse products & collections
├── product.php                # Single product page
├── cart.php                   # Shopping cart
├── checkout.php               # Checkout + order placement
├── order_success.php          # Post-order confirmation
├── orders.php / invoice.php   # Order history & invoices
├── login.php / register.php   # Auth
├── profile.php / change_password.php
├── contact.php / contact_process.php
├── config.php                 # DB connection (storefront)
├── patek_philippe.sql         # Database schema
├── run.bat / run_s.bat        # XAMPP PHP server launch scripts
├── assets/                    # Images, banners, videos, styles
└── admin/                     # Admin panel
    ├── index.php              # Admin dashboard
    ├── analytics.php          # Sales analytics
    ├── products.php / product_action.php
    ├── collection.php / collection_action.php
    ├── orders.php / invoice.php
    ├── users.php / user_action.php
    ├── login.php / logout.php / admin_auth.php
    └── config.php              # DB connection (admin)
```

## Getting Started

### Prerequisites

- PHP 7.4+ with the `mysqli` extension
- MySQL / MariaDB
- XAMPP (or any local PHP + MySQL environment)

### 1. Clone the repo

```bash
git clone https://github.com/Inayat-dev/patek-philippe-ecommerce.git
cd patek-philippe-ecommerce
```

### 2. Set up the database

Create a database named `patek_philippe` and import the schema:

```bash
mysql -u root -p patek_philippe < patek_philippe.sql
```

### 3. Configure the connection

Both `config.php` (storefront) and `admin/config.php` (admin panel) connect to MySQL independently — update the host/user/password/database in each if your setup differs from the defaults:

```php
mysqli_connect("localhost", "root", "", "patek_philippe");
```

> Note: `checkout.php` and `invoice.php` also define their own inline DB credentials at the top of the file — update those too if needed.

### 4. Run the app

**Using XAMPP:** drop the project folder into `htdocs` and start Apache + MySQL, or use the included scripts:

```bash
# Local access only
run.bat

# LAN access (edit the IP inside run_s.bat to match your machine first)
run_s.bat
```

**Cross-platform (manual):**

```bash
php -S localhost:9000
```

Then open `http://localhost:9000` in your browser. The admin panel is available at `http://localhost:9000/admin`.

## Notes

- Checkout is a **demo payment flow** — it validates and stores a masked card number for record-keeping but does not integrate a real payment gateway.
- Login/password storage is currently plain-text comparison — recommended to hash passwords (e.g. `password_hash`/`password_verify`) before any real deployment.
- This project is intended for learning/demo purposes — add input sanitization, prepared statements throughout, and HTTPS before using in production.

## License

No license specified yet — add one (e.g. MIT) if you plan to share this publicly.
