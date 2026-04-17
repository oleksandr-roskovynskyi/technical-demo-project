<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Http;
use Modules\Currency\Infrastructure\NbuApiCurrencyRepository;
use Tests\TestCase;

class NbuApiCurrencyRepositoryTest extends TestCase
{
    public function test_it_parses_nbu_response(): void
    {
        Http::fake([
            'bank.gov.ua/*' => Http::response([
                ['txt' => 'Долар США', 'rate' => 40.5, 'cc' => 'USD', 'exchangedate' => '02.03.2026'],
            ]),
        ]);

        $repository = new NbuApiCurrencyRepository(
            baseUrl: 'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange',
            timeout: 2,
            options: ['json' => ''],
        );

        $rates = $repository->getAllRates();

        $this->assertCount(1, $rates);
        $this->assertSame('USD', $rates[0]->currencyCode);
        $this->assertSame(40.5, $rates[0]->rate);
    }
}
