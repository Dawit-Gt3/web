# NexaMart - Premium E-Commerce Platform

NexaMart is a modern, production-ready full-stack e-commerce application built with HTML, CSS, JavaScript, PHP, and MySQL. It features a stunning glassmorphism UI, robust backend, and advanced features like loyalty points and referrals.

## Features
- **User Authentication:** Secure login/register with password hashing.
- **Admin Dashboard:** Full analytics, product/order/user management.
- **Product System:** Variants (size/color) with independent stock tracking.
- **Shopping Cart:** AJAX-driven persistent cart.
- **Loyalty Program:** Earn points on every purchase and via referrals.
- **PDF Invoices:** Automated invoice generation after checkout.
- **Modern UI:** Responsive design with AOS animations, Swiper.js, and glassmorphism.

## Setup Instructions (XAMPP)
1. **Clone/Download** the project folder to `C:\xampp\htdocs\nexamart`.
2. **Start XAMPP** (Apache & MySQL).
3. **Database Setup:**
   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
   - Create a new database named `nexamart_db`.
   - Import `database/schema.sql` and `database/seed.sql`.
4. **Access the Site:**
   - Frontend: [http://localhost/nexamart](http://localhost/nexamart)
   - Admin Panel: [http://localhost/nexamart/admin/dashboard.php](http://localhost/nexamart/admin/dashboard.php)

## Demo Credentials
- **Admin:** `admin@nexamart.com` / `password`
- **Customer:** `user@nexamart.com` / `password`

## Folder Structure
- `/admin`: Admin dashboard and management.
- `/api`: AJAX endpoints and PDF generation.
- `/assets`: Locally hosted CSS/JS vendors.
- `/includes`: Core PHP logic, config, and functions.
- `/uploads`: User and product images.
