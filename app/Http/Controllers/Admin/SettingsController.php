<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSystemSettingRequest;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Afficher les paramètres globaux du système AGED.
     */
    public function index(Request $request): View
    {
        $settings = SystemSetting::instance();

        return view('dashboards.admin.settings', compact('settings'));
    }

    /**
     * Mettre à jour les paramètres globaux du système AGED.
     */
    public function update(UpdateSystemSettingRequest $request): RedirectResponse
    {
        $settings = SystemSetting::instance();

        $settings->update($request->validated());

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Les paramètres du système ont été mis à jour avec succès.');
    }
}
