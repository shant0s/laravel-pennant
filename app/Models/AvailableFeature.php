<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailableFeature extends Model
{
    protected $table = 'available_features';

    protected $fillable = ['feature_name', 'organization_ids', 'user_ids', 'company_ids', 'is_active'];

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_ids'          => 'array',
            'organization_ids'  => 'array',
            'company_ids'       => 'array',
            'is_active'         => 'boolean',
        ];
    }
}
