# Symfony Basics

## Setup
Only the DATABASE_URL environment variable is required to be changed
```shell
composer install
php bin/console doctrine:migrations:migrate
symfony serve
```

## Routes:
- /register, /login, /logout - user authentication
- /api/login - JSON authentication
- /api - API Platform interface
- /task - Create a task entry (must be authenticated)

The following routes, as well as the Book entity, exist just for practice and have no use.
- /product - Creates a new product entry
- /product/{id} - Shows a product entry
- /product/edit/{id} - "Edits" an entry