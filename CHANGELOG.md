# Changelog

Here is a look at what has changed across releases of **Statamic UTM-Parameters** over time.

## [6.1.0] - 2026-12-12

### Fixed
- Fixed the `UtmParameter` facade alias namespace in `composer.json` (`Suarez\StatamicUtmParameters\Facades\UtmParameter`).
- Fixed PHPUnit constraint (`^10.5|^11.5.3`) so Statamic's `AddonTestCase` runs cleanly without PHPUnit 12 incompatibilities.
- Fixed Antlers `{{ utm:get }}`, `{{ utm:has }}`, `{{ utm:is }}`, and `{{ utm:contains }}` tag parameter handling for scalar values and added optional `default` attribute support on `{{ utm:get }}`.

### Improved
- Added `declare(strict_types=1);` and complete parameter/return type hints across source files and tests.
- Added an optional `$default` fallback parameter to `UtmParameter::get()` and `get_utm()`.
- Used `scoped()` binding in `ServiceProvider` for safer Laravel Octane / long-running request lifecycles.
- Hardened request parsing and session reading against non-scalar query values (e.g. arrays or empty values), ASCII control characters, and corrupted session data.
- Added `max_value_length` configuration option (default `255`) to prevent oversized payloads and session bloat.
- Guarded `contains()` / `contains_utm()` against empty substring needles (`''`) and `null`, and synced `utm_campaign_id` in `UtmParameter::getParameter()`.
- Expanded test coverage with dedicated middleware and Antlers tag tests, removed leftover `phpunit.xml.bak`, and modernized `.gitattributes` and CI workflow.
- Refreshed `README.md` and added `CHANGELOG.md` with clearer examples, security notes, and a warmer tone.

## [6.0.0] - 2026-04-16

### Added
- Support for Statamic 6 (`statamic/cms: ^5.0|^6.0`).

## [5.0.6] - 2024-06-21

### Improved
- Applied code style fixes and maintenance updates.

## [5.0.5] - 2024-06-21

### Added
- Added the `UtmParameter` facade, helper functions, config file, and expanded tests.

## [5.0.4] - 2024-06-21

### Added
- Added `session_key` and `allowed_utm_parameters` configuration options and tests.

## [5.0.3] - 2024-06-20

### Added
- Added `UtmParameter::clear()` to reset stored UTM parameters from the session.

## [5.0.2] - 2024-06-19

### Improved
- Updated `README.md` and applied code style improvements.

## [5.0.1] - 2024-06-18

### Added
- Added `{{ utm:contains }}` tag parameter and `contains()` support.

## [5.0.0] - 2024-05-01

### Added
- Initial Statamic 5 release of Statamic UTM-Parameters.
