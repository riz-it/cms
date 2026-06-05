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
        $companyInfo = $this->settingService->getCompanyInfo();
        return view('settings.index', compact('companyInfo'));
    }

    public function updateCompany(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required',
            'company_address' => 'required',
            'company_phone' => 'required',
            'company_email' => 'required|email',
        ]);

        $this->settingService->updateSettings($data, 'company');

        return redirect()->back()->with('success', 'Company information updated successfully');
    }
}
