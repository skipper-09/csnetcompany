<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category' => 'pricing',
                'title' => 'Harga Paket Layanan Internet Rumah / Retail',
                'slug' => 'harga-paket-internet-rumah-retail',
                'keywords' => 'harga, paket, internet, biaya, bulanan, home, rumah, retail, wifi',
                'content' => <<<MD
### Paket Internet Rumah MyCSNET
- **Home 50 Mbps**: Rp 100.000 
- **Home 100 Mbps**: Rp 165.000 
- **Home 200 Mbps**: Rp 250.000
MD,
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'pricing',
                'title' => 'Harga Paket Layanan Internet Bisnis',
                'slug' => 'harga-paket-internet-bisnis',
                'keywords' => 'harga, paket, internet, biaya, bulanan, bisnis, corporate, wifi',
                'content' => <<<MD
### Paket Internet Bisnis / Corporate MyCSNET
- Belum tersedia paket bisnis. Silakan hubungi tim CS MyCSNET untuk konsultasi kebutuhan jaringan internet bisnis Anda.
MD,
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'installation',
                'title' => 'Biaya Pasang Baru & Syarat Pendaftaran',
                'slug' => 'biaya-pasang-baru-syarat-pendaftaran',
                'keywords' => 'pasang baru, registrasi, daftar, instalasi, biaya pemasangan, ktp, syarat',
                'content' => <<<MD
### Syarat & Biaya Pemasangan Baru
- **Biaya Instalasi**: Gratis
- **Perangkat ONT / Router Wi-Fi**: Dipinjamkan selama berlangganan
- **Syarat Pendaftaran**:
    1. Foto KTP/SIM: (Diutamakan KTP untuk verifikasi data)
    2. Alamat Lengkap Pemasangan:
    3. Share Location: (Mohon kirimkan titik lokasi tepat di depan rumah)
    4. Nomor HP Aktif:
    5. Alamat Email:
    6. Foto Rumah: (Tampak depan secara keseluruhan)

- **Estimasi Pemasangan**: 1–2 hari kerja setelah verifikasi jaringan (ODP) tersedia di lokasi.
MD,
                'priority' => 8,
                'is_active' => true,
            ],
            [
                'category' => 'coverage',
                'title' => 'Cek Jangkauan Area & Ketersediaan Jaringan',
                'slug' => 'cek-jangkauan-area-jaringan',
                'keywords' => 'area, jangkauan, coverage, lokasi, desa, kecamatan, tersedia, odp',
                'content' => <<<MD
### Cara Cek Jangkauan Layanan MyCSNET
Untuk memastikan titik rumah Anda tercover jaringan fiber optik MyCSNET:
- Kirimkan latitude & longitude lokasi rumah Anda melalui chat ini contoh: `-6.200000, 106.816666` (format desimal)

MD,
                'priority' => 7,
                'is_active' => true,
            ],
            [
                'category' => 'billing',
                'title' => 'Metode Pembayaran & Tanggal Jatuh Tempo Tagihan',
                'slug' => 'metode-pembayaran-jatuh-tempo',
                'keywords' => 'bayar, tagihan, billing, jatuh tempo, transfer, qris, virtual account, isolir',
                'content' => <<<MD
### Informasi Tagihan & Pembayaran
- **Tanggal Terbit Tagihan**: Setiap tanggal H-7 Jatuh Tempo setiap bulan .
- **Batas Pembayaran (Jatuh Tempo)**: Menyesuaikan Jatuh Tempo.
- **Metode Pembayaran**: Melalui Link Yang Ada Di Whatsapp, member Area (https://member.mycsnet.com), Tim Penagihan, Atau CS Admin.
- **Keterlambatan**: Layanan akan terisolir otomatis melewati tanggal jatuh tempo dan aktif kembali otomatis setelah pembayaran terverifikasi.
MD,
                'priority' => 6,
                'is_active' => true,
            ],
            [
                'category' => 'troubleshooting',
                'title' => 'Panduan Awal Jika Internet Lambat atau Putus (LOS Merah)',
                'slug' => 'troubleshooting-internet-putus-los-merah',
                'keywords' => 'gangguan, putus, lemot, lambat, los merah, lampu merah, mati, restart, modem',
                'content' => <<<MD
### Langkah Pengecekan Mandiri
1. **Periksa lampu indikator di modem/ONT**:
   - Jika lampu **LOS berkedip merah**, kemungkinan kabel fiber tertekuk atau putus di jalur luar.
   - Jika lampu **PON hijau normal** tapi tidak ada koneksi, coba matikan modem selama 15 detik lalu nyalakan kembali.
2. **Kirimkan foto lampu indikator modem** dan **nama/ID pelanggan** di chat ini agar tim NOC kami bisa langsung mengecek status redaman optik Anda.
MD,
                'priority' => 9,
                'is_active' => true,
            ],
        ];

        $now = now();

        foreach ($items as $item) {
            DB::table('knowledge_bases')->updateOrInsert(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}
