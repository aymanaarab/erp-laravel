<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'nullable|string|max:255',
            'app_logo' => 'nullable|image|max:2048',
            'currency' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:10',
        ]);

        foreach ($validated as $key => $value) {
            if (!is_null($value)) {
                setting([$key => $value])->save();
            }
        }

        $this->logActivity('updated', 'settings', 0, null, $validated);

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}
