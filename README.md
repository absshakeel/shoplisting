# ShopListing Platform

A complete shop listing platform built with PHP, MySQL, HTML, CSS, and JavaScript. Admins can manage shops and products through a dedicated dashboard, and visitors can browse shops and view their product catalogs.

## Features

- **Public Website**: Browse shops, search by name/location, view shop details and products
- **Admin Dashboard**: Statistics overview, quick access to recent shops and products
- **Shop CRUD**: Create, read, update, delete shops with image uploads
- **Product CRUD**: Manage products linked to shops with image uploads
- **Search & Filter**: Search shops and products, filter products by shop, sort by price/name
- **Product Modal**: Click any product on the shop page to view full details
- **Pagination**: Paginated lists for shops and products
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Image Uploads**: Upload and manage images for shops and products (max 5MB)

## Requirements

- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled (or any PHP-compatible web server)

## Setup Instructions

1. **Place the project** in your web server's document root (e.g., `htdocs/shoplisting` for XAMPP/WAMP)

2. **Update the config** if needed — edit `config/database.php`:
   - `DB_HOST` — your MySQL host (default: `localhost`)
   - `DB_USER` — your MySQL username (default: `root`)
   - `DB_PASS` — your MySQL password (default: empty)
   - `DB_NAME` — database name (default: `shoplisting`)
   - `SITE_URL` — your project's base URL (default: `http://localhost/shoplisting`)

3. **Run the setup script** — open your browser and go to:
   ```
   http://localhost/shoplisting/setup.php
   ```
   This will automatically create the database, tables, and a default admin account.

4. **Login to the admin panel**:
   - URL: `http://localhost/shoplisting/admin/login.php`
   - Username: `admin`
   - Password: `admin123`

5. **Delete `setup.php`** after installation for security.

## Project Structure

```
shoplisting/
├── admin/                  # Admin panel pages
│   ├── dashboard.php       # Admin dashboard
│   ├── login.php           # Admin login
│   ├── logout.php          # Admin logout
│   ├── shops.php           # Shop listing & management
│   ├── shop_form.php       # Add/edit shop form
│   ├── products.php        # Product listing & management
│   └── product_form.php    # Add/edit product form
├── assets/
│   ├── css/
│   │   ├── style.css       # Main stylesheet
│   │   └── admin.css       # Admin panel styles
│   ├── js/
│   │   ├── main.js         # Main JavaScript
│   │   └── admin.js        # Admin panel JavaScript
│   └── images/
│       ├── placeholder.svg # Placeholder image
│       └── uploads/        # Uploaded images
│           ├── shops/
│           └── products/
├── config/
│   └── database.php        # Database configuration
├── includes/
│   ├── functions.php       # Helper functions
│   ├── header.php          # Public header
│   ├── footer.php          # Public footer
│   ├── admin_header.php    # Admin header with sidebar
│   └── admin_footer.php    # Admin footer
├── public/
│   ├── shops.php           # All shops (public)
│   └── shop.php            # Single shop with products
├── index.php               # Homepage
├── setup.php               # Database setup script
├── database.sql            # SQL schema (reference)
├── .htaccess               # Apache configuration
└── README.md
```

## Usage

### For Admins
1. Log in to the admin panel
2. Create shops via **Shops > Add Shop**
3. Add products to shops via **Products > Add Product**
4. Manage status (active/inactive) of shops and products
5. Edit or delete shops and products as needed

### For Visitors
1. Visit the homepage to see featured shops and latest products
2. Click **Browse Shops** to see all available shops
3. Click on any shop to see its details and full product list
4. Use search to find shops or products
5. Sort products by price, name, or newest
6. Click on any product to see its full details in a modal
