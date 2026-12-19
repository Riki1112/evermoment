<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'package_id' => [
                'required',
                'integer',
                Rule::exists('packages', 'id')->where('status', 'active'),
            ],
            'client_name' => ['required', 'string', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\s-]{8,30}$/'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'event_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'event_location' => ['required', 'string', 'max:255'],
            'concept_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'package_id.required' => 'Silakan pilih paket fotografi.',
            'package_id.exists' => 'Paket tidak tersedia atau sudah nonaktif.',
            'client_name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'event_date.required' => 'Tanggal acara wajib dipilih.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh berada di masa lalu.',
            'event_location.required' => 'Lokasi atau venue acara wajib diisi.',
        ];
    }
}
