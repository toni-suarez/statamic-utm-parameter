<?php

declare(strict_types=1);

namespace Suarez\StatamicUtmParameters\Tests;

use Illuminate\Http\Request;
use Statamic\Facades\Antlers;
use Suarez\StatamicUtmParameters\Facades\UtmParameter;

class UtmTagTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $request = Request::create('/test', 'GET', [
            'utm_source' => 'google',
            'utm_medium' => 'cpc',
            'utm_campaign' => 'summer-deals',
        ]);

        UtmParameter::boot($request);
    }

    protected function tearDown(): void
    {
        UtmParameter::clear();

        parent::tearDown();
    }

    public function test_utm_index_and_get_tags(): void
    {
        $this->assertSame('google', trim((string) Antlers::parse('{{ utm }}', [], true)));
        $this->assertSame('cpc', trim((string) Antlers::parse('{{ utm:get type="medium" }}', [], true)));
        $this->assertSame('direct', trim((string) Antlers::parse('{{ utm:get type="campaign_id" default="direct" }}', [], true)));
        $this->assertSame('', trim((string) Antlers::parse('{{ utm:get type="campaign_id" }}', [], true)));
    }

    public function test_utm_all_tag(): void
    {
        $rendered = (string) Antlers::parse('{{ foreach array="{ utm:all }" }}{{ key }}={{ value }};{{ /foreach }}', [], true);

        $this->assertStringContainsString('utm_source=google;', $rendered);
        $this->assertStringContainsString('utm_medium=cpc;', $rendered);
        $this->assertStringContainsString('utm_campaign=summer-deals;', $rendered);
    }

    public function test_utm_has_and_is_tags(): void
    {
        $hasKey = trim((string) Antlers::parse('{{ if { utm:has type="source" } }}yes{{ else }}no{{ /if }}', [], true));
        $hasValue = trim((string) Antlers::parse('{{ if { utm:is type="source" value="google" } }}yes{{ else }}no{{ /if }}', [], true));
        $wrongValue = trim((string) Antlers::parse('{{ if { utm:has type="source" value="bing" } }}yes{{ else }}no{{ /if }}', [], true));
        $missingKey = trim((string) Antlers::parse('{{ if { utm:has type="term" } }}yes{{ else }}no{{ /if }}', [], true));

        $this->assertSame('yes', $hasKey);
        $this->assertSame('yes', $hasValue);
        $this->assertSame('no', $wrongValue);
        $this->assertSame('no', $missingKey);
    }

    public function test_utm_contains_tag(): void
    {
        $matched = trim((string) Antlers::parse('{{ if { utm:contains type="campaign" value="summer" } }}yes{{ else }}no{{ /if }}', [], true));
        $mismatched = trim((string) Antlers::parse('{{ if { utm:contains type="campaign" value="winter" } }}yes{{ else }}no{{ /if }}', [], true));
        $emptyNeedle = trim((string) Antlers::parse('{{ if { utm:contains type="campaign" value="" } }}yes{{ else }}no{{ /if }}', [], true));

        $this->assertSame('yes', $matched);
        $this->assertSame('no', $mismatched);
        $this->assertSame('no', $emptyNeedle);
    }
}
