<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = static::find($key);
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Dapatkan URL Iframe Google Maps yang telah dibersihkan (Anti-404)
     */
    public static function getMapEmbedUrl(): string
    {
        $raw = static::get('maps_embed');
        if ($raw) {
            $raw = trim($raw);
            // Ekstrak URL jika pengguna menempelkan seluruh kode <iframe>...</iframe>
            if (preg_match('/src=["\']([^"\']+)["\']/i', $raw, $matches)) {
                return $matches[1];
            }
            // Jika sudah berupa link langsung
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                return $raw;
            }
        }

        // Fallback koordinat geografis Arpusda Wonosobo
        $lat = static::get('latitude', '-7.359811637411016');
        $lng = static::get('longitude', '109.90157450674413');
        return "https://maps.google.com/maps?q={$lat},{$lng}&hl=id&z=17&output=embed";
    }

    /**
     * Dapatkan Konfigurasi Jam Operasional Layanan
     */
    public static function getOperatingHours(): array
    {
        $default = [
            'Senin' => ['buka' => '08:00', 'tutup' => '16:00', 'is_tutup' => false],
            'Selasa' => ['buka' => '08:00', 'tutup' => '16:00', 'is_tutup' => false],
            'Rabu' => ['buka' => '08:00', 'tutup' => '16:00', 'is_tutup' => false],
            'Kamis' => ['buka' => '08:00', 'tutup' => '16:00', 'is_tutup' => false],
            'Jumat' => ['buka' => '07:00', 'tutup' => '11:00', 'is_tutup' => false],
            'Sabtu' => ['buka' => '09:00', 'tutup' => '12:00', 'is_tutup' => false],
            'Minggu' => ['buka' => '09:00', 'tutup' => '12:00', 'is_tutup' => false],
        ];

        $raw = static::get('operating_hours');
        if (!$raw) {
            return $default;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? array_merge($default, $decoded) : $default;
    }
}
