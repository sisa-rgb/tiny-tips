#TINY TIPS – Parenting Support Platform

Tiny Tips is a web-based parenting support platform designed to provide simple, friendly, and research-based guidance to parents and caregivers.
The platform helps families access helpful tips, explore blog posts, and manage parenting-related content in a clean, responsive, and user-friendly environment.

#Project Purpose

The goal of Tiny Tips is to:

-   Support parents with evidence-based parenting advice
-   Provide an easy-to-navigate blog system
-   Allow authenticated users to create, manage posts and interact with each other's posts.
-   Deliver a responsive experience across all devices

#Technologies Used

Backend

-   Laravel 12 (PHP 8.2)
-   MySQL Database

##Frontend

-   Vue 3
-   Inertia.js
-   Tailwind CSS
-   Bootstrap

##Tools & Libraries

-   Laravel Breeze (Authentication)
-   Vite (Asset bundling)
-   Composer (PHP dependency management)
-   NPM (JavaScript dependency management)

#System Requirements

Ensure the following are installed on your system:

-   PHP **8.2 or higher**
-   Composer
-   Node.js **18+**
-   NPM
-   MySQL
-   Git

#Authentication Features

-   User registration and login

-   Protected dashboard access

-   Authenticated users can create, edit, and manage posts

-   Guest users can view public content

#Key Pages

-   Home / Welcome Page

-   About Us Page

-   Blog Posts Listing

-   Create & Manage Posts

-   User Dashboard

-   Login & Registration Pages

#Installation Guide

1.  Clone the repository

git clone <repository-url>
cd tiny-tips

2.  Install backend dependencies

composer install

3.Install frontend dependencies

npm install

Environment Configuration 4. Create environment Configuration

.env

Update the following in .env:
DB_DATABASE="Simple Blog System"
DB_USERNAME=root
DB_PASSWORD=database_password
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307

5. Generate application key

php artisan key:generate

6. Run database migrations

php artisan migrate
php artisan db:seed

#Run The Application

\*Terminal 1 – Laravel server

php artisan serve

\*Terminal 2 – Vite dev server

npm run dev

Access The Application at:
http://localhost:8000

#Project Structure (Overview)
app/ – Application logic  
routes/ – Application routes  
resources/js/ – Vue pages, layouts, and components  
database/ – Migrations and seeders  
public/ – Public assets (images, icons, etc.)

#Dependency Management

-PHP dependencies are managed via composer.json
-JavaScript dependencies are managed via package.json

#Notes

-Ensure .env is correctly configured before running migrations
-Run npm run dev whenever frontend changes are made
-The project is responsive and optimized for desktop and mobile screens

#License

-This project was developed for educational purposes.
