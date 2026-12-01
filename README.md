# Bil kassen

## [Live demo](https://hunter8k.com/)

Bil kassen is a marketplace for buying and selling cars. Users can
create private listings, manage a company, add employees, buy cars through an
internal balance, and retrieve vehicle information from Synsbasen by entering
a registration number or VIN.

## Features

- User registration, login, and profile management
- Private and company car listings
- Vehicle lookup by registration number or VIN
- Multiple listing images with mobile-sized versions
- Search, fuel filtering, and pagination
- Listing editing and deactivation
- Company profiles and employee permissions
- Internal balance, deposits, withdrawals, and car purchases
- Sales and transaction history
- Responsive layout for desktop and mobile devices

## Technology

- PHP 8.0 or newer
- MySQL or MariaDB
- Apache with `mod_rewrite`
- PDO for database access
- Tailwind CSS loaded from a CDN
- Vanilla JavaScript

No Composer or Node.js installation is required.

## Required PHP extensions

The following extensions must be enabled:

- `curl`
- `fileinfo`
- `gd`
- `mbstring`
- `pdo_mysql`

These extensions are normally included with Laragon Full.

## Local setup with Laragon

### 1. Add the project to Laragon

Install [Laragon](https://laragon.org/) and place the project in:

```text
C:\laragon\www\h6-svendepr-ve
```

Start Apache and MySQL by clicking **Start All** in Laragon.

### 2. Import the database

The database schema is located at:

```text
backend/sql/bilkassen_database.sql
```

Open **Menu > Database > HeidiSQL** in Laragon. Open the SQL file and run it.
The script creates a database named `bil-kassen` and adds the required tables
and initial data.

> Warning: the SQL file starts by deleting an existing `bil-kassen` database.
> Export important data before importing it again.

### 3. Create the database configuration

Create `backend/db.php` with the following content:

```php
<?php
$host = '127.0.0.1';
$port = 3306;
$database = 'bil-kassen';
$username = 'root';
$password = '';

$dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    exit('The database connection could not be created.');
}
```

Laragon normally uses `root` with an empty password. Change these values if
your local MySQL configuration is different.

`db.php` is ignored by Git because it can contain private credentials.

### 4. Add the Synsbasen API token

Vehicle lookup requires a valid Synsbasen API token. Add it to the `settings`
table in HeidiSQL:

```sql
UPDATE settings
SET value = 'YOUR_SYNSBASEN_API_TOKEN'
WHERE key_name = 'synsbasen_api_token';
```

### 5. Check the Apache rewrite path

The included `.htaccess` contains:

```apache
RewriteBase /h6-svendepr-ve/
```

This matches the recommended folder name and the following local URL:

```text
http://localhost/h6-svendepr-ve/
```

If the project folder is renamed, update `RewriteBase` to match the new folder.
If a Laragon virtual host points directly to the project root, use:

```apache
RewriteBase /
```

Restart Apache after changing its configuration. Clean URLs require Apache's
`mod_rewrite`, which is normally enabled in Laragon.

### 6. Open the website

Visit:

```text
http://localhost/h6-svendepr-ve/
```

Create a user through the website or use suitable test data from your local
database.

## Uploaded files

The application stores uploaded files in these folders:

```text
frontend/images/listings/
frontend/images/profile-images/
frontend/company_logo/
```

Uploaded images are ignored by Git. The web server must have permission to
create and write to these folders. This normally works without extra changes
on a standard Laragon installation.

## Project structure

```text
admin/                 Administration pages
backend/               Database and application functions
backend/sql/           Database schema
frontend/              Public pages and uploaded images
frontend/templates/    Shared header, footer, and image helpers
index.php              Searchable and paginated listing overview
.htaccess              Clean URL routes and rewrites
```

## Important configuration notes

- Keep database credentials and API tokens outside version control.
- Use HTTPS on a live server.
- Update `RewriteBase` when the deployment path changes.
- Ensure PHP can write to the upload folders.
- An internet connection is required to load Tailwind CSS and use Synsbasen.
