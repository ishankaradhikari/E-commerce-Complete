# ArtfyCanvas — E-commerce Art Store (PHP + MySQL)

A lightweight e-commerce web application for selling original artworks. Built with plain PHP, MySQL and vanilla HTML/CSS/JS, the project includes customer-facing features (browse, cart, checkout) and an admin panel for product and order management. Khalti payment integration is provided for payment processing.

## Key Features

- User authentication (registration, login, session-based auth)
- Browse artworks by category, view product details
- Add to cart (session or persistent cart for logged-in users)
- Checkout flow and order management
- Khalti payment integration (initiate + verify)
- Admin dashboard with product, order and message stats
- CRUD for artworks (admin area)
- Contact form and message management
- Responsive frontend with mobile menu and gallery
- Secure database interactions using prepared statements

## Tech Stack

- PHP (server-side)
- MySQL / MariaDB (database)
- HTML, CSS (assets/css/style_organized.css), JavaScript
- Chart.js (admin dashboard charts)
- Khalti API (payment gateway)

## Database

Database schema and sample data are in `setup.sql`.

Important tables:

- `users` — user accounts and roles (user/admin)
- `categories` — artwork categories
- `artworks` — product listings
- `cart` — persistent carts for users
- `orders`, `order_items` — order data and items
- `messages` — contact form messages

## Installation (local with XAMPP)

1. Place the project folder in your webserver root (e.g., `htdocs`).
2. Create a MySQL database and import `setup.sql`:

```bash
mysql -u root -p < setup.sql
```

3. Update database credentials in `includes/db.php` and any keys in `config/khalti.php`.
4. Ensure `assets/images/` is writable if you plan to upload images.
5. Open the site in your browser (e.g., `http://localhost/art/`).

Notes:
- An admin user record is inserted by the SQL seed (`admin@artstore.com`). For security, reset the admin password or create a new admin user after installation.
- Khalti integration requires valid API keys in `config/khalti.php`.

## Where to look in the code

- Frontend: `index.php`, `shop.php`, `product.php`, `cart.php`, `checkout.php`
- Backend actions: `actions/add_to_cart.php`, `actions/remove_from_cart.php`, `actions/update_cart.php`
- Admin: `admin/dashboard.php`, `admin/products.php`, `admin/orders.php`, `admin/messages.php`
- Payment: `khalti_payment.php`, config in `config/khalti.php`

## Suggested CV / Resume Bullet Points

- Developed a full-stack e-commerce web application for selling artworks using PHP and MySQL, implementing both customer-facing and admin interfaces.
- Designed and implemented the relational database schema (users, products, cart, orders, order_items) and seeded sample data (`setup.sql`).
- Built secure server-side logic using prepared statements to prevent SQL injection and managed session-based authentication.
- Implemented persistent and session-based shopping cart functionality with add/update/remove capabilities.
- Integrated Khalti payment gateway with secure initiation and verification endpoints to handle real payments.
- Created an admin dashboard with real-time statistics (Chart.js) and management pages for products, orders, and customer messages.
- Implemented responsive frontend UI and reusable components, optimized image fallbacks, and improved UX for mobile devices.

If you'd like, I can tailor these bullets to a specific job description or shorten them to fit a one-line CV entry.

## License

This repository does not include a license. Add an appropriate license file if you plan to publish or share this project.
