<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanMpPrice extends Model
{
    protected $table = 'plan_mp_prices';

    protected $fillable = ['plan_id', 'price', 'currency'];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
