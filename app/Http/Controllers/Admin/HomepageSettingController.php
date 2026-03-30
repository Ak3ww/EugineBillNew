<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomepageSettingController extends Controller
{
    /**
     * Display the homepage editor
     */
    public function index()
    {
        // Fetch all settings in the 'homepage' group
        $settings = AppSetting::getByGroup('homepage');
        
        // Define default values if settings don't exist yet
        $defaults = [
            'homepage_hero_h1' => 'KONEKTIVITAS TANPA BATAS',
            'homepage_hero_desc' => 'Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical untuk bisnis dan hunian Anda.',
            'homepage_tagline' => 'IT and Network Solution',
            'homepage_cta_primary' => 'Lihat Paket Internet',
            'homepage_cta_secondary' => 'Lacak Pesanan',
            'homepage_testimony_name_1' => 'Andi Wijaya',
            'homepage_testimony_text_1' => 'Internet paling stabil yang pernah saya gunakan untuk WFH. Pelayanan teknisinya sangat cepat!',
            'homepage_testimony_name_2' => 'Siska Pratama',
            'homepage_testimony_text_2' => 'Sangat membantu bisnis cafe saya. Tidak pernah lag saat banyak pelanggan yang konek wifi.',
            'homepage_testimony_name_3' => 'Rizky Ramadhan',
            'homepage_testimony_text_3' => 'Pemasangannya rapi dan profesional. Speed sesuai dengan paket yang dijanjikan. Mantap!',
        ];

        // Merge defaults with existing settings
        foreach ($defaults as $key => $value) {
            if (!isset($settings[$key])) {
                $settings[$key] = $value;
            }
        }

        return view('admin.settings.homepage', compact('settings'));
    }

    /**
     * Update the homepage content
     */
    public function update(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            AppSetting::setValue($key, $value, 'homepage');
            
            // Clear cache for this specific setting
            Cache::forget("app_setting_{$key}");
        }

        return redirect()->back()->with('success', 'Konten Beranda berhasil diperbarui! Visual Anda sekarang Sinkron.');
    }
}
