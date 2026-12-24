# Online Shopping Website

A web-based e-commerce platform developed with Laravel 12, designed to provide an integrated online shopping environment for customers, administrators, sellers, and delivery partners.

The system supports the main e-commerce operations, including product management, product discovery, shopping cart management, checkout, online payment, order processing, delivery management, product reviews, and return handling. Each user role is provided with a dedicated interface and role-based access to its corresponding functions.

## Application Screenshots

![Customer Interface](screenshots/Screenshot%202026-12-22%20211158.png)

![Administrator Interface](screenshots/Screenshot%202026-12-22%20211209.png)

![Application Interface](screenshots/Screenshot%202026-12-24%20090457.png)

## Table of Contents

- [Overview](#overview)
- [System Modules](#system-modules)
  - [Customer Module](#1-customer-module)
  - [Administrator Module](#2-administrator-module)
  - [Seller Module](#3-seller-module)
  - [Delivery Partner Module](#4-delivery-partner-module)
- [Authentication and Notification](#authentication-and-notification)
- [Payment and Currency Management](#payment-and-currency-management)
- [Technology Stack](#technology-stack)
- [Repository Structure](#repository-structure)
- [Installation and Setup](#installation-and-setup)
  - [Prerequisites](#1-prerequisites)
  - [Clone the Repository](#2-clone-the-repository)
  - [Backend Setup](#3-backend-setup)
  - [Frontend Setup](#4-frontend-setup)
  - [Database Configuration](#5-database-configuration)
  - [Environment Configuration](#6-environment-configuration)
- [Running the Application](#running-the-application)
- [Application Access](#application-access)
- [Security](#security)
- [Project Scope and Limitations](#project-scope-and-limitations)

## Overview

The Online Shopping Website is developed as a role-based e-commerce system using the Laravel framework. It integrates customer shopping activities with product administration, seller operations, and delivery management in a centralized application.

The system supports four primary user roles:

| User Role | Description |
|---|---|
| Customer | Browses products, places orders, makes payments, and tracks purchases. |
| Administrator | Manages platform operations, products, users, orders, and system settings. |
| Seller | Manages assigned store products, inventory, orders, and customer-related operations. |
| Delivery Partner | Handles delivery assignments, order pickup, delivery confirmation, and return collection. |

Each role has a dedicated dashboard and corresponding management interfaces. Middleware and authentication guards are used to control access to role-specific functions.

## System Modules

### 1. Customer Module

The Customer module provides product discovery, shopping, payment, and order management functions.

- Customer registration and login.
- Email-based OTP verification during registration.
- Password recovery and reset through OTP verification.
- Customer dashboard and profile management.
- Browse products by category.
- Search products and apply product filters.
- View product details, images, prices, stock availability, and product variants.
- Add products to the shopping cart.
- Update product quantities and remove cart items.
- Manage shopping cart information.
- Proceed through the checkout process.
- Complete online payments using Stripe.
- View order history and order details.
- Track order status and delivery progress.
- Cancel eligible orders.
- Submit product return requests.
- View return request status and related information.
- Submit product ratings and reviews.
- View promotional banners and special offers.
- Manage account information and delivery addresses.

### 2. Administrator Module

The Administrator module provides centralized management and monitoring capabilities.

- Administrator login and dashboard.
- Overview of orders, revenue, products, and platform activities.
- Dashboard analytics and business performance charts.
- Product creation, editing, and deletion.
- Product category management.
- Product variant and inventory management.
- Banner management and promotional content configuration.
- Customer account management.
- Administrator account management.
- Seller account and application management.
- Review seller applications and approve, reject, or block seller assignments.
- Delivery partner account management.
- Review delivery partner applications and store connection requests.
- View and manage platform orders.
- Monitor order processing and delivery statuses.
- Manage product return requests.
- Handle eligible order cancellations and refunds.
- View customer reviews and respond to product feedback.
- Manage platform notifications.
- Configure website settings.
- Configure the platform's base currency.
- Manage exchange rate configuration.
- Monitor store and seller activities.

### 3. Seller Module

The Seller module provides dedicated tools for sellers participating in the platform.

- Seller registration and login.
- Email OTP verification during registration.
- Seller application and store connection status.
- View seller approval, rejection, or blocked status.
- Seller dashboard with store performance information.
- Manage products associated with the seller account.
- Create, edit, and delete products.
- Manage product images and product information.
- Configure product prices and stock quantities.
- Manage product variants, including color and size options.
- View and manage orders containing seller-owned products.
- Confirm and process orders associated with the seller's products.
- Monitor order processing and delivery progress.
- View and handle product return requests.
- View customer information related to purchases.
- View product reviews and ratings.
- Reply to customer reviews.
- Manage seller profile and account settings.
- View store-related notifications.

Seller permissions are restricted to products and orders associated with the seller's approved store assignment. Product ownership is used to determine which account is responsible for processing an order.

### 4. Delivery Partner Module

The Delivery Partner module supports delivery personnel in managing assigned delivery and return operations.

- Delivery partner registration and login.
- Email-based OTP verification during registration.
- Delivery partner dashboard.
- View delivery statistics and assigned tasks.
- Apply to connect with available stores.
- View store application and approval status.
- Browse available delivery tasks.
- View order and customer delivery information.
- Accept and manage assigned delivery tasks.
- Confirm order pickup.
- Update delivery progress and order statuses.
- Confirm successful delivery.
- Upload images as delivery evidence.
- Scan or verify delivery-related information where supported.
- View delivery history.
- Handle return pickup assignments.
- Confirm return collection.
- Upload return pickup evidence.
- View return-related information.
- Manage delivery partner profile and account settings.
- View notifications and delivery-related updates.

## Authentication and Notification

The application provides authentication and communication functions across its four user roles.

- Role-based authentication for customers, administrators, sellers, and delivery partners.
- Email-based OTP verification during registration.
- OTP-based password recovery.
- Dedicated login interfaces for administrator, seller, and delivery partner accounts.
- Authentication guards for different user roles.
- Middleware protection for role-specific routes.
- Account and permission validation.
- Email notifications for important account and order activities.
- Notifications for order updates, return requests, and delivery assignments.
- Periodic notification updates for the application's user interfaces.

## Payment and Currency Management

### Stripe Payment Integration

The application integrates Stripe for online payment processing.

- Stripe Payment Intents API integration.
- Secure payment processing through Stripe.
- Server-side payment verification.
- Order creation associated with successful payments.
- Payment information tracking.
- Order cancellation and refund management.
- Payment and refund status tracking.

### Currency Management

The platform supports configurable currency settings and exchange rate conversion.

- Configure the platform's base currency.
- Retrieve exchange rates through an exchange rate API.
- Convert product prices for supported currencies.
- Display prices using the configured currency.
- Maintain previously stored order amounts while updating currency display settings.

## Technology Stack

### Backend

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Server-side programming language |
| Laravel 12 | Backend framework and application architecture |
| Laravel Eloquent ORM | Database interaction and relationship management |
| Laravel Middleware | Authentication and role-based access control |
| Laravel Mail | Email communication and OTP delivery |
| Laravel Notifications | Application notification management |
| Laravel Database Queue | Background job processing |

### Frontend

| Technology | Purpose |
|---|---|
| Blade Templates | Server-rendered application interfaces |
| HTML5 | Web page structure |
| CSS3 | Interface styling |
| JavaScript | Client-side interactions and dynamic functionality |
| Tailwind CSS 4 | Utility-first CSS framework |
| Vite 7 | Frontend asset bundling and development server |
| Poppins | Interface typography |

### Database and External Services

| Technology | Purpose |
|---|---|
| MySQL 8 | Relational database management |
| Stripe | Online payment processing |
| ExchangeRate-API | Currency exchange rate information |
| SMTP | Email delivery service |

## Repository Structure

The repository contains the Laravel backend, frontend resources, database migrations, and application assets in a single project.

```text
e-commerce-website/
│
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
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│   ├── images/
│   ├── lottie/
│   ├── media/
│   └── sounds/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── delivery/
│       ├── seller/
│       └── layouts/
│
├── routes/
│   └── web.php
│
├── storage/
│
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── package-lock.json
└── vite.config.js
```

## Installation and Setup

### 1. Prerequisites

Install the following software before setting up the project.

| Requirement | Version |
|---|---|
| Operating System | Windows 10/11 or compatible OS |
| PHP | 8.2 or later |
| Laravel | 12.x |
| Composer | 2.x |
| Node.js | 18 or later |
| npm | 9 or later |
| MySQL | 8.0 or later |
| Git | Latest stable version |
| MySQL Workbench | Recommended for database management |
| XAMPP | Recommended for local PHP and MySQL development |

Ensure that the required PHP extensions are enabled, including OpenSSL, PDO, PDO MySQL, Mbstring, Fileinfo, Ctype, JSON, and XML.

Verify the installed versions:

```bash
php -v
composer -V
node -v
npm -v
mysql --version
```

### 2. Clone the Repository

Clone the project from GitHub:

```bash
git clone https://github.com/TrinhDuongGiang/e-commerce-website.git
```

Navigate to the project directory:

```bash
cd e-commerce-website
```

### 3. Backend Setup

The backend is developed using Laravel 12 and PHP.

**Step 1: Install PHP dependencies.**

```bash
composer install
```

**Step 2: Create the local environment file.**

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

On macOS or Linux:

```bash
cp .env.example .env
```

**Step 3: Generate the Laravel application key.**

```bash
php artisan key:generate
```

**Step 4: Configure the database connection.**

Open the `.env` file and configure the MySQL connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=
```

Replace the database username and password with the credentials configured on the local MySQL server.

**Step 5: Configure the application environment.**

Set the application URL and environment:

```env
APP_NAME="Online Shopping Website"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

Configure the required Stripe, email, and exchange rate service credentials according to the application's configuration.

**Step 6: Clear cached configuration.**

```bash
php artisan optimize:clear
```

### 4. Frontend Setup

The frontend is integrated into the Laravel application using Blade Templates, JavaScript, Tailwind CSS, and Vite.

**Step 1: Install frontend dependencies.**

```bash
npm install
```

**Step 2: Start the Vite development server.**

```bash
npm run dev
```

Vite monitors frontend resources and automatically rebuilds assets when source files are modified.

For a production asset build, run:

```bash
npm run build
```

### 5. Database Configuration

The application uses MySQL as its relational database management system.

**Step 1: Create the database.**

Open MySQL Workbench and execute:

```sql
CREATE DATABASE ecommerce_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

**Step 2: Initialize the database.**

There are two available approaches.

**Option A — Run Laravel migrations**

```bash
php artisan migrate
```

This creates the database tables based on the migration files included in the project.

**Option B — Import an existing SQL database backup**

If an SQL database backup is available, it can be imported using MySQL Workbench:

1. Open MySQL Workbench and connect to the local MySQL server.
2. Select **Server → Data Import**.
3. Choose **Import from Self-Contained File**.
4. Browse and select the SQL backup file.
5. Select or create the target schema `ecommerce_db`.
6. Start the import process.

Alternatively, use the MySQL command line:

```bash
mysql -u root -p ecommerce_db < ecommerce_db.sql
```

Use either migrations or an existing database dump as appropriate. Avoid importing a complete database dump into an already initialized database without checking for existing tables and data.

### 6. Environment Configuration

The `.env` file contains local application settings and external service credentials.

The following table describes the main configuration areas:

| Configuration | Description |
|---|---|
| `APP_NAME` | Application name |
| `APP_ENV` | Application environment |
| `APP_KEY` | Laravel encryption key |
| `APP_URL` | Application base URL |
| `DB_CONNECTION` | Database driver |
| `DB_HOST` | MySQL server address |
| `DB_PORT` | MySQL server port |
| `DB_DATABASE` | Database name |
| `DB_USERNAME` | Database username |
| `DB_PASSWORD` | Database password |
| Stripe credentials | Required for online payment integration |
| Mail configuration | Required for OTP and email notifications |
| Exchange rate API credentials | Required for exchange rate retrieval |

Refer to the application's `.env.example` and configuration files for the exact environment variable names and required values.

Do not commit `.env` files or expose private API credentials in the repository.

## Running the Application

The Laravel backend and Vite frontend run in separate terminal sessions during local development.

### Terminal 1 — Start the Laravel Backend

Navigate to the project root directory:

```bash
cd e-commerce-website
```

Start the Laravel development server:

```bash
php artisan serve
```

By default, the application is available at:

```text
http://127.0.0.1:8000
```

### Terminal 2 — Start the Frontend Development Server

Open another terminal in the project root directory:

```bash
cd e-commerce-website
```

Start Vite:

```bash
npm run dev
```

Vite provides frontend asset compilation and hot module replacement during development.

### Terminal 3 — Start the Queue Worker

If background jobs are required, open another terminal and run:

```bash
php artisan queue:listen
```

Ensure that the queue connection is configured correctly in `.env`.

### Production Frontend Build

To compile optimized frontend assets:

```bash
npm run build
```

The compiled assets are generated in the `public/build/` directory.

## Application Access

After starting the Laravel development server, the following interfaces can be accessed locally:

| Interface | Local URL |
|---|---|
| Customer Storefront | `http://localhost:8000` |
| Administrator | `http://localhost:8000/admin/sign-in` |
| Seller | `http://localhost:8000/seller/sign-in` |
| Delivery Partner | `http://localhost:8000/delivery/sign-in` |

Access to each management interface requires an account with the corresponding role and permissions.

## Security

The application uses several mechanisms to protect user accounts, application resources, and sensitive information.

- Role-based authentication and authorization.
- Middleware protection for restricted routes.
- Email OTP verification during registration.
- OTP-based password recovery.
- Server-side request validation.
- Database relationships and constraints.
- Protected application configuration through environment variables.
- Server-side payment verification.

To maintain application security:

- Never commit `.env` files.
- Never expose Stripe secret keys or private API credentials.
- Do not publish database backups containing real customer information.
- Use secure passwords for database and application accounts.
- Configure production services with appropriate security settings.

## Project Scope and Limitations

This project is developed as an academic implementation of an Online Shopping Website. It demonstrates the design and integration of common e-commerce operations, including product management, customer shopping activities, online payments, seller operations, order processing, delivery management, and product returns.

The system provides dedicated interfaces for customers, administrators, sellers, and delivery partners. It also demonstrates the integration of third-party services for payment processing, email communication, and currency exchange rate retrieval.

The current implementation is intended for academic learning, experimentation, and demonstration purposes rather than direct production deployment.

Actual payment processing, email delivery, and external API functions require valid service credentials and appropriate configuration.

---

**Repository:** [Online Shopping Website](https://github.com/TrinhDuongGiang/e-commerce-website)