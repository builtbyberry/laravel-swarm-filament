# Public surface — v0.1.0

The stable, supported API of `builtbyberry/laravel-swarm-filament`. Anything not
listed here (presenters, models, pages, resources, concerns) is an implementation
detail and may change within a minor release.

## Plugin

- `BuiltByBerry\LaravelSwarmFilament\SwarmFilamentPlugin`
  - `SwarmFilamentPlugin::make(): static` — register on a panel: `$panel->plugin(SwarmFilamentPlugin::make())`.
  - `SwarmFilamentPlugin::get(): static` — resolve the registered plugin by id.
  - `getId(): string` — `'laravel-swarm'`.

## Service provider

- `BuiltByBerry\LaravelSwarmFilament\SwarmFilamentServiceProvider` — auto-discovered
  (Laravel package discovery); registers config, views, and the plugin bindings.
  Ships an install command and a publishable config.

## Configuration

Published to `config/swarm-filament.php` via
`php artisan vendor:publish --tag=swarm-filament-config`.

- `navigation.group` (string, default `'Swarm'`) — the Filament navigation group
  every surface is placed under.
- `navigation.sort` (int|null, default `null`) — optional sort order for the group.
- `authorization.ability` (string|null, default `'viewSwarmObservability'`) — the
  Gate ability every surface authorizes against (deny-by-default). Set to `null`
  (or `''`) to turn the gate off entirely, making every surface visible to any user
  who can reach the Filament panel (a grant, not a hand-off to a per-resource policy).

## Authorization contract

- The host application grants access by defining the configured Gate ability, e.g.
  `Gate::define('viewSwarmObservability', fn ($user) => $user->is_admin)`. With no
  Gate defined (or no authenticated user), access is denied.
- Extension points for host apps building their own Swarm-scoped surfaces on the
  same deny-by-default gate:
  - `BuiltByBerry\LaravelSwarmFilament\Resources\SwarmResource` (abstract resource base)
  - `BuiltByBerry\LaravelSwarmFilament\Pages\SwarmPage` (abstract page base)
  - `BuiltByBerry\LaravelSwarmFilament\Widgets\SwarmWidget` (abstract widget base)

## Upstream dependency

Core 0.29 and later require Laravel 13.46.0 or later. Core 0.30 also requires
`laravel/ai` 1.3.0 or later.

Reads persisted data only through laravel-swarm v0.19's public read contracts
(`InspectsDurableRuns`, `ReadableRunHistoryStore`, `SnapshotsMemory`,
`StreamEventStore`, `ReadableAuditOutbox`) and the app's optional
`ReadableSwarmAuditSink`. This package never touches the `@internal`
`SwarmPersistenceCipher` or any operational/strict read path.
