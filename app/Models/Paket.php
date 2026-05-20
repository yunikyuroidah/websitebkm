<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Paket extends Model
{
    public const KATEGORI_LABELS = [
        'kontraktor_cut_fill' => 'Kontraktor Cut & Fill',
        'bangunan' => 'Bangunan',
        'rental_alat' => 'Rental Alat',
    ];

    protected $fillable = [
        'user_id',
        'nama',
        'deskripsi',
        'harga',
        'kategori',
        'gambar',
        'is_active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::saving(function (self $paket): void {
            $validator = Validator::make(
                $paket->attributesToArray(),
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
            'nama' => ['required', 'string', 'min:3', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kategori' => ['required', 'string', 'in:kontraktor_cut_fill,bangunan,rental_alat'],
            'gambar' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public static function validationMessages(): array
    {
        return [
            'harga.numeric' => 'Harga harus berupa angka.',
            'kategori.in' => 'Kategori paket tidak valid.',
        ];
    }

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'is_active' => 'boolean',
            'tahun' => 'integer',
        ];
    }

    public function scopeCutFill($query)
    {
        return $query->where('kategori', 'kontraktor_cut_fill');
    }

    public function scopeBangunan($query)
    {
        return $query->where('kategori', 'bangunan');
    }

    public function scopeRentalAlat($query)
    {
        return $query->where('kategori', 'rental_alat');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? $this->kategori;
    }

    public function getFormattedHargaAttribute(): string
    {
        $formatted = 'Rp ' . number_format($this->harga, 0, ',', '.');

        if (!empty($this->satuan)) {
            $formatted .= ' ' . $this->satuan;
        }

        return $formatted;
    }
}
