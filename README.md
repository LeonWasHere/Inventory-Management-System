# Inventory Management System

A Laravel-based Management System that allows users to manage product categories and products with peristence and CRUD operations.

## Features

* CRUD (Create, Read, Update, Delete) for categories
* CRUD (Create, Read, Update, Delete) for products
* Product image upload and deletion
* HTML, PHP, JavaScript Validation
* MVC architecture using Laravel

## Technologies

* Laravel
* MySQL
* HTML
* PHP
* JavaScript
* Blade Templates
* Bootstrap (CSS)

## Setup

1. Download or Clone the Repository
2. Navigate to the Project Directory
3. Install PHP Dependencies (composer install)
4. Verify the .env file
5. Run Database Migrations (php artisan migrate)
6. Check that the Migration was successfull
7. Access the Application in the Browser

## Routes

### Categories

* `/categories` – View categories
* `/categories/create` – Add category
* `/categories/{id}/edit` – Edit category

### Products

* `/items` – View products
* `/items/create` – Add product
* `/items/{id}/edit` – Edit product
* `/items/{id}` – Delete product

## Pictures

* Stored under app/public/images

## Resources

### Tutorials
* https://laraveldaily.com/course/laravel-beginners
* https://www.laraveldocs.com/laravel-12-crud-application-example-step-by-step-tutorial-for-beginners

### Artisan
* https://artisan.page/

### Database Migration
* https://laravel.com/docs/12.x/migrations

### HasFactory
* https://stackoverflow.com/questions/73601972/laravel-what-is-use-hasfactory
* https://www.laravel.wiki/en/eloquent-factories

### Model-View-Controller (MVC)

#### Controller
* https://laravel.com/docs/12.x/controllers

### Terminal Commands
* https://www.delftstack.com/howto/powershell/powershell-create-text-file/

### Blade Templates
* https://laravel.com/docs/12.x/blade

### CSRF
* https://www.laravel.wiki/en/blade#csrf-field

### Routing
* https://laravel.com/docs/12.x/routing

### Bootstrap
* https://getbootstrap.com/docs/4.0/components/navbar/

## Extensions
* Laravel Blade Snippets (VSC)