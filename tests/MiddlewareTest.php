<?php

declare(strict_types=1);

namespace Suarez\StatamicUtmParameters\Tests;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Suarez\StatamicUtmParameters\Facades\UtmParameter;
use Suarez\StatamicUtmParameters\Http\Middleware\CheckUtmParameter;
use Suarez\StatamicUtmParameters\Tests\Stubs\PostAcceptingCheckUtmParameter;

class MiddlewareTest extends TestCase
{
    protected function tearDown(): void
    {
        UtmParameter::clear();

        parent::tearDown();
    }

    public function test_it_captures_utm_parameters_on_get_requests(): void
    {
        $request = Request::create('/landing', 'GET', [
            'utm_source' => 'newsletter',
            'utm_campaign' => 'spring-launch',
        ]);

        $middleware = new CheckUtmParameter;
        $response = $middleware->handle($request, fn (): Response => new Response('ok'));

        $this->assertSame('ok', $response->getContent());
        $this->assertSame('newsletter', UtmParameter::get('source'));
        $this->assertSame('spring-launch', UtmParameter::get('campaign'));
    }

    public function test_it_ignores_post_requests_by_default(): void
    {
        $request = Request::create('/submit', 'POST', [
            'utm_source' => 'newsletter',
        ]);

        $middleware = new CheckUtmParameter;
        $middleware->handle($request, fn (): Response => new Response('ok'));

        $this->assertSame([], UtmParameter::all());
        $this->assertNull(UtmParameter::get('source'));
    }

    public function test_it_can_be_extended_to_accept_post_requests(): void
    {
        $middleware = new PostAcceptingCheckUtmParameter;

        $request = Request::create('/submit', 'POST', [
            'utm_source' => 'partner-form',
        ]);

        $middleware->handle($request, fn (): Response => new Response('ok'));

        $this->assertSame('partner-form', UtmParameter::get('source'));
    }
}
