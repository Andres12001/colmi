<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvEducation extends Model
{
    protected $table = 'cv_educations';

    protected $fillable = [
        'cv_id', 'institution', 'degree', 'field', 'start_date', 'end_date', 'is_current', 'description', 'order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}
