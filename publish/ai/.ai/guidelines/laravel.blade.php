# Laravel

## Console
- Always run `php artisan migrate:fresh` with `--seed`

## Models
- Put the casts method on top of model classes
- Use SoftDeletes for all models, unless there is a specific reason not to
- Don't use `$fillable`, the base model sets `protected $guarded = [];`
- Use `#[Scope]` for scopes
@if (file_exists(base_path('app/Models/Model.php')))
- Extend `App\Models\Model`, not `\Illuminate\Database\Eloquent\Model`
@endif

## Enums
- Put enums in the `App\Enums` namespace
- Use `__()` for the label
- Use UPPER_SNAKE_CASE for cases

## Observers
- Put observers in the `App\Observers` namespace and register them on the model with `#[ObservedBy]`

## Queries
- Start a query with `::query()` before calling other methods

## Migrations
- Use datetime columns instead of timestamp
- Put relationship columns at the start, after `id`, `uuid` and `hash`
- Don't parse, convert or migrate data in a migration, use a `one time operation`
- In the `down` method, use a new line for every `->dropColumn()`

## Translations
- Use `__('key')` and `@lang('key')`
- Put dot notated keys in `lang/{locale}/{file}.php`
- Put keys containing "enum" in `lang/{locale}/enums.php`
- Put the rest in `{locale}.json`
