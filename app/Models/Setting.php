<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'description',
    ];

    private static ?array $cache = null;

    public static function get($key, $default = null)
    {
        if (!self::tableAvailable()) {
            return $default;
        }

        if (self::$cache === null) {
            self::$cache = self::query()
                ->get(['key', 'value'])
                ->pluck('value', 'key')
                ->toArray();
        }

        return array_key_exists($key, self::$cache) ? self::$cache[$key] : $default;
    }

    public static function set($key, $value)
    {
        if (!self::tableAvailable()) {
            return null;
        }

        $record = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        if (self::$cache !== null) {
            self::$cache[$key] = (string) $value;
        }

        return $record;
    }

    public static function resetCache(): void
    {
        self::$cache = null;
    }

    private static function tableAvailable(): bool
    {
        try {
            return Schema::hasTable('settings');
        } catch (QueryException) {
            return false;
        }
    }
}
