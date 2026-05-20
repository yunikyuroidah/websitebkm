<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Paket;
use App\Models\Dokumentasi;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clear tables that the seeder will recreate to keep seeding idempotent
        Paket::query()->delete();
        Dokumentasi::query()->delete();
        Testimonial::query()->delete();
        Faq::query()->delete();

        $roles = ['Admin', 'SuperAdmin', 'TeamIT', 'CustomerService', 'Dokumenter'];
        foreach ($roles as $roleName) {
            Role::updateOrCreate(['name' => $roleName], ['name' => $roleName]);
        }

        $adminRoleId = Role::where('name', 'Admin')->value('id');

        // ===== ADMIN USER =====
        $admin = User::updateOrCreate(
            ['email' => 'admin@bkm.co.id'],
            [
                'name' => 'Administrator',
                'role_id' => $adminRoleId,
                'password' => sha1('password'),
            ]
        );

        // ===== 90 PAKET LAYANAN =====
        $cutFillNames = [
            'Cut & Fill Perumahan Probolinggo',
            'Land Clearing Kawasan Industri',
            'Galian & Timbunan Jalan Akses',
            'Perataan Lahan Gudang',
            'Galian Basement Perkantoran',
            'Timbunan Jalan Tol',
            'Cut & Fill Kawasan Perkantoran',
            'Galian Saluran Drainase',
            'Pengerukan Kolam Retensi',
            'Pemadatan Lahan Parkir',
            'Cut & Fill Proyek Irigasi',
            'Land Clearing Lahan Pertanian',
            'Galian Pondasi Gedung',
            'Timbunan Area Terminal',
            'Cut & Fill Proyek Tambak',
            'Pengerukan Sungai',
            'Pembentukan Kontur Lahan',
            'Cut & Fill Jalan Lingkungan',
            'Galian Pipa Utilitas',
            'Timbunan Area Gudang',
            'Cut & Fill Perkebunan',
            'Pengerukan Embung',
            'Galian & Timbunan Site Workshop',
            'Perataan Lahan Terminal',
            'Cut & Fill Pembangunan Perumahan',
            'Perataan Lahan Pabrik',
            'Cut & Fill Lapangan',
            'Galian & Timbunan Saluran Irigasi',
            'Land Clearing Jalur Logistik',
            'Cut & Fill Kawasan Wisata',
        ];

        $bangunanNames = [
            'Pembangunan Jembatan Beton',
            'Konstruksi Jembatan Rangka Baja',
            'Pembangunan Jembatan Penyeberangan',
            'Konstruksi Jembatan Gantung',
            'Pembangunan Box Culvert',
            'Pekerjaan Pondasi Tiang Pancang',
            'Konstruksi Dinding Penahan Tanah',
            'Pembangunan Drainase',
            'Pekerjaan Jalan Beton',
            'Pengaspalan Jalan Raya',
            'Pekerjaan Gorong-gorong',
            'Pembangunan Tanggul Sungai',
            'Konstruksi Saluran Irigasi',
            'Pekerjaan Bronjong',
            'Pembangunan Talud',
            'Pengecoran Plat Lantai Jembatan',
            'Pekerjaan Abutment Jembatan',
            'Konstruksi Pier Jembatan',
            'Pekerjaan Bearing Pad Jembatan',
            'Pengecoran Lantai Kerja',
            'Pekerjaan Bekisting Bridge Deck',
            'Pemasangan Precast Girder',
            'Pekerjaan Slab On Pile',
            'Konstruksi Retaining Wall',
            'Pekerjaan Sheet Pile',
            'Pembangunan Dermaga Kecil',
            'Pekerjaan Parapet Jembatan',
            'Konstruksi Wing Wall',
            'Pekerjaan Approach Slab',
            'Pembangunan Turap Sungai',
        ];

        $cutFillDescs = [
            'Layanan cut & fill dengan standar keselamatan terbaik dan peralatan modern untuk hasil yang presisi.',
            'Pekerjaan galian, timbunan, dan perataan lahan dengan tim profesional dan pengawasan ketat.',
            'Solusi land clearing dan pembentukan kontur lahan untuk mendukung kesiapan proyek Anda.',
        ];

        $bangunanDescs = [
            'Layanan pembangunan dan konstruksi profesional dengan material berkualitas tinggi serta tenaga ahli berpengalaman.',
            'Pekerjaan konstruksi dengan standar keselamatan terbaik, hasil presisi, dan ketepatan waktu proyek.',
            'Jasa konstruksi lengkap dari perencanaan hingga finishing dengan kontrol mutu berkala.',
        ];

        $rentalDescs = [
            'Unit rental alat terawat dengan operator berpengalaman dan dukungan layanan cepat.',
            'Alat siap operasi untuk mendukung kebutuhan proyek harian, mingguan, maupun bulanan.',
            'Harga kompetitif dengan perawatan berkala dan backup unit untuk kelancaran proyek.',
        ];

        $rentalPartnerItems = [
            ['nama' => 'Dozer Liugong', 'deskripsi' => 'Harga rental Dozer Liugong tahun 2024 untuk kebutuhan proyek Anda.', 'harga' => 225000],
            ['nama' => 'Uang makan Operator - Dozer', 'deskripsi' => 'Biaya uang makan operator untuk unit dozer.', 'harga' => 300000],
            ['nama' => 'Vibro Liugong', 'deskripsi' => 'Harga rental Vibro/Pad Foot Liugong tahun 2024 untuk kebutuhan proyek Anda.', 'harga' => 150000],
            ['nama' => 'Uang makan Operator - Vibro/Pad Foot', 'deskripsi' => 'Biaya uang makan operator untuk unit vibro/pad foot.', 'harga' => 250000],
            ['nama' => 'Excavator Komatsu', 'deskripsi' => 'Harga rental Excavator Komatsu tahun 2018 untuk kebutuhan proyek Anda.', 'harga' => 160000],
            ['nama' => 'Uang makan Operator - Excavator (Komatsu)', 'deskripsi' => 'Biaya uang makan operator untuk unit excavator Komatsu.', 'harga' => 300000],
            ['nama' => 'Liugong Bucket PC 300', 'deskripsi' => 'Harga rental Excavator Liugong tipe PC 300 tahun 2021 untuk kebutuhan proyek Anda.', 'harga' => 330000],
            ['nama' => 'Uang makan Operator - Excavator (PC 300)', 'deskripsi' => 'Biaya uang makan operator untuk unit excavator PC 300.', 'harga' => 300000],
            ['nama' => 'Liugong Bucket PC 200', 'deskripsi' => 'Harga rental Excavator Liugong tipe PC 200 tahun 2023 untuk kebutuhan proyek Anda.', 'harga' => 185000],
            ['nama' => 'Uang makan Operator - Excavator (PC 200)', 'deskripsi' => 'Biaya uang makan operator untuk unit excavator PC 200.', 'harga' => 300000],
        ];

        $rentalExtraNames = [
            'Sewa Excavator CAT 320D',
            'Sewa Excavator Komatsu PC200',
            'Sewa Excavator Hitachi ZX200',
            'Sewa Excavator Mini CAT 308',
            'Sewa Excavator Long Arm PC200',
            'Sewa Excavator PC300',
            'Sewa Bulldozer Komatsu D65',
            'Sewa Bulldozer CAT D6R',
            'Sewa Bulldozer D85',
            'Sewa Wheel Loader Komatsu WA180',
            'Sewa Wheel Loader CAT 950H',
            'Sewa Wheel Loader WA250',
            'Sewa Dump Truck 10 Roda',
            'Sewa Dump Truck CWM 330',
            'Sewa Dump Truck Hino FM260',
            'Sewa Vibro Roller Sakai',
            'Sewa Tandem Roller Bomag',
            'Sewa Pneumatic Tire Roller',
            'Sewa Motor Grader GD511',
            'Sewa Motor Grader CAT 140H',
        ];

        $lokasiList = [
            'Probolinggo',
            'Situbondo',
            'Bondowoso',
            'Jember',
            'Lumajang',
            'Pasuruan',
            'Malang',
            'Surabaya',
            'Banyuwangi',
            'Gresik',
            'Lamongan',
            'Tuban',
            'Mojokerto',
            'Sidoarjo',
            'Bangkalan',
        ];

        // Create 30 cut & fill pakets
        foreach ($cutFillNames as $name) {
            Paket::create([
                'user_id' => $admin->id,
                'nama' => $name,
                'deskripsi' => $cutFillDescs[array_rand($cutFillDescs)] . ' Layanan ' . strtolower($name) . ' tersedia untuk wilayah ' . $lokasiList[array_rand($lokasiList)] . ' dan sekitarnya.',
                'harga' => rand(5, 120) * 1000000,
                'kategori' => 'kontraktor_cut_fill',
                'is_active' => rand(0, 10) > 1,
            ]);
        }

        // Create 30 bangunan pakets
        foreach ($bangunanNames as $name) {
            Paket::create([
                'user_id' => $admin->id,
                'nama' => $name,
                'deskripsi' => $bangunanDescs[array_rand($bangunanDescs)] . ' Layanan ' . strtolower($name) . ' tersedia untuk wilayah ' . $lokasiList[array_rand($lokasiList)] . ' dan sekitarnya.',
                'harga' => rand(10, 500) * 1000000,
                'kategori' => 'bangunan',
                'is_active' => rand(0, 10) > 1,
            ]);
        }

        foreach ($rentalPartnerItems as $item) {
            Paket::create([
                'user_id' => $admin->id,
                'nama' => $item['nama'],
                'deskripsi' => $item['deskripsi'],
                'harga' => $item['harga'],
                'kategori' => 'rental_alat',
                'is_active' => rand(0, 10) > 1,
            ]);
        }

        $remainingRental = max(0, 30 - count($rentalPartnerItems));
        foreach (array_slice($rentalExtraNames, 0, $remainingRental) as $name) {
            $cleanName = trim(str_replace('Sewa ', '', $name));

            Paket::create([
                'user_id' => $admin->id,
                'nama' => $cleanName,
                'deskripsi' => $rentalDescs[array_rand($rentalDescs)] . ' ' . $cleanName . ' siap untuk area ' . $lokasiList[array_rand($lokasiList)] . '.',
                'harga' => rand(150, 450) * 1000,
                'kategori' => 'rental_alat',
                'is_active' => rand(0, 10) > 1,
            ]);
        }

        // ===== 100 DOKUMENTASI =====
        $proyekJembatan = [
            'Pembangunan Jembatan Sungai Kedungdoro',
            'Rehabilitasi Jembatan Leces',
            'Konstruksi Jembatan Paiton',
            'Pembangunan Jembatan Wonomerto',
            'Jembatan Penghubung Desa Tegalsiwalan',
            'Konstruksi Jembatan Krejengan',
            'Revitalisasi Jembatan Kota Probolinggo',
            'Pembangunan Jembatan Besuki',
            'Jembatan Sungai Ronggojalu',
            'Konstruksi Box Culvert Tongas',
            'Pembangunan Jembatan Gending',
            'Jembatan Bailey Sumberasih',
            'Konstruksi Jembatan Dringu',
            'Pembangunan Jembatan Pajarakan',
            'Jembatan Rangka Baja Kraksaan',
            'Rehabilitasi Jembatan Sumberanyar',
            'Konstruksi Jembatan Bantaran',
            'Pembangunan Jembatan Banyuanyar',
            'Jembatan Penghubung Kuripan',
            'Konstruksi Jembatan Maron',
            'Pembangunan Jembatan Tegal',
            'Jembatan Sungai Condong',
            'Konstruksi Jembatan Tiris',
            'Rehabilitasi Jembatan Sukapura',
            'Pembangunan Jembatan Lumbang',
        ];

        $proyekInfra = [
            'Pengaspalan Jalan Raya Probolinggo-Situbondo',
            'Pembangunan Drainase Kota Probolinggo',
            'Konstruksi Talud Sungai Banger',
            'Pekerjaan Irigasi Sawah Leces',
            'Pengerukan Sungai Kedunggaleng',
            'Pembangunan Tanggul Pantai PLTU Paiton',
            'Pengecoran Jalan Desa Wonomerto',
            'Pekerjaan Gorong-gorong Tongas',
            'Pembangunan Saluran Air Sumberasih',
            'Stabilisasi Tanah Perumahan Dringu',
            'Pekerjaan Retaining Wall Sukapura',
            'Land Clearing Kawasan Industri',
            'Cut and Fill Perumahan Probolinggo',
            'Pengerukan Kolam Retensi',
            'Pekerjaan Bronjong Pantai Bentar',
            'Pembangunan Dermaga Pelabuhan Probolinggo',
            'Perataan Lahan Pertanian',
            'Pekerjaan Timbunan Jalan Tol',
            'Galian Basement Perkantoran',
            'Pembangunan Turap Sungai Paiton',
            'Rehabilitasi Saluran Irigasi Gending',
            'Pekerjaan Jalan Beton Krejengan',
            'Konstruksi Spillway Waduk',
            'Pembangunan Check Dam Lumbang',
            'Pekerjaan Groundsill Tiris',
        ];

        $proyekRental = [
            'Proyek Excavation Tambak Udang',
            'Pengerukan Pelabuhan Tanjung Tembaga',
            'Land Clearing Perkebunan',
            'Proyek Pertambangan Galian C',
            'Loading Batu Bara Pelabuhan',
            'Pekerjaan Earthwork Kawasan Industri',
            'Pengangkutan Material Proyek Tol',
            'Proyek Pemadatan Tanah Lapangan',
            'Pemindahan Material Tambang',
            'Operasi Crane Pemasangan Girder',
            'Piling Foundation Gedung',
            'Boring Pile Proyek Jembatan',
            'Proyek Concrete Pumping Tower',
            'Aspal Hotmix Jalan Provinsi',
            'Operasi Water Pump Banjir',
            'Genset Proyek Terpencil',
            'Trailer Mobilisasi Alat Berat',
            'Backfilling Proyek Perumahan',
            'Demolition Gedung Tua',
            'Proyek Reclamation Pantai',
            'Crushing Plant Proyek Jalan',
            'Batching Plant Proyek Jembatan',
            'River Dredging Sungai Baru',
            'Proyek Sheet Piling Dermaga',
            'Dewatering Excavation Basement',
        ];

        $statusList = ['selesai', 'selesai', 'selesai', 'dalam_pengerjaan', 'perencanaan'];
        $deskDok = [
            'Proyek dikerjakan oleh tim profesional PT BKM Probolinggo dengan standar keselamatan dan kualitas terbaik.',
            'Pekerjaan dilaksanakan sesuai spesifikasi teknis dan jadwal yang telah ditetapkan. Menggunakan material uji lab.',
            'Dokumentasi proyek pembangunan infrastruktur yang dilaksanakan dengan penuh dedikasi dan profesionalisme.',
            'Proyek strategis untuk peningkatan kualitas infrastruktur daerah yang dikerjakan oleh tim berpengalaman.',
            'Pelaksanaan pekerjaan dengan pengawasan ketat dan kontrol mutu berkala untuk memastikan hasil optimal.',
        ];

        $allProjects = array_merge($proyekJembatan, $proyekInfra, $proyekRental);
        $extraProjects = [
            'Pembangunan Jalan Lingkungan Kelurahan Kanigaran',
            'Peningkatan Jalan Desa Sumber Kedawung',
            'Pemeliharaan Jembatan Kecamatan Gending',
            'Normalisasi Sungai Kedungdoro Hulu',
            'Pembangunan Saluran Tersier Kecamatan Leces',
            'Peningkatan Irigasi Primer Ronggojalu',
            'Rehabilitasi Embung Desa Wonomerto',
            'Pekerjaan Slope Protection Gunung Bromo',
            'Konstruksi Revetment Pantai Sumberanyar',
            'Pembangunan Plengsengan Sungai Pabean',
            'Normalisasi Kali Banger Hilir',
            'Pembangunan Jembatan Gantung Tiris',
            'Pengecoran Rigid Pavement Kraksaan',
            'Penyewaan Excavator Proyek Tol Pasuruan',
            'Sewa Crane Proyek High Rise Surabaya',
            'Mobilisasi Alat Berat ke Pulau Madura',
            'Proyek Reclamation Pantai Sumberanyar',
            'Pengeboran Pile Pondasi Gudang Pelabuhan',
            'Pekerjaan Geotextile Tambak Situbondo',
            'Konstruksi Jetty Pelabuhan Paiton',
            'Pembangunan Runway Bandara Abdulrachman',
            'Land Clearing HTI Bondowoso',
            'Proyek Sumur Resapan Kota Probolinggo',
            'River Training Sungai Pekalen',
            'Pembangunan Bendungan Mini Lumbang',
        ];
        $allProjects = array_merge($allProjects, $extraProjects);

        for ($i = 0; $i < 100; $i++) {
            $year = rand(2018, 2024);
            $month = rand(1, 12);
            $day = rand(1, 28);
            Dokumentasi::create([
                'user_id' => $admin->id,
                'judul' => $allProjects[$i],
                'deskripsi' => $deskDok[array_rand($deskDok)] . ' ' . $allProjects[$i] . ' berlokasi di ' . $lokasiList[array_rand($lokasiList)] . ', Jawa Timur.',
                'gambar' => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600"><rect fill="#e8eef8" width="800" height="600"/><rect fill="#1565C0" x="50" y="400" width="700" height="150" rx="5"/><rect fill="#FFC107" x="200" y="250" width="150" height="150" rx="3"/><rect fill="#0D47A1" x="450" y="300" width="120" height="100" rx="3"/><text x="400" y="200" text-anchor="middle" fill="#0D47A1" font-size="20" font-family="sans-serif">BKM Project #' . ($i + 1) . '</text></svg>'),
                'lokasi' => $lokasiList[array_rand($lokasiList)] . ', Jawa Timur',
                'tanggal_proyek' => sprintf('%04d-%02d-%02d', $year, $month, $day),
                'status' => $statusList[array_rand($statusList)],
            ]);
        }

        // ===== TESTIMONIALS =====
        $testimonials = [
            ['nama_client' => 'Ir. H. Bambang Sutrisno', 'jabatan' => 'Kepala Dinas PUPR', 'perusahaan' => 'Dinas PUPR Kab. Probolinggo', 'pesan' => 'PT BKM Probolinggo selalu menyelesaikan proyek jembatan tepat waktu dengan kualitas yang sangat baik. Kami sangat puas dengan hasil kerja mereka selama bertahun-tahun.', 'rating' => 5],
            ['nama_client' => 'Hj. Siti Fatimah, S.T.', 'jabatan' => 'Project Manager', 'perusahaan' => 'PT Wijaya Karya', 'pesan' => 'Alat berat dari BKM selalu dalam kondisi prima. Operator mereka juga sangat profesional dan berpengalaman. Recommended!', 'rating' => 5],
            ['nama_client' => 'Agus Priyanto', 'jabatan' => 'Direktur', 'perusahaan' => 'CV Mitra Jaya Konstruksi', 'pesan' => 'Kami sudah berkali-kali menggunakan jasa BKM untuk penyewaan excavator dan selalu puas. Harga bersaing dan pelayanan cepat tanggap.', 'rating' => 5],
            ['nama_client' => 'Dr. Ahmad Fauzi, M.T.', 'jabatan' => 'Konsultan Pengawas', 'perusahaan' => 'PT Rekayasa Teknik Indonesia', 'pesan' => 'Kualitas pengecoran dan konstruksi jembatan oleh BKM sangat memuaskan. Tim mereka memahami standar teknis dengan baik.', 'rating' => 4],
            ['nama_client' => 'H. Mochammad Ridwan', 'jabatan' => 'Kepala Desa', 'perusahaan' => 'Desa Tegalsiwalan', 'pesan' => 'Pembangunan jembatan desa kami oleh BKM sangat cepat dan hasilnya kokoh. Masyarakat sangat terbantu. Terima kasih BKM!', 'rating' => 5],
            ['nama_client' => 'Dewi Rachmawati, S.T.', 'jabatan' => 'Site Engineer', 'perusahaan' => 'PT Pembangunan Perumahan', 'pesan' => 'Sewa crane dan excavator dari BKM sangat membantu kelancaran proyek kami. Unit selalu datang tepat waktu dan siap pakai.', 'rating' => 4],
            ['nama_client' => 'Eko Prasetyo', 'jabatan' => 'Kontraktor', 'perusahaan' => 'CV Budi Luhur', 'pesan' => 'BKM adalah partner terbaik kami untuk pekerjaan tanah dan konstruksi. Sudah 5 tahun kerja sama dan tidak pernah mengecewakan.', 'rating' => 5],
            ['nama_client' => 'Ir. Sugiarto', 'jabatan' => 'Kepala Bidang Bina Marga', 'perusahaan' => 'Dinas PUPR Kota Probolinggo', 'pesan' => 'Untuk pekerjaan pengaspalan dan drainase, BKM selalu menjadi pilihan utama kami. Profesional, berkualitas, dan sesuai RAB.', 'rating' => 5],
        ];

        foreach ($testimonials as $t) {
            Testimonial::create(array_merge($t, ['user_id' => $admin->id, 'is_active' => true]));
        }

        // ===== FAQ =====
        $faqs = [
            ['pertanyaan' => 'Apa saja jenis layanan PT BKM Probolinggo?', 'jawaban' => 'Kami menyediakan tiga layanan utama: kontraktor cut & fill, bangunan (jembatan, jalan, drainase, dan infrastruktur sipil), serta rental alat (excavator, bulldozer, crane, dump truck, roller, dan lainnya).'],
            ['pertanyaan' => 'Berapa lama waktu pengerjaan proyek jembatan?', 'jawaban' => 'Waktu pengerjaan tergantung pada skala proyek. Jembatan kecil (span 6-10 meter) membutuhkan waktu 1-3 bulan, sedangkan jembatan besar bisa mencapai 6-12 bulan. Kami selalu berkomitmen tepat waktu sesuai kontrak.'],
            ['pertanyaan' => 'Bagaimana sistem rental alat?', 'jawaban' => 'Rental bisa dilakukan harian, mingguan, atau bulanan. Harga sudah include operator dan perawatan. BBM bisa include atau exclude sesuai kesepakatan. Hubungi kami untuk penawaran terbaik.'],
            ['pertanyaan' => 'Apakah tersedia layanan untuk area di luar Probolinggo?', 'jawaban' => 'Ya, kami melayani seluruh wilayah Jawa Timur termasuk Surabaya, Malang, Jember, Situbondo, Pasuruan, Banyuwangi, dan sekitarnya. Biaya mobilisasi disesuaikan dengan jarak.'],
            ['pertanyaan' => 'Bagaimana cara memesan layanan atau sewa alat?', 'jawaban' => 'Anda bisa menghubungi kami melalui WhatsApp utama atau mengisi formulir kontak di website ini. Tim kami akan merespon dalam waktu 1x24 jam.'],
            ['pertanyaan' => 'Apakah unit rental alat dalam kondisi baik?', 'jawaban' => 'Semua unit kami menjalani perawatan berkala dan inspeksi harian sebelum dikirim ke lokasi proyek. Kami juga menyediakan backup unit jika terjadi kendala teknis.'],
            ['pertanyaan' => 'Apakah ada garansi untuk pekerjaan konstruksi?', 'jawaban' => 'Ya, setiap pekerjaan konstruksi kami memiliki masa pemeliharaan sesuai kontrak (umumnya 6 bulan). Selama masa tersebut, kerusakan yang disebabkan oleh cacat konstruksi akan diperbaiki tanpa biaya tambahan.'],
            ['pertanyaan' => 'Apakah bisa konsultasi terlebih dahulu sebelum memesan?', 'jawaban' => 'Tentu! Kami menyediakan konsultasi gratis untuk membahas kebutuhan proyek Anda. Tim teknis kami siap membantu menentukan jenis layanan dan alat yang tepat.'],
            ['pertanyaan' => 'Metode pembayaran apa saja yang diterima?', 'jawaban' => 'Kami menerima transfer bank (BRI, BCA, Mandiri, BNI), serta pembayaran tunai. Untuk proyek besar, tersedia termin pembayaran sesuai progress pekerjaan.'],
            ['pertanyaan' => 'Apakah PT BKM memiliki sertifikasi resmi?', 'jawaban' => 'Ya, kami memiliki SIUJK (Surat Izin Usaha Jasa Konstruksi), SBU (Sertifikat Badan Usaha), serta sertifikasi K3 (Keselamatan dan Kesehatan Kerja) yang masih berlaku.'],
        ];

        foreach ($faqs as $i => $f) {
            Faq::create(array_merge($f, ['user_id' => $admin->id, 'urutan' => $i + 1, 'is_active' => true]));
        }
    }
}
