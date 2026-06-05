<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'CMS', 'group' => 'company'],
            ['key' => 'company_address', 'value' => 'Jl. Jenderal Sudirman No. 123, Jakarta', 'group' => 'company'],
            ['key' => 'company_phone', 'value' => '08123456789', 'group' => 'company'],
            ['key' => 'company_email', 'value' => 'info@cms.local', 'group' => 'company'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
