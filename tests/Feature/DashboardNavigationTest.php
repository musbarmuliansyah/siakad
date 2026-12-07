<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_menu_items_render_separate_pages(): void
    {
        $this->actingAs($this->createUserWithRole('dosen'));

        $pages = [
            '/dashboard' => [
                'Beranda | SIAKAD',
                'Ringkasan akun',
                'Rincian Nilai Komponen & Konversi Grade',
            ],
            '/dashboard/mahasiswa' => [
                'Data mahasiswa | SIAKAD',
                'Status Kompensasi Mahasiswa',
                'Ringkasan akun',
            ],
            '/dashboard/nilai' => [
                'Nilai | SIAKAD',
                'Rincian Nilai Komponen',
                'Riwayat Presensi Perkuliahan',
            ],
            '/dashboard/presensi' => [
                'Presensi | SIAKAD',
                'Riwayat Presensi Perkuliahan',
                'Rincian Nilai Komponen',
            ],
            '/dashboard/biometrik' => [
                'Biometrik | SIAKAD',
                'Biometrik wajah',
                'Ringkasan akun',
            ],
        ];

        foreach ($pages as $url => [$title, $visibleSection, $hiddenSection]) {
            $this->get($url)
                ->assertOk()
                ->assertSee("<title>{$title}</title>", false)
                ->assertSee($visibleSection, false)
                ->assertDontSee($hiddenSection);
        }
    }

    public function test_management_pages_are_restricted_to_admins(): void
    {
        $this->actingAs($this->createUserWithRole('dosen'))
            ->get('/dashboard/pengelola')
            ->assertNotFound();

        $this->actingAs($this->createUserWithRole('admin'))
            ->get('/dashboard/pengelola')
            ->assertOk()
            ->assertSee('Pengelola Akun Sistem')
            ->assertDontSee('Status Kompensasi Mahasiswa');
    }

    private function createUserWithRole(string $role): User
    {
        return User::query()->create([
            'name' => 'Navigation Test User',
            'email' => 'navigation-' . Str::uuid() . '@example.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
