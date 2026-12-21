<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller {
    private const FIELDS = ['restaurant_name','tagline','phone','email','address','opening_hours','tax_percent','years_experience','facebook','instagram','twitter','map_embed_url'];

    public function edit() {
        return view('admin.settings', ['values' => Setting::pluck('value', 'key')->all()]);
    }

    public function update(Request $request) {
        $data = $request->validate([
            'restaurant_name' => 'required|string|max:80', 'tagline' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30', 'email' => 'nullable|email|max:150', 'address' => 'nullable|string|max:255',
            'opening_hours' => 'nullable|string|max:150', 'tax_percent' => 'required|numeric|min:0|max:50',
            'years_experience' => 'nullable|integer|min:0|max:200',
            'facebook' => 'nullable|url|max:255', 'instagram' => 'nullable|url|max:255', 'twitter' => 'nullable|url|max:255',
            'map_embed_url' => 'nullable|url|max:600',
        ]);
        foreach (self::FIELDS as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null]);
        }
        return back()->with('success', 'Settings saved.');
    }
}
