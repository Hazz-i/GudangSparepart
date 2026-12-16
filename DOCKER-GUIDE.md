# Deploy Gudang Sparepart dengan Docker Compose

Compose menjalankan Laravel/PHP-FPM, Nginx, MySQL, dan phpMyAdmin. Aset frontend dan vendor dibangun ke image; source code tidak di-bind-mount ke container. Data MySQL, file upload, dan log Laravel disimpan pada named volume.

## Persiapan server

1. Pasang Docker Engine dan Docker Compose plugin di server. Arahkan DNS domain ke server dan siapkan reverse proxy/TLS jika HTTPS belum ditangani oleh platform server.
2. Salin source code ke direktori deploy.
3. Buat file `.env` dari `.env.example`, lalu atur setidaknya:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.example
APP_KEY=base64:... # buat dengan: docker compose run --rm app php artisan key:generate --show

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=gudang_spareparts
DB_USERNAME=gudang
DB_PASSWORD=ganti-dengan-password-kuat
DB_ROOT_PASSWORD=ganti-dengan-password-root-kuat

MAIL_MAILER=smtp
MAIL_HOST=smtp.provider-anda.example
MAIL_PORT=587
MAIL_USERNAME=akun-smtp
MAIL_PASSWORD=password-atau-app-password-smtp
MAIL_FROM_ADDRESS=alamat-terverifikasi@domain-anda.example
MAIL_FROM_NAME="Bengkel Spareparts"

HTTP_PORT=80
PMA_BIND=127.0.0.1
PMA_PORT=8081
```

`DB_ROOT_PASSWORD` bersifat opsional; bila tidak diisi, MySQL memakai `DB_PASSWORD` untuk password root juga. Untuk server production, sebaiknya isi keduanya dengan password kuat yang berbeda.

Jalankan perintah `key:generate --show` setelah konfigurasi environment dasar tersedia, lalu salin hasilnya ke `APP_KEY`. Jangan memakai `APP_KEY` baru pada instalasi yang sudah berjalan karena data terenkripsi yang ada mungkin tidak bisa dibaca. Simpan `.env` dengan aman dan jangan commit ke Git.

## Jalankan pertama kali

```bash
docker compose config
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan optimize
```

Seeder mengisi katalog awal 14 produk beserta foto produk lokal. Foto katalog disalin ke volume upload saat seeding; gambar produk baru dan bukti transaksi yang diunggah setelahnya tetap tersimpan di volume `app_storage`. Jika ingin membuat akun admin saat seed pertama, isi `SEED_ADMIN_NAME`, `SEED_ADMIN_EMAIL`, dan `SEED_ADMIN_PASSWORD` di `.env` sebelum menjalankan perintah seed. Gunakan password kuat dan jangan commit `.env`.

Buka `http://IP-SERVER/` atau domain yang diarahkan ke server. Compose menerbitkan aplikasi pada port 80 secara default. Untuk menjalankan di port lain, ubah `HTTP_PORT`.

phpMyAdmin tersedia di `http://127.0.0.1:8081` pada host server. Untuk akses dari komputer lokal, buka SSH tunnel, misalnya `ssh -L 8081:127.0.0.1:8081 user@server`, lalu kunjungi alamat tersebut di browser. Login memakai host `db` dan kredensial `DB_USERNAME`/`DB_PASSWORD` dari `.env`. Jangan ubah `PMA_BIND` menjadi `0.0.0.0` pada server publik tanpa perlindungan akses tambahan.

## Email

Aplikasi mengirim email melalui SMTP eksternal yang diatur oleh variabel `MAIL_*` di `.env`; Compose meneruskannya ke container Laravel. Gunakan kredensial SMTP atau app password dari penyedia email, bukan password login biasa. Pastikan penyedia mengizinkan pengiriman dari alamat `MAIL_FROM_ADDRESS`. Tidak ada server email lokal yang menerima dan mengirim email production.

## Update deployment

```bash
git pull
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

Periksa layanan dan log:

```bash
docker compose ps
docker compose logs -f app web db
```

Untuk menghentikan layanan tanpa menghapus data, jalankan `docker compose down`. **Jangan** tambahkan `-v` kecuali memang ingin menghapus database, file upload, dan log pada named volume.

## Catatan

- Port MySQL tidak dipublikasikan ke internet; phpMyAdmin hanya bind ke loopback server secara default.
- Siapkan backup terjadwal untuk volume `mysql_data` dan `app_storage` sebelum production.
- Gunakan HTTPS di reverse proxy atau load balancer, lalu set `APP_URL` ke URL HTTPS publik.
- Migration dijalankan manual pada langkah deploy agar perubahan skema bisa ditinjau sebelum aplikasi menerima trafik baru.
