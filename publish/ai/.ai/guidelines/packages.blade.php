# Packages

## TimoKoerber/laravel-one-time-operations

Used for parsing, converting or migrating data in the database. Each operation runs only once, the database keeps track of which ones have run.

- Keep `$async` `false`, unless a large amount of code is processed in a loop
- Test an operation with `php artisan operations:process --test`
- Run a single operation with `php artisan operations:process [name]`
