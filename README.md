# Fresh Consultant — Classic WordPress Theme

Tema WordPress klasik untuk PT Fresh Galang Mandiri (Fresh Consultant).
Dibangun dengan PHP, Tailwind CSS v4 (via `@tailwindcss/cli`), dan JavaScript vanilla — tanpa page builder.

## Prasyarat

**Untuk install di WordPress (siap pakai):**

- WordPress ≥ 6.4
- PHP ≥ 7.4 (disarankan 8.x)
- Tidak butuh Composer/Node — CSS sudah ter-build di dalam zip

**Untuk development lokal:**

- PHP 8.x (`php -v`)
- Node.js ≥ 20 dan npm (`node -v`, `npm -v`)
- Folder runtime `D:\kerja\wp-local` (WordPress + SQLite + `router.php`)

> `wp-local` hanya untuk uji lokal, bukan bagian dari repo tema.
> Tema dihubungkan lewat junction:
> `D:\kerja\wp-local\wordpress\wp-content\themes\fresh-consultant` → `D:\kerja\theme-wordpress`
> Perubahan di folder tema langsung terlihat tanpa copy manual.

## Cara Install

### 1. Install di WordPress (siap pakai)

Gunakan file `D:\kerja\fresh-consultant.zip`:

1. WP Admin → **Appearance → Themes → Add New → Upload Theme**.
2. Pilih `fresh-consultant.zip`, klik **Install Now**, lalu **Activate**.
3. Selesai — theme otomatis menyiapkan halaman, menu, permalink, dan term.

Saat aktivasi, theme otomatis:

- membuat halaman `Beranda`, `Tentang Kami`, `Kontak`, `Artikel`, `Aktivitas`, `Pendaftaran Pelatihan` (dengan template Pendaftaran Pelatihan);
- menjadikan `Beranda` sebagai front page;
- mengaktifkan permalink `/%postname%/` dan membuat menu `Menu Utama` untuk lokasi primary + footer;
- membuat term `Sertifikasi` / `Non Sertifikasi` dan flush rewrite rule supaya `/pelatihan/` langsung jalan.

Halaman, menu, dan pengaturan yang sudah ada **tidak ditimpa** — setup hanya berjalan untuk yang belum ada.

Setelah aktif:

1. Upload gambar hero di **Appearance → Header** (atau featured image halaman Beranda).
2. Isi teks, warna, dan label di **Appearance → Customize**.
3. Tambah data pelatihan lewat menu **Pelatihan** di wp-admin.

> Pengaturan Customizer dan gambar yang di-upload disimpan di database site tujuan, bukan di zip. Kalau pindah ke WordPress lain, isi ulang atau migrasikan media + theme mods-nya.

### 2. Install proyek untuk development

Di terminal, masuk ke folder tema lalu install dependency dan build CSS:

```bat
cd D:\kerja\theme-wordpress
npm install --include=dev
npm run build
```

Catatan penting untuk mesin ini:

- Selalu pakai `npm install --include=dev`. Variabel `NODE_ENV=production` membuat npm melewatkan `devDependencies` (Tailwind tidak terpasang) tanpa flag itu.
- Setiap habis mengubah template PHP, JS, atau class Tailwind, jalankan lagi `npm run build` agar `assets/css/main.css` ter-generate ulang.
- `assets/css/main.css` hasil build **wajib ikut di-commit**. `node_modules/` diabaikan lewat `.gitignore`.
- Untuk membuat ulang zip siap import: jalankan `npm run build` dulu, lalu zip isi folder tema dengan root folder `fresh-consultant/` (tanpa `node_modules/` dan Design `.png`).

Script di `package.json`:

| Perintah | Fungsi |
|---|---|
| `npm run build` | Build Tailwind sekali jalan + minify ke `assets/css/main.css` |
| `npm run dev` | Build Tailwind mode watch (rebuild otomatis saat file berubah) |

## Menjalankan Server Lokal (development)

### 1. Nyalakan server PHP

Buka terminal **terpisah** (CMD atau PowerShell), lalu:

```bat
cd D:\kerja\wp-local
php -S localhost:8080 -t wordpress router.php
```

`router.php` wajib dipakai supaya pretty permalink WordPress (`/pelatihan/...`, `/pendaftaran/`, dll.) berjalan di PHP built-in server.

Biarkan terminal ini tetap terbuka selama server jalan.
Terminal akan menampilkan log request seperti:

```text
PHP 8.5.0 Development Server (http://localhost:8080) started
[200]: GET /
```

### 2. (Opsional) Jalankan Tailwind watch

Kalau mau CSS ter-rebuild otomatis saat mengedit file, buka terminal **kedua**:

```bat
cd D:\kerja\theme-wordpress
npm run dev
```

Terminal ini juga dibiarkan terbuka. Tekan `Ctrl+C` untuk berhenti.

### 3. Buka di browser

| Halaman | URL |
|---|---|
| Beranda | http://localhost:8080/ |
| Arsip pelatihan | http://localhost:8080/pelatihan/ |
| Filter / hasil cari | http://localhost:8080/pelatihan/?s=K3&post_type=pelatihan |
| Pendaftaran (3 langkah) | http://localhost:8080/pendaftaran/ |
| Contoh detail pelatihan | http://localhost:8080/pelatihan/pelatihan-k3-ketinggian/ |
| wp-admin | http://localhost:8080/wp-admin |

Login wp-admin (lokal saja):

- Username: `admin`
- Password: `admin123`

Lakukan hard refresh di browser (`Ctrl+F5`) setelah mengubah CSS agar tidak kena cache.

