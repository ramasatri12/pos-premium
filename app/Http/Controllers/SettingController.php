<?php

namespace App\Http\Controllers;

use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        return view('settings.index');
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);
        
        $this->settingService->update($data);

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}