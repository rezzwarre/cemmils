<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = [
            'shipping_fee' => Setting::getValue('shipping_fee', '8000'),
            'whatsapp_number' => Setting::getValue('whatsapp_number', '6281234567890'),
            'whatsapp_hours' => Setting::getValue('whatsapp_hours', 'Setiap hari, 08.00 - 21.00 WIB'),
            'store_address' => Setting::getValue('store_address', ''),
            'bank_accounts' => Setting::getValue('bank_accounts', ''),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_fee' => ['required', 'integer', 'min:0', 'max:500000'],
            'whatsapp_number' => ['required', 'string', 'regex:/^62[0-9]{8,14}$/'],
            'whatsapp_hours' => ['required', 'string', 'max:120'],
            'store_address' => ['required', 'string', 'max:500'],
            'bank_accounts' => ['required', 'string', 'max:1000'],
        ], [
            'whatsapp_number.regex' => 'Format nomor WhatsApp harus diawali 62 (contoh: 6281234567890).',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, (string) $value);
        }

        return back()->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
