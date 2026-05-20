<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Dokumentasi extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'gambar',
        'lokasi',
        'tanggal_proyek',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::saving(function (self $dokumentasi): void {
            $validator = Validator::make(
                $dokumentasi->attributesToArray(),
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
            'judul' => ['required', 'string', 'min:5', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['nullable', 'string'],
            'lokasi' => [
                'required',
                'string',
                'max:80',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value)) {
                        return;
                    }

                    if (str_word_count(trim($value)) > 8) {
                        $fail('Lokasi maksimal 8 kata agar tetap ringkas.');
                    }
                },
            ],
            'tanggal_proyek' => ['required', 'date'],
            'status' => ['required', 'string', 'in:perencanaan,dalam_pengerjaan,selesai'],
        ];
    }

    public static function validationMessages(): array
    {
        return [
            'judul.min' => 'Judul minimal 5 karakter.',
            'status.in' => 'Status dokumentasi tidak valid.',
        ];
    }

    protected function casts(): array
    {
        return [
            'tanggal_proyek' => 'date',
        ];
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }
}
