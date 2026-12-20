<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class PublicPagesTest extends TestCase
{
    public function test_home_page_returns_200_ok(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('CV Sentra Artha Sejati');
    }

    public function test_about_page_returns_200_ok(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('Tentang Kami');
    }

    public function test_services_page_returns_200_ok(): void
    {
        $response = $this->get(route('services'));

        $response->assertStatus(200);
        $response->assertSee('Layanan Pengadaan');
    }

    public function test_contact_page_returns_200_ok(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('Kirim Pesan atau Permintaan Penawaran (RFQ)');
    }
}
