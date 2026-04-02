<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class HomepageSettings extends Settings
{
    // Hero Section
    public ?string $hero_title;
    public ?string $hero_subtitle;
    public ?string $hero_description;
    public ?string $cta_primary_label;
    public ?string $cta_secondary_label;
    public ?string $hero_badge;

    // About Section
    public ?string $about_title;
    public ?string $about_description;

    // Contact Section
    public ?string $contact_address;
    public ?string $contact_phone;
    public ?string $contact_email;
    public ?string $contact_whatsapp;

    // Testimonials (stored as JSON array)
    public array $testimonials;

    // Section visibility toggles
    public array $section_visibility;

    // Section display order
    public array $section_order;

    // Media paths (stored as strings, actual files via Spatie Media Library)
    public string $logo_path;
    public string $hero_image_light;
    public string $hero_image_dark;

    // Draft/Publish status
    public bool $is_published;

    public static function group(): string
    {
        return 'homepage';
    }
}
