<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\VerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'country',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function cvs()
    {
        return $this->hasMany(Cv::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->latest();
    }

    public function currentPlan()
    {
        $subscription = $this->activeSubscription;
        if ($subscription) {
            return $subscription->plan;
        }
        return Plan::where('slug', 'gratuito')->first();
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function todayDownloads()
    {
        return $this->downloads()->whereDate('downloaded_at', today())->count();
    }

    public function cvAnalyses()
    {
        return $this->hasMany(CvAnalysis::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function todayAnalysesCount(): int
    {
        return $this->cvAnalyses()
            ->whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
