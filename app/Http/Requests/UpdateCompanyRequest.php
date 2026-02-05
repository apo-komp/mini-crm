<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],
            'email' => ['nullable','email','max:255'],
            'website' => ['nullable','url','max:255'],
            'logo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048','dimensions:min_width=100,min_height=100'],
        ];
    }
}
