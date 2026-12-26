# Changelog

## v0.7.0 - 2026-12-25

Requires Laravel Swarm v0.26 or later.

### Removed

- Drop support for Laravel Swarm 0.19 to 0.25. Every `laravel/ai` release those versions accept is blocked by a security advisory, so Composer no longer resolves a new install of them by default. Laravel Swarm 0.26 to 0.30 is still supported. Applications on an older version can stay on v0.6 of this package until they upgrade core.

### Changed

- By default, Composer no longer resolves to `laravel/ai` 0.11.2 and earlier, or 1.0.0 through 1.2.3, because of security advisories. The compatibility lanes now use the lowest releases it still resolves to: `laravel/ai` 0.11.3 with core 0.26, and 1.3.0 with core 0.27 to 0.29.
- The `published-0.25` lane is removed, and the `lowest` lane now resolves core 0.26.

No runtime, schema or configuration change in this package.

## v0.6.0 - 2026-12-25

Compatibility with Laravel Swarm v0.30.0.

### Added

- Allow Laravel Swarm `^0.30`, keeping the existing `^0.19`–`^0.29` ranges. Core 0.30 requires `laravel/ai` `^1.3.0` and Laravel 13.46.0 or later.
- Test against the published core v0.30.0 on PHP 8.4 and 8.5, with the lowest and the current dependencies it accepts (`published-0.30-minimum` and `published-0.30-current`). The dependency guard rejects core v0.29, `laravel/ai` below 1.3.0 and Laravel below 13.46.0 on these lanes.

No runtime, schema or configuration change in this package.

## v0.5.0 - 2026-12-11

Compatibility with Laravel Swarm v0.29.0.

### Added

- PHP 8.4/8.5 `native1-029` minimum/current compatibility lanes using the v0.29 core candidate `4bb1dc3` with official Laravel AI 1.x, alongside the eight retained dependency profiles (ten overall). Adds discriminating controls that reject a v0.28 core, and a Laravel below 13.46.0, on the v0.29 lanes.

### Changed

- Admit core `^0.29` while retaining all `^0.19`–`^0.28` ranges. Core 0.29 raises its own Laravel minimum to 13.46.0, which Composer enforces when core 0.29 is installed. No runtime, schema, or usage-accounting change.

## v0.4.0 - 2026-10-06

Compatibility with Laravel Swarm v0.28.0 (native Laravel AI feature access).

### Added

- PHP 8.4/8.5 `native1-028` minimum/current compatibility lanes using the frozen v0.28 core candidate `269f749` with official Laravel AI 1.x, alongside the six retained dependency profiles (eight overall). Adds a discriminating control that rejects a v0.27 core on the v0.28 lane.

### Changed

- Admit core `^0.28` while retaining all `^0.19`–`^0.27` ranges. No runtime, schema, or usage-accounting change.

## v0.3.0 - 2026-09-24

Compatibility with Laravel Swarm v0.27.0 and Laravel AI 1.0.

### Added

- Deterministic rendered assertions for the real Tokens column, detail Section,
  recent Tokens Stat and all three workflow graph adapters, including malformed
  reports, zero, mixed/unavailable accounting and structural nodes.
- PHP 8.4/8.5 native AI minimum/current compatibility lanes using exact core
  candidate `48ad4ef690363ca40ba7d3bd50e63e7fbe76ba4b`, while retaining the eight
  older dependency lanes and strict lock/installed provenance controls.

### Changed

- Admit core `^0.27` while retaining all `^0.19`–`^0.26` ranges.
- Read native and legacy primary token pairs consistently across the four usage
  displays. A known zero remains visible; incomplete or malformed usage is
  unavailable. Recent totals require complete reports from one generation.
  The all-null dual-pair sentinel displays as **Mixed or unavailable**; it does
  not by itself prove mixed generations.
- Choose conservative unavailable accounting over coercing missing/null values
  to zero or combining unlike generations. This avoids presenting incomplete
  throughput as a complete total. Tests exercise those rejected alternatives;
  [UPGRADING.md](UPGRADING.md) describes the visible change. Stored rows,
  public read-only access, authorization and sealed-value masking are preserved.

Candidate dependency metadata is temporary test input, not a published release
or Packagist-only installation proof.

## v0.2.3 - 2026-09-21

- Admit core `^0.26` while retaining every `^0.19`–`^0.25` range and all other dependency constraints.
- Preserve lowest coverage and test published core v0.25.0 plus pinned v0.26 candidate minimum/current official AI lanes on PHP 8.4 and 8.5. Verify locked and installed dependency versions, official sources, archives and immutable references, including Filament 5 and its actual Livewire requirements.
- Add focused proof of public core history reads and persisted stream presentation, including candidate denied/failed tool-result payloads, read-only inspection and ciphertext masking.

Candidate metadata is temporary CI input, not a published core release or proof
of Packagist-only ecosystem installation. No panel behavior changes.

## v0.2.2 - 2026-09-03

Compatibility release. Supports PHP `^8.4` and extends the verified Laravel
Swarm range through `^0.25`, with CI covering PHP 8.4 and 8.5 against latest
and lowest dependency sets. No panel behavior changed.

## v0.2.1 - 2026-07-19

Compatibility release. Widens the `builtbyberry/laravel-swarm` requirement to
`^0.19 || ^0.20 || ^0.21 || ^0.22` so the panel installs alongside current core
releases. On v0.22 the previous `^0.19 || ^0.20` constraint made the package
uninstallable, so `composer require builtbyberry/laravel-swarm-filament` failed
outright for anyone on a current core.

