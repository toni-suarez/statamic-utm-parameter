<?php

declare(strict_types=1);

namespace Suarez\StatamicUtmParameters;

use Illuminate\Foundation\AliasLoader;
use Statamic\Providers\AddonServiceProvider;
use Suarez\StatamicUtmParameters\Facades\UtmParameter as UtmParameterFacade;
use Suarez\StatamicUtmParameters\Http\Middleware\CheckUtmParameter;
use Suarez\StatamicUtmParameters\Tags\Utm;

class ServiceProvider extends AddonServiceProvider
{
    protected $middlewareGroups = [
        'web' => [
            CheckUtmParameter::class,
        ],
    ];

    protected $tags = [
        Utm::class,
    ];

    public function bootAddon(): void
    {
        $this->app->scoped(UtmParameter::class, fn (): UtmParameter => new UtmParameter);

        AliasLoader::getInstance()->alias('UtmParameter', UtmParameterFacade::class);
    }
}
