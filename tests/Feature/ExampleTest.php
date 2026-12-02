<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_login_form_action_uses_https_behind_proxy(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'absensi-ewf-production.up.railway.app',
        ])->get('/login');

        $response->assertOk();
        $response->assertSee('action="https://absensi-ewf-production.up.railway.app/login"', false);
    }
}
