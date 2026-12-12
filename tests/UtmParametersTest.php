<?php

declare(strict_types=1);

namespace Suarez\StatamicUtmParameters\Tests;

use Illuminate\Http\Request;
use Statamic\Facades\Config;
use Suarez\StatamicUtmParameters\Facades\UtmParameter;
use Suarez\StatamicUtmParameters\UtmParameter as UtmParameterClass;

class UtmParametersTest extends TestCase
{
    protected string $sessionKey;

    public function setUp(): void
    {
        parent::setUp();

        Config::set('statamic-utm-parameter.override_utm_parameters', false);
        Config::set('statamic-utm-parameter.session_key', 'custom_utm_key');
        $this->sessionKey = (string) Config::get('statamic-utm-parameter.session_key');

        $parameters = [
            'utm_source' => 'google',
            'utm_medium' => 'cpc',
            'utm_campaign' => '{campaignid}',
            'utm_content' => '{adgroupid}',
            'utm_term' => '{targetid}',
        ];

        $request = Request::create('/test', 'GET', $parameters);

        UtmParameter::boot($request);
    }

    public function tearDown(): void
    {
        session()->forget($this->sessionKey);
        Config::set('statamic-utm-parameter.override_utm_parameters', null);
        Config::set('statamic-utm-parameter.session_key', null);
        Config::set('statamic-utm-parameter.max_value_length', 255);

        parent::tearDown();
    }

    public function test_it_should_be_bound_in_the_app(): void
    {
        $utm = app(UtmParameterClass::class);
        $this->assertInstanceOf(UtmParameterClass::class, $utm);
        $this->assertSame($utm, app(UtmParameterClass::class));
    }

    public function test_it_should_work_without_parameters(): void
    {
        session()->forget($this->sessionKey);

        $request = Request::create('/test', 'GET', []);
        UtmParameter::boot($request);

        $parameters = UtmParameter::all();
        $this->assertIsArray($parameters);
        $this->assertEmpty($parameters);
    }

    public function test_it_should_have_a_session_key(): void
    {
        $this->assertIsString($this->sessionKey);
    }

    public function test_it_should_have_a_session(): void
    {
        $sessionContent = session($this->sessionKey);
        $this->assertIsArray($sessionContent);
        $this->assertArrayHasKey('utm_source', $sessionContent);
        $this->assertIsNotString(session($this->sessionKey));
    }

    public function test_it_should_also_clear_a_session(): void
    {
        $sessionContent = session($this->sessionKey);
        $this->assertIsArray($sessionContent);

        $sessionEmptyContent = session()->forget($this->sessionKey);
        $this->assertIsNotArray($sessionEmptyContent);
        $this->assertNull($sessionEmptyContent);
    }

    public function test_it_should_have_an_utm_attribute_bag(): void
    {
        $utm = UtmParameter::all();
        $this->assertIsArray($utm);
        $this->assertNotEmpty($utm);
        $this->assertArrayHasKey('utm_source', $utm);
    }

    public function test_it_should_get_all_utm_parameters_via_helper(): void
    {
        $utm = get_all_utm();
        $this->assertSame(UtmParameter::all(), $utm);
        $this->assertArrayHasKey('utm_source', $utm);
    }

    public function test_it_should_have_a_source_parameter(): void
    {
        $source = UtmParameter::get('source');
        $this->assertNotEmpty($source);
        $this->assertIsString($source);
        $this->assertEquals('google', $source);
    }

    public function test_it_should_work_with_utm_inside_key(): void
    {
        $source = UtmParameter::get('utm_source');
        $this->assertNotEmpty($source);
        $this->assertIsString($source);
        $this->assertEquals('google', $source);
    }

    public function test_it_should_have_a_medium_parameter(): void
    {
        $medium = UtmParameter::get('medium');
        $this->assertNotEmpty($medium);
        $this->assertIsString($medium);
        $this->assertEquals('cpc', $medium);
    }

    public function test_it_should_have_a_campaign_parameter(): void
    {
        $campaign = UtmParameter::get('campaign');
        $this->assertNotEmpty($campaign);
        $this->assertIsString($campaign);
        $this->assertEquals('{campaignid}', $campaign);
    }

    public function test_it_should_have_a_content_parameter(): void
    {
        $content = UtmParameter::get('content');
        $this->assertNotEmpty($content);
        $this->assertIsString($content);
        $this->assertEquals('{adgroupid}', $content);
    }

    public function test_it_should_have_a_term_parameter(): void
    {
        $term = UtmParameter::get('term');
        $this->assertNotEmpty($term);
        $this->assertIsString($term);
        $this->assertEquals('{targetid}', $term);
    }

