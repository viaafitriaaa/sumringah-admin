# Pemesanan pelanggan

Halaman pelanggan tersedia di `/pelanggan`. Di panel owner atau pegawai, buka **Info Meja → QR Meja & Timer** untuk membuat, melihat, mengunduh, mencetak, mengganti, atau menonaktifkan QR setiap meja. QR aktif membuka katalog dan memilih meja otomatis dari tautan `/pelanggan/scan/{token}`. Penggantian dan penonaktifan menghentikan pemindaian QR lama. Pemilihan manual tetap tersedia dan keranjang yang terisi tetap terikat ke meja sebelumnya.

QR dicetak dengan alamat dari `APP_URL`. Atur nilainya ke URL Laravel yang bisa dibuka ponsel pelanggan sebelum mencetak. Untuk uji lokal gunakan alamat jaringan komputer yang bisa dijangkau ponsel. Untuk pemakaian di outlet gunakan domain HTTPS aplikasi.

Pesanan **makan di tempat dengan total akhir di bawah Rp30.000** memiliki batas 60 menit sejak waktu pembayaran terverifikasi. Pelanggan mendapat pemberitahuan sebelum membayar dan melihat jam batas di detail pesanan. Panel **QR Meja & Timer** memperlihatkan sisa waktu per pesanan dan menandai waktu habis. Owner atau pegawai dapat mengakhiri pemantauan saat pelanggan selesai. Penghitung ini tidak mengubah status pesanan atau status meja.

Gunakan salinan database pengembangan yang sudah memiliki `menus`, `mejas`, `settings`, dan `promos`. Periksa `php artisan migrate:status`, buat backup, lalu jalankan migration pelanggan secara spesifik:

```shell
php artisan migrate --path=database/migrations/2026_11_24_170000_create_customer_order_tables.php
php artisan migrate --path=database/migrations/2026_11_24_180000_add_midtrans_fields_to_customer_payments.php
php artisan migrate --path=database/migrations/2026_12_09_000000_add_table_qr_and_dine_in_timers.php
```

Migration promo dengan nama yang tercatat di database tim disertakan agar file dan riwayatnya selaras. Pada database impor, migration itu sudah berstatus `Ran`. Instalasi dari database kosong dapat memakai rangkaian migration lengkap dan `php artisan app:create-owner` untuk menyiapkan akun awal.

## Foto dan kelengkapan data

Dump SQL menyimpan referensi foto, bukan file gambar. Salin media asli dari penyimpanan tim dengan struktur yang sama pada `storage/app/public/menus`, `storage/app/public/promos`, dan `storage/app/public/logos`. Pertahankan nama file yang tercatat di database. Untuk menu yang belum memiliki referensi, unggah foto yang sesuai lewat form edit menu owner.

Pastikan `APP_URL` menunjuk ke alamat aplikasi, lalu jalankan `php artisan storage:link` jika `public/storage` belum tersedia. URL gambar asli memakai disk `public`. Pada katalog dan detail menu, file yang belum tersedia digantikan ilustrasi kategori dari Figma. Ilustrasi ini tidak dihitung sebagai foto asli oleh pemeriksaan data.

Jalankan `php artisan customer:check-data` untuk melihat foto yang belum tersedia dan data outlet yang masih perlu dilengkapi. Pemeriksaan ini hanya membaca database dan mengembalikan status gagal sampai data yang disebut dalam laporan dilengkapi.

## Aturan sementara

- Harga dan jumlah disimpan dalam sen Rupiah dan dihitung di server. `CUSTOMER_PBJT_BPS` bernilai 0 secara default. Jika tim menyepakati tarif, misalnya 10%, nilai konfigurasinya adalah 1000 basis point. Tarif, pajak, subtotal, diskon, dan total tersimpan pada pesanan.
- Promo hanya ditampilkan ketika aktif dan tanggal Jakarta berada dalam periode berlaku, termasuk tanggal mulai dan akhir. Diskon checkout bernilai nol sampai tim menetapkan arti nilai promo, target, dan cara menggabungkan promo.
- Opsi tambahan tampil jika ada baris aktif di `menu_options` untuk menu. Tidak ada opsi buatan yang ditambahkan ke data impor. Checkout menyimpan nama, harga, opsi, dan catatan per baris sebagai snapshot.
- Saat checkout, database mengalokasikan stok dengan row lock dan pengurangan bersyarat. Status awal pesanan `awaiting_payment` dan pembayaran `pending`. Jika pembayaran Midtrans dipastikan batal, ditolak, atau kedaluwarsa, order dan payment diperbarui bersama pengembalian stok dalam satu transaksi database.
- Untuk menjalankan simulator internal, gunakan `PAYMENT_DRIVER=simulation` pada lingkungan `local` atau `testing` dengan `CUSTOMER_SIMULATE_PAYMENT=true`. Gunakan data kontak contoh. Email opsional disimpan sebagai bagian dari pesanan. Pengiriman struk email belum tersedia.
- Detail pesanan terikat ke sesi browser yang membuatnya. Keranjang memakai session Laravel. Untuk deployment lebih dari satu instance, gunakan session dan cache yang dibagi serta mendukung lock.

## Midtrans Sandbox

