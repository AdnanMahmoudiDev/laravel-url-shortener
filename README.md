URL Shortener
A simple and elegant URL Shortener Web App built with Laravel.

This project allows users to convert long URLs into short, shareable links with a clean and modern UI inspired by tools like Notion and Linear.

Features
Generate short links from long URLs
Automatic unique short code generation
Instant redirection to original URL
Copy short link to clipboard
Minimal and modern UI
Smooth animations and micro‑interactions
Clean Laravel MVC architecture
Tech Stack
Laravel
Blade Templates
Custom CSS
JavaScript (Clipboard API)
MySQL


How It Works
User enters a long URL.
The application generates a unique short code.
The short link is stored in the database.
When the short link is visited, the user is redirected to the original URL.

Example:


Original URL:
https://example.com/some/very/long/link

Short URL:
http://localhost:8000/Ab3Xk

-Installation

Clone the repository

cd url-shortener

-Install dependencies:
composer install

-Create environment file:
cp .env.example .env

-Generate app key:
php artisan key:generate

-Run migrations:
php artisan migrate

-Start the development server:
php artisan serve

-Open in browser:
http://localhost:8000



Database Structure
Table: links

Column	        Description
id	        Primary key
original_url	The full URL entered by the user
short_code	Unique generated code
visits	        Number of times the link was visited
created_at	Timestamp



Project Structure
text
app/
 ├── Models
 │    └── Link.php
 ├── Http
 │    └── Controllers
 │         └── LinkController.php

resources/
 └── views
      └── index.blade.php

public/
 └── css
      └── style.css


UI Design
The interface is designed with inspiration from modern SaaS tools:

Minimal layout
Centered card design
Soft shadows
Smooth hover animations
Copy-to-clipboard interaction

Screenshot

![App Screenshot](screenshots/app.png)


License
This project is open-source and available under the MIT License.

