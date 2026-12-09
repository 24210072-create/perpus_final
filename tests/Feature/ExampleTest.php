<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    // halaman utama butuh login, jadi tamu dialihkan ke halaman login
    public function test_halaman_utama_mengarahkan_tamu_ke_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }
}
