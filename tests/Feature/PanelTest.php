<?php

namespace Tests\Feature;

use Tests\TestCase;

class PanelTest extends TestCase
{
    public function test_halaman_panel_tampil_setelah_masuk(): void
    {
        $user = ['sub' => 'x', 'name' => 'Penguji', 'username' => 'uji', 'email' => '', 'roles' => ['Guest'], 'sid' => null];

        foreach (['/', '/transaksi', '/akun', '/laporan', '/profil'] as $path) {
            $this->withSession(['user' => $user])->get($path)->assertOk()->assertSee('Penguji')->assertSee('Keluar');
        }
    }
}
