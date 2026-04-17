<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExchangeRateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    private function fakeNbuApi(float $usdRate = 43.0996): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::response([
                ['r030' => 840, 'txt' => 'Долар США', 'rate' => $usdRate, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
                ['r030' => 978, 'txt' => 'Євро', 'rate' => 50.8661, 'cc' => 'EUR', 'exchangedate' => '02.03.2026'],
            ]),
        ]);
    }

    public function test_exchange_rate_usd_returns_successful_response(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertStatus(200);
    }

    public function test_exchange_rate_usd_returns_correct_json_structure(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertJsonStructure([
            'data' => ['currencyCode', 'rate', 'exchangeDate'],
        ]);
    }

    public function test_exchange_rate_usd_returns_correct_rate_value(): void
    {
        $this->fakeNbuApi(usdRate: 41.5);

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertJson([
            'data' => [
                'currencyCode' => 'USD',
                'rate' => 41.5,
                'exchangeDate' => '02.03.2026',
            ],
        ]);
    }

    public function test_exchange_rate_endpoint_does_not_require_authentication(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/USD');

        $response->assertStatus(200);
    }

    public function test_exchange_rate_endpoint_rejects_non_get_methods(): void
    {
        $this->postJson('/api/exchangeRate/USD')->assertStatus(405);
        $this->putJson('/api/exchangeRate/USD')->assertStatus(405);
        $this->deleteJson('/api/exchangeRate/USD')->assertStatus(405);
    }

    public function test_exchange_rate_eur_returns_correct_rate_value(): void
    {
        $this->fakeNbuApi();

        $response = $this->getJson('/api/exchangeRate/EUR');

        $response->assertJson([
            'data' => [
                'currencyCode' => 'EUR',
                'rate' => 50.8661,
                'exchangeDate' => '02.03.2026',
            ],
        ]);
    }

    public function test_exchange_rate_rejects_unsupported_currency(): void
    {
        $this->getJson('/api/exchangeRate/GBP')->assertStatus(404);
    }

    public function test_exchange_rate_uses_fallback_provider_when_primary_fails(): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::response(status: 500),
            'open.er-api.com/*' => Http::response([
                'rates' => [
                    'USD' => 0.025,
                    'EUR' => 0.02,
                ],
                'time_last_update_utc' => 'Tue, 02 Mar 2026 00:00:01 +0000',
            ]),
        ]);

        $response = $this->getJson('/api/exchangeRate/EUR');

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'currencyCode' => 'EUR',
                    'rate' => 50.0,
                    'exchangeDate' => 'Tue, 02 Mar 2026 00:00:01 +0000',
                ],
            ]);
    }

    public function test_exchange_rate_uses_fallback_provider_when_primary_times_out(): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::failedConnection(),
            'open.er-api.com/*' => Http::response([
                'rates' => [
                    'USD' => 0.025,
                    'EUR' => 0.02,
                ],
                'time_last_update_utc' => 'Tue, 02 Mar 2026 00:00:01 +0000',
            ]),
        ]);

        $this->getJson('/api/exchangeRate/EUR')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'currencyCode' => 'EUR',
                    'rate' => 50.0,
                ],
            ]);
    }

    public function test_exchange_rate_uses_cache_within_same_day(): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::response([
                ['r030' => 840, 'txt' => 'Долар США', 'rate' => 41.0, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
                ['r030' => 978, 'txt' => 'Євро', 'rate' => 45.0, 'cc' => 'EUR', 'exchangedate' => '02.03.2026'],
            ]),
        ]);

        $this->getJson('/api/exchangeRate/USD')->assertStatus(200);
        $this->getJson('/api/exchangeRate/USD')->assertStatus(200);

        Http::assertSentCount(1);
    }

    public function test_exchange_rate_fetches_fresh_on_new_day(): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::response([
                ['r030' => 840, 'txt' => 'Долар США', 'rate' => 41.0, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
            ]),
        ]);

        $this->travelTo('2026-03-02 23:59:00');
        $this->getJson('/api/exchangeRate/USD')->assertStatus(200);

        $this->travelTo('2026-03-03 00:01:00');
        $this->getJson('/api/exchangeRate/USD')->assertStatus(200);

        $this->travelBack();

        Http::assertSentCount(2);
    }

    public function test_exchange_rate_uses_provider_from_runtime_config_without_code_changes(): void
    {
        config()->set('currency.primary', 'er_api');
        config()->set('currency.fallback', 'nbu');

        Http::fake([
            'open.er-api.com/*' => Http::response([
                'rates' => [
                    'USD' => 0.025,
                    'EUR' => 0.02,
                ],
                'time_last_update_utc' => 'Tue, 02 Mar 2026 00:00:01 +0000',
            ]),
            'bank.gov.ua/*' => Http::response(status: 500),
        ]);

        $this->getJson('/api/exchangeRate/EUR')
            ->assertStatus(200)
            ->assertJson([
                'data' => [
                    'currencyCode' => 'EUR',
                    'rate' => 50.0,
                ],
            ]);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'open.er-api.com'));
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'bank.gov.ua'));
    }
}