## Menghentikan Server Lokal

### Cara normal (disarankan)

Di terminal tempat `php -S ...` berjalan, tekan:

```text
Ctrl + C
```

Lalu jawab `Y` bila diminta konfirmasi. Server langsung berhenti dan port `8080` bebas lagi.
Hal yang sama berlaku untuk terminal `npm run dev` — tekan `Ctrl+C` untuk menghentikan watch.

### Cara paksa bila port masih nyangkut

Kalau setelah `Ctrl+C` port `8080` masih belum bebas (mis. terminal terlanjur ditutup paksa),
hentikan prosesnya lewat PID. Di PowerShell:

```powershell
Get-NetTCPConnection -LocalPort 8080 -State Listen | Select-Object OwningProcess
Stop-Process -Id <PID_TERSEBUT> -Force
```

Atau lewat CMD:

```bat
netstat -ano | findstr :8080
taskkill /PID <PID_TERSEBUT> /F
```

Cek ulang apakah sudah bebas:

```bat
curl -s -o NUL -w "%%{http_code}" http://localhost:8080/
```

Kalau tidak ada respons / koneksi ditolak, server sudah benar-benar berhenti.

## Troubleshooting

| Gejala | Penyebab & perbaikan |
|---|---|
| `php` tidak dikenali | PHP belum ada di `PATH`. Cek dengan `php -v`, tambahkan folder PHP ke `PATH` bila perlu. |
| Halaman tampil tanpa style (putih, ikon raksasa) | CSS belum ter-build atau salah load. Jalankan `npm run build` di folder tema, lalu hard refresh `Ctrl+F5`. |
| `Cannot assign requested address` / port sudah dipakai | Server lama masih jalan. Hentikan dulu dengan cara di atas, atau ganti port (ubah `8080` di perintah dan di `wp-config.php` bagian `WP_HOME`/`WP_SITEURL`). |
| Perubahan class Tailwind tidak muncul | Belum rebuild. Jalankan `npm run build` (atau biarkan `npm run dev` menyala). |
| 404 di URL `/pelatihan/...` padahal server jalan | Pastikan server dijalankan dengan `router.php`, bukan `-t wordpress` polos. |
| `npm install` selesai tapi `tailwindcss` tidak ada | Kena `NODE_ENV=production`. Ulangi dengan `npm install --include=dev`. |

## Struktur Folder Penting

```text
D:\kerja\theme-wordpress\        <- repo tema (yang diedit)
  style.css                      <- header tema (wajib WordPress)
  screenshot.png                 <- preview tema di wp-admin (1200x900)
  front-page.php                 <- beranda (Design 1.1)
  single-pelatihan.php           <- detail pelatihan (Design 1.2)
  page-pendaftaran.php           <- template Pendaftaran Pelatihan (Design 1.3)
  archive-pelatihan.php          <- arsip + hasil filter
  header.php / footer.php / functions.php
  inc/                           <- setup, enqueue, CPT, meta, form handler, customizer
  template-parts/                <- section yang dipakai ulang
  src/input.css                  <- sumber Tailwind
  assets/css/main.css            <- hasil build (di-commit)
  assets/js/main.js              <- nav, search, accordion, tabs
  assets/js/registration.js      <- validasi + submit form (AJAX)
  assets/js/steps.js             <- stepper form pendaftaran
  languages/fresh-consultant.pot <- kumpulan string terjemahan

D:\kerja\fresh-consultant.zip    <- paket siap upload ke WordPress (di luar repo)

D:\kerja\wp-local\              <- runtime test lokal (tidak di-commit)
  router.php                     <- router PHP built-in server
  wordpress\                     <- instalasi WordPress + SQLite
    wp-content\themes\fresh-consultant  -> junction ke folder tema di atas
```

## Data & Form

- Pelatihan dikelola lewat CPT `pelatihan` + taxonomy `kategori`, `metode`, `sertifikasi`, `lokasi`.
- Modul, persyaratan, fasilitas, training method, dan jadwal diisi lewat meta box di editor pelatihan (format satu baris per item, lihat keterangan di bawah field-nya).
- Submit pendaftaran (sidebar maupun halaman `/pendaftaran/`) tersimpan sebagai CPT `pendaftaran` berstatus `private` di wp-admin, dan memicu email notifikasi ke admin. Validasi berjalan di JS dan PHP; notifikasi sukses/gagal ditampilkan di halaman.

## Penggunaan AI

Tema ini **tidak memakai AI saat runtime**: tidak ada panggilan API, API key, atau layanan eksternal. Semua fitur jalan di WordPress + PHP/JS lokal.

AI dipakai hanya sebagai **asisten saat pengembangan**:

| Kegiatan | Peran AI | Yang diputuskan manusia |
|---|---|---|
| Menulis/merapikan template PHP, CSS, JS | Usulan kode, refactor, perbaikan bug | Desain, copy, struktur data, daftar fitur |
| Build Tailwind, generate `.pot`, cek `php -l`, uji WP-CLI & browser | Eksekusi + verifikasi | Meninjau hasil dan menyetujui perubahan |
| Membuat zip siap import | Otomatisasi paket | Menentukan isi paket |

Alurnya: instruksi dari Dimah → AI mengerjakan → verifikasi lewat build/test/browser → Dimah menyetujui. Tidak ada kredensial, token, atau `.env` asli yang disimpan di repo; theme juga tidak menyimpan rahasia tersebut.

Kalau ingin melanjutkan tanpa AI, semua file berupa teks biasa (PHP/CSS/JS/MD) dan bisa diedit manual dengan editor apa pun.
