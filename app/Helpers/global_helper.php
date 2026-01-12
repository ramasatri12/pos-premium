<?php

use App\Services\SettingService;

if (!function_exists('settings')) {
    function settings($key = null, $default = null)
    {
        $service = app(SettingService::class);

        if (is_null($key)) {
            return $service;
        }

        return $service->get($key, $default);
    }
}