<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Booking extends Model
{
    protected $fillable = [
        'nama',
        'perusahaan',
        'alamat',
        'tanggal_booking',
        'durasi',
        'nama_produk_jasa',
        'harga',
        'nomer_whatsapp',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $booking): void {
            $validator = Validator::make(
                $booking->attributesToArray(),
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
            'nama' => ['required', 'string', 'min:3', 'max:120'],
            'perusahaan' => ['nullable', 'string', 'max:120'],
            'alamat' => ['required', 'string', 'max:500'],
            'tanggal_booking' => ['required', 'date'],
            'durasi' => ['required', 'string', 'max:100'],
            'nama_produk_jasa' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0'],
            'nomer_whatsapp' => ['required', 'regex:/^\+62[0-9]{8,15}$/'],
        ];
    }

    public static function validationMessages(): array
    {
        return [
            'nomer_whatsapp.regex' => 'Nomor WhatsApp harus diawali +62 diikuti 8-15 digit angka.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga minimal 0.',
        ];
    }

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'date',
            'harga' => 'decimal:2',
        ];
    }

    public function setNomerWhatsappAttribute(string $value): void
    {
        $digits = preg_replace('/\D+/', '', $value);

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        $digits = ltrim($digits, '0');

        $this->attributes['nomer_whatsapp'] = '+62' . $digits;
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    public function getWhatsappLinkAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->nomer_whatsapp);

        if (str_starts_with($digits, '0')) {
            $digits = '62' . ltrim($digits, '0');
        }

        return 'https://wa.me/' . $digits;
    }
}
