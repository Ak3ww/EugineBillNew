<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class HomepageMedia extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'homepage_media';

    protected $fillable = ['label'];

    /**
     * Define media collections for homepage assets.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile();

        $this->addMediaCollection('hero_light')
            ->singleFile();

        $this->addMediaCollection('hero_dark')
            ->singleFile();
    }

    /**
     * Define conversions (auto-optimize uploaded images).
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->nonQueued();

        $this->addMediaConversion('preview')
            ->width(800)
            ->nonQueued();
    }
}
