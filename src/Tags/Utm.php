<?php

declare(strict_types=1);

namespace Suarez\StatamicUtmParameters\Tags;

use Statamic\Tags\Tags;
use Suarez\StatamicUtmParameters\Facades\UtmParameter;

class Utm extends Tags
{
    /**
     * Default index tag (`{{ utm }}`).
     */
    public function index(): ?string
    {
        return $this->get();
    }

    /**
     * Retrieve all stored UTM parameters (`{{ utm:all }}`).
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        return UtmParameter::all();
    }

    /**
     * Retrieve a single UTM parameter (`{{ utm:get type="source" default="direct" }}`).
     */
    public function get(): ?string
    {
        $type = $this->resolveStringParam('type', 'source');
        $default = $this->resolveNullableStringParam('default');

        return UtmParameter::get($type, $default);
    }

    /**
     * Determine whether a UTM parameter exists or matches a value (`{{ utm:is }}`).
     */
    public function is(): bool
    {
        $type = $this->resolveStringParam('type', 'source');
        $value = $this->resolveNullableStringParam('value');

        return UtmParameter::has($type, $value);
    }

    /**
     * Alias for is() (`{{ utm:has }}`).
     */
    public function has(): bool
    {
        return $this->is();
    }

    /**
     * Determine whether a UTM parameter contains a substring (`{{ utm:contains }}`).
     */
    public function contains(): bool
    {
        $type = $this->resolveStringParam('type', 'source');
        $value = $this->resolveNullableStringParam('value');

        return UtmParameter::contains($type, $value);
    }

    /**
     * Resolve a tag parameter as a non-empty string with a fallback.
     */
    protected function resolveStringParam(string $key, string $default): string
    {
        $value = $this->params->get($key);

        if (is_string($value) && $value !== '') {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $default;
    }

    /**
     * Resolve a tag parameter as a nullable string.
     */
    protected function resolveNullableStringParam(string $key): ?string
    {
        $value = $this->params->get($key);

        if (is_string($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value) || is_bool($value)) {
            return is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
        }

        return null;
    }
}
