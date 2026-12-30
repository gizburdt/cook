@php
/** @var \Laravel\Boost\Install\GuidelineAssist $assist */
@endphp
# Foundation

Laravel application. Use the APIs of these installed major versions:
php {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}, {{ app(\Laravel\Roster\Roster::class)->packages()->unique(fn ($package) => $package->rawName())->map(fn ($package) => $package->rawName().' v'.$package->majorVersion())->implode(', ') }}.

- Follow existing conventions: check sibling files and reuse existing components. Use descriptive names.
- Tests prove the work: write or update one for every change and run only the affected ones. No separate verification scripts.
- Don't add base folders, change dependencies or create documentation files without approval.
@if($assist->hasSkillsEnabled())
- Activate the matching skill whenever you work in its domain.
@endif
- A frontend change that doesn't show, or a Vite manifest error, needs `{{ $assist->nodePackageManagerCommand('run build') }}`.
- Be concise in replies.
