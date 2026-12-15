<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi formulir kontak / RFQ.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'company' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'subject' => ['required', 'string', 'min:4', 'max:150'],
            'message' => ['required', 'string', 'min:15', 'max:2000'],
            'website_url' => ['nullable', 'max:0'], // Honeypot anti-bot
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal terdiri dari 3 karakter.',
            'email.required' => 'Alamat email resmi wajib diisi.',
            'email.email' => 'Format alamat email tidak valid (contoh: nama@perusahaan.co.id).',
            'subject.required' => 'Subjek atau kategori kebutuhan pengadaan wajib diisi.',
            'subject.min' => 'Subjek minimal terdiri dari 4 karakter.',
            'message.required' => 'Detail pesan atau daftar spesifikasi kebutuhan wajib diisi.',
            'message.min' => 'Mohon jelaskan kebutuhan pengadaan Anda minimal 15 karakter.',
            'website_url.max' => 'Permintaan ditolak oleh sistem keamanan.',
        ];
    }

    /**
     * Sanitasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => strip_tags(trim((string) $this->input('name', ''))),
            'company' => strip_tags(trim((string) $this->input('company', ''))),
            'email' => filter_var(trim((string) $this->input('email', '')), FILTER_SANITIZE_EMAIL),
            'subject' => strip_tags(trim((string) $this->input('subject', ''))),
            'message' => strip_tags(trim((string) $this->input('message', ''))),
        ]);
    }
}
