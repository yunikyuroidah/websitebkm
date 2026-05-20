<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role_id',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'role_id' => 'integer',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['password'] = preg_match('/^[a-f0-9]{40}$/i', $value)
            ? strtolower($value)
            : sha1($value);
    }

    public function pakets()
    {
        return $this->hasMany(Paket::class);
    }

    public function dokumentasis()
    {
        return $this->hasMany(Dokumentasi::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
