<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LinkRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url'],
            'icon' => ['nullable', 'image', 'dimensions:min_width=64,min_height=64'],
            'type' => ['required', 'in:default,mail,dev'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
