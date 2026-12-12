# FilmDB 🎬

A small web application to manage films, actors and genres. Built with object-oriented PHP, PDO and MySQL as part of my MBO4 Software Developer studies.



## Features
- Overview of all films with their genre and linked actors
- Add new films (name + genre)
- Add new actors
- Link actors to films (many-to-many relation)
- Input validation and clear success/error messages

## Tech stack
PHP 8 (OOP, PDO), MySQL, HTML/CSS

## What this project demonstrates
- **Object-oriented design:** separate classes for `Database`, `Film`, `Acteur` and `Genre`, with private properties and typed setters
- **Secure database access:** PDO prepared statements, `htmlspecialchars` on output, integer casting on IDs
- **Whitelist routing:** only known pages can be requested via `?pagina=`
- **Relational modelling:** `film_acteur` junction table and a `GROUP_CONCAT` query to list actors per film

## Project structure
```
filmdb-php-oop/
├── index.php          # routing, form handling and views
├── config.php         # database settings
├── classes/
│   ├── Database.php   # PDO connection
│   ├── Film.php
│   ├── Acteur.php
│   └── Genre.php
├── sql/
│   └── filmdb.sql     # database schema + sample data
└── docs/              # screenshots
```

## Installation
1. Clone the repository
2. Start Apache and MySQL (for example with XAMPP)
3. Create a database called `filmdb` and import `sql/filmdb.sql` via phpMyAdmin
4. Check the settings in `config.php` (host, database, user, password)
5. Open `http://localhost/filmdb-php-oop/`


## What I learned
- Structuring a PHP application with classes instead of loose functions
- Working with PDO and handling database errors
- Modelling a many-to-many relationship in SQL
- Validating input on the server side


## Author
Mohamed El Majaiti – MBO4 Software Developer student, Rotterdam
