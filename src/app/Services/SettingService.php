<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingService
{
    public function getAllSettings(): Collection
    {
        return Setting::all();
    }

    public function getSettingsByGroup(string $group): Collection
    {
        return Setting::where('group', $group)->get();
    }

    public function updateSettings(array $settings, string $group = 'general')
    {
        foreach ($settings as $key => $value) {
            Setting::updateSetting($key, $value, $group);
        }
    }

    public function getCompanyInfo(): array
    {
        return [
            'company_name' => Setting::getValue('company_name'),
            'company_address' => Setting::getValue('company_address'),
            'company_phone' => Setting::getValue('company_phone'),
            'company_email' => Setting::getValue('company_email'),
        ];
    }
}
