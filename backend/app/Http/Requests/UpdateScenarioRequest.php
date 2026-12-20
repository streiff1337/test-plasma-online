<?php

namespace App\Http\Requests;

use App\Enums\Scenario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateScenarioRequest extends FormRequest
{
    public function rules(): array
    {
        return ['scenario' => ['bail', 'required', 'string', Rule::enum(Scenario::class)]];
    }

    public function messages(): array
    {
        return [
            'scenario.required' => 'Выберите сценарий.',
            'scenario.string' => 'Передайте код сценария строкой.',
            'scenario.enum' => 'Неизвестный сценарий.',
        ];
    }

    public function scenario(): Scenario
    {
        return Scenario::from($this->validated('scenario'));
    }
}
