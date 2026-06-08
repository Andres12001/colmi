<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'name', 'slug', 'thumbnail', 'is_premium', 'price', 'description', 'color_primary', 'color_secondary',
    ];

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function cvs()
    {
        return $this->hasMany(Cv::class);
    }
}
