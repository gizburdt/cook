# Filament

These override any conflicting Filament guideline.

- Ignore SoftDeletes: no filters, custom queries, restore or force delete actions
- Use `->visible()` rather than `->hidden()`
- Tables and forms: no `created_at`, `updated_at` or `deleted_at`
- Tables: use our own `Simple*Action` instead of `*Action`
- Forms: put all fields in a section with `columnSpanFull()`
- Slug fields: make them live on blur of the title/name field
- Use `__()` for all labels, placeholders, help texts and stats: `label(__())`, never `translateLabel()`
- Resources: add `getLabel()`, `getPluralLabel()` and `getNavigationLabel()` with `__()` at the bottom
- Enums: add Filament's `implements HasLabel`, pass `Enum::class` to `Select::options()`
