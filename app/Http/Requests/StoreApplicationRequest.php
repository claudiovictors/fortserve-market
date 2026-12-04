<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isBi = $this->input('document_type') === 'bi';

        return [
            'applicant_type' => ['required', Rule::in(['owner', 'representative'])],
            'owner_name' => ['required', 'string', 'max:150'],
            'document_type' => ['required', Rule::in(['bi', 'passport'])],
            'document_number' => array_filter([
                'required',
                'string',
                'max:40',
                $isBi ? 'regex:/^\d{9}[A-Za-z]{2}\d{3}$/' : 'regex:/^[A-Za-z0-9]{6,15}$/',
            ]),
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            'store_name' => ['required', 'string', 'max:120'],
            'store_description' => ['required', 'string', 'min:20', 'max:2000'],
            'category_id' => ['required', 'exists:categories,id'],
            'business_phone' => ['required', 'string', 'max:30'],
            'business_email' => ['required', 'email', 'max:150'],
            'province' => ['required', 'string', 'max:80'],
            'municipality' => ['required', 'string', 'max:80'],
            'store_address' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'terms_accepted' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_number.regex' => 'O número do documento não tem um formato válido. Para BI usa por exemplo 000123456LA041.',
            'photo.max' => 'A fotografia não pode exceder 3 MB.',
            'document.max' => 'A cópia do documento não pode exceder 5 MB.',
            'logo.max' => 'O logótipo não pode exceder 3 MB.',
            'banner.max' => 'O banner não pode exceder 5 MB.',
            'store_description.min' => 'Descreve a loja com pelo menos 20 caracteres.',
            'terms_accepted.accepted' => 'Tens de aceitar os termos e condições.',
        ];
    }
}
