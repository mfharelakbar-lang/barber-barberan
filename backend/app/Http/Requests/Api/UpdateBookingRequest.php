<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'barber_id' => ['nullable', 'integer', 'exists:barbers,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'booking_date' => ['nullable', 'date_format:Y-m-d'],
            'booking_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'barber_id.exists' => 'Barber tidak ditemukan.',
            'service_id.exists' => 'Layanan tidak ditemukan.',
            'booking_date.date_format' => 'Format tanggal booking salah. Gunakan YYYY-MM-DD.',
            'booking_time.date_format' => 'Format jam booking salah. Gunakan HH:MM.',
        ];
    }
}
