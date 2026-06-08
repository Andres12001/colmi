<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvAnalysis extends Model
{
    protected $table = 'cv_analyses';

    protected $fillable = [
        'user_id', 'file_path', 'original_filename', 'score', 'feedback', 'suggestions', 'status', 'analysis_data',
    ];

    protected function casts(): array
    {
        return [
            'feedback' => 'array',
            'suggestions' => 'array',
            'analysis_data' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
