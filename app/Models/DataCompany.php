<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataCompany extends Model
{
    protected $table = 'data_company';

    protected $fillable = [
        'perizinan',
        'whatsapp_utama',
        'whatsapp_booking_paket',
    ];

    protected $hidden = [
        'perizinan',
    ];

    public static function singleton(): self
    {
        return static::query()->firstOrCreate([]);
    }

    public function whatsappLink(?string $message = null): string
    {
        return $this->buildWhatsappUrl($this->whatsapp_utama, $message);
    }

    public function whatsappBookingLink(?string $message = null): string
    {
        return $this->buildWhatsappUrl($this->whatsapp_booking_paket, $message);
    }

    private function buildWhatsappUrl(?string $number, ?string $message = null): string
    {
        $digits = $this->normalizeWhatsappNumber($number);

        if (! $digits) {
            return '#';
        }

        $url = 'https://wa.me/' . $digits;

        if ($message !== null && $message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }

        return $url;
    }

    private function normalizeWhatsappNumber(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        if (! str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }
}
