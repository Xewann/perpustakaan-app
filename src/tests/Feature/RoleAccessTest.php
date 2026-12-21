<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('loans.index'))->assertRedirect(route('login'));
    }

    public function test_petugas_ditolak_di_halaman_master_data(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($petugas)->get(route('books.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('categories.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('members.index'))->assertForbidden();
    }

    public function test_petugas_boleh_membuka_peminjaman(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($petugas)->get(route('loans.index'))->assertOk();
    }

    public function test_admin_boleh_membuka_master_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('books.index'))->assertOk();
        $this->actingAs($admin)->get(route('categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('members.index'))->assertOk();
    }
}