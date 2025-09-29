<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\User;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'name',
        'email',
        'phone_number',
        'data', // <-- 'data' tetap ada untuk field kustom
        'checked_in_at',
        'attendance_type',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'data' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($registration) {
            $registration->uuid = Str::uuid();
        });
    }
}
