<?php

declare(strict_types=1);

/**
 * Prepare an orchestra/testbench release for a new orchestra/testbench-core release.
 *
 * Usage:
 *   php bump-testbench-core.php <tag> <testbench-dir> <releases.jsonl> <core-composer.json> <notes-output>
 *
 * - <releases.jsonl>: one JSON object per line ({tag_name, body, draft, prerelease}) for orchestra/testbench-core.
 * - <core-composer.json>: orchestra/testbench-core composer.json at <tag>.
 *
 * Effects:
 * - Raises the `orchestra/testbench-core` constraint (and `laravel/framework` when core requires a newer one).
 * - Prepends a changelog entry aggregating every core release since the previously required version.
 * - Writes the GitHub release notes (entry without version heading and date) to <notes-output>.
 * - Emits `skip`, `version`, `previous` and `branch` to $GITHUB_OUTPUT.
 */
const SECTION_ORDER = ['Added', 'Changes', 'Fixes', 'Deprecated', 'Removed'];

const SECTION_ALIASES = [
    'Change' => 'Changes',
    'Changed' => 'Changes',
    'Fix' => 'Fixes',
    'Fixed' => 'Fixes',
    'Deprecations' => 'Deprecated',
];

function fail(string $message): never
{
    fwrite(STDERR, "::error::{$message}\n");
    exit(1);
}

function output(string $key, string $value): void
{
    echo "{$key}={$value}\n";

    if (is_string($file = getenv('GITHUB_OUTPUT')) && $file !== '') {
        file_put_contents($file, "{$key}={$value}\n", FILE_APPEND);
    }
}

/** Normalise the first version found in a constraint, e.g. "^9.52" => "9.52.0". */
function semver(string $constraint): ?string
{
    if (preg_match('/(\d+)\.(\d+)(?:\.(\d+))?/', $constraint, $m) !== 1) {
        return null;
    }

    return sprintf('%d.%d.%d', $m[1], $m[2], $m[3] ?? 0);
}

function minorOf(string $version): string
{
    return implode('.', array_slice(explode('.', $version), 0, 2));
}

/** Replace a constraint in composer.json without reformatting the file. */
function replaceConstraint(string $json, string $package, string $from, string $to): string
{
    $pattern = '/("'.preg_quote($package, '/').'"\s*:\s*)"'.preg_quote($from, '/').'"/';
    $result = preg_replace($pattern, '${1}"'.$to.'"', $json, 1, $count);

    if ($result === null || $count !== 1) {
        fail("Unable to update {$package} constraint in composer.json.");
    }

    return $result;
}

/**
 * Collect bullet items from release notes, grouped by section (newest release first, duplicates removed).
 *
 * @param  array<string, string>  $bodies
 * @return array<string, list<string>>
 */
function collectSections(array $bodies): array
{
    $sections = [];

    foreach ($bodies as $body) {
        $section = 'Changes';
        $item = null;

        foreach (preg_split('/\R/', $body) ?: [] as $raw) {
            $line = rtrim($raw);

            if (preg_match('/^#{2,5}\s+(.+?)\s*$/', $line, $heading) === 1) {
                $section = SECTION_ALIASES[$heading[1]] ?? $heading[1];
                $item = null;

                continue;
            }

            if ($line === '' || str_starts_with($line, '**Full Changelog**')) {
                continue;
            }

            if (preg_match('/^[*-]\s+(.*)$/', $line, $bullet) === 1) {
                $sections[$section][] = '* '.$bullet[1];
                $item = array_key_last($sections[$section]);
            } elseif ($item !== null) {
                // Continuation of the previous bullet (indented sub-items, wrapped text, code blocks).
                $sections[$section][$item] .= "\n".$line;
            }
        }
    }

    $ordered = [];

    foreach ([...SECTION_ORDER, ...array_keys($sections)] as $name) {
        if (isset($sections[$name]) && ! isset($ordered[$name])) {
            $ordered[$name] = array_values(array_unique($sections[$name]));
        }
    }

    return $ordered;
}

if ($argc !== 6) {
    fail('Usage: php bump-testbench-core.php <tag> <testbench-dir> <releases.jsonl> <core-composer.json> <notes-output>');
}

[, $tag, $directory, $releasesFile, $coreComposerFile, $notesFile] = $argv;

if (preg_match('/^v(\d+)\.\d+\.\d+$/', $tag, $t) !== 1) {
    fail("Invalid orchestra/testbench-core tag [{$tag}].");
}

$core = substr($tag, 1);
$major = $t[1];
$branch = "{$major}.x";
$composerPath = "{$directory}/composer.json";
$changelogPath = "{$directory}/CHANGELOG-{$branch}.md";

