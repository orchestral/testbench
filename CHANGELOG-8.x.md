# Changes for 8.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/testbench`.

## 8.42.0

Released: 2026-12-19

### Changes

* Update minimum support for Testbench Core v8.47.0+. ([v8.46.1...v8.47.0](https://github.com/orchestral/testbench-core/compare/v8.46.1...v8.47.0))

#### Testbench Changes

##### Added

* Add `tokenize_for_parallel_testing()` function.

##### Changes

* Use a database for each parallel testing process in `loadMigrationsFrom()`.
* Support closures as method parameter on `Define*` attributes.
* Load the environment file consistently when running parallel tests.

## 8.41.1

Released: 2026-12-17

### Changes

* Update minimum support for Testbench Core v8.46.1+. ([v8.46.0...v8.46.1](https://github.com/orchestral/testbench-core/compare/v8.46.0...v8.46.1))

#### Testbench Changes

##### Fixes

* Wait for `Orchestra\Testbench\Foundation\Process\RemoteWebServer` to release its port when stopping.

## 8.41.0

Released: 2026-12-11

### Changes

* Update minimum support for Testbench Core v8.46.0+. ([v8.45.1...v8.46.0](https://github.com/orchestral/testbench-core/compare/v8.45.1...v8.46.0))

#### Testbench Changes

##### Added

* Add `Orchestra\Testbench\Foundation\Process\RemoteWebServer` class.

##### Changes

* Make `Orchestra\Testbench\Foundation\Process\ProcessDecorator::$process` property public.
* Use `isRunningTestCase()` to detect test cases in `Orchestra\Testbench\Concerns\CreatesApplication` instead of checking for `PHPUnit\Framework\TestCase` instances.

##### Fixes

* Refresh package discovery without deleting `bootstrap/cache/packages.php` first.

## 8.40.0

Released: 2026-12-02

### Changes

* Update minimum support for Testbench Core v8.45.1+. ([v8.44.0...v8.45.1](https://github.com/orchestral/testbench-core/compare/v8.44.0...v8.45.1))

#### Testbench Changes

##### Added

* Add `Orchestra\Testbench\Attributes\WithCachedViews` attribute.
* Add `Orchestra\Testbench\PHPUnit\Assert` class.
* Add `Orchestra\Testbench\in_parallel_testing` function.

##### Changes

* Multiple parallel testing improvements.

##### Fixes

* Use a cached services manifest for each parallel testing worker.

## 8.39.0

Released: 2026-09-24

### Changes

* Update minimum support for Testbench Core v8.44.0+. ([v8.40.0...v8.44.0](https://github.com/orchestral/testbench-core/compare/v8.40.0...v8.44.0))

#### Testbench Changes

##### Added

* Add `Orchestra\Testbench\Foundation\Env::flushState()` method and revert class deprecation.
* Add `Orchestra\Testbench\php_version_compare()` function.
* Allow `--pretend` options on relevant commands.

##### Changes

* Loads `Orchestra\Testbench\Attributes\WithConfig` after application has been booted to allow merging configuration via Service Provider by default. Use `defer: false` parameter to disable this.
* Overrides `ServeCommand::trap()` method to use `TerminatingConsole`.
* Add `TESTBENCH_USER_MODEL` environment variable when running `serve` command.
* Utilise `Orchestra\Testbench\Foundation\Console\TerminatingConsole` when running `serve`.
* Run seeder when `testbench.yaml` configured with `seeders: true`.
* Use predefined `$__filename` to resolve original PestPHP's testCase file.

##### Fixes

* Fix `Orchestra\Testbench\Attributes\WithConfig` shouldn't defer setting up framework configuration.
* Fix `--parallel` compatibility with `WithFixtures` trait.
* Fix `#[UsesVendor]` attribute fails due to unbooted application, causing `BindingResolutionException` to be thrown.

## 8.38.0

Released: 2026-08-27

### Changes

* Limit compatible `guzzlehttp/guzzle` version to be used with Laravel Framework 10.

## 8.37.0

Released: 2026-01-14

### Changes

* Update minimum support for Testbench Core v8.40.0+. ([v8.37.0...v8.40.0](https://github.com/orchestral/testbench-core/compare/v8.37.0...v8.40.0))

#### Testbench Changes

##### Added

* Add `Orchestra\Testbench\package_version_compare()` function.
* Add `Orchestra\Testbench\Concerns\WithFixtures` to automatically loads fixtures file for test.

##### Changes

* `Orchestra\Foundation\Env` now extends `Orchestra\Sidekick\Env`.
* Support disabling Laravel default service providers.
* Flush `Illuminate\Support\Str` states via during test teardown.
* Use `Orchestra\Sidekick\package_path()` for better root package path detection.

## 8.36.0

Released: 2025-05-12

### Changes

* Update minimum support for Testbench Core v8.37.0+. ([v8.36.1...v8.37.0](https://github.com/orchestral/testbench-core/compare/v8.36.1...v8.37.0))

#### Testbench Changes

##### Changes

* `Orchestra\Testbench\PHPUnit\TestCase` now implements `Orchestra\Testbench\Concerns\InteractsWithMockery`.

##### Fixes

* Fix handling deprecations logging when logger is not not available when running tests.

## 8.35.1

Released: 2025-04-27

### Changes

* Update minimum support for Testbench Core v8.36.1+. ([v8.36.0...v8.36.1](https://github.com/orchestral/testbench-core/compare/v8.36.0...v8.36.1))

#### Testbench Changes

##### Changes

* Flush `Illuminate\Database\Eloquent\Model` states between tests.

## 8.35.0

Released: 2025-04-06

### Changes

* Update minimum support for Testbench Core v8.36.0+. ([v8.35.0...v8.36.0](https://github.com/orchestral/testbench-core/compare/v8.35.0...v8.36.0))

#### Testbench Changes

##### Changes

* Refactor `Orchestra\Testbench\remote()` function to use `Orchestra\Testbench\Foundation\Process\RemoteCommand`.
* Rename `TESTBENCH_ENVIRONMENT_FILE_USING` to `TESTBENCH_ENVIRONMENT_FILE_USING` (internal environment variable).
* Add support for `workbench/bootstrap/providers.php`.

## 8.34.0

Released: 2025-02-19

### Changes

* Update minimum support for Testbench Core v8.35.0+. ([v8.34.0...v8.35.0](https://github.com/orchestral/testbench-core/compare/v8.34.0...v8.35.0))

#### Testbench Changes

##### Added

* Added `resolvePhpUnitTestClassName()` and `resolvePhpUnitTestMethodName()` to `Orchestra\Testbench\Concerns\InteractsWithPHPUnit` trait.

##### Changes

* Allows `usesTestingFeature()` to register attribute directly on test method.
* Improves `vendor` detection on the default skeleton.
* Utilise `Orchestra\Sidekick\is_symlink()` function instead of `is_link()` to improves support on Windows.
* Use `::class` instead of `get_class()`.
* Delete `vendor` symlink via `package:purge-skeleton` command.

##### Fixes

* Fix static variable via `Orchestra\Testbench\Attributes\UsesVendor::beforeEach()` method.

## 8.33.0

Released: 2025-02-19

### Changes

* Update minimum support for Testbench Core v8.34.0+. ([v8.33.0...v8.34.0](https://github.com/orchestral/testbench-core/compare/v8.33.0...v8.34.0))

#### Testbench Changes

##### Added

* Use `orchestra/sidekick`.
* Implements `Illuminate\Foundation\Testing\Concerns\InteractsWithViews`.

##### Deprecated

* Re-add deprecated `getBasePath()` method pending removal in Testbench 10.0.

## 8.32.0

Released: 2025-02-15

### Changes

* Update minimum support for Testbench Core v8.33.0+. ([v8.32.0...v8.33.0](https://github.com/orchestral/testbench-core/compare/v8.32.0...v8.33.0))

#### Testbench Changes

##### Added

* Add `Orchestra\Testbench\Concerns\CreatesApplication::resolveApplicationFacades()` method.
* Add `Orchestra\Testbench\Concerns\CreatesApplication::getApplicationBasePath()` method as replacement to `Orchestra\Testbench\Concerns\CreatesApplication::getBasePath()`.
* Add `Orchestra\Testbench\Foundation\Application::deleteVendorSymlink()` method.

##### Changes

* Dynamically resolve workbench namespace for `discover.factories`.
*  Clear `vendor` symlink when terminating Testbench CLI.

## 8.31.0

Released: 2024-12-26

### Changes

* Update minimum support for Testbench Core v8.32.0+. ([v8.31.0...v8.32.0](https://github.com/orchestral/testbench-core/compare/v8.31.0...v8.32.0))

#### Testbench Changes

##### Added

* Add ability to symlink directory in from skeleton to package.

##### Changes

* Add `Orchestra\Testbench\Workbench\Workbench::flushCachedClassAndNamespaces()` to flush cached namespaces and classes during installation.
* Use `realpath()` on `vendor:publish` output.

## 8.30.0

Released: 2024-12-16

### Changes

* Update minimum support for Testbench Core v8.31.0+. ([v8.30.0...v8.31.0](https://github.com/orchestral/testbench-core/compare/v8.30.0...v8.31.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\transform_realpath_to_relative()` function.
* Override Laravel's `vendor:publish` command.

##### Changes

* Add `$force` parameter to `Orchestra\Testbench\Workbench\Workbench::detectNamespace()` method.

## 8.29.0

Released: 2024-12-01

### Changes

* Update minimum support for Testbench Core v8.30.0+. ([v8.29.0...v8.30.0](https://github.com/orchestral/testbench-core/compare/v8.29.0...v8.30.0))

#### Testbench Changes

##### Added

* Added ability to detect Workbench namespace via `Orchestra\Testbench\Workbench\Workbench::detectNamespace()` method.
* Added ability to detect the default user model via `Orchestra\Testbench\Workbench\Workbench::applicationUserModel()` method.
* Added support for authentication routes within Workbench by configurating `workbench.auth` config to `true`.
* Added new `package:sync-skeleton` command.

##### Changes

* Testbench Dusk integration improvements:
  - Refactor `Orchestra\Testbench\Bootstrap\LoadConfiguration` and `Orchestra\Testbench\Bootstrap\LoadConfigurationWithWorkbench` to allow being extended by Testbench Dusk.
  - Refactor `Orchestra\Testbench\Console\Commander`.
* Add multiple environment variables to Laravel 10 skeleton's configuration files based on changes made for Laravel 11.
* Add `$tty` parameter to `Orchestra\Testbench\remote()` function.
* Refactor `Orchestra\Testbench\Foundation\Bootstrap\CreateVendorSymlink` class and mark it as `@api`.
* Add `$backupExistingFile` and `$resetOnTerminating` parameter to following methods in `Orchestra\Testbench\Foundation\Console\Concerns\CopyTestbenchFiles` trait:
  - `copyTestbenchConfigurationFile()`
  - `copyTestbenchDotEnvFile()`

##### Deprecated

* Deprecate `Orchestra\Testbench\Foundation\Console\Concerns\HandleTerminatingConsole` trait, use `Orchestra\Testbench\Foundation\Console\TerminatingConsole` class instead.

## 8.28.0

Released: 2024-11-19

### Changes

* Update minimum support for Testbench Core v8.29.0+. ([v8.28.3...v8.29.0](https://github.com/orchestral/testbench-core/compare/v8.28.3...v8.29.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Foundation\Bootstrap\DeleteVendorSymlink` class.
* Added `Orchestra\Testbench\Concerns\InteractsWithMockery` trait.
* Added `--database` option to `package:create-sqlite-db` command.
* Added `--database` and `--all` options to `package:drop-sqlite-db` command.
* Added `Orchestra\Testbench\php_binary()` function.
* Allows `laravel/serializable-closure` 2.

### Changes

* Change `resolveApplicationResolvingCallback()` method visibility from `private` to `protected`.
* Ensure database directory exists when running `package:create-sqlite-db`.
* Allow configuring `PHP_CLI_SERVER_WORKERS` via Composer Script.
* Improves `CTRL+C` and `CTRL+BREAK` supports on Windows without `pcntl` extension.
* `Orchestra\Testbench\Foundation\Console\Actions\GeneratesFile` should be able to handle `$from` and `$to` when given as `false` or `null`.

## 8.27.2

Released: 2024-10-06

### Changes

* Update minimum support for Testbench Core v8.28.3+. ([v8.28.2...v8.28.3](https://github.com/orchestral/testbench-core/compare/v8.28.2...v8.28.3))

#### Testbench Changes

##### Fixes

*  Prevent seeder from being executed when `shouldSeed()` exists and return `false`.

## 8.27.1

Released: 2024-10-05

### Changes

* Update minimum support for Testbench Core v8.28.2+. ([v8.28.1...v8.28.2](https://github.com/orchestral/testbench-core/compare/v8.28.1...v8.28.2))

#### Testbench Changes

##### Changes

* Listen to `SIGHUP`, `SIGUSR1`, and `SIGUSR2` signals via Testbench CLI.

##### Fixes

* Fixes Testbench CLI signals via `serve` command to reset published `.env` and `testbench.yaml`.

## 8.27.0

Released: 2024-09-23

### Changes

* Update minimum support for Testbench Core v8.28.1+. ([v8.27.0...v8.28.1](https://github.com/orchestral/testbench-core/compare/v8.27.0...v8.28.1))

#### Testbench Changes

##### Added

* Added `markTestSkippedWhen()` and `markTestSkippedUnless()` assertion helper to conditionally handle `markTestSkipped()`.
* Added `Orchestra\Testbench\default_migration_path()` helper function.
* Added `Orchestra\Testbench\laravel_vendor_exists()` helper function.
* Allows TestCase to inherit Attributes defined on parent TestCase by @BlackLanzer in #233.

##### Changes

* Allow Testbench to delete `vendor` symlink directory if it was created while running tests.

##### Fixes

* Fixes `view.paths` configuration not being updated to include `workbench/resources/views` due to IoC booting sequence.
* Fixes compatibility with PHPUnit 10.3.

##### Deprecated

* Deprecated `Orchestra\Testbench\laravel_migration_path()`, use `default_migration_path()` instead.

<!--
#### New Contributors
* @BlackLanzer made their first contribution in https://github.com/orchestral/testbench-core/pull/233
-->

## 8.26.0

Released: 2024-08-26

### Changes

* Update minimum support for Testbench Core v8.27.0+. ([v8.26.0...v8.27.0](https://github.com/orchestral/testbench-core/compare/v8.26.0...v8.27.0))

#### Testbench Changes

##### Added

* Added `artisan` binary to Laravel skeleton.
* Added `Orchestra\Testbench\join_paths()` function.
* Added `Orchestra\Testbench\Attributes\UsesVendor` attribute class.
* Added `defineStashRoutes()` method to register adhoc route for test.

##### Changes

* Improvements to `Orchestra\Testbench\default_skeleton_path()`, `Orchestra\Testbench\package_path()`, and `Orchestra\Testbench\workbench_path()` usage based on new `Orchestra\Testbench\join_paths()` function.

## 8.25.0

Released: 2024-08-14

### Changes

* Update minimum support for Testbench Core v8.26.0+. ([v8.25.0...v8.26.0](https://github.com/orchestral/testbench-core/compare/v8.25.0...v8.26.0))

#### Testbench Changes

##### Changes

* Update `Orchestra\Testbench\Foundation\Console\Actions\GeneratesFile` to remove `.gitkeep` file when directory contain one or more files.
* Code Improvements.

##### Fixes

* Fixes `InteractsWithPublishedFiles` should only flush published files within `database/migrations` directory.

## 8.24.0

Released: 2024-07-13

### Changes

* Update minimum support for Testbench Core v8.25.0+. ([v8.24.3...v8.25.0](https://github.com/orchestral/testbench-core/compare/v8.24.3...v8.25.0))

#### Testbench Changes

##### Added

* Added new attributes:
    - `Orchestra\Testbench\Attributes\ResolvesLaravel`
    - `Orchestra\Testbench\Attributes\UsesFrameworkConfiguration`
* Allows to discover `factories` using Workbench to map `Workbench\App\Models` to `Workbench\Database\Factories` classes.
* Allows to auto discover console command classes from `workbench/app/Console/Commands`.

##### Changes

* Implements `JsonSerializable` to `Orchestra\Testbench\Foundation\UndefinedValue`.
* Update skeleton to use `workbench` as default environment value.
* Allow `Orchestra\Testbench\Attributes\Define` and `Orchestra\Testbench\Attributes\DefineEnvironment` to be used on the class level by [@danjohnson95](https://github.com/danjohnson95)

##### Fixes

* Ensure `usesTestingFeature()` attribute registration is loaded before class attributes instead of method attributes.

## 8.23.2

Released: 2024-06-04

### Changes

* Update minimum support for Testbench Core v8.24.3+. ([v8.24.2...v8.24.3](https://github.com/orchestral/testbench-core/compare/v8.24.2...v8.24.3))

#### Testbench Changes

##### Fixes

* Fixes `Orchestra\Testbench\Workench\Workbench::applicationExceptionHandler()` usage to detect `Workbench\App\Exceptions\Handler` class.

## 8.23.1

Released: 2024-06-01

### Changes

* Update minimum support for Testbench Core v8.24.2+. ([v8.24.0...v8.24.2](https://github.com/orchestral/testbench-core/compare/v8.24.0...v8.24.2))

#### Testbench Changes

##### Changes

* Utilise `Orchestra\Testbench\package_path()` function instead of `TESTBENCH_WORKING_PATH` constant.

##### Fixes

* Fixes `Orchestra\Testbench\Attributes\RequiresLaravel` attribute usage.

## 8.23.0

Released: 2024-05-21

### Changes

* Update minimum support for Testbench Core v8.24.0+. ([v8.23.9...v8.24.0](https://github.com/orchestral/testbench-core/compare/v8.23.9...v8.24.0))

#### Testbench Changes

##### Changes

* Uses `TESTBENCH_WORKING_PATH` from environment variable before fallback to `getcwd()`.
* PHPStan Improvements.

##### Fixes

* Backport fixes to routing registration using macro with Workbench.

## 8.22.3

Released: 2024-04-16

### Changes

* Update minimum support for Testbench Core v8.23.9+. ([v8.23.5...v8.23.9](https://github.com/orchestral/testbench-core/compare/v8.23.5...v8.23.9))

#### Testbench Changes

###### Changes

* Allows `Orchestra\Testbench\remote` to accept `$env` with either `array` or `string`.
* Includes `TESTBENCH_PACKAGE_REMOTE=true` when running command using `Orchestra\Testbench\remote`.
* Flush Static Improvements.
* Revert setting `workbench` environment variable when Testbench CLI is used outside of testing. 

###### Fixes

* Fixes `serve` command.
* Fixes `runningInUnitTests()` returning `true` when not running tests via Testbench CLI.

## 8.22.2

Released: 2024-03-25

### Changes

* Update minimum support for Testbench Core v8.23.5+. ([v8.23.4...v8.23.5](https://github.com/orchestral/testbench-core/compare/v8.23.4...v8.23.5))

#### Testbench Changes

##### Fixes

* Fixes `RefreshDatabase` to be executed on `tearDown()` only limited when ad-hoc migrations was added during test.

## 8.22.1

Released: 2024-03-19

### Changes

* Update minimum support for Testbench Core v8.23.4+. ([v8.23.0...v8.23.4](https://github.com/orchestral/testbench-core/compare/v8.23.0...v8.23.4))

#### Testbench Changes

##### Changes

* Run `ResetRefreshDatabaseState` via `tearDownTheTestEnvironmentUsingTestCase()` method.
* Check against `RefreshDatabaseState::$migrated` and `RefreshDatabaseState::$lazilyRefreshed` before loading migration paths to the instance of `migrator`.

##### Fixes

* Fixes `beforeApplicationDestroyed()` usage on `loadLaravelMigrations()` method.
* Fixes `RefreshDatabase` usage does not reset the database migrations between tests.
* Fixes `class_implements(): Class AllowDynamicProperties does not exist and could not be loaded` error on PHP 8.1 and lower.

## 8.22.0

Released: 2024-03-13

### Changes

* Update minimum support for Testbench Core v8.23.0+. ([v8.21.1...v8.23.0](https://github.com/orchestral/testbench-core/compare/v8.21.1...v8.23.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Attributes\RequiresLaravel` attribute.
* Added `Orchestra\Testbench\Foundation\Env::has()` method.
* Added `Orchestra\Testbench\load_migration_paths()` function.
* Added `Orchestra\Testbench\once()` function.
* Added `usesRefreshDatabaseTestingConcern()` helper method to `Orchestra\Testbench\Concerns\InteractsWithTestCase` trait.

##### Changes

* Validate `MYSQL_*`, `MSSQL_*`, `SQLITE_*` and `POSTGRES_*` environment variables before trying to override the configuration values.
* Allow passing `$command` to `Orchestra\Testbench\remote()` function using `array` instead of just `string`.
* Allow to following functions to accept array of paths:
    - `Orchestra\Testbench\default_skeleton_path()`
    - `Orchestra\Testbench\package_path()`
    - `Orchestra\Testbench\workbench_path()`

##### Fixes

* Fixes `Orchestra\Testbench\Attributes\ResetRefreshDatabaseState` attribute declaration to only `Attribute::TARGET_CLASS`.

## 8.21.1

Released: 2024-01-22

### Changes

* Update minimum support for Testbench Core v8.21.1+. ([v8.21.0...v8.21.1](https://github.com/orchestral/testbench-core/compare/v8.21.0...v8.21.1))

#### Testbench Changes

##### Changes

* Support nested configuration files.

##### Fixes

* Fixes issue with Livewire testing where calling `$router->getRoutes()->refreshActionLookups()` caused tests to fail.

## 8.21.0

Released: 2024-01-19

### Changes

* Update minimum support for Testbench Core v8.21.0+. ([v8.20.0...v8.21.0](https://github.com/orchestral/testbench-core/compare/v8.20.0...v8.21.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Attributes\WithImmutableDates` attribute to force `Illuminate\Support\Date` to use `Carbon\CarbonImmutable`.
* Added following helper functions:
    - `Orchestra\Testbench\default_skeleton_path`
    - `Orchestra\Testbench\refresh_router_lookups`

## 8.20.0

Released: 2024-01-10

### Changes

* Update minimum support for Testbench Core v8.20.0+. ([v8.19.0...v8.20.0](https://github.com/orchestral/testbench-core/compare/v8.19.0...v8.20.0))
* Bump minimum `laravel/framework` to `10.40.0`.

#### Testbench Changes

##### Added

* Flush error and exception handlers between tests using `Orchestra\Testbench\Bootstrap\HandleExceptions::forgetApp()` for PHPUnit 10.

##### Changes

* Run `route:cache` using `Orchestra\Testbench\remote` function.
* Add following traits to `setUpTheTestEnvironmentTraitToBeIgnored` method:
    - `Orchestra\Testbench\Concerns\InteractsWithPest`
    - `Orchestra\Testbench\Concerns\InteractsWithTestCase`

## 8.19.0

Released: 2023-12-28

### Changes

* Update minimum support for Testbench Core v8.19.0+. ([v8.18.0...v8.19.0](https://github.com/orchestral/testbench-core/compare/v8.18.0...v8.19.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Features\TestingFeature` as replacement to `HandlesTestingFeature` trait.
* Added support for `LOG_DEPRECATIONS_WHILE_TESTING` (default to `true`) environment variables.
* Add following interfaces for Attribute handling:
    - `Orchestra\Testbench\Contracts\Attributes\AfterAll`
    - `Orchestra\Testbench\Contracts\Attributes\AfterEach`
    - `Orchestra\Testbench\Contracts\Attributes\BeforeAll`
    - `Orchestra\Testbench\Contracts\Attributes\BeforeEach`

##### Changes

* Bump minimum `laravel/framework` to `10.39.0`.
* Refactor `Orchestra\Testbench\Concerns\InteractsWithPHPUnit`.
* Utilise `Illuminate\Filesystem\join_paths` function.

##### Deprecated

* Deprecate `Orchestra\Testbench\Concerns\HandlesTestingFeature` trait.

## 8.18.0

Released: 2023-12-19

### Changes

* Update minimum support for Testbench Core v8.18.0+. ([v8.17.0...v8.18.0](https://github.com/orchestral/testbench-core/compare/v8.17.0...v8.18.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Attributes\RequiresEnv` attribute to force an environment variables to be required for the test.
* Added `Orchestra\Testbench\Attributes\WithConfig` attribute add a configuration value for the test.
* Added `Orchestra\Testbench\Attributes\WithEnv` attribute add an environment variable value for the test.
* Added `set()` and `forget()` methods to `Orchestra\Testbench\Foundation\Env`.
* Improves support for testing with Pest using `orchestra/pest-plugin-testbench`.

##### Changes

* Bump minimum `laravel/framework` to `10.37.3`.

## 8.17.0

Released: 2023-12-06

### Changes

* Update minimum support for Testbench Core v8.17.0+. ([v8.16.0...v8.17.0](https://github.com/orchestral/testbench-core/compare/v8.16.0...v8.17.0))

#### Testbench Changes

##### Added

* Supports Workbench `discovers.components` configuration.

##### Changes

* Sync `view.paths` configuration when Workbench discover views.

## 8.16.0

Released: 2023-12-04

### Changes

* Update minimum support for Testbench Core v8.16.0+. ([v8.15.0...v8.16.0](https://github.com/orchestral/testbench-core/compare/v8.15.0...v8.16.0))

##### Added

* Added `Orchestra\Testbench\Attributes\ResetRefreshDatabaseState` attribute to force refreshing database before executing the test.
* Added `Orchestra\Testbench\Foundation\Bootstrap\SyncDatabaseEnvironmentVariables` bootstrap class and allow database collation to be configurable via environment variables using `MYSQL_COLLATION`, `POSTGRES_COLLATION` and `MSSQL_COLLATION`.
* Added `encode()` method to `Orchestra\Testbench\Foundation\Env` class.

##### Changes

* Refactor handling attributes: 
  - Add ability to handle actions directly from the attribute.
  - Add ability to set `defer` when using `Orchestra\Testbench\Attributes\DefineDatabase`.
* Add `#[Override]` attribute to relevant methods, this require `symfony/polyfill-php83` as backward compatibility for PHP 8.1 and 8.2.
* Move `$setupHasRun` property to `Orchestra\Testbench\Concerns\ApplicationTestingHooks`.

##### Fixes

* Fixes registering discovery paths when the path doesn't exist.

##### Deprecated

* Deprecate `Orchestra\Testbench\Concerns\Database\HandlesConnections` trait.

## 8.15.0

Released: 2023-11-10

### Changes

* Update minimum support for Testbench Core v8.15.0+. ([v8.14.4...v8.15.0](https://github.com/orchestral/testbench-core/compare/v8.14.4...v8.15.0))

#### Testbench Changes

##### Added

* Added new PHPUnit Attribute to run the default `laravel`, `cache`, `notifications`, `queue` and `session` database migrations using `Orchestra\Testbench\Attributes\WithMigration`.
* Added `Orchestra\Testbench\defined_environment_variables()` function.
* Added `Orchestra\Testbench\laravel_migration_path()` function.
* Added `Orchestra\Testbench\remote()` function.

##### Changes

* Mark the following classes as `@api`:
    - `Orchestra\Testbench\Foundation\Application`
    - `Orchestra\Testbench\Foundation\Config`
    - `Orchestra\Testbench\Foundation\Env`
* Cache results from `Orchestra\Testbench\PHPUnit\AttributeParser`.

## 8.14.1

Released: 2023-11-07

### Changes

* Update minimum support for Testbench Core v8.14.4+. ([v8.14.0...v8.14.4](https://github.com/orchestral/testbench-core/compare/v8.14.0...v8.14.4))
* Add support for Workbench 8.0+.

## 8.14.0

Released: 2023-10-24

### Changes

* Update minimum support for Testbench Core v8.14.0+. ([v8.13.0...v8.14.0](https://github.com/orchestral/testbench-core/compare/v8.13.0...v8.14.0))
* Add support for Workbench 1.0+.

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Workbench\Workbench` to handle integrations with Workbench.
* Added `Orchestra\Testbench\Foundation\Config::getWorkbenchDiscoversAttributes()` method.
* Added `Orchestra\Testbench\Concerns\Database\InteractsWithSqliteDatabaseFile` trait.
* Added following methods to `Orchestra\Testbench\Foundation\Application`:
  - `make()`
  - `makeFromConfig()`
  - `createFromConfig()`
* Added support for PHPUnit Attribute as replacements to Annotations:
  - `@define-env` and `@environment-setup` will be replaced with `Orchestra\Testbench\Attributes\DefineEnvironment`.
  - `@define-db` will be replaced with `Orchestra\Testbench\Attributes\DefineDatabase`.
  - `@define-route` will be replaced with `Orchestra\Testbench\Attributes\DefineRoute`.

##### Fixes

* Fixes generating path using `Orchestra\Testbench\package_path()` and `Orchestra\Testbench\workbench_path()`.

##### Deprecated

* Deprecate `Orchestra\Testbench\Concerns\WithFactories`.

##### Removed

* Remove `Orchestra\Testbench\Foundation\Bootstrap\StartWorkbench`, use `Orchestra\Testbench\Workbench\Workbench::start()` or `Orchestra\Testbench\Workbench\Workbench::startWithProviders()` instead.

## 8.13.0

Released: 2023-10-09

### Changes

* Update minimum support for Testbench Core v8.13.0+. ([v8.12.0...v8.13.0](https://github.com/orchestral/testbench-core/compare/v8.12.0...v8.13.0))

#### Testbench Changes

##### Changes

* Code refactors.
* Mark `Orchestra\Testbench\Bootstrap\LoadEnvironmentVariables` class as `@internal`.

## 8.12.3

Released: 2023-10-08

### Changes

* Add support for Workbench 0.5.0+.

## 8.12.2

Released: 2023-10-03

### Changes

* Support Laravel Framework `10.26`.

## 8.12.1

Released: 2023-09-25

### Changes

* Support Laravel Framework `10.25`.

## 8.12.0

Released: 2023-09-25

### Changes

* Update minimum support for Testbench Core v8.12.0+. ([v8.11.1...v8.12.0](https://github.com/orchestral/testbench-core/compare/v8.11.1...v8.12.0))
* Update minimum support for Workbench 0.4.0+.

#### Testbench Changes

##### Added

* Added `cachedConfigurationForWorkbench()` to `Orchestra\Testbench\Concern\InteractsWithWorkbench` trait.
* Add the ability to read `TESTBENCH_WORKING_PATH` from environment variables for Testbench Dusk usage.
* Supports Workbench `discovers` configuration.
* Add the ability to properly forward Environment Variables.
* Add `usesSqliteInMemoryDatabaseConnection` to `Orchestra\Testbench\Concerns\HandlesDatabases` trait.

## 8.11.1

Released: 2023-09-20

### Changes

* Support Laravel Framework `10.24`.
* Update minimum support for Testbench Core v8.11.1+. ([v8.11.0...v8.11.1](https://github.com/orchestral/testbench-core/compare/v8.11.0...v8.11.1))

## 8.11.0

Released: 2023-09-19

### Changes

* Update minimum support for Laravel Framework `10.23.1`.
* Update minimum support for Testbench Core v8.11.0+. ([v8.10.0...v8.11.0](https://github.com/orchestral/testbench-core/compare/v8.10.0...v8.11.0))
* Update minimum support for Workbench 0.3.0+.

#### Testbench Changes

##### Added

* Added methods to `Orchestra\Testbench\Concerns\InteractsWithPublishedFiles` trait:
    - `assertMigrationFileExists`.
    - `assertMigrationFileNotExists`.

##### Changes

* Rename methods in `Orchestra\Testbench\Concerns\InteractsWithPublishedFiles` trait:
    - `cleanUpFiles` to `cleanUpPublishedFiles`.
    - `cleanUpMigrationFiles` to `cleanUpPublishedMigrationFiles`.
    - `getMigrationFile` to `findFirstPublishedMigrationFile`.
  
## 8.10.2

Released: 2023-09-12

### Changes

* Support Laravel Framework `10.23`.

## 8.10.1

Released: 2023-09-05

### Changes

* Support Laravel Framework `10.22`.

## 8.10.0

Released: 2023-08-29

### Changes

* Support Laravel Framework `10.21`.
* Update minimum support for Testbench Core v8.10.0+. ([v8.9.1...v8.10.0](https://github.com/orchestral/testbench-core/compare/v8.9.1...v8.10.0))

#### Testbench Changes

##### Added

* Add ability to automatically run default Laravel migrations using `Orchestra\Testbench\Concerns\WithLaravelMigrations`.
* Add Console Actions classes:
  - `Orchestra\Testbench\Foundation\Console\Actions\DeleteFiles`
  - `Orchestra\Testbench\Foundation\Console\Actions\DeleteDirectories`
  - `Orchestra\Testbench\Foundation\Console\Actions\EnsureDirectoryExists`
  - `Orchestra\Testbench\Foundation\Console\Actions\GeneratesFile`

## 8.9.1

Released: 2023-08-22

### Changes

* Support Laravel Framework `10.20`.
* Update minimum support for Testbench Core v8.9.1+. ([v8.9.0...v8.9.1](https://github.com/orchestral/testbench-core/compare/v8.9.0...v8.9.1))

#### Testbench Changes

##### Changes

* Allow using `$model` property override when extending `Orchestra\Testbench\Factories\UserFactory`.

## 8.9.0

Released: 2023-08-19

### Changes

* Update minimum support for Testbench Core v8.9.0+. ([v8.8.3...v8.9.0](https://github.com/orchestral/testbench-core/compare/v8.8.3...v8.9.0))

#### Testbench Changes

##### Added

* Added new `workbench.welcome` configuration option.

### Changes

* Allow `testbench.yaml` configuration fallback similar to `.env`.
* Utilise `Illuminate\Support\LazyCollection`.
* Skip loading `Orchestra\Workbench\WorkbenchServiceProvider` when applying `Orchestra\Testbench\Concerns\WithWorkbench`.

## 8.8.3

Released: 2023-08-17

### Changes

* Update minimum support for Testbench Core v8.8.3+. ([v8.8.2...v8.8.3](https://github.com/orchestral/testbench-core/compare/v8.8.2...v8.8.3))

#### Testbench Changes

##### Fixes

* Fixes configuration leak when running some TestCase without `Orchestra\Testbench\Concerns\WithWorkbench`.

## 8.8.2

Released: 2023-08-17

### Changes

* Update minimum support for Testbench Core v8.8.2+. ([v8.8.0...v8.8.2](https://github.com/orchestral/testbench-core/compare/v8.8.0...v8.8.2))

#### Testbench Changes

##### Added

* Readd deprecated `Orchestra\Testbench\Foundation\Console\DevToolCommand` for integration compatibility.

##### Changes

* Disable Composer default timeout when using `serve` command under Composer's script.

##### Removed

* Remove `Orchestra\Testbench\Workbench` classes and functionality is now provided from `orchestra/workbench`.

## 8.8.1

Released: 2023-08-15

### Changes

* Support Laravel Framework `10.19`.

## 8.8.0

Released: 2023-08-15

### Changes

* Update minimum support for Testbench Core v8.8.0+. ([v8.7.0...v8.8.0](https://github.com/orchestral/testbench-core/compare/v8.7.0...v8.8.0))

#### Testbench Changes

##### Added

* Added `package:purge-skeleton` command.
* Added `Orchestra\Testbench\Concerns\Database\InteractsWithSqliteDatabaseFile` trait.
* Added `Orchestra\Testbench\package_path()` function.
* Added support for `orchestra/workbench`.

##### Changes

* Rename `Orchestra\Testbench\Workbench\Bootstrap\StartWorkbench` to `Orchestra\Testbench\Foundation\Bootstrap\StartWorkbench`.

##### Fixes

* Fixes `serve` command usage.
* Fixes class namespace.

## 8.7.0

Released: 2023-08-12

### Changes

* Update minimum support for Testbench Core v8.7.0+. ([v8.6.2...v8.7.0](https://github.com/orchestral/testbench-core/compare/v8.6.2...v8.7.0))

#### Testbench Changes

##### Added

* Added following events:
    - `Orchestra\Testbench\Foundation\Events\ServeCommandStarted`
    - `Orchestra\Testbench\Foundation\Events\ServeCommandEnded`
    - `Orchestra\Testbench\Workbench\Events\WorkbenchInstallStarted`
    - `Orchestra\Testbench\Workbench\Events\WorkbenchInstallEnded`

##### Changes

* Change `HandlesRoutes` loading sequence to match common Laravel bootstrap steps.
* Refactor `HandlesAnnotations` and `InteractsWithPHPUnit` traits.
* Workbench integration improvements.
* Update `workbench` configuration schema.

##### Fixes

* Fixes `Illuminate\Foundation\Application::runningUnitTests()` detection.

## 8.6.3

Released: 2023-08-10

### Changes

* Update minimum support for Testbench Core v8.6.2+. ([v8.6.1...v8.6.2](https://github.com/orchestral/testbench-core/compare/v8.6.1...v8.6.2))

#### Testbench Changes

##### Fixes

* Fixes `app()->environment()` detection when creating application `Orchestra\Testbench\Concerns\CreatesApplication` outside of `PHPUnit`.
* Fixes error `Undefined array key "autoload-dev"` when executing `workbench:install` command.

## 8.6.2

Released: 2023-08-09

### Changes

* Update minimum support for Testbench Core v8.6.1+. ([v8.6.0...v8.6.1](https://github.com/orchestral/testbench-core/compare/v8.6.0...v8.6.1))

#### Testbench Changes

##### Added

* Add new `Orchestra\Testbench\Concerns\InteractsWithPHPUnit` to handle `CreatesApplication` within PHPUnit.

##### Fixes

* Fixes `workbench.start` path when accessing the `/` route return 404.
* Only Configure `TESTBENCH_APP_BASE_PATH` environment variable only when running under tests.

## 8.6.1

Released: 2023-08-08

### Changes

* Support Laravel Framework `10.18`.

## 8.6.0

Released: 2023-08-08

### Changes

* Update minimum support for Testbench Core v8.6.0+. ([v8.5.7...v8.6.0](https://github.com/orchestral/testbench-core/compare/v8.5.7...v8.6.0))

#### Testbench Changes

##### Added

* Added new Workbench support (experimental feature).
    - Register routes under `/_workbench` prefix.
    - Automatically run configured seeds when executing `migrate:fresh` and `migrate:refresh`
    - Bind `Orchestra\Testbench\Contracts\Config` to IoC Container and introduce the new `Orchestra\Testbench\workbench` and `Orchestra\Testbench\workbench_path` helper function.
    - Add `workbench:install`, `workbench:create-sqlite-db` and `workbench:drop-sqlite-db` commands.
* Add new `Orchestra\Testbench\Concerns\WithWorkbench` to automatically loads configuration from `testbench.yaml` when running tests.

##### Changes

* Bump minimum `laravel/framework` to `10.17.0`.

##### Deprecated

* Deprecated `package:devtool`, `package:create-sqlite-db` and `package:drop-sqlite-db` commands.

## 8.5.12

Released: 2023-08-01

### Changes

* Support Laravel Framework `10.17`.

## 8.5.11

Released: 2023-07-25

### Changes

* Support Laravel Framework `10.16`.

## 8.5.10

Released: 2023-07-11

### Changes

* Support Laravel Framework `10.15`.

## 8.5.9

Released: 2023-06-27

### Changes

* Bump minimum `laravel/framework` to `10.14.0`.

## 8.5.8

Released: 2023-06-14

### Changes

* Suspense support for Laravel Framework `10.14`.

## 8.5.7

Released: 2023-06-13

### Changes

* Bump minimum `laravel/framework` to `10.13.5`.
* Update minimum support for Testbench Core v8.5.7+. ([v8.5.6...v8.5.7](https://github.com/orchestral/testbench-core/compare/v8.5.6...v8.5.7))

## 8.5.6

Released: 2023-06-07

### Changes

* Support Laravel Framework `10.14`.
* Bump minimum `laravel/framework` to `10.10.0`.
* Update minimum support for Testbench Core v8.5.6+. ([v8.5.0...v8.5.6](https://github.com/orchestral/testbench-core/compare/v8.5.0...v8.5.6))

## 8.5.5

Released: 2023-05-30

### Changes

* Support Laravel Framework `10.13`.

## 8.5.4

Released: 2023-05-24

### Changes

* Support Laravel Framework `10.12`.

## 8.5.3

Released: 2023-05-16

### Changes

* Support Laravel Framework `10.11`.

## 8.5.2

Released: 2023-05-09

### Changes

* Support Laravel Framework `10.10`.

## 8.5.1

Released: 2023-04-25

### Changes

* Support Laravel Framework `10.9`.

## 8.5.0

Released: 2023-04-18

### Changes

* Bump minimum `laravel/framework` to `10.8.0`.
* Update minimum support for Testbench Core v8.5.0+. ([v8.4.2...v8.5.0](https://github.com/orchestral/testbench-core/compare/v8.4.2...v8.5.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\after_resolving` helper function.

##### Changes

* Update skeleton to match v10.1.0.
* Bump minimum `laravel/framework` to `10.8.0`.

## 8.4.0

Released: 2023-04-14

### Changes

* Support PHPUnit `10.1`.
* Update minimum support for Testbench Core v8.4.2+. ([v8.4.0...v8.4.2](https://github.com/orchestral/testbench-core/compare/v8.4.0...v8.4.2))

#### Testbench Changes

##### Changes

* Supports PHPUnit 10.1.
* Update skeleton to match v10.0.6.
* Avoid declaring `Orchestra\Testbench\Concerns\Testing::setUpTheTestEnvironmentTraitToBeIgnored()` as `abstract` method.

## 8.3.1

Released: 2023-04-11

### Changes

* Support Laravel Framework `10.7`.

## 8.3.0

Released: 2023-04-05

### Changes

* Update minimum support for Testbench Core v8.4.0+. ([v8.3.1...v8.4.0](https://github.com/orchestral/testbench-core/compare/v8.3.1...v8.4.0))

#### Testbench Changes

##### Changes

* Add `setUpTheTestEnvironmentTraitToBeIgnored()` method to determine `setup<Concern>` and `teardown<Concern>` with imported traits that should be used on a given trait.
* Bump minimum `laravel/framework` to `10.6.1`.

## 8.2.2

Released: 2023-04-04

### Changes

* Support Laravel Framework `10.6`.

## 8.2.1

Released: 2023-04-03

### Changes

* Update minimum support for Testbench Core v8.3.1+. ([v8.3.0...v8.3.1](https://github.com/orchestral/testbench-core/compare/v8.3.0...v8.3.1))

#### Testbench Changes

##### Fixes

* Fixes `Orchestra\Testbench\Foundation\Config::addProviders()` usage.
* Fixes `Orchestra\Testbench\transform_relative_path()` logic.

## 8.2.0

Released: 2023-04-01

### Changes

* Update minimum support for Testbench Core v8.3.0+. ([v8.2.0...v8.3.0](https://github.com/orchestral/testbench-core/compare/v8.2.0...v8.3.0))

#### Testbench Changes

##### Added

* Added `Orchestra\Testbench\Foundation\Bootstrap\LoadMigrationsFromArray` class to handle loading migrations from `testbench.yaml`.
    - You can now disable loading default migrations using either `migrations: false` in `testbench.yaml` or adding `TESTBENCH_WITHOUT_DEFAULT_MIGRATIONS=(true)` environment variable.
* Added additional configuration options to `testbench.yaml`:
    - `migrations: <bool|array>`
    - `bootstrappers: <array>`
* Added `Orchestra\Testbench\parse_environment_variables()` function.
* Added `Orchestra\Testbench\transform_relative_path()` function.

##### Changes

* `env` configuration from `testbench.yaml` with have higher priority than `default_environment_variables()`.
* Disable `Dotenv\Repository\Adapter\PutenvAdapter` when generating environment variable on the fly using `Orchestra\Testbench\Foundation\Application`.

##### Fixes

* Fixes console output when an exception is thrown before application can be bootstrapped.
* Fixes some configuration value leaks between tests due to the way it set environment values including `APP_KEY`, `APP_DEBUG` etc.

## 8.1.0

Released: 2023-03-27

### Changes

* Update minimum support for Testbench Core v8.2.0+. ([v8.0.5...v8.2.0](https://github.com/orchestral/testbench-core/compare/v8.0.5...v8.2.0))

#### Testbench Changes

##### Added

* Add supports for `setup<Concern>` and `teardown<Concern>` with imported traits.

##### Changes

* Move PHPUnit 9 support to legacy:
    - Recommend using PHPUnit 10 whenever possible. 
    - Remove deprecation handling support for PHPUnit 9.
    - Only recommend using `package:test` and `--parallel` with PHPUnit 10.

-------------

> **Warning**: Breaking change is possible if your package contains any traits with `setup<TraitClassName>` or `teardown<TraitClassName>`
>
> This version now will automatically run those methods during application bootstrap and terminate to be consistent with Laravel Framework implementations.

## 8.0.11

Released: 2023-03-23

### Fixes

* Avoid database connection from eager loaded via `spatie/laravel-ray`.

## 8.0.10

Released: 2023-03-18

### Changes

* Update minimum support for Laravel Framework to `v10.4.1`.

## 8.0.9

Released: 2023-03-18

### Changes

* Update minimum support for Laravel Framework to `v10.4.0`.
* Support for Testbench Core to `v8.1.0`.

## 8.0.8

Released: 2023-03-10

### Changes

* Update minimum support for Testbench Core v8.0.5+. ([v8.0.4...v8.0.5](https://github.com/orchestral/testbench-core/compare/v8.0.4...v8.0.5))
* Update minimum support for Laravel Framework to `v10.3.3`.

## 8.0.7

Released: 2023-03-09

### Changes

* Update minimum support for Testbench Core v8.0.4+. ([v8.0.2...v8.0.4](https://github.com/orchestral/testbench-core/compare/v8.0.2...v8.0.4))
* Update minimum support for Laravel Framework to `v10.3.1`.

## 8.0.6

Released: 2023-03-08

### Changes

* Support Laravel Framework `10.3`.

## 8.0.5

Released: 2023-03-02

### Changes

* Support Laravel Framework `10.2`.

## 8.0.4

Released: 2023-02-24

### Changes

* Update minimum support for Laravel Framework to `v10.1.5`.

## 8.0.3

Released: 2023-02-24

### Changes

* Update minimum support for Laravel Framework to `v10.1.4`.

## 8.0.2

Released: 2023-02-21

### Changes

* Update minimum support for Testbench Core v8.0.2+. ([v8.0.1...v8.0.2](https://github.com/orchestral/testbench-core/compare/v8.0.1...v8.0.2))
* Support Laravel Framework `10.1`.

#### Testbench Changes

##### Fixes

* Fixes `app.asset_url` config default value from `'/'` to `null`.

## 8.0.1

Released: 2023-02-17

### Changes

* Update minimum support for Testbench Core v8.0.1+. ([v8.0.0...v8.0.1](https://github.com/orchestral/testbench-core/compare/v8.0.0...v8.0.1))

#### Testbench Changes

##### Changes

* Bump minimum `laravel/framework` to `10.0.3`.
* Use available `$_composer_autoload_path` from `composer-runtime-api`.

## 8.0.0

Released: 2023-02-14

### Added

* Added support for PHPUnit 10.

### Changes

* Update support for Laravel Framework v10.
* Increase minimum PHP version to 8.1 and above (tested with 8.1 and 8.2).
