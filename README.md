<p align="center">
  <img src="/home/fajry/Projects/project-ugreen/public/images/logo.png" width="300">
</p>

# U-Green - Laravel E-Commerce

U-Green is a simple e-commerce application built with Laravel. It is designed to be a starting point for building a full-featured e-commerce website.

## Features

*   **Product Management:** Add, edit, and delete products.
*   **Category Management:** Organize products into categories.
*   **User Management:** Manage user accounts.
*   **Order Management:** View and manage customer orders.
*   **Multilingual Support:** Support for English and Indonesian.
*   **RESTful API:** A RESTful API for managing products and categories.

## Tech Stack

*   **Backend:** Laravel 8, PHP 8
*   **Frontend:** Blade, Tailwind CSS, JavaScript
*   **Database:** MySQL

## Installation

1.  Clone the repository:
    ```bash
    git clone https://github.com/your-username/project-ugreen.git
    ```
2.  Install PHP dependencies:
    ```bash
    composer install
    ```
3.  Install NPM dependencies:
    ```bash
    npm install
    ```
4.  Create a copy of the `.env.example` file and rename it to `.env`:
    ```bash
    cp .env.example .env
    ```
5.  Generate an application key:
    ```bash
    php artisan key:generate
    ```
6.  Configure your database in the `.env` file.
7.  Run the database migrations:
    ```bash
    php artisan migrate
    ```
8.  Seed the database:
    ```bash
    php artisan db:seed
    ```
9.  Compile the assets:
    ```bash
    npm run dev
    ```
10. Start the development server:
    ```bash
    php artisan serve
    ```

## Usage

*   **Admin Panel:** `/admin`
*   **API:** `/api/v1`

## API Endpoints

### Products

*   `GET /api/v1/produk`: Get all products.
*   `GET /api/v1/produk/{id}`: Get a single product.
*   `POST /api/v1/produk`: Create a new product.
*   `PUT /api/v1/produk/{id}`: Update a product.
*   `DELETE /api/v1/produk/{id}`: Delete a product.

### Categories

*   `GET /api/v1/kategori`: Get all categories.
*   `GET /api/v1/kategori/{id}`: Get a single category.
*   `POST /api/v1/kategori`: Create a new category.
*   `PUT /api/v1/kategori/{id}`: Update a category.
*   `DELETE /api/v1/kategori/{id}`: Delete a category.

## Contributing

Contributions are welcome! Please feel free to submit a pull request.

## License

This project is licensed under the MIT License.