    public function test_it_should_get_a_utm_parameter_via_helper(): void
    {
        $this->assertSame('google', get_utm('source'));
        $this->assertSame('direct', get_utm('campaign_id', 'direct'));
        $this->assertSame('fallback', UtmParameter::get('campaign_id', 'fallback'));
    }

    public function test_it_should_handle_invalid_key_via_get(): void
    {
        $invalidParameter = UtmParameter::get('invalid_key');
        $this->assertNull($invalidParameter);
    }

    public function test_it_should_handle_invalid_key_via_has(): void
    {
        $invalidParameter = UtmParameter::has('invalid_key');
        $this->assertFalse($invalidParameter);
    }

    public function test_it_should_determine_if_utm_has_key(): void
    {
        $hasSource = UtmParameter::has('source');
        $this->assertIsBool($hasSource);
        $this->assertTrue($hasSource);
        $this->assertTrue(has_utm('source'));
        $this->assertFalse(has_not_utm('source'));
    }

    public function test_it_should_determine_if_utm_has_not_key(): void
    {
        $hasRandomKey = UtmParameter::has('random-key');
        $this->assertIsBool($hasRandomKey);
        $this->assertFalse($hasRandomKey);
        $this->assertTrue(has_not_utm('random-key'));
    }

    public function test_it_should_determine_if_utm_has_key_and_value(): void
    {
        $hasGoogleSource = UtmParameter::has('utm_source', 'google');
        $this->assertIsBool($hasGoogleSource);
        $this->assertTrue($hasGoogleSource);
        $this->assertTrue(has_utm('source', 'google'));
        $this->assertFalse(has_utm('source', 'bing'));
        $this->assertTrue(has_not_utm('source', 'bing'));
    }

    public function test_it_should_determine_if_utm_has_not_a_not_defined_utm_parameter(): void
    {
        $hasWrongParameter = UtmParameter::has('utm_something');
        $this->assertIsBool($hasWrongParameter);
        $this->assertFalse($hasWrongParameter);
    }

    public function test_it_should_determine_if_utm_has_not_key_and_value(): void
    {
        $hasRandomSource = UtmParameter::has('random-source', 'random-value');
        $this->assertIsBool($hasRandomSource);
        $this->assertFalse($hasRandomSource);
    }

    public function test_it_should_determine_if_an_utm_contains_a_value(): void
    {
        $campaign = UtmParameter::contains('utm_campaign', 'campaign');
        $this->assertIsBool($campaign);
        $this->assertTrue($campaign);
        $this->assertTrue(contains_utm('source', 'goog'));
        $this->assertFalse(contains_not_utm('source', 'goog'));
    }

    public function test_it_should_determine_if_an_utm_contains_not_a_value(): void
    {
        $hasRandomCampaign = UtmParameter::contains('utm_campaign', 'some-thing');
        $this->assertIsBool($hasRandomCampaign);
        $this->assertFalse($hasRandomCampaign);
        $this->assertTrue(contains_not_utm('source', 'bing'));
    }

    public function test_it_should_return_false_when_contains_needle_is_null_or_empty(): void
    {
        $this->assertFalse(UtmParameter::contains('source', null));
        $this->assertFalse(UtmParameter::contains('source', ''));
        $this->assertFalse(UtmParameter::contains('non_existent', 'google'));
        $this->assertFalse(contains_utm('source', null));
        $this->assertTrue(contains_not_utm('source', ''));
    }

    public function test_it_should_determine_if_an_utm_contains_a_non_string_value(): void
    {
        $campaign = UtmParameter::contains('utm_campaign', 'null');
        $this->assertIsBool($campaign);
        $this->assertFalse($campaign);

        $term = UtmParameter::contains('utm_term', 'false');
        $this->assertIsBool($term);
        $this->assertFalse($term);

        $content = UtmParameter::contains('utm_content', '[]');
        $this->assertIsBool($content);
        $this->assertFalse($content);

        $medium = UtmParameter::contains('utm_medium', '1');
        $this->assertIsBool($medium);
        $this->assertFalse($medium);
    }

    public function test_it_should_clear_and_remove_the_utm_parameter_again(): void
    {
        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);
        $this->assertArrayHasKey('utm_source', session($this->sessionKey));

