# FotoApp

A web-based image gallery application built using the MVC (Model-View-Controller) architecture with PHP. 
Completed as a practical project in the "SkillFactory: PHPPRO" course (Fullstack Web Development in JavaScript and PHP).

## Description

FotoApp is a simple educational gallery system that allows users to upload and view images, leave comments, and manage their own content. The project demonstrates core principles of PHP development using MVC architecture.

### Assignment Requirements

- Authorized users can upload image files to the server.
- Unauthorized users can only view the gallery.
- Only logged-in users can leave comments on images via a form.
- Unregistered users can view existing comments.
- Each comment includes: text, author, and creation date.
- Authorized users can delete their own comments.
- When an image is deleted, all related comments are also removed from the database.

## Project Structure
  - **FotoApp/**
    - `index.php` — Entry point of the application  
    - `route.php` — Routing logic for handling actions  
    - `config.php` — Configuration settings (e.g., constants)  
    - `db.php` — Database connection setup  
    - `gallery_db.sql` — SQL file with schema and test data  
    - **assets/**
      - **js/**
        - `comments.js` — JavaScript for handling comment interactions  
      - **css/**
        - `main.css` — Main stylesheet for layout and design  
    - **uploads/**
      - `test-foto.jpg` — Sample uploaded image for demonstration  
    - **controllers/**
      - `PageController.php` — Handles static page rendering  
      - `AuthController.php` — Manages user registration and login  
      - `GalleryController.php` — Displays gallery content  
      - `UploadController.php` — Handles image uploads  
      - `CommentController.php` — Processes comments on images  
    - **views/**
      - **partials/**
        - `header.php` — Site header layout  
        - `footer.php` — Site footer layout  
      - `layout.php` — Base HTML layout template  
      - `home.php` — Public homepage  
      - `form.php` — Login and registration form  
      - `auth_home.php` — Protected page for logged-in users  
      - `gallery_view.php` — Gallery with image and comment display  
      - `404.php` — Error page for invalid routes  
      - `mes.php` — Message display page after actions  
  - `README.md` — Project overview and setup instructions


## Technologies Used

- PHP 8+
- HTML5 / CSS3
- JavaScript (vanilla)
- MySQL / MariaDB
- phpMyAdmin (for database management)

## Author
SofMik, student web developer Completed as part of the SkillFactory PHPPRO course.
This project is for educational purposes and is not licensed for commercial use.

## Installation
1. Clone the repository

git clone https://github.com/SofMik/FotoApp.git

2. Import the database
Open phpMyAdmin or any MySQL client
Import FotoApp/gallery_db.sql to create tables and insert test data

3. Configure database connection

Edit FotoApp/db.php:

$pdo = new PDO("mysql:host=localhost;dbname=gallery_db", "your_username", "your_password");

4. Make sure the folder `uploads/` contains the file `test-foto.jpg`  
   (This is a sample image used to demonstrate gallery functionality)

## Start a local PHP server

From the folder containing FotoApp, run:

php -S localhost:8000 -t FotoApp

Then open in your browser: http://localhost:8000/FotoApp/route.php?action=home

This will take you to the public gallery homepage.

## Test User

Use this account to log in and test the gallery features:

- **Username:** `user`  
- **Password:** `user123`

---

