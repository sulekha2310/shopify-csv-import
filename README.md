# CSV to Shopify Product Import - Laravel 12

Laravel application to upload CSV files, process asynchronously, and import products to Shopify with full tracking.

## Features
- CSV upload with validation
- Asynchronous processing using Laravel Queue
- Create/Update products in Shopify
- Add products to given Collection ID
- Dashboard with import history
- Per-product status and error details

## Requirements Fulfilled (as per PDF)
- Project Setup
- File Upload Interface
- CSV Processing & Shopify Integration
- Dashboard with status tracking
- Update existing products
- Basic logging

## Setup Instructions

1. Clone the project
   git clone <your-repo-url>
   cd shopify-csv-import

2. Install dependencies
    composer install


3. Copy and configure environment
    cp .env.example .env

4. Update .env file with following:
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=shopify_import
    DB_USERNAME=root
    DB_PASSWORD=

    SHOPIFY_STORE_URL=https://laravel-import-test.myshopify.com
    SHOPIFY_ACCESS_TOKEN=shpat_xxxxxxxxxxxxxxxxxxxxxxxxxxxx
    SHOPIFY_COLLECTION_ID=XXXXXXXXXX

    QUEUE_CONNECTION=database


5. Run migrations:
    php artisan migrate


6. Start the application:
    php artisan serve

7. In separate terminal run queue worker:
    php artisan queue:work



How to Test

- Go to http://127.0.0.1:8000
- Upload the provided CSV file
- Refresh dashboard after few seconds → status becomes "completed"
- Click "View" to see per-product details and errors
- Check Shopify admin for imported products in the collection


Assumptions

- Used Blade + Bootstrap for frontend
- Used REST API (Guzzle) instead of GraphQL (stable & sufficient)
- Kept verify => false for local SSL issue
- Products updated if handle exists
- Collection ID from .env is used


Technologies

- Laravel 12
- MySQL + Queues + Jobs
- Guzzle HTTP Client