No panel code changed. The read surface is still exclusively the public
inspection contracts (`InspectsDurableRuns`, `ReadableRunHistoryStore`,
`SnapshotsMemory`, `StreamEventStore`, `ReadableAuditOutbox`,
`ReadableSwarmAuditSink`, `SwarmOperator`), all verified present and unchanged
in v0.22.0. Full suite passes against core v0.22.0 — 180 tests, 641 assertions.

## v0.2.0 - 2026-07-13

Compatibility release. Widens the `builtbyberry/laravel-swarm` requirement to
`^0.19 || ^0.20` so the panel installs alongside Laravel Swarm v0.20 (which
tracks `laravel/ai` ^0.9). No swarm read-surface changed — the panel continues
to read exclusively through the public v0.19 inspection contracts
(`InspectsDurableRuns`, `ReadableRunHistoryStore`, `SnapshotsMemory`,
`StreamEventStore`, `ReadableAuditOutbox`), which are unchanged in v0.20. The
full suite, PHPStan (level 8), and Pint all pass against Swarm v0.20.

### Changed

- **Support Laravel Swarm ^0.20.** `composer.json` now allows
  `builtbyberry/laravel-swarm: ^0.19 || ^0.20`. No behavioral change; view-only,
  deny-by-default authorization and per-row display-decryption are unchanged.

## v0.1.0 - 2026-07-09

First release — a free, read-only [Filament](https://filamentphp.com) observability
panel for [Laravel Swarm](https://github.com/builtbyberry/laravel-swarm). The panel
is **run-centric**: a run is the hero object, and its flow, durable state, memory,
streaming, artifacts, and audit trail are shown as facets *of that run* rather than
as separate top-level tables. Navigation is just **Runs** and **Health**.

Every surface reads persisted swarm data exclusively through laravel-swarm's public
read contracts (`InspectsDurableRuns`, `ReadableRunHistoryStore`, `SnapshotsMemory`,
`StreamEventStore`, `ReadableAuditOutbox`, and the app's optional
`ReadableSwarmAuditSink`) — never the `@internal` cipher and never a mutating call.
Sealed fields are display-decrypted per row through a single chokepoint that masks
`sw0:` ciphertext at any nesting depth; an undecryptable value degrades to
`unavailable` rather than throwing or leaking. Operator control
(pause/resume/cancel/send-signal) is deliberately out of scope — it lives in the
separate paid operator console.

### Added

- **Package foundation.** Auto-discovered `SwarmFilamentServiceProvider` and a
  `SwarmFilamentPlugin` you add to a Filament panel
  (`->plugin(SwarmFilamentPlugin::make())`). Targets Filament v5, PHP 8.5+, and
  `builtbyberry/laravel-swarm ^0.19` (its public read-only inspection contracts).

- **Deny-by-default authorization.** Every surface authorizes against a configurable
  Gate ability (`config('swarm-filament.authorization.ability')`, default
  `viewSwarmObservability`) before rendering — absent a Gate definition, access is
  denied. Set the ability to `null` to make every surface visible to any panel user
  (a grant, not a hand-off to a per-resource policy). Applied once per surface kind
  via `SwarmResource`, `SwarmPage`, and `SwarmWidget` so it cannot drift.

- **Runs explorer.** A filter/sort/paginate index of swarm runs over plaintext-only
  columns, led by an aggregate stats strip (total runs, needs-attention count,
  recent p50 latency, recent token throughput). Each row scans as a plain-language
  line — what the run was asked to do — with status, duration, and tokens.

- **Run detail — one story, top to bottom.** A plain-language headline (the run's
  "so what": outcome, shape, cost/latency), the request that started it, and the
  **flow** as the spine: a server-computed SVG workflow graph (no JS graph
  dependency, CSP-safe, theme-aware) that renders the true DAG — the authored route
  plan, the durable branch/child execution tree, or the topology-derived flow,
  richest first. Click any node for everything about that step: input → output,
  tokens, duration, attempts, the memory it wrote and could see, and the tools it
  called. The final output renders as Markdown.

- **Run facets — folded into the run, not separate destinations:**
  - **Failure** — a failed run shows *why*: the captured exception class and
    message, plus per-node failures, display-decrypted and degrade-safe.
  - **Artifacts** — a read-only list of the artifacts the run captured, each with
    its producing agent; content is routed through the sealed-value chokepoint.
  - **Durable execution** — for durable runs, a read-only view of what the run is
    blocked on (waits), signals received, progress markers, and
    retry/recovery/timeout status. No control actions.
  - **Streaming** — a per-node timeline of the append-only causal log via
    `StreamEventStore::events()`, including void-edge markers (with a distinct
    marker for a missing/out-of-window predecessor).
  - **Audit trail** — a compact one-line-per-event timeline of the evidence the run
    emitted, via a non-consuming read that coexists with the `swarm:relay` drainer;
    a clean empty-state when no readable audit sink is bound.
  - **Memory** — the agent memory a step wrote and could see, surfaced inline on the
    flow (via `SnapshotsMemory`, the policy-filtered frozen view; redacted values
    shown as a clear marker) rather than as a separate snapshots list.

- **Health.** A pass/fail/degraded readiness view of the durable and audit
  persistence lanes — a Filament page plus a companion dashboard widget — sourced
  from the public read seams. No payloads, no control actions.

- **AGENTS.md.** Ecosystem invariants for contributors and agents: read-only through
  public contracts, Runs + Health as the only destinations, the single-chokepoint
  sealed-value rule, and deny-by-default authorization.

### Notes

- **Read-only and Octane-safe.** No surface mutates state; an accidental model write
  fails loud. No process-global mutable state — the runs-index summary memo is
  request-scoped.
- **Requirements.** PHP 8.5+, `builtbyberry/laravel-swarm ^0.19`, Filament v5.