        UtmParameter::clear();
        $emptySource = UtmParameter::get('source');
        $this->assertNull(session($this->sessionKey));
        $this->assertNull($emptySource);
        $this->assertSame([], app(UtmParameterClass::class)->parameters);
    }

    public function test_it_should_overwrite_new_utm_parameter(): void
    {
        Config::set('statamic-utm-parameter.override_utm_parameters', true);

        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);

        $parameters = [
            'utm_source' => 'newsletter',
            'utm_medium' => 'email',
        ];

        $request = Request::create('/test', 'GET', $parameters);
        UtmParameter::boot($request);

        $source = UtmParameter::get('source');
        $this->assertEquals('newsletter', $source);

        $medium = UtmParameter::get('utm_medium');
        $this->assertEquals('email', $medium);

        $campaign = UtmParameter::get('campaign');
        $this->assertEquals('{campaignid}', $campaign);
    }

    public function test_it_should_keep_existing_utm_parameters_when_override_is_disabled(): void
    {
        Config::set('statamic-utm-parameter.override_utm_parameters', false);

        $request = Request::create('/test', 'GET', [
            'utm_source' => 'newsletter',
            'utm_medium' => 'email',
        ]);
        UtmParameter::boot($request);

        $this->assertSame('google', UtmParameter::get('source'));
        $this->assertSame('cpc', UtmParameter::get('medium'));
        $this->assertSame('{campaignid}', UtmParameter::get('campaign'));
    }

    public function test_it_should_keep_existing_parameters(): void
    {
        Config::set('statamic-utm-parameter.override_utm_parameters', false);

        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);

        $parameters = [
            'id' => '0123456789',
            'sorting' => 'relevance',
        ];

        $request = Request::create('/test', 'GET', $parameters);
        UtmParameter::boot($request);

        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);

        $medium = UtmParameter::get('utm_medium');
        $this->assertEquals('cpc', $medium);

        $campaign = UtmParameter::get('campaign');
        $this->assertEquals('{campaignid}', $campaign);
    }

    public function test_it_should_keep_existing_parameters_while_browsing(): void
    {
        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);

        $parameters = ['id' => '0123456789', 'sorting' => 'relevance'];
        $request = Request::create('/new-page', 'GET', $parameters);
        UtmParameter::boot($request);

        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);

        $parameters = [];
        $request = Request::create('/second-page', 'GET', $parameters);
        UtmParameter::boot($request);

        $source = UtmParameter::get('source');
        $this->assertEquals('google', $source);
    }

    public function test_it_should_accept_utm_campaign_id_by_default(): void
    {
        session()->forget($this->sessionKey);

        $request = Request::create('/test', 'GET', [
            'utm_campaign_id' => '12345',
        ]);
        UtmParameter::boot($request);

        $this->assertSame('12345', UtmParameter::get('campaign_id'));
        $this->assertSame('12345', UtmParameter::get('utm_campaign_id'));
    }

    public function test_it_should_only_use_utm_parameters_in_the_allowed_list(): void
    {
        session()->forget($this->sessionKey);
        Config::set('statamic-utm-parameter.override_utm_parameters', true);
        Config::set('statamic-utm-parameter.allowed_utm_parameters', ['utm_source', 'utm_medium', 'ref']);

        $parameters = [
            'utm_source' => 'newsletter',
            'utm_medium' => 'email',
            'utm_campaign' => 'not-allowed',
            'ref' => 'partner',
        ];

        $request = Request::create('/test', 'GET', $parameters);
        UtmParameter::boot($request);

        $source = UtmParameter::get('source');
        $this->assertEquals('newsletter', $source);

        $medium = UtmParameter::get('medium');
        $this->assertEquals('email', $medium);

        $campaign = UtmParameter::get('campaign');
        $this->assertNull($campaign);

        $this->assertArrayNotHasKey('ref', UtmParameter::all());
    }

    public function test_it_should_ignore_non_scalar_empty_and_numeric_query_parameters(): void
    {
        session()->forget($this->sessionKey);

        $request = Request::create('/test', 'GET', [
            0 => 'ignored',
            'utm_source' => ['google', 'bing'],
            'utm_medium' => '',
            'utm_campaign' => null,
            'utm_term' => 'summer-sale',
        ]);
        UtmParameter::boot($request);

        $this->assertNull(UtmParameter::get('source'));
        $this->assertNull(UtmParameter::get('medium'));
        $this->assertNull(UtmParameter::get('campaign'));
        $this->assertSame('summer-sale', UtmParameter::get('term'));
    }

    public function test_it_should_handle_corrupted_non_array_session_values_gracefully(): void
    {
        session([$this->sessionKey => 'corrupted-string']);

        $this->assertSame([], UtmParameter::all());
        $this->assertNull(UtmParameter::get('source'));

        $request = Request::create('/test', 'GET', ['utm_source' => 'newsletter']);
        UtmParameter::boot($request);

        $this->assertSame('newsletter', UtmParameter::get('source'));
    }

    public function test_it_should_sanitize_utm_parameter(): void
    {
        Config::set('statamic-utm-parameter.override_utm_parameters', true);

        $parameters = [
            'utm_source' => '<span onclick="alert(\'alert\')">google</span>',
            'utm_medium' => 'cpc<script>alert(1)</script>',
            'utm_campaign' => '<script href="x" onload="alert(1)">',
            'utm_content' => '<img src="x" onerror="alert(1)">',
            'utm_term' => '%3Cscript%3Ealert(1)%3C%2Fscript%3E',
            'utm_sql_injection' => '" OR 1=1; --',
            'utm_html_tag' => '<b>bold</b>',
            'utm_<html onclick="alert(\'alert\')">_tag' => '<b>bold</b>',
            'utm_" OR 1=1; --' => '<b>bold</b>',
        ];

        $request = Request::create('/test', 'GET', $parameters);
        UtmParameter::boot($request);

        $source = UtmParameter::get('source');
        $this->assertEquals('&lt;span onclick=&quot;alert(&#039;alert&#039;)&quot;&gt;google&lt;/span&gt;', $source);

        $medium = UtmParameter::get('medium');
        $this->assertEquals('cpc&lt;script&gt;alert(1)&lt;/script&gt;', $medium);

        $campaign = UtmParameter::get('campaign');
        $this->assertEquals('&lt;script href=&quot;x&quot; onload=&quot;alert(1)&quot;&gt;', $campaign);

        $content = UtmParameter::get('content');
        $this->assertEquals('&lt;img src=&quot;x&quot; onerror=&quot;alert(1)&quot;&gt;', $content);

        $term = UtmParameter::get('term');
        $this->assertEquals('%3Cscript%3Ealert(1)%3C%2Fscript%3E', $term);

        $sql = UtmParameter::get('sql_injection');
        $this->assertNull($sql);

        $html = UtmParameter::get('html_tag');
        $this->assertNull($html);

        $randomKey = UtmParameter::get('utm_&lt;html onclick=&quot;alert(&#039;alert&#039;)&quot;&gt;_tag');
        $this->assertNull($randomKey);

        $randomSqlKey = UtmParameter::get('utm_&quot; OR 1=1; --');
        $this->assertNull($randomSqlKey);
    }

    public function test_it_should_truncate_values_exceeding_max_value_length(): void
    {
        session()->forget($this->sessionKey);
        Config::set('statamic-utm-parameter.max_value_length', 10);

        $request = Request::create('/test', 'GET', [
            'utm_source' => 'very-long-newsletter-name',
            'utm_campaign' => str_repeat('a', 300),
            'utm_term' => '123456789&abc',
        ]);
        UtmParameter::boot($request);

        $this->assertSame('very-long-', UtmParameter::get('source'));
        $this->assertSame('aaaaaaaaaa', UtmParameter::get('campaign'));
        $this->assertSame('123456789&amp;', UtmParameter::get('term'));

        Config::set('statamic-utm-parameter.max_value_length', 255);
        session()->forget($this->sessionKey);

        $longRequest = Request::create('/test', 'GET', [
            'utm_source' => str_repeat('x', 300),
        ]);
        UtmParameter::boot($longRequest);

        $this->assertSame(255, mb_strlen((string) UtmParameter::get('source')));
    }

    public function test_it_should_allow_unlimited_length_when_max_value_length_is_null(): void
    {
        session()->forget($this->sessionKey);
        Config::set('statamic-utm-parameter.max_value_length', null);

        $longValue = str_repeat('a', 300);
        $request = Request::create('/test', 'GET', [
            'utm_source' => $longValue,
        ]);
        UtmParameter::boot($request);

        $this->assertSame($longValue, UtmParameter::get('source'));
    }

    public function test_it_should_strip_control_characters_and_ignore_empty_sanitized_values(): void
    {
        session()->forget($this->sessionKey);

        $request = Request::create('/test', 'GET', [
            'utm_source' => "  news\0letter\r\n\t ",
            'utm_medium' => "\x00\r\n\t   \x7F",
            'utm_campaign' => '   ',
        ]);
        UtmParameter::boot($request);

        $this->assertSame('newsletter', UtmParameter::get('source'));
        $this->assertNull(UtmParameter::get('medium'));
        $this->assertNull(UtmParameter::get('campaign'));
    }

    public function test_it_should_filter_non_string_entries_from_session_in_all(): void
    {
        session([
            $this->sessionKey => [
                'utm_source' => 'google',
                'utm_medium' => ['invalid'],
                'utm_campaign' => 123,
                0 => 'numeric-key',
            ],
        ]);

        $this->assertSame(['utm_source' => 'google'], UtmParameter::all());
    }
}
