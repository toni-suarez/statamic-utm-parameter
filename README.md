# Statamic UTM-Parameters

[![Latest Version on Packagist](https://img.shields.io/packagist/v/suarez/statamic-utm-parameter.svg?style=flat-square)](https://packagist.org/packages/suarez/statamic-utm-parameter)
[![StyleCI](https://github.styleci.io/repos/816752437/shield?branch=main)](https://github.styleci.io/repos/816752437?branch=main)
[![Test Suite](https://github.com/toni-suarez/statamic-utm-parameter/actions/workflows/tests-php8.yml/badge.svg?branch=5.x)](https://github.com/toni-suarez/statamic-utm-parameter/actions/workflows/tests-php8.yml)
[![Packagist Downloads](https://img.shields.io/packagist/dt/suarez/statamic-utm-parameter?style=flat-square)](https://packagist.org/packages/suarez/statamic-utm-parameter)
[![Statamic Addon](https://img.shields.io/badge/https%3A%2F%2Fstatamic.com%2Faddons%2Ftoni-suarez%2Futm-parameter?style=flat-square&logo=statamic&logoColor=rgb(255%2C%2038%2C%20158)&label=Statamic&link=https%3A%2F%2Fstatamic.com%2Faddons%2Ftoni-suarez%2Futm-parameter)](https://statamic.com/addons/toni-suarez/utm-parameter)

A lightweight, session-based way to remember where your Statamic visitors came from and tailor your site to them — without passing query strings around from page to page.

```antlers
{{ if { utm:has type="source" value="google" } }}
    <span>{{ utm:get type="medium" }}</span>
{{ /if }}
```

When someone lands on your site with `?utm_source=newsletter&utm_campaign=summer-deals`, the addon captures the allowed UTM parameters and tucks them safely into Laravel's session. As that person browses around your Statamic pages, you can check their campaign data in Antlers templates, Blade views, controllers, or PHP helpers.

---

## Requirements

- PHP `8.2` or higher
- Statamic `5.x`

Using Statamic `6.x`? Check the [`6.x`](https://github.com/toni-suarez/statamic-utm-parameter/tree/6.x) or [`main`](https://github.com/toni-suarez/statamic-utm-parameter/tree/main) branch.

## Installation

You can search for this addon in **Tools > Addons** inside the Statamic Control Panel and click **Install**, or install it from your project root via Composer:

```bash
composer require suarez/statamic-utm-parameter
```

The middleware and Antlers tag register automatically — no extra setup required.

If you'd like to customize the defaults, publish the configuration file:

```bash
php artisan vendor:publish --tag="statamic-utm-parameter-config"
```

> **Note:** UTM parameters are stored **session-based** using [Laravel's session driver](https://laravel.com/docs/session#configuration), so they stick around while the visitor browses your site during their current session.

## Configuration

The `config/statamic-utm-parameter.php` file lets you shape how parameters are stored and filtered:

```php
<?php

return [
    /*
     * Control Overwriting UTM Parameters (default: false)
     *
     * Decide how new UTM parameters should behave during an active session:
     *
     * - Enabled (true): Incoming UTM parameters overwrite matching session values.
     * - Disabled (false): The visitor's original UTM parameters stay intact for the session.
     */
    'override_utm_parameters' => false,

    /*
     * Session Key for UTM Parameters (default: 'utm')
     *
     * The session key used to store and read UTM parameters. If your site
     * already uses 'utm' for something else, feel free to change this to
     * any string key that fits your project.
     */
    'session_key' => 'utm',

    /*
     * Allowed UTM Parameters
     *
     * Only parameters listed here are captured and stored in the session.
     * Any key without the 'utm_' prefix is ignored, even if listed below.
     *
     * Example: To only keep the classic trio (source, medium, and campaign):
     *
     * 'allowed_utm_parameters' => [
     *     'utm_source',
     *     'utm_medium',
     *     'utm_campaign',
     * ],
     */
    'allowed_utm_parameters' => [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'utm_campaign_id',
    ],

    /*
     * Maximum Parameter Value Length (default: 255)
     *
     * Incoming UTM values are trimmed and truncated to this character length
     * before being stored in the session, helping prevent oversized payloads
     * or session bloat. Set to null to disable length truncation.
     */
    'max_value_length' => 255,
];
```

## Security

The addon is designed defensively out of the box:

- **Strict allow-listing**: Only scalar `utm_` keys explicitly listed in `allowed_utm_parameters` are accepted; arrays, `null`, empty values, and unknown keys are ignored.
- **Input hygiene**: ASCII control characters are stripped, values are trimmed and capped at `max_value_length` (255 characters by default), and keys/values are HTML-escaped with `htmlspecialchars()`.
- **Request isolation**: The service uses Laravel's `scoped()` container binding so state never leaks across requests in Laravel Octane or other long-running workers.
- **Session resilience**: Non-array or mixed session payloads are safely filtered before use.

Just keep one golden rule in mind: **visitors can always edit their own URLs**. Use UTM parameters for attribution and personalization — never for authentication, authorization, raw SQL, or unvalidated `redirect()` targets.

## Usage

### Antlers Templating

#### Retrieve All UTM Parameters

Use `{{ utm:all }}` to grab an array of all stored UTM parameters:

```antlers
<ul>
    {{ foreach array="{ utm:all }" }}
        <li>{{ key }}: {{ value }}</li>
    {{ /foreach }}
</ul>
```

#### Retrieve a Specific UTM Parameter

Use `{{ utm:get }}` (or simply `{{ utm }}` for `source`) to read a parameter, with an optional `default` fallback:

```antlers
<p>You found us via {{ utm:get type="source" default="direct" }}</p>
<p>Search term: {{ utm:get type="term" }}</p>
```

#### Check if a UTM Parameter Exists or Matches

Use `{{ utm:has }}` or `{{ utm:is }}` to check whether a parameter is present — or matches a specific value:

```antlers
{{ if { utm:has type="medium" value="newsletter" } }}
    <span>Welcome! Subscribe to our podcast while you're here.</span>
{{ /if }}
```

#### Check if a UTM Parameter Contains a Substring

Use `{{ utm:contains }}` to match part of a parameter value:

```antlers
{{ if { utm:contains type="campaign" value="summer" } }}
    <p>Summer Deals</p>
{{ /if }}
```

### Supported Parameter Types

Out of the box, these types are supported (you can pass them with or without the `utm_` prefix):

- `source`: Traffic source (e.g., `google`, `newsletter`)
- `medium`: Marketing medium (e.g., `cpc`, `email`)
- `campaign`: Campaign name (e.g., `spring_sale`)
- `term`: Search keywords (e.g., `running+shoes`)
- `content`: Ad or link variation (e.g., `ad_variation_1`)
- `campaign_id`: Campaign ID (`utm_campaign_id`)

### Full Antlers Example

```antlers
<ul>
    <li>Source: {{ utm:get type="source" default="direct" }}</li>
    <li>Medium: {{ utm:get type="medium" }}</li>
    <li>Campaign: {{ utm:get type="campaign" }}</li>
    <li>Term: {{ utm:get type="term" }}</li>
    <li>Content: {{ utm:get type="content" }}</li>
</ul>

{{ if { utm:has type="source" value="ecosia" } }}
    <div>Thank you for visiting from Ecosia!</div>
{{ elseif { utm:has type="source" value="newsletter" } }}
    <p>Welcome back, newsletter subscriber!</p>
{{ else }}
    <p>Subscribe to our newsletter!</p>
{{ /if }}
```

### PHP Helpers & Facade

Prefer working in PHP, controllers, or Blade? All helpers accept keys with or without the `utm_` prefix:

```php
use Suarez\StatamicUtmParameters\Facades\UtmParameter;

$all = get_all_utm();                 // or UtmParameter::all()
$source = get_utm('source', 'direct'); // or UtmParameter::get('source', 'direct')

if (has_utm('campaign', 'summer')) {
    // exact match
}

if (has_not_utm('term')) {
    // parameter not set
}

if (contains_utm('campaign', 'sale')) {
    // substring match (also contains_not_utm())
}

// Clear stored UTM parameters from the current session
UtmParameter::clear();
```

## Extending the Middleware

Out of the box, `CheckUtmParameter` only captures UTM parameters on `GET` requests. If your site also receives UTM parameters on other requests (such as `POST` landing forms), you can extend `CheckUtmParameter` and override `shouldAcceptUtmParameter`:

```bash
php artisan make:middleware CustomUtmMiddleware
```

```php
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Suarez\StatamicUtmParameters\Http\Middleware\CheckUtmParameter;

class CustomUtmMiddleware extends CheckUtmParameter
{
    /**
     * Determine whether the given request should accept UTM parameters.
     */
    protected function shouldAcceptUtmParameter(Request $request): bool
    {
        return $request->isMethod('GET') || $request->isMethod('POST');
    }
}
```

Then register your custom middleware in `bootstrap/app.php`:

```php
use App\Http\Middleware\CustomUtmMiddleware;

->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        CustomUtmMiddleware::class,
        // other middleware...
    ]);
})
```

## Testing

If you'd like to run the test suite locally:

```bash
composer test
```

## Contributing

Spot a bug, have an idea for a tag or helper, or want to polish the docs? Issues and pull requests are always warmly welcome.

---

## License

Statamic UTM-Parameters is open-sourced software licensed under the [MIT license](LICENSE.md).
