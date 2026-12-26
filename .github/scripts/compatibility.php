<?php

declare(strict_types=1);

namespace FilamentCompatibility;

use Composer\Semver\Semver;

const CORE = 'builtbyberry/laravel-swarm';
const CANDIDATE_REF = 'e25842cab4291837dcce2ff6f4815e58feab9079';
const NATIVE_CANDIDATE_REF = '48ad4ef690363ca40ba7d3bd50e63e7fbe76ba4b';
const NATIVE_CANDIDATE_028_REF = '269f749102f8d4c525c12e5486c3f57893d78d6b';
const NATIVE_CANDIDATE_029_REF = '4bb1dc38ea39ce1f78a56220e4693359613fe281';
// The minimum lanes pin the lowest AI releases Composer still resolves to. Security
// advisories block 0.11.2 and earlier, and 1.0.0 through 1.2.3.
const NATIVE_AI_MINIMUM_REF = '6837b4c557f67e04e8a13d882fe7724032278c27';
const AI_MINIMUM_REF = '6c76e9177ebc538b9de369eaf9d87719ddcd2013';
const FILAMENT_REPOSITORIES = ['filament/filament' => 'filamentphp/panels', 'filament/support' => 'filamentphp/support'];
// Published core v0.26.0 and v0.30.0, and the lowest official AI release v0.30.0 accepts.
const PUBLISHED_026_REF = '84f611f39354b24fbaddc7ae092b96da2605bf76';
const PUBLISHED_030_REF = '5016a82c6f86f6c3df8f0401114b952e5d2d721a';
const PUBLISHED_030_AI_MINIMUM_REF = '6837b4c557f67e04e8a13d882fe7724032278c27';
const LANES = ['lowest', 'adoption-minimum', 'adoption-current', 'native1-minimum', 'native1-current', 'native1-028-minimum', 'native1-028-current', 'native1-029-minimum', 'native1-029-current', 'published-0.30-minimum', 'published-0.30-current'];

function check(bool $condition, string $message): void
{
    if (! $condition) {
        throw new \RuntimeException($message);
    }
}

function readJson(string $path): array
{
    return json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
}

function prepare(array $root, string $lane, ?array $candidate): array
{
    check(in_array($lane, LANES, true), 'Unknown compatibility lane.');
    check(($root['require'][CORE] ?? null) === '^0.19 || ^0.20 || ^0.21 || ^0.22 || ^0.23 || ^0.24 || ^0.25 || ^0.26 || ^0.27 || ^0.28 || ^0.29 || ^0.30', 'Keep the complete supported core range.');
    $native = str_starts_with($lane, 'native1-');
    $core028 = str_contains($lane, '-028');
    $core029 = str_contains($lane, '-029');
    if (str_starts_with($lane, 'published-0.30-')) {
        $root['require'][CORE] = '0.30.0';
        $root['require-dev']['laravel/ai'] = $lane === 'published-0.30-minimum' ? '1.3.0' : '^1.3.0';
    } elseif (str_starts_with($lane, 'adoption-') || $native) {
        check(($candidate['name'] ?? null) === CORE, 'Expected the official core candidate manifest.');
        check(($candidate['require']['laravel/ai'] ?? null) === ($native ? '^1.0' : '^0.11.2'), 'Unexpected candidate AI contract.');
        // This synthetic version is CI-only: the source and archive are immutable.
        $candidate['version'] = $core029 ? '0.29.0' : ($core028 ? '0.28.0' : ($native ? '0.27.0' : '0.26.0'));
        $candidateRef = $core029 ? NATIVE_CANDIDATE_029_REF : ($core028 ? NATIVE_CANDIDATE_028_REF : ($native ? NATIVE_CANDIDATE_REF : CANDIDATE_REF));
        $candidate['source'] = ['type' => 'git', 'url' => 'https://github.com/builtbyberry/laravel-swarm.git', 'reference' => $candidateRef];
        $candidate['dist'] = ['type' => 'zip', 'url' => 'https://api.github.com/repos/builtbyberry/laravel-swarm/zipball/'.$candidateRef, 'reference' => $candidateRef];
        unset($candidate['require-dev'], $candidate['scripts'], $candidate['repositories']);
        $root['repositories'] = [['type' => 'package', 'package' => $candidate]];
        $root['require'][CORE] = $candidate['version'];
        $root['require-dev']['laravel/ai'] = $native
            ? (str_ends_with($lane, '-minimum') ? '1.3.0' : '^1.0')
            : ($lane === 'adoption-minimum' ? '0.11.3' : '^0.11.2');
    }

    return $root;
}

function packages(array $packages): array
{
    return array_column($packages, null, 'name');
}

