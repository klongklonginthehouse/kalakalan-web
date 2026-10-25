<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled in controller via policy
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(config('kalakalan.categories')))],
            'quantity_value' => ['required', 'numeric', 'min:0.01'],
            'quantity_unit' => ['required', 'string', 'in:' . implode(',', array_keys(config('kalakalan.units')))],
            'condition' => ['required', 'string', 'in:' . implode(',', config('kalakalan.conditions'))],
            'description' => ['nullable', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:160'],
            'contact' => ['required', 'string', 'max:160'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}