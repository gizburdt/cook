# Packages

## TimoKoerber/laravel-one-time-operations

For parsing, converting or migrating database data; each operation runs once.

- Keep `$async` `false`, unless it loops over a lot of code
- Test with `php artisan operations:process --test`, run one with `php artisan operations:process [name]`
