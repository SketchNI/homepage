<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Settings;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'theme' => ['sometimes', 'required', 'in:spring,summer,autumn,winter,auto'],
            'search' => ['sometimes', 'required', 'in:google,bing,duckduckgo'],
            'dev' => ['sometimes', 'required', 'boolean'],
            'mail' => ['sometimes', 'required', 'boolean'],
            'excluded_link' => ['sometimes', 'required', 'integer', 'exists:links,id'],
        ];
    }

    public function authorize(): bool
    {
        return auth()->check();
    }
}
