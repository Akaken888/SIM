<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Default school profile; edit it afterwards in "Pengaturan Sekolah".
 */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'school_name' => 'SMA Negeri Contoh',
            'school_npsn' => '12345678',
            'school_address' => 'Jl. Pendidikan No. 1',
            'school_city' => 'Bandung',
            'school_phone' => '022-1234567',
            'school_email' => 'info@sma-contoh.sch.id',
            'principal_name' => 'Drs. Ahmad Suryadi, M.Pd.',
            'principal_nip' => '196805121994031005',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
