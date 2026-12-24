<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Concerns\RendersViews;
use App\Http\Controllers\Controller;
use App\Support\Settings;
use Illuminate\Http\Request;
class SettingsController extends Controller
{
    use RendersViews;
    public function index()
    {
        return $this->renderView('admin.settings', [
            'settings' => Settings::all(),
            'keys' => Settings::KEYS,
        ]);
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ]);
        foreach ($data['settings'] as $key => $value) {
            if (in_array($key, Settings::KEYS, true)) {
                Settings::set($key, $value === null ? null : (string) $value);
            }
        }
        // Checkbox-style toggles absent from the form mean "off".
        foreach (['offer_banner_enabled', 'right_click_protection'] as $toggle) {
            if (!array_key_exists($toggle, $data['settings'])) Settings::set($toggle, '0');
        }
        return back()->with('success', 'Settings saved.');
    }
}
