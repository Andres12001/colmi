<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['user_id', 'subject', 'message', 'status', 'last_reply_at'];

    protected $casts = [
        'last_reply_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(TicketReply::class)->oldest();
    }

    public function latestReply()
    {
        return $this->hasOne(TicketReply::class)->latest();
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isAnswered(): bool
    {
        return $this->status === 'answered';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }
}
