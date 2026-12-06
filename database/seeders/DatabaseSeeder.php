<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            SettingSeeder::class,
            MasterDataSeeder::class,
            SiswaGuruSeeder::class,
            AbsensiSeeder::class,
            KeuanganSeeder::class,
            TagihanPembayaranSeeder::class,
            JadwalSeeder::class,
            NilaiSiswaSeeder::class,
            MateriTugasSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call(DemoUserSeeder::class);
        }
    }
}
