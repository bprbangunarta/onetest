<?php

namespace Tests\Feature;

use Tests\TestCase;

class SsoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.portal.origin' => 'https://portal.test']);
    }

    public function test_tamu_diarahkan_ke_login_sso_dengan_header_frame(): void
    {
        $this->get('/')
            ->assertRedirect(route('sso.login'))
            ->assertHeader('Content-Security-Policy', 'frame-ancestors https://portal.test')
            ->assertHeaderMissing('X-Frame-Options');
    }

    public function test_access_denied_ditampilkan_sebagai_pesan(): void
    {
        $this->get('/sso/callback?error=access_denied')
            ->assertForbidden()
            ->assertSee('tidak memiliki akses');
    }

    public function test_logout_token_palsu_ditolak(): void
    {
        $this->post('/sso/backchannel-logout', ['logout_token' => 'a.b.c'])->assertStatus(400);
    }
}
