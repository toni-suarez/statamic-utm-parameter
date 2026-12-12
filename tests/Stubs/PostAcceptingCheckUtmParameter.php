<?php

declare(strict_types=1);

namespace Suarez\StatamicUtmParameters\Tests\Stubs;

use Illuminate\Http\Request;
use Suarez\StatamicUtmParameters\Http\Middleware\CheckUtmParameter;

class PostAcceptingCheckUtmParameter extends CheckUtmParameter
{
    protected function shouldAcceptUtmParameter(Request $request): bool
    {
        return $request->isMethod('GET') || $request->isMethod('POST');
    }
}
