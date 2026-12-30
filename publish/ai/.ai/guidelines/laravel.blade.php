# Laravel

- Always run `php artisan migrate:fresh` with `--seed`

## Models
- Put the casts method at the top of the class
- Use SoftDeletes unless there is a specific reason not to
- No `$fillable`: the base model sets `protected $guarded = [];`
- Use `#[Scope]` for scopes
@if (file_exists(base_path('app/Models/Model.php')))
- Extend `App\Models\Model`, not Eloquent's `Model`
@endif

## Enums, observers, queries
- Enums live in `App\Enums`, with UPPER_SNAKE_CASE cases and `__()` labels
- Observers live in `App\Observers`, registered on the model with `#[ObservedBy]`
- Start queries with `::query()`

## Migrations
- Use datetime columns, not timestamp
- Put relationship columns at the start, after `id`, `uuid` and `hash`
- Don't parse, convert or migrate data in a migration, use a one time operation
- In `down`, one `->dropColumn()` per line

## Translations
- Use `__('key')` and `@lang('key')`
- Dot notated keys go in `lang/{locale}/{file}.php`, keys containing "enum" in `lang/{locale}/enums.php`, the rest in `{locale}.json`
