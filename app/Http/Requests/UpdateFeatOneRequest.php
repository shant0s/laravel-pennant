<?php

namespace App\Http\Requests;

use App\Domain\Interfaces\UpdateFeatOneRequestInterface;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateFeatOneRequest extends FormRequest implements UpdateFeatOneRequestInterface
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'field1' => ['required'],
            'field2' => ['required'],
            // Final State: Add this
            'field3' => ['required'],
            'field4' => ['required'],
        ];
    }

    #[Override]
    public function validated($key = null, $default = null): array
    {
        return parent::validated($key, $default);
    }
}
