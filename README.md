# Multi-Vendor E-Commerce Website

A web-based multi-vendor e-commerce system developed with Laravel 12. The application provides an online shopping environment connecting customers, administrators, sellers, and delivery partners through dedicated interfaces and role-based functions.

The system covers the main e-commerce processes, including product browsing, shopping cart management, checkout, payment processing, order management, delivery operations, and product returns.

## Screenshots

<p align="center">
  <img src="screenshots/homepage.png" alt="Storefront Homepage" width="100%" />
</p>

<p align="center">
  <img src="screenshots/admin-dashboard.png" alt="Administrator Dashboard" width="100%" />
</p>

<p align="center">
  <img src="screenshots/order-management.png" alt="Order Management" width="100%" />
</p>

<p align="center">
  <img src="screenshots/categories.png" alt="Product Categories" width="100%" />
</p>

## Key Features

### Customer

- Browse products by category, search, and apply filters.
- View product details, images, variants, prices, and stock availability.
- Manage shopping carts and complete checkout.
- Make payments through Stripe and PayPal.
- Track order status and delivery progress.
- Submit product reviews and ratings.
- View special offers and promotional banners.
- Submit product return requests.

### Administrator

- Manage products, categories, banners, and platform settings.
- Monitor revenue, orders, and product performance through dashboard analytics.
- Manage customer, seller, and delivery partner accounts.
- Review seller and delivery partner applications.
- Assign delivery partners to orders.
- Manage order statuses, returns, and refunds.
- Configure currencies and exchange rates.
- Manage multiple administrator accounts.
- Configure automatic data cleanup settings.

### Seller

- Manage store products, product variants, prices, and stock.
- Monitor store performance and sales information.
- View and manage orders related to their products.
- Handle product return requests.
- Manage delivery partner assignments for their store.
- View customer information associated with purchases.

### Delivery Partner

- Apply to work with stores.
- View and accept assigned delivery tasks.
- Manage order pickup and delivery processes.
- Verify delivery operations using scanning and image evidence.
- Handle return pickup requests.
- View delivery history and earnings information.

## Authentication and Communication

- Email-based OTP verification during registration.
- OTP-based password reset.
- Role-based access control for different user types.
- Middleware protection for role-specific routes.
- Email notifications for registration, orders, returns, and delivery assignments.
- Server-Sent Events (SSE) for real-time notification updates.

## Payment and Currency

The application integrates two payment services:

- **Stripe:** Card payment processing through the Payment Intents API.
- **PayPal:** PayPal checkout and payment capture.

Additional payment-related functions include refund processing and configurable currency conversion using an exchange rate API.

## Technology Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Blade Templates, HTML, CSS, JavaScript |
| CSS Framework | Tailwind CSS 4 |
| Database | MySQL 8 |
| Build Tool | Vite 7 |
| Payment Services | Stripe, PayPal |
| Real-Time Communication | Server-Sent Events (SSE) |
| Email | Laravel Mail, SMTP |
| Queue | Laravel Database Queue |

## Project Structure

```text
e-com/
├── app/
│   ├── Console/
│   ├── Helpers/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Mail/
│   ├── Models/
│   ├── Notifications/
│   ├── Providers/
│   └── Traits/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── images/
│   ├── lottie/
│   ├── media/
│   └── sounds/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── screenshots/
├── storage/
├── tests/
├── ecommerce_db.sql
├── composer.json
├── package.json
└── vite.config.js
```

## Installation and Setup

### Prerequisites

| Requirement | Version |
|---|---|
| PHP | 8.2 or later |
| Composer | 2.x |
| Node.js | 18 or later |
| npm | 9 or later |
| MySQL | 8.0 or later |

PHP extensions required by Laravel and the installed dependencies should also be enabled.

### 1. Clone the Repository

```bash
git clone https://github.com/TrinhDuongGiang/e-commerce-website.git 
cd e-com
```

### 2. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 3. Configure the Environment

Create a `.env` file in the project root and configure the application environment.

Generate the application key:

```bash
php artisan key:generate
```

Configure the database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

Configure the required payment services, email settings, and exchange rate API credentials in the same environment file.

Do not commit `.env` or expose private API credentials.

### 4. Set Up the Database

Create a MySQL database named `ecommerce_db`.

There are two available approaches:

**Option A — Run migrations**

```bash
php artisan migrate
```

**Option B — Import the provided SQL database**

```bash
mysql -u root -p ecommerce_db < ecommerce_db.sql
```

The SQL dump provides an alternative database initialization method. Use the approach appropriate for the database state.

### 5. Build Frontend Assets

```bash
npm run build
```

For frontend development:

```bash
npm run dev
```

### 6. Start the Application

Run the Laravel development server:

```bash
php artisan serve
```

Start the queue worker in a separate terminal:

```bash
php artisan queue:listen
```

The application can then be accessed through the local development server.

## Application Access

| Interface | Local URL |
|---|---|
| Storefront | `http://localhost:8000` |
| Administrator | `http://localhost:8000/admin/sign-in` |
| Seller | `http://localhost:8000/seller/sign-in` |
| Delivery Partner | `http://localhost:8000/delivery/sign-in` |

## Project Scope and Limitations

This project is developed as an academic implementation of a multi-vendor e-commerce website. It demonstrates the integration of common online shopping processes, role-based management, payment services, and delivery operations.

Although the application includes several integrated functions, its current implementation is intended for learning, experimentation, and demonstration purposes rather than direct production deployment.

Actual payment processing, email delivery, and external API functions require valid service credentials and appropriate configuration.

## License

Refer to the repository's license information, if provided.
