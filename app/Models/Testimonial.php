<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'nama_client',
        'jabatan',
        'perusahaan',
        'pesan',
        'rating',
        'gambar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::saving(function (self $testimonial): void {
            $validator = Validator::make(
                $testimonial->attributesToArray(),
                self::validationRules(),
                self::validationMessages()
            );

            if ($validator->fails()) {
                throw ValidationException::withMessages($validator->errors()->toArray());
            }
        });
    }

    public static function validationRules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'nama_client' => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'perusahaan' => ['nullable', 'string', 'max:120'],
            'pesan' => ['required', 'string', 'min:10', 'max:1200'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'gambar' => ['nullable', 'string'],
        ];
    }

    public static function validationMessages(): array
    {
        return [
            'pesan.min' => 'Pesan testimonial minimal 10 karakter.',
            'rating.between' => 'Rating harus di antara 1 sampai 5.',
        ];
    }

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }
}
