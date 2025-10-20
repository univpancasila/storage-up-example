# Uji Storage

A simple Laravel application for file storage management using StorageUp facade.

## About

Uji Storage is a demo application that shows how to implement file uploads and management using the StorageUp package. The application provides a simple interface for:

- Uploading files
- Listing uploaded files
- Deleting files

## Requirements

- PHP 8.2 or higher
- Composer
- Laravel 12.x
- SQLite (default) or other database supported by Laravel

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/univpancasila/storage-up-example.git
cd storage-up-example
```

### 2. Install dependencies

```bash
composer install
```

### 3. Set up environment variables

```bash
cp .env.example .env
```

Open the `.env` file and configure the following:

- Generate an application key if needed: `php artisan key:generate`
- Set your database connection (SQLite is configured by default)
- Configure your StorageUp API credentials:
  ```
  STORAGE_UP_API_URL=https://storage.univpancasila.ac.id
  STORAGE_UP_API_KEY=your-storage-key
  ```

### 4. Run migrations and seed the database

```bash
php artisan migrate
php artisan db:seed
```

### 5. Start the development server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Usage

1. Open the application in your browser
2. Use the file upload form to upload files
3. View the list of uploaded files
4. Delete files using the delete button next to each file

## Configuration

The StorageUp configuration can be modified in `config/storageup.php`.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Credits

**Author:** @abdansyakuro.id