function verify(array $locked, array $installed, string $lane): array
{
    check(in_array($lane, LANES, true), 'Unknown compatibility lane.');
    $native = str_starts_with($lane, 'native1-');
    $core028 = str_contains($lane, '-028');
    $core029 = str_contains($lane, '-029');
    $adoption = str_starts_with($lane, 'adoption-') || $native;
    $core030 = str_starts_with($lane, 'published-0.30-');
    $evidence = [];
    foreach ([CORE, 'laravel/ai', 'laravel/framework', 'livewire/livewire', ...array_keys(FILAMENT_REPOSITORIES)] as $name) {
        $lock = $locked[$name] ?? [];
        $actual = $installed[$name] ?? [];
        foreach (['version', 'source', 'dist'] as $field) {
            check(isset($lock[$field]) && ($actual[$field] ?? null) === $lock[$field], "{$name}: installed {$field} differs from lock or is absent.");
        }
        $version = ltrim($actual['version'], 'v');
        check((bool) preg_match('/^\d+\.\d+\.\d+$/D', $version), "{$name}: expected a stable version.");
        $repository = FILAMENT_REPOSITORIES[$name] ?? $name;
        check(($actual['source']['type'] ?? null) === 'git', "{$name}: expected git source.");
        check(($actual['source']['url'] ?? null) === "https://github.com/{$repository}.git", "{$name}: expected official source.");
        $ref = $actual['source']['reference'] ?? '';
        check((bool) preg_match('/^[a-f0-9]{40}$/D', $ref), "{$name}: expected immutable source reference.");
        check(($actual['dist']['type'] ?? null) === 'zip'
            && ($actual['dist']['reference'] ?? null) === $ref
            && ($actual['dist']['url'] ?? null) === "https://api.github.com/repos/{$repository}/zipball/{$ref}", "{$name}: expected matching official archive.");
        if ($name === CORE) {
            if ($core030) {
                check($version === '0.30.0' && $ref === PUBLISHED_030_REF, 'Expected published core v0.30.0 at its tag commit.');
            } elseif ($adoption) {
                check($version === ($native ? ($core029 ? '0.29.0' : ($core028 ? '0.28.0' : '0.27.0')) : '0.26.0'), 'Wrong core version for lane.');
                check($ref === ($native ? ($core029 ? NATIVE_CANDIDATE_029_REF : ($core028 ? NATIVE_CANDIDATE_028_REF : NATIVE_CANDIDATE_REF)) : CANDIDATE_REF), 'Wrong core source for lane.');
            } else {
                check($version === '0.26.0' && $ref === PUBLISHED_026_REF, 'Lowest lane must resolve published core v0.26.0 at its tag commit.');
            }
        } elseif ($name === 'laravel/ai' && ($adoption || $lane === 'lowest')) {
            if ($native) {
                check(version_compare($version, '1.0.0', '>=') && version_compare($version, '2.0.0', '<'), 'Expected official stable AI ^1.0.');
                if (str_ends_with($lane, '-minimum')) {
                    check($version === '1.3.0' && $ref === NATIVE_AI_MINIMUM_REF, 'Expected exact official native AI minimum.');
                }
            } else {
                check(version_compare($version, '0.11.2', '>=') && version_compare($version, '0.12.0', '<'), 'Expected official stable AI ^0.11.2.');
                if (in_array($lane, ['lowest', 'adoption-minimum'], true)) {
                    check($version === '0.11.3' && $ref === AI_MINIMUM_REF, 'Expected exact official AI minimum.');
                }
            }
        } elseif ($name === 'laravel/ai' && $core030) {
            check(version_compare($version, '1.3.0', '>=') && version_compare($version, '2.0.0', '<'), 'Core 0.30 requires official stable AI ^1.3.0.');
            if ($lane === 'published-0.30-minimum') {
                check($version === '1.3.0' && $ref === PUBLISHED_030_AI_MINIMUM_REF, 'Expected exact official AI minimum for core 0.30.');
            }
        } elseif ($name === 'laravel/framework') {
            check(str_starts_with($version, '13.'), 'Expected Laravel 13.');
            check(! ($core029 || $core030) || version_compare($version, '13.46.0', '>='), 'Core 0.29 and later require Laravel 13.46.0 or later.');
        } elseif ($name === 'livewire/livewire') {
            check(str_starts_with($version, '4.'), 'Filament 5 requires Livewire 4.');
        } elseif (isset(FILAMENT_REPOSITORIES[$name])) {
            check(str_starts_with($version, '5.'), 'Expected Filament 5.');
        }
        $evidence[] = "{$name} {$actual['version']} {$ref}";
    }

    check($installed['filament/filament']['version'] === $installed['filament/support']['version'], 'Filament support must match panels self.version.');
    $constraint = $locked['filament/support']['require']['livewire/livewire'] ?? null;
    check(is_string($constraint) && ($installed['filament/support']['require']['livewire/livewire'] ?? null) === $constraint, 'Installed Livewire contract differs from lock or is absent.');
    check(Semver::satisfies($installed['livewire/livewire']['version'], $constraint), 'Livewire does not satisfy the resolved Filament support contract.');

    if ($core030) {
        check(($locked[CORE]['require']['laravel/ai'] ?? null) === '^1.3.0'
            && ($installed[CORE]['require']['laravel/ai'] ?? null) === '^1.3.0', 'Expected the core 0.30 AI contract in lock and installed metadata.');
    }

    return $evidence;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    try {
        $command = $argv[1] ?? '';
        $lane = $argv[2] ?? '';
        if ($command === 'prepare') {
            $root = prepare(readJson('composer.json'), $lane, isset($argv[3]) ? readJson($argv[3]) : null);
            file_put_contents('composer.json', json_encode($root, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
        } else {
            check($command === 'verify', 'Usage: compatibility.php prepare|verify LANE [candidate-manifest]');
            require 'vendor/autoload.php';
            $lock = readJson('composer.lock');
            $installed = readJson('vendor/composer/installed.json');
            $evidence = verify(packages(array_merge($lock['packages'], $lock['packages-dev'])), packages($installed['packages']), $lane);
            echo ($lane === 'lowest' || str_starts_with($lane, 'published-') ? 'Published dependency lane' : 'Pinned candidate lane; NOT published-installability proof')."\n";
            echo implode("\n", $evidence)."\n";
        }
    } catch (\Throwable $e) {
        fwrite(STDERR, $e->getMessage()."\n");
        exit(1);
    }
}