output('branch', $branch);

// 1. Resolve the currently required testbench-core version.
$composerJson = (string) file_get_contents($composerPath);
$composer = json_decode($composerJson, true, flags: JSON_THROW_ON_ERROR);

$currentCoreConstraint = $composer['require']['orchestra/testbench-core'] ?? fail('composer.json does not require orchestra/testbench-core.');
$previousCore = semver($currentCoreConstraint) ?? fail("Unable to parse testbench-core constraint [{$currentCoreConstraint}].");

if (version_compare($core, $previousCore, '<=')) {
    echo "::notice::orchestra/testbench {$branch} already requires orchestra/testbench-core {$currentCoreConstraint}, nothing to do for {$tag}.\n";
    output('skip', 'true');
    exit(0);
}

// 2. Resolve the next orchestra/testbench version (mirror core: minor when core's minor moved, else patch).
$changelog = file_get_contents($changelogPath);

if ($changelog === false) {
    fail("Unable to read {$changelogPath}.");
}

if (preg_match('/^## (\d+)\.(\d+)\.(\d+)[ \t]*$/m', $changelog, $c, PREG_OFFSET_CAPTURE) !== 1) {
    fail("Unable to find the latest version heading in {$changelogPath}.");
}

[$currentMajor, $currentMinor, $currentPatch] = [(int) $c[1][0], (int) $c[2][0], (int) $c[3][0]];

$version = minorOf($core) !== minorOf($previousCore)
    ? sprintf('%d.%d.0', $currentMajor, $currentMinor + 1)
    : sprintf('%d.%d.%d', $currentMajor, $currentMinor, $currentPatch + 1);

// 3. Gather release notes for every core release in (previous, new].
$bodies = [];

foreach (file($releasesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
    $release = json_decode($line, true, flags: JSON_THROW_ON_ERROR);

    if ($release['draft'] || $release['prerelease'] || preg_match("/^v{$major}\.\d+\.\d+$/", $release['tag_name']) !== 1) {
        continue;
    }

    $releaseVersion = substr($release['tag_name'], 1);

    if (version_compare($releaseVersion, $previousCore, '>') && version_compare($releaseVersion, $core, '<=')) {
        $bodies[$releaseVersion] = (string) ($release['body'] ?? '');
    }
}

if (! isset($bodies[$core])) {
    fail("orchestra/testbench-core release {$tag} was not found.");
}

uksort($bodies, static fn (string $a, string $b): int => version_compare($b, $a));

$sections = collectSections($bodies);

// 4. Update composer.json (laravel/framework is only ever raised, never lowered).
$coreComposer = json_decode((string) file_get_contents($coreComposerFile), true, flags: JSON_THROW_ON_ERROR);
$coreFramework = semver($coreComposer['require-dev']['laravel/framework'] ?? $coreComposer['require']['laravel/framework'] ?? '');
$currentFrameworkConstraint = $composer['require']['laravel/framework'] ?? null;
$framework = null;

if (
    $coreFramework !== null
    && is_string($currentFrameworkConstraint)
    && preg_match('/^\^\d+\.\d+\.\d+$/', $currentFrameworkConstraint) === 1
    && version_compare($coreFramework, (string) semver($currentFrameworkConstraint), '>')
) {
    $composerJson = replaceConstraint($composerJson, 'laravel/framework', $currentFrameworkConstraint, "^{$coreFramework}");
    $framework = $coreFramework;
}

$composerJson = replaceConstraint($composerJson, 'orchestra/testbench-core', $currentCoreConstraint, "^{$core}");

// 5. Build the changelog entry / release notes.
$lines = [
    '### Changes',
    '',
    "* Update minimum support for Testbench Core v{$core}+. ([v{$previousCore}...{$tag}](https://github.com/orchestral/testbench-core/compare/v{$previousCore}...{$tag}))",
];

if ($framework !== null) {
    $lines[] = "* Update minimum support for Laravel Framework v{$framework}+.";
}

if ($sections !== []) {
    array_push($lines, '', '#### Testbench Changes');

    foreach ($sections as $name => $items) {
        array_push($lines, '', "##### {$name}", '', ...$items);
    }
}

$notes = implode("\n", $lines)."\n";
$entry = "## {$version}\n\nReleased: ".gmdate('Y-m-d')."\n\n{$notes}\n";

file_put_contents($composerPath, $composerJson);
file_put_contents($changelogPath, substr_replace($changelog, $entry, $c[0][1], 0));
file_put_contents($notesFile, $notes);

echo "\n{$entry}";

output('skip', 'false');
output('version', $version);
output('previous', $previousCore);
