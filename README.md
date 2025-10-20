## Installation

Clone the repository then go into the application folder

```
git clone https://github.com/akhmads/filament-builder-bug

cd filament-builder-bug
```

Install composer and node dependencies

```
composer install
```

Setup your environment

```
cp .env.example .env
```

Generate Key

```
php artisan key:generate
```

Run migration

```
php artisan migrate
```

Link storage to public

```
php artisan storage:link
```

Run server

```
php artisan serve
```

Application url

```
http://127.0.0.1:8000/admin
```
