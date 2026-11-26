<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiagnosisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'is_custom_device' => ['nullable', 'boolean'],
            'device_id' => ['required_without:is_custom_device', 'nullable', 'exists:devices,id'],
            'custom_brand' => ['required_if:is_custom_device,true', 'nullable', 'string', 'max:100'],
            'custom_model' => ['required_if:is_custom_device,true', 'nullable', 'string', 'max:150'],
            'custom_market_value' => ['nullable', 'numeric', 'min:0'],
            'custom_release_year' => ['nullable', 'integer', 'min:2010', 'max:' . (date('Y') + 1)],
            'damage_category_id' => ['required', 'exists:damage_categories,id'],
            'symptoms' => ['required', 'array', 'min:1'],
            'symptoms.*' => ['exists:symptoms,id'],
            'description' => ['nullable', 'string', 'max:1500'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // max 5MB per file
        ];
    }

    /**
     * Custom validation error messages in Indonesian.
     */
    public function messages(): array
    {
        return [
            'device_id.required_without' => 'Silakan pilih model smartphone Anda atau gunakan opsi perangkat tidak terdaftar.',
            'device_id.exists' => 'Model smartphone yang dipilih tidak valid.',
            'custom_brand.required_if' => 'Silakan masukkan merek smartphone Anda.',
            'custom_model.required_if' => 'Silakan masukkan nama model smartphone Anda.',
            'damage_category_id.required' => 'Silakan pilih kategori keluhan kerusakan.',
            'damage_category_id.exists' => 'Kategori kerusakan yang dipilih tidak terdaftar.',
            'symptoms.required' => 'Pilih minimal satu gejala kerusakan yang dialami smartphone Anda.',
            'symptoms.min' => 'Pilih minimal satu gejala kerusakan yang dialami.',
            'images.max' => 'Maksimal 3 foto yang dapat diunggah per sesi diagnosis.',
            'images.*.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'images.*.mimes' => 'Format gambar yang didukung adalah JPG, JPEG, PNG, dan WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ];
    }
}
