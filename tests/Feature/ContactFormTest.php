<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ContactFormTest extends TestCase
{
    public function test_valid_contact_submission_succeeds_with_feedback_message(): void
    {
        $payload = [
            'name' => 'Budi Santoso',
            'company' => 'PT Maju Sejahtera',
            'email' => 'budi@majusejahtera.co.id',
            'subject' => 'Permintaan Penawaran Pengadaan Laptop',
            'message' => 'Kami membutuhkan penawaran untuk 10 unit laptop bisnis spesifikasi Core i7.',
            'website_url' => '',
        ];

        $response = $this->from(route('contact'))
            ->post(route('contact.store'), $payload);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');
    }

    public function test_empty_or_invalid_contact_submission_is_rejected(): void
    {
        $response = $this->postJson(route('contact.store'), [
            'name' => '',
            'email' => 'format-email-salah',
            'subject' => 'ab',
            'message' => 'pendek',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_honeypot_field_blocks_automated_spam_bots(): void
    {
        $response = $this->postJson(route('contact.store'), [
            'name' => 'Bot Spammer',
            'email' => 'bot@spam.com',
            'subject' => 'Promo Murah',
            'message' => 'Pesan spam otomatis yang mengisi kolom tersembunyi.',
            'website_url' => 'https://spam-site.example.com',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['website_url']);
    }

    public function test_contact_submission_is_rate_limited_after_five_requests(): void
    {
        $payload = [
            'name' => 'Klien Korporat',
            'company' => 'PT Nusantara',
            'email' => 'procurement@nusantara.co.id',
            'subject' => 'Permintaan Penawaran ATK',
            'message' => 'Mohon kirimkan katalog dan daftar harga suplai ATK bulanan.',
            'website_url' => '',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $response = $this->post(route('contact.store'), $payload);
            $response->assertRedirect(route('contact'));
        }

        $blockedResponse = $this->post(route('contact.store'), $payload);
        $blockedResponse->assertStatus(429);
    }
}