Atur `PAYMENT_DRIVER=midtrans` dan `MIDTRANS_IS_PRODUCTION=false` di `.env`. Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_SIGNATURE_SECRET_KEY` dari dashboard Sandbox. Server Key memerlukan Core API Write. Tombol pembatalan memerlukan izin Cancel transaction. `MIDTRANS_CLIENT_KEY` tersedia sebagai placeholder untuk kebutuhan integrasi lain. QRIS Core API memakai Laravel HTTP Client dari server.

- Nomor pesanan juga menjadi `order_id` di Midtrans. Checkout membulatkan total akhir ke rupiah terdekat, setengah dibulatkan ke atas. Selisihnya tampil di ringkasan dan tersimpan di `orders.rounding_cents`. Rincian item, diskon, dan pajak mempertahankan presisi semula.
- `payments` menyimpan referensi transaksi, status gateway, URL QR, waktu upaya charge, dan waktu kedaluwarsa. Charge QRIS menggunakan GoPay sebagai acquirer dengan masa berlaku 15 menit. Jika proses charge tidak memberi hasil pasti, retry mengecek status dengan nomor pesanan yang sama sebelum mencoba charge lagi.
- Halaman pembayaran melakukan polling setiap 8 detik saat aktif dan memperlambat polling saat koneksi gagal. Jalankan `php artisan schedule:work` di terminal terpisah agar `customer:sync-payments` tetap memeriksa transaksi pending setiap menit saat halaman ditutup. Gunakan cache bersama yang mendukung lock untuk beberapa instance Laravel.
- Webhook `POST /payments/midtrans/notification` memakai Signature Secret Key untuk memverifikasi signature Core API. Laravel kemudian mengambil Get Status langsung dari Midtrans dan mencocokkan ID pesanan, ID transaksi, nominal, mata uang IDR, dan metode QRIS. Hanya endpoint ini yang dikecualikan dari CSRF. Pengiriman webhook dari Midtrans dapat diuji saat aplikasi mempunyai URL HTTPS yang bisa dijangkau.
- Jika Midtrans belum dapat memastikan hasil charge atau pembatalan, pesanan tetap pending dan stok tetap dicadangkan. Setelah status terminal terkonfirmasi, pengembalian stok hanya terjadi sekali.

Halaman pembayaran menggunakan gambar QRIS berbingkai resmi dari `generate-qr-code-v2` jika tersedia dan menyediakan tombol **Unduh QRIS**. Untuk pengujian Sandbox, salin alamat gambar melalui menu browser, lalu tempel di [simulator QRIS Midtrans](https://simulator.sandbox.midtrans.com/v2/qris/index). Pilih **Scan QR** dan selesaikan pembayaran di simulator. Setelah kembali ke aplikasi, tunggu pembaruan otomatis atau pilih **Cek Status Pembayaran**. [Panduan pengujian Sandbox](https://docs.midtrans.com/docs/testing-payment-on-sandbox)

## Publikasi dengan Midtrans Sandbox

Siapkan domain HTTPS dan arahkan document root ke direktori `public/`. Konfigurasi host web agar permintaan HTTP dialihkan ke HTTPS dan Laravel menerima informasi HTTPS yang benar. Gunakan `APP_URL` yang persis sama dengan origin HTTPS yang dibuka pengguna. Aplikasi membatasi host yang diterima ke host dari konfigurasi ini. [Dokumentasi deployment Laravel](https://laravel.com/docs/12.x/deployment)

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi
LOG_LEVEL=warning
SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
PAYMENT_DRIVER=midtrans
MIDTRANS_IS_PRODUCTION=false
CUSTOMER_SIMULATE_PAYMENT=false
```

- Tetapkan `APP_KEY` sekali saat menyiapkan instalasi baru dan simpan bersama kredensial database, Server Key Sandbox, serta Signature Secret Key di penyimpanan rahasia hosting. Untuk instalasi yang dipindahkan, pertahankan `APP_KEY` selama sesi terenkripsi lama masih diperlukan.
- Instal dependensi sesuai lockfile dengan `composer install --no-dev --optimize-autoloader`, lalu jalankan `npm ci` dan `npm run build` dengan Node 22. Siapkan database MariaDB dengan akun khusus aplikasi. Untuk database yang sudah berisi data, backup dan periksa `php artisan migrate:status` sebelum menjalankan migration yang diperlukan. Pada database baru, jalankan `php artisan migrate --force` dan siapkan Owner lewat terminal interaktif.
- Jalankan `php artisan storage:link` dan `php artisan optimize`. Jadwalkan `php artisan schedule:run` setiap menit. Jalankan aplikasi lewat web server dengan PHP-FPM atau layanan PHP hosting.
- Atur Payment Notification URL di dashboard Sandbox ke `https://domain-aplikasi/payments/midtrans/notification`. Verifikasi satu checkout dan webhook di domain tersebut, lalu konfirmasi pembaruan pesanan dan stok di database.
- Batasi situs Sandbox ke peserta yang dituju, misalnya lewat akses undangan di hosting. Jika memakai pembatas akses di depan Laravel, izinkan Midtrans mengakses endpoint webhook yang memverifikasi signature. Gunakan kredensial Sandbox khusus deployment dan database tanpa data pelanggan asli. [Ketentuan penggunaan Sandbox](https://docs.midtrans.com/docs/testing-payment-on-sandbox)
