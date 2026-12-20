<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class DownloadInvoiceRequest extends FormRequest
{
    public function rules(): array
    {
        return ['source' => ['sometimes', 'bail', 'string', Rule::in(['generated', 'original'])]];
    }

    public function messages(): array
    {
        return ['source.*' => 'Выберите сформированный или исходный счёт.'];
    }

    public function wantsOriginal(): bool
    {
        return $this->validated('source') === 'original';
    }
}
