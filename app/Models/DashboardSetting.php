<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardSetting extends Model
{
    protected $fillable = [
        'logo_light_path',
        'logo_dark_path',
        'favicon_path',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }
}
