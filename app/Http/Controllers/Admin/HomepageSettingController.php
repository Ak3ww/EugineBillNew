<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Settings\HomepageSettings;
use App\Models\HomepageMedia;
use Illuminate\Http\Request;

class HomepageSettingController extends Controller
{
    /**
     * Display the homepage content editor.
     */
    public function index(HomepageSettings $settings)
    {
        $media = HomepageMedia::firstOrCreate(['label' => 'homepage']);
        $packages = \App\Models\Package::where('is_active', true)->orderBy('price')->get();

        return view('admin.settings.homepage', [
            'settings' => $settings,
            'media' => $media,
            'availablePackages' => $packages,
        ]);
    }

    /**
     * Save draft — does NOT update the public landing page.
     */
    public function update(Request $request, HomepageSettings $settings)
    {
        // Hero
        $settings->hero_title = $request->input('hero_title', $settings->hero_title);
        $settings->hero_subtitle = $request->input('hero_subtitle', $settings->hero_subtitle);
        $settings->hero_description = $request->input('hero_description', $settings->hero_description);
        $settings->cta_primary_label = $request->input('cta_primary_label', $settings->cta_primary_label);
        $settings->cta_secondary_label = $request->input('cta_secondary_label', $settings->cta_secondary_label);

        // About
        $settings->about_title = $request->input('about_title', $settings->about_title);
        $settings->about_description = $request->input('about_description', $settings->about_description);

        // Contact
        $settings->contact_address = $request->input('contact_address', $settings->contact_address);
        $settings->contact_phone = $request->input('contact_phone', $settings->contact_phone);
        $settings->contact_email = $request->input('contact_email', $settings->contact_email);
        $settings->contact_whatsapp = $request->input('contact_whatsapp', $settings->contact_whatsapp);

        // Testimonials (dynamic list from form)
        if ($request->has('testimonials')) {
            $testimonials = [];
            $names = $request->input('testimonials.name', []);
            $packages = $request->input('testimonials.packageName', []);
            $quotes = $request->input('testimonials.quote', []);

            foreach ($names as $i => $name) {
                if (!empty(trim($name))) {
                    $pkgName = $packages[$i] ?? '';
                    if ($pkgName === 'custom' && $request->has("testimonials.customPackage.$i")) {
                        $pkgName = $request->input("testimonials.customPackage.$i");
                    }

                    $testimonials[] = [
                        'name' => trim($name),
                        'packageName' => trim($pkgName),
                        'quote' => trim($quotes[$i] ?? ''),
                    ];
                }
            }
            $settings->testimonials = $testimonials;
        }

        // Section visibility
        $sections = ['hero', 'logo-carousel', 'pricing', 'testimonials', 'about', 'contact'];
        $visibility = [];
        foreach ($sections as $section) {
            $visibility[$section] = $request->boolean("visibility_{$section}", true);
        }
        $settings->section_visibility = $visibility;

        // Mark as published if requested, otherwise save as draft
        $settings->is_published = $request->has('publish_now') ? true : false;
        $settings->save();

        $message = $settings->is_published 
            ? 'Konten berhasil dipublikasikan ke Landing Page!' 
            : 'Draft konten berhasil disimpan! Klik "Publish" untuk menerapkan ke landing page.';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Publish — marks content as published so the landing page reads it.
     */
    public function publish(Request $request, HomepageSettings $settings)
    {
        // Save any pending changes first
        $this->update($request, $settings);

        // Mark as published
        $settings->is_published = true;
        $settings->save();

        return redirect()->back()->with('success', 'Konten berhasil dipublish! Landing page sekarang menampilkan versi terbaru.');
    }

    /**
     * Preview — renders the landing page with current draft data.
     */
    public function preview(HomepageSettings $settings)
    {
        $content = $this->settingsToArray($settings);

        return view('welcome', [
            'content' => $content,
            'homepage' => $content, // For legacy support
            'isPreview' => true,
        ]);
    }

    /**
     * Upload image — handles logo and hero images via Spatie Media Library.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'collection' => 'required|in:logo,hero_light,hero_dark',
        ]);

        $media = HomepageMedia::firstOrCreate(['label' => 'homepage']);

        $uploaded = $media
            ->addMediaFromRequest('image')
            ->toMediaCollection($request->input('collection'));

        return response()->json([
            'success' => true,
            'url' => $uploaded->getUrl(),
            'preview' => $uploaded->getUrl('preview'),
        ]);
    }

    /**
     * Reorder sections via AJAX.
     */
    public function reorder(Request $request, HomepageSettings $settings)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        $settings->section_order = $request->input('order');
        $settings->save();

        return response()->json(['success' => true]);
    }

    /**
     * Convert settings to array for blade/react consumption.
     */
    private function settingsToArray(HomepageSettings $settings): array
    {
        return [
            'hero_title' => $settings->hero_title,
            'hero_subtitle' => $settings->hero_subtitle,
            'hero_description' => $settings->hero_description,
            'cta_primary_label' => $settings->cta_primary_label,
            'cta_secondary_label' => $settings->cta_secondary_label,
            'hero_badge' => $settings->hero_badge,
            'about_title' => $settings->about_title,
            'about_description' => $settings->about_description,
            'contact_address' => $settings->contact_address,
            'contact_phone' => $settings->contact_phone,
            'contact_email' => $settings->contact_email,
            'contact_whatsapp' => $settings->contact_whatsapp,
            'testimonials' => $settings->testimonials,
            'section_visibility' => $settings->section_visibility,
            'section_order' => $settings->section_order,
            'logo_path' => $settings->logo_path,
            'hero_image_light' => $settings->hero_image_light,
            'hero_image_dark' => $settings->hero_image_dark,
            'is_published' => $settings->is_published,
        ];
    }
}
