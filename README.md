# Saka Wira Kartika — Kodim 05-01 Jakarta Pusat

Portal Saka Wira Kartika untuk menyampaikan informasi pembinaan, krida, kegiatan, pendaftaran, dan layanan anggota.

## Fitur

- Halaman publik dengan informasi lima krida, kegiatan, jadwal, dan formulir pendaftaran.
- Portal peserta untuk materi dan kuis, administrasi kas, pengajuan izin, dan progres SKK.
- Panel pengurus berbasis peran untuk mengelola keuangan, pendaftar, kegiatan, presensi, kurikulum, dan akun.
- Tampilan responsif dengan tema visual Saka Wira Kartika.

## Teknologi

- Laravel 12 dan PHP 8.2+
- MySQL (atau SQLite untuk pengembangan lokal)
- Tailwind CSS dan Vite

## Menjalankan secara lokal

1. Pasang dependency PHP dan JavaScript:

   ```sh
   composer install
   npm install
   ```

2. Siapkan konfigurasi aplikasi:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   Atur koneksi database di `.env`. Sebelum membuat akun admin awal, isi `SWK_ADMIN_NAME`, `SWK_ADMIN_USERNAME`, dan `SWK_ADMIN_PASSWORD` dengan kredensial baru. Password awal harus minimal 14 karakter.

3. Siapkan database dan aset:

   ```sh
   php artisan migrate --seed
   npm run build
   ```

4. Jalankan server lokal:

   ```sh
   php artisan serve
   ```

## Deployment

Atur `APP_KEY`, `APP_URL`, dan kredensial database sebagai environment variables di platform hosting. Untuk Vercel, `APP_DEBUG` harus `false` dan `VIEW_COMPILED_PATH` harus menunjuk ke direktori sementara yang dapat ditulis, seperti `/tmp`.

Penyimpanan default Laravel menggunakan disk lokal. Untuk deployment serverless seperti Vercel, siapkan object storage persisten untuk foto kegiatan, bukti kas, dan foto pengajuan izin sebelum mengaktifkan unggahan produksi.

Jangan commit file `.env`, password, token, atau kredensial produksi.