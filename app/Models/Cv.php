<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cv extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'template_id', 'title', 'personal_info', 'summary', 'status',
    ];

    protected function casts(): array
    {
        return [
            'personal_info' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function experiences()
    {
        return $this->hasMany(CvExperience::class)->orderBy('order');
    }

    public function educations()
    {
        return $this->hasMany(CvEducation::class)->orderBy('order');
    }

    public function skills()
    {
        return $this->hasMany(CvSkill::class)->orderBy('order');
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }
}
