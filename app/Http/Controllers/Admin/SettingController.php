<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const KEYS = [
        'business_name',
        'business_email',
        'business_phone',
        'business_address',
        'operational_hours',
        'cancellation_deadline_days',
        'default_refund_percentage',
    ];

    public function edit(): View
    {
        $settings = collect(self::KEYS)
            ->mapWithKeys(fn (string $key) => [$key => Setting::get($key, '')])
            ->all();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'business_email' => ['required', 'email', 'max:190'],
            'business_phone' => ['required', 'string', 'max:30'],
            'business_address' => ['required', 'string', 'max:255'],
            'operational_hours' => ['required', 'string', 'max:60'],
            'cancellation_deadline_days' => ['required', 'integer', 'min:0', 'max:30'],
            'default_refund_percentage' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, (string) $value, $request->user()->id);
        }

        Activity::log('settings.update', 'Setting', null, ['keys' => array_keys($validated)]);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
