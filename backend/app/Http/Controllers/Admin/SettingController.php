<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $logo = Setting::getSetting('platform_logo');
        return view('admin.settings.index', compact('logo'));
    }

    public function updateLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            $oldLogo = Setting::getSetting('platform_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Store new logo
            $path = $request->file('logo')->store('settings', 'public');
            
            // Save to database
            Setting::updateSetting('platform_logo', $path);

            return redirect()->back()->with('success', 'Logo mis à jour avec succès');
        }

        return redirect()->back()->with('error', 'Une erreur est survenue lors du téléchargement');
    }
}
