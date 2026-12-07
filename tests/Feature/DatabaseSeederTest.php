<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_each_dashboard_menu_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $mahasiswas = Mahasiswa::query()
            ->whereIn('nim', ['220101001', '220101002', '220101003', '220101004', '220101005'])
            ->get();

        $this->assertCount(5, $mahasiswas);

        $mahasiswaIds = $mahasiswas->pluck('id')->all();
        $this->assertSame(8, DB::table('nilais')->whereIn('mahasiswa_id', $mahasiswaIds)->count());
        $this->assertSame(5, DB::table('presensis')->whereIn('mahasiswa_id', $mahasiswaIds)->count());
        $this->assertSame(5, User::query()->whereIn('email', [
            'admin@kampus.ac.id',
            'dosen@kampus.ac.id',
            'admin.akademik@kampus.ac.id',
            'dosen.informatika@kampus.ac.id',
            'dosen.akuntansi@kampus.ac.id',
        ])->count());

        $this->actingAs(User::query()->where('email', 'admin@kampus.ac.id')->firstOrFail());

        $this->get('/dashboard/mahasiswa')
            ->assertOk()
            ->assertSee('Rizky Pratama');

        $this->get('/dashboard/nilai')
            ->assertOk()
            ->assertSee('IF303');

        $this->get('/dashboard/presensi')
            ->assertOk()
            ->assertSee('Izin');

        $this->get('/dashboard/pengelola')
            ->assertOk()
            ->assertSee('Admin Akademik');
    }
}
