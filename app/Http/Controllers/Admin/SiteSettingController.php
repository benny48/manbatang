<?php

// app/Http/Controllers/Admin/SiteSettingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class SiteSettingController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::firstOrFail();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name'        => ['required', 'string', 'max:255'],
            'school_short_name'  => ['nullable', 'string', 'max:100'],
            'address'            => ['nullable', 'string'],
            'vision'             => ['nullable', 'string'],
            'mission'            => ['nullable', 'string'],
            'schedule_info'      => ['nullable', 'string'],
            'ppdb_info'          => ['nullable', 'string'],
            'ppdb_whatsapp'      => ['nullable', 'string', 'max:20'],
            'ppdb_form_url'      => ['nullable', 'url'],
            'school_icon'        => ['nullable', 'image', 'max:2048'], // <— icon
        ]);

        $setting = SiteSetting::first() ?? new SiteSetting();

        // isi teks biasa
        $setting->school_name       = $data['school_name'];
        $setting->school_short_name = $data['school_short_name'] ?? null;
        $setting->address           = $data['address'] ?? null;
        $setting->vision            = $data['vision'] ?? null;
        $setting->mission           = $data['mission'] ?? null;
        $setting->schedule_info     = $data['schedule_info'] ?? null;
        $setting->ppdb_info         = $data['ppdb_info'] ?? null;
        $setting->ppdb_whatsapp     = $data['ppdb_whatsapp'] ?? null;
        $setting->ppdb_form_url     = $data['ppdb_form_url'] ?? null;

        // upload icon kalau ada
        if ($request->hasFile('school_icon')) {
            // hapus icon lama kalau ada
            if ($setting->school_icon_path) {
                Storage::disk('public')->delete($setting->school_icon_path);
            }

            $path = $request->file('school_icon')->store('school-icons', 'public');
            $setting->school_icon_path = $path;
        }

        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan madrasah berhasil disimpan.');
    }

}
