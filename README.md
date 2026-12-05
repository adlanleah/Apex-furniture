# Apex Custom Furniture & Commercial Interiors Ltd

Apex is a web-based furniture production and business management system for managing customers, products, materials, orders, designs, production, invoices, payments and client access.

**Framework:** Laravel 13  
**Database:** MySQL (`apex_furniture`)  
**Local URL:** `http://localhost:8000`

---

## 1. Installation Steps

### Requirements

- PHP 8.3 or later
- Composer
- MySQL or MariaDB
- Node.js and npm

### Installation

1. Clone or download the project.
2. Open PowerShell in the project directory.
3. Install PHP dependencies:

```powershell
composer install
```

4. Create the environment file if it does not exist:

```powershell
Copy-Item .env.example .env
```

5. Generate the application key:

```powershell
php artisan key:generate
```

6. Install frontend dependencies:

```powershell
npm install
```

7. Build frontend assets:

```powershell
npm run build
```

---

## 2. Environment Setup

Create a MySQL database named:

```sql
apex_furniture
```

Configure your `.env` file with the following settings:

```dotenv
APP_NAME="Apex Furniture"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apex_furniture
DB_USERNAME=root
DB_PASSWORD=
```

Use the MySQL username and password configured on your computer.

### Administrator Credentials

For a fresh database, configure the following values in your private `.env` file:

```dotenv
APEX_PRIMARY_ADMIN_NAME="Your Name"
APEX_PRIMARY_ADMIN_EMAIL=your-email@example.com
APEX_PRIMARY_ADMIN_PASSWORD="Your-Strong-Password"
APEX_REVIEWER_PASSWORD="Reviewers-Password"
```

Replace the example values with the appropriate administrator and reviewer credentials.

### Email Configuration (Optional)

For Gmail SMTP:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Apex Furniture"
```

### Google Sign-In Configuration (Optional)

```dotenv
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

The Google redirect URI must also be configured in Google Cloud Console.

After changing environment settings, run:

```powershell
php artisan config:clear
```

---

## 3. Database Migration and Seeding

After configuring the database, run the migrations:

```powershell
php artisan migrate
```

Seed the database:

```powershell
php artisan db:seed
```

The database seeder runs the following seeders:

1. **RolesAndPermissionsSeeder** – Creates system roles and permissions.
2. **DemoDataSeeder** – Creates sample employees, clients, products, materials and business records.
3. **InitialAdminSeeder** – Creates or confirms the primary administrator.
4. **ReviewerAdminSeeder** – Creates or confirms the reviewer administrator.

### Important Seeding Information

- Configure the administrator credentials in `.env` before seeding a fresh database.
- The primary administrator must exist before the reviewer account can be created.
- Existing primary administrator and reviewer passwords are not reset when their individual seeders are executed.
- Demo accounts use the password `password`.
- Change demo passwords before deploying the application.
- Avoid using `php artisan migrate:fresh` on a database containing important records because it deletes existing tables and data.

To run only the administrator seeders on an existing database:

```powershell
php artisan db:seed --class=InitialAdminSeeder
php artisan db:seed --class=ReviewerAdminSeeder
```

---

## 4. Feature List

- **Dashboard:** Displays business statistics and operational summaries.
- **Employee Management:** Allows authorized administrators to create and manage employee accounts.
- **Role-Based Access Control:** Provides different access levels for administrators, sales managers, designers, craftsmen, accountants and clients.
- **Client Management:** Manages customer and company information.
- **Product Catalogue:** Manages furniture products, categories, descriptions and prices.
- **Inventory Management:** Tracks materials, stock quantities and reorder levels.
- **Order Management:** Records and manages customer orders.
- **Design Management:** Supports furniture designs, revisions and design file downloads.
- **Production Tracking:** Tracks orders through design, production, quality checks and delivery.
- **Invoices and Payments:** Generates invoices and records customer payments and receipts.
- **Reports and Exports:** Provides business reports with PDF, spreadsheet and CSV export functionality.
- **Client Portal:** Allows clients to view their orders and invoices.
- **Authentication and Security:** Includes login, password reset, email verification, Google sign-in and account-status checks.