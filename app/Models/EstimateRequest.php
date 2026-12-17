<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class EstimateRequest extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'service',
        'project_location',
        'preferred_contact',
        'description',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
