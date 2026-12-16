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

    public function test_state_tidak_cocok_ditolak_sebelum_kode_ditukar(): void
    {
        $this->get('/sso/callback?code=abc&state=lain')
            ->assertForbidden()
            ->assertSee('state');
    }

    public function test_callback_dimuat_ulang_setelah_masuk_kembali_ke_beranda(): void
    {
        $this->withSession(['user' => ['sub' => 'x']])
            ->get('/sso/callback?code=abc&state=lama')
            ->assertRedirect('/');
    }

    public function test_keluar_mengakhiri_sesi_aplikasi(): void
    {
        $this->withSession(['user' => ['sub' => 'x']])->post('/logout')->assertOk()->assertSessionMissing('user');
    }
}
