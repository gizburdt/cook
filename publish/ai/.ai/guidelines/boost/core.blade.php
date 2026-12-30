@php
/** @var \Laravel\Boost\Install\GuidelineAssist $assist */
@endphp
# Laravel Boost
@if($assist->hasMcpEnabled())

- Prefer Boost MCP tools: `database-query` (read-only), `database-schema` (before migrations or models), `get-absolute-url` (before sharing a URL), `browser-logs`.
- Use `search-docs` before changes that depend on a package API or version-specific syntax. Pass `packages` and several topic queries, without package names.
@endif
@if(config('boost.rules.enabled', true) && is_dir(base_path('.ai/rules')))
- Before planning or editing, read `.ai/rules/index.md` and every rule whose globs match the files in scope.
@endif
- Run Artisan directly (`{{ $assist->artisanCommand('list') }}`, `--help`), and create files with `make:` commands and `--no-interaction`.
- Tinker with single quotes outside, double quotes inside: `{{ $assist->artisanCommand("tinker --execute 'User::count();'") }}`
