<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Registration;
use Illuminate\Support\Str;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',      // <-- Tambahkan ini
        'nama_instansi',     // <-- Tambahkan ini
        'booth_number',      // <-- Tambahkan ini
        'tipe_instansi',     // <-- Tambahkan ini
        'phone_instansi',    // <-- Tambahkan ini
        'whatsapp',          // <-- Tambahkan ini
        'jabatan',           // <-- Tambahkan ini
        'alamat',            // <-- Tambahkan ini
        'tanda_tangan',      // <-- Tambahkan ini
        'description',
        'logo_path',
        'document_path',
        'website',
        'linkedin',
        'instagram',
        'facebook',
        'youtube_link',
        'document_link',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Relasi untuk mengambil daftar peserta (attendees) yang telah di-scan oleh exhibitor.
     */
    public function attendees()
    {
        return $this->belongsToMany(User::class, 'exhibitor_attendee', 'exhibitor_id', 'attendee_id')
            ->withTimestamps();
    }

    /**
     * Relasi untuk mengambil daftar exhibitor yang telah dikunjungi oleh peserta.
     */
    public function visitedExhibitors()
    {
        return $this->belongsToMany(User::class, 'exhibitor_attendee', 'attendee_id', 'exhibitor_id')
            ->withTimestamps();
    }

    public function favoritedExhibitors()
    {
        return $this->belongsToMany(User::class, 'favorite_exhibitors', 'user_id', 'exhibitor_id')
            ->withPivot('rating', 'is_loved') // <-- TAMBAHKAN INI
            ->withTimestamps();
    }
}
