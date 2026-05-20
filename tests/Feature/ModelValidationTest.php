<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Dokumentasi;
use App\Models\Faq;
use App\Models\Paket;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ModelValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dokumentasi_model_validation_runs_on_create(): void
    {
        $this->expectException(ValidationException::class);

        Dokumentasi::create([
            'judul' => 'Rumah Minimalis',
            'lokasi' => 'Bandung Barat',
            'tanggal_proyek' => '2026-04-13',
            'status' => 'invalid_status',
        ]);
    }

    public function test_faq_model_validation_runs_on_create_with_duplicate_urutan(): void
    {
        Faq::create([
            'pertanyaan' => 'Berapa lama proses pembangunan?',
            'jawaban' => 'Durasi bergantung pada skala proyek dan kebutuhan teknis.',
            'urutan' => 2,
        ]);

        $this->expectException(ValidationException::class);

        Faq::create([
            'pertanyaan' => 'Apakah melayani area luar kota?',
            'jawaban' => 'Ya, kami melayani proyek luar kota sesuai kesepakatan.',
            'urutan' => 2,
        ]);
    }

    public function test_paket_model_validation_runs_on_update(): void
    {
        $paket = Paket::create([
            'nama' => 'Paket Konstruksi Standard',
            'deskripsi' => 'Paket untuk kebutuhan konstruksi skala menengah.',
            'harga' => 1500000,
            'kategori' => 'jasa_konstruksi',
        ]);

        $this->expectException(ValidationException::class);

        $paket->update([
            'harga' => -1,
        ]);
    }

    public function test_testimonial_model_validation_runs_on_create(): void
    {
        $this->expectException(ValidationException::class);

        Testimonial::create([
            'nama_client' => 'Andi Saputra',
            'pesan' => 'Pelayanan sangat baik dan tepat waktu untuk proyek kami.',
            'rating' => 6,
        ]);
    }

    public function test_booking_model_validation_requires_plus_62_whatsapp_format(): void
    {
        $this->expectException(ValidationException::class);

        Booking::create([
            'nama' => 'Budi Santoso',
            'perusahaan' => 'CV Maju Jaya',
            'alamat' => 'Jl. Merdeka No. 1, Probolinggo',
            'tanggal_booking' => '2026-04-20',
            'durasi' => '3 hari',
            'nama_produk_jasa' => 'Pengecoran Pondasi',
            'harga' => 3500000,
            'nomer_whatsapp' => '+62',
        ]);
    }
}
