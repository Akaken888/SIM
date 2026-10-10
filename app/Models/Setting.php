<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Key/value store for the school profile and application settings.
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    use Auditable;

    private const CACHE_KEY = 'settings';

    /**
     * The school profile keys with their Indonesian labels.
     *
     * @var array<string, string>
     */
    public const SCHOOL_PROFILE = [
        'school_name' => 'Nama Sekolah',
        'school_npsn' => 'NPSN',
        'school_address' => 'Alamat',
        'school_city' => 'Kota/Kabupaten',
        'school_phone' => 'Telepon',
        'school_email' => 'Email Sekolah',
        'principal_name' => 'Nama Kepala Sekolah',
        'principal_nip' => 'NIP Kepala Sekolah',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Read a setting value (cached).
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $settings = Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => static::query()->pluck('value', 'key')->all(),
        );

        return $settings[$key] ?? $default;
    }

    /**
     * Create or update a setting value.
     */
    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * The school name, used in the layout header and documents.
     */
    public static function schoolName(): string
    {
        return static::get('school_name') ?: config('app.name');
    }
}
