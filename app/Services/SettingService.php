<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{

    public function all()
    {
        return Cache::remember('app_settings', now()->addDay(), function () {
            return Setting::pluck('value', 'key');
        });
    }


    public function get($key, $default = null)
    {
        $settings = $this->all();
        return collect($settings)->get($key, $default);
    }

    public function update(array $data)
    {
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Cache::forget('app_settings');
    }
    

}