# Product Inventory System

A Full-Stack PHP Product Inventory System built with a custom MVC architecture and integrated with Laravel's Blade Templating Engine. This application provides secure product management and user authentication features.

## Live Demo

Check out the live version of the application: [Product Inventory System](https://student.bicnepal.edu.np/~np02cs4a240033/public/index.php?page=login)

##  Features

-   **Product Management**
    -   Create, Read, Update, and Delete (CRUD) products.
    -   Search functionality for products.
    -   Detailed product views.
-   **Security**
    -   **CSRF Protection**: All forms are protected against Cross-Site Request Forgery.
    -   **Input Validation**: Strict server-side validation using a custom `ValidationHelper`.
    -   **Secure Database Interactions**: Uses prepared statements to prevent SQL Injection.
    -   **Output Escaping**: Protects against XSS attacks.
-   **modern UI**
    -   Utilizes Blade Templating for modular and reusable views.
    -   Includes search results and listing pages.
-   **Authentication** (In Progress/Architecture Ready)
    -   User model and AuthController structure present.

##  Tech Stack

-   **Backend**: PHP (Vanilla with components)
-   **Frontend**: HTML5, CSS3, JavaScript, Blade Templating Engine
-   **Database**: MySQL
-   **Dependencies**:
    -   `illuminate/view`
    -   `illuminate/filesystem`
    -   `illuminate/events`

##  Installation & Setup

### Prerequisites
-   PHP 8.0 or higher
-   Composer
-   MySQL Server (e.g., via XAMPP/WAMP)

### 1. Clone the Repository
```bash
git clone <repository-url>
cd producinventorysystemfullstack
```

### 2. Install Dependencies
Run Composer to install the required Illuminate packages.
```bash
composer install
```

### 3. Database Setup
1.  Start your MySQL server.
2.  Create a new database named `inventory_db`.
3.  Import the provided SQL schema:
    ```bash
    mysql -u root -p inventory_db < database/inventory_db.sql
    ```
    *(Alternatively, import `database/inventory_db.sql` using phpMyAdmin).*

### 4. Configuration
Ensure your database connection settings in `app/config/db.php` match your environment:
```php
$host = "localhost";
$user = "np02cs4a240033";
$pass = "tsiQ4UtURW";
$db = "np02cs4a240033";
```

##  Project Structure

```
producinventorysystemfullstack/
├── app/
│   ├── config/         # Database configuration
│   ├── controllers/    # Application logic (ProductController, AuthController)
│   ├── helpers/        # Utilities (ValidationHelper)
│   ├── models/         # Database models (Product, User)
│   └── views/          # Blade templates
├── database/           # SQL schema files
├── public/             # Entry point (index.php) and assets (css, js)
├── vendor/             # Composer dependencies
└── README.md           # Project documentation
```

##  Security Measures
This project implements several security best practices:
-   **Prepared Statements**: Used in `Product` model for all SQL queries.
-   **Validation**: `ProductController` uses `ValidationHelper` to strictly validate all incoming data.
-   **Type Casting**: Numeric inputs are cast to their appropriate types (`int`, `float`).
-   **Token Verification**: CSRF tokens are validated on state-changing requests.
