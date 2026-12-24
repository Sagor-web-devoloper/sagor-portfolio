<?php
namespace App\Support;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Settings
{
    public const KEYS = [
        'site_name','owner_name','tagline','hero_title','hero_subtitle','about_text','photo',
        'whatsapp','email','phone','location','facebook','linkedin','github','fiverr','telegram',
        'offer_banner_enabled','offer_banner_text','analytics_id','right_click_protection',
        'years_experience','projects_done','happy_clients','cv_file',
        // SEO settings (edited on the same admin settings page)
        'meta_title','meta_description',
    ];

    public static function all(): array
    {
        try {
            if (!Schema::hasTable('settings')) return [];
            return Cache::rememberForever('settings.all', fn () => Setting::pluck('value', 'key')->all());
        } catch (\Throwable) {
            return [];
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = static::all()[$key] ?? null;
        return ($value === null || $value === '') ? $default : $value;
    }

    public static function set(string $key, ?string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings.all');
    }

    public static function flush(): void { Cache::forget('settings.all'); }
}
