# Filament

Follow the existing Filament guidelines and code. The rules below win in case of a conflict.

---

## General
- Ignore SoftDeletes completely in Filament: no filters, custom queries, restore or force delete actions
- Use `->visible()` rather than `->hidden()`

## Tables
- Don't add `created_at`, `updated_at` and `deleted_at` to forms and tables
- Use our own `Simple*Action` instead of the existing `*Action` in tables

## Forms
- Always put all the fields in a section, and give it `columnSpanFull()`

## Components
- Make slug fields live based on the title/name field, on blur

## Labels
- Don't use `translateLabel()`, use `label()` with `__()`
- Use `__()` for all labels, placeholders, help texts, stats, etc.

## Resources
- Add `getLabel()`, `getPluralLabel()` and `getNavigationLabel()` with `__()` to all resources, at the bottom

## Enums
- Add Filament's `implements HasLabel` to enums
- Use `Enum::class` as parameter to `Select::options()`
