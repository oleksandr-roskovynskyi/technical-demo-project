<?php

declare(strict_types=1);

namespace Modules\Currency\Application\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Currency\Domain\Currency;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ExchangeRateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'currency' => ['required', 'string', Rule::in(Currency::exchangeRateValues())],
        ];
    }

    public function validationData(): array
    {
        return array_merge(parent::validationData(), [
            'currency' => strtolower($this->route('currency')),
        ]);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new NotFoundHttpException();
    }
}
