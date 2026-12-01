# Deploy ke Vercel dengan PHP Container dan MySQL Filess.io

## Runtime

Deployment menggunakan **Vercel Container Runtime (Beta)** dan Dockerfile proyek, bukan runtime komunitas `vercel-php`. Container menjalankan PHP 8.4 dengan Apache; Vite dan Composer dependencies dibangun ke dalam image. Apache meneruskan route Laravel melalui `public/.htaccess` ke `public/index.php`.

Vercel Container Runtime mendengarkan port 80 secara default. Jangan set variable `PORT` kecuali port Apache juga diubah.

Filesystem container tidak persisten antar-instance atau deployment. Database tetap menjadi penyimpanan untuk data aplikasi; file foto, sertifikat, dan PDF yang diunggah memerlukan object storage eksternal agar persisten.

## Pengaturan project Vercel

1. Import repository Git ke Vercel dan atur **Root Directory** ke root repository.
2. Pilih framework preset **Container**. Nilai ini juga ditetapkan di `vercel.json`; pastikan pengaturan dashboard tidak menimpanya. Vercel membangun root `Dockerfile` dan mengarahkan request ke container.
3. Hapus override **Build Command** dan **Output Directory** yang mungkin tersisa dari konfigurasi lama. Dockerfile menjalankan `npm ci`, `npm run build`, dan instalasi Composer.
4. Pastikan `Dockerfile` dan `.dockerignore` ikut ada di repository/deployment. Jangan mengecualikan keduanya dari upload Vercel.
5. Tambahkan variabel berikut melalui **Project → Settings → Environment Variables**. Atur untuk Production; aktifkan Preview hanya jika preview deployment memang boleh mengakses database ini.
6. Deploy ulang. Setelah memasang custom domain, set `APP_URL` ke domain HTTPS tersebut dan deploy ulang.

### Environment variables Vercel

| Variable | Value |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Buat dengan `php artisan key:generate --show`; simpan hanya di Vercel dan gunakan nilai yang sama untuk setiap deployment. |
| `APP_URL` | `https://<domain-vercel-anda>` |
| `LOG_CHANNEL` | `stderr` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Host MySQL dari halaman detail database Filess.io |
| `DB_PORT` | Port MySQL dari halaman detail database Filess.io (umumnya `3306`; gunakan nilai yang ditampilkan Filess) |
| `DB_DATABASE` | Nama database persis dari Filess.io |
| `DB_USERNAME` | Username persis dari Filess.io |
| `DB_PASSWORD` | Password database Filess.io |
| `MYSQL_ATTR_SSL_CA` | Opsional: path sertifikat CA jika Filess.io menyediakan file CA yang perlu digunakan container |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |

Salin host, port, nama database, dan username persis dari detail koneksi Filess.io—jangan menebaknya. Pastikan database mengizinkan koneksi dari Vercel dan ikuti pengaturan TLS/firewall yang diberikan Filess. Jangan gunakan variabel `VITE_` untuk kredensial.

## Migrasi dan inisialisasi Filess.io

Jalankan migrasi satu kali dari mesin tepercaya yang sudah dikonfigurasi dengan detail koneksi Filess.io; jangan jalankan otomatis pada setiap build Vercel:

```bash
php artisan migrate --force
```

Pastikan koneksi MySQL Filess.io dapat dijangkau dari komputer yang menjalankan migrasi maupun dari container Vercel. Migrasi yang ada membuat tabel session dan cache yang dibutuhkan oleh pengaturan di atas.

Data SQLite lokal tidak otomatis disalin. Impor data yang sudah ada secara terpisah jika ingin dipertahankan. Jangan jalankan `DatabaseSeeder` default di production: seeder tersebut membuat akun test umum, bukan administrator. Buat akun administrator awal melalui proses satu kali yang tepercaya setelah migrasi.

## References

- [Vercel Container Runtime](https://vercel.com/docs/functions/runtimes/container)
- [Community PHP runtime archive](https://github.com/vercel-community/php)
- [Filess.io](https://filess.io/)
- [Filess.io platform and networking overview](https://docs.filess.io/docs/about-the-platform)
