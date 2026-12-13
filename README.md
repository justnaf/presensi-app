
# Sistem Manajemen Event & Presensi Digital PDM Kota Magelang
<img src="https://github.com/user-attachments/assets/0dc62ed7-49d5-4f81-8615-a0f0e7577e20" height="400" />

Aplikasi ini adalah solusi digital terpadu yang dirancang khusus untuk memenuhi kebutuhan Pimpinan Daerah Muhammadiyah (PDM) Kota Magelang dalam mengelola seluruh rangkaian kegiatan, mulai dari perencanaan hingga pelaporan kehadiran.

Dengan antarmuka yang modern dan responsif, platform ini bertujuan untuk menggantikan proses manual dengan alur kerja digital yang cepat, akurat, dan mudah diakses baik oleh admin maupun oleh peserta.


## **Fitur Utama**
1. **Manajemen Event Komprehensif**:
- Admin dapat dengan mudah membuat, mengedit, dan mengelola detail acara, termasuk jadwal (rundown), lokasi, pembicara, dan kategori kegiatan.
- Status event (Draft, Pendaftaran, Sedang Berlangsung, Selesai) dapat diubah secara dinamis untuk mengontrol siklus hidup setiap acara.

2. **Sistem Presensi Fleksibel**:
 - **Mode Tiket**: Untuk acara yang memerlukan pendaftaran, sistem dapat secara otomatis menerbitkan e-tiket dengan kode unik dan QR Code statis yang dapat ditunjukkan oleh peserta.
- **Mode Barcode** (Absensi di Lokasi): Untuk acara terbuka, sistem menyediakan dua metode absensi canggih:
     - Presenter QR: Admin menampilkan QR Code dinamis di layar yang terus berubah, di mana peserta memindai untuk check-in. Ini mencegah penyebaran QR Code.
     - Scanner QR: Admin menggunakan kamera perangkat mereka untuk memindai QR Code statis milik peserta (dari e-tiket) untuk proses check-in yang sangat cepat.
3. **Portal Pengguna & Admin Terpisah**:
- **Dasbor Admin**: Menyediakan kontrol penuh atas manajemen pengguna, role, institusi, event, dan melihat data pendaftar serta riwayat kehadiran.
- **Dasbor Pengguna**: Pengguna dapat dengan mudah menelusuri kegiatan, mendaftar, melihat tiket, dan mengakses riwayat aktivitas mereka.

4. **Pelaporan dan Ekspor Data**:
- Admin dapat dengan mudah mengekspor data pendaftar dan data kehadiran dari setiap event ke dalam format Excel untuk keperluan pelaporan dan arsip.

Dengan sistem ini, PDM Kota Magelang dapat meningkatkan profesionalisme acara, mengurangi beban kerja manual panitia, dan memberikan pengalaman yang lebih baik bagi seluruh peserta.
## **Documentation**

### 1. Persyaratan Sistem

Pastikan lingkungan pengembangan Anda memenuhi persyaratan berikut:
-   PHP 8.2 atau lebih baru
-   Composer 2.x
-   Node.js 20.x (LTS) & npm
-   Database (MySQL, PostgreSQL, atau SQLite)
-   Server Web (Nginx atau Apache, opsional jika menggunakan `php artisan serve`)

---

### 2. Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan proyek ini secara lokal.

#### a. Clone & Setup Awal
1.  **Clone Repositori**
    ```bash
    git clone https://github.com/justnaf/presensi-app
    cd presensi-app
    ```
2.  **Instal Dependensi PHP**
    ```bash
    composer install
    ```
3.  **Instal Dependensi JavaScript**
    ```bash
    npm install
    ```
4.  **Buat File `.env`**
    Salin file `.env.example` menjadi `.env`.
    ```bash
    cp .env.example .env
    ```
5.  **Generate Kunci Aplikasi**
    ```bash
    php artisan key:generate
    ```

#### b. Konfigurasi Database
1.  Buka file `.env` yang baru Anda buat.
2.  Sesuaikan variabel koneksi database (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) sesuai dengan pengaturan lokal Anda.
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=pdm_events
    DB_USERNAME=root
    DB_PASSWORD=
    ```

#### c. Migrasi & Seeder
1.  **Jalankan Migrasi Database**
    Perintah ini akan membuat semua tabel yang dibutuhkan oleh aplikasi.
    ```bash
    php artisan migrate
    ```
2.  **Jalankan Seeder (Penting!)**
    Seeder akan mengisi data awal, termasuk **Roles & Permissions** yang krusial untuk fungsi aplikasi.
    ```bash
    php artisan db:seed
    ```
    *Pastikan `DatabaseSeeder.php` Anda memanggil seeder untuk Roles & Permissions.*

3.  **Buat Symbolic Link untuk Storage**
    Ini penting agar file yang diunggah (seperti avatar dan poster event) bisa diakses dari browser.
    ```bash
    php artisan storage:link
    ```

#### d. Jalankan Aplikasi
Anda perlu menjalankan dua proses secara bersamaan di dua terminal terpisah.

1.  **Terminal 1: Jalankan Vite Server**
    Proses ini meng-compile aset frontend (Vue, CSS).
    ```bash
    npm run dev
    ```
2.  **Terminal 2: Jalankan Server Laravel**
    Proses ini menjalankan backend aplikasi.
    ```bash
    php artisan serve
    ```

Sekarang, aplikasi Anda seharusnya sudah bisa diakses di `http://127.0.0.1:8000`.

---

### 3. Struktur Proyek Penting

-   **Backend (Laravel):**
    -   `app/Http/Controllers/Admin/`: Berisi semua controller untuk dasbor admin.
    -   `app/Http/Controllers/User/`: Berisi controller untuk halaman pengguna yang sudah login.
    -   `app/Http/Controllers/PublicController.php`: Mengatur halaman publik yang bisa diakses tanpa login.
    -   `app/Models/`: Berisi semua model Eloquent (User, Event, Institution, dll).
    -   `routes/web.php`: Pusat definisi semua route aplikasi.

-   **Frontend (Inertia + Vue):**
    -   `resources/js/Pages/`: Berisi semua komponen halaman Vue, terstruktur sesuai dengan namespace controller (e.g., `Admin/Events/Index.vue`).
    -   `resources/js/layouts/`: Berisi komponen layout utama (`AppLayout.vue` untuk admin, `MobileLayout.vue` untuk user, dll).
    -   `resources/js/composables/`: Berisi logika reusable seperti `useSweetAlert.ts`.
    -   `resources/js/types/`: Berisi definisi tipe global TypeScript.

---




---

## Operasional

### Menjalankan untuk pengembangan

```bash
composer run dev
```

Perintah ini menjalankan server Laravel (`--host=0.0.0.0`), queue listener, log viewer (Pail), dan Vite sekaligus. Server dapat diakses dari perangkat lain di jaringan yang sama melalui `http://<IP-komputer>:8000`.

### Check-in QR dari HP peserta

1. Pastikan HP dan komputer berada di jaringan yang sama.
2. Jalankan server seperti di atas, lalu buka aplikasi admin dari komputer menggunakan **IP LAN**, mis. `http://192.168.1.10:8000` (bukan `localhost`), agar QR yang dicetak mengarah ke alamat yang bisa dijangkau HP.
3. QR dibuat dari origin yang sedang dibuka, jadi tidak bergantung pada `APP_URL`.
4. Untuk pemakaian di lapangan, gunakan aset hasil build (`npm run build`), bukan Vite dev server, karena HMR tidak dapat diakses dari HP.
5. Atur radius check-in lewat `ATTENDANCE_RADIUS_METERS` (default 200 meter).

### Checklist deploy produksi

```bash
# .env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com
APP_TIMEZONE=Asia/Jakarta
SESSION_SECURE_COOKIE=true
SEED_ADMIN_PASSWORD=<password-kuat>

php artisan migrate --force
php artisan db:seed --force        # hanya jika database masih kosong
php artisan storage:link
npm ci && npm run build            # build juga membersihkan public/hot
php artisan optimize               # config + route + view cache
```

- Jalankan queue worker: `php artisan queue:work --tries=3`.
- Jadwalkan cron `* * * * * php /path/artisan schedule:run` bila memakai scheduler.
- Folder `storage/` dan `bootstrap/cache/` harus writable oleh web server.
- `public/build` tidak lagi dilacak git; selalu jalankan build saat deploy.

### Pemantauan & pemeliharaan

- Health check: `GET /health` (200 = aplikasi + database OK, 503 = database bermasalah).
- Log aplikasi: `storage/logs/laravel.log`, atau `php artisan pail` saat pengembangan.
- Backup database SQLite: salin `database/database.sqlite` saat aplikasi berhenti, atau gunakan `sqlite3 database/database.sqlite ".backup backup.sqlite"`. Untuk event besar dengan banyak check-in bersamaan, gunakan MySQL/MariaDB.
- Rate limit bawaan: check-in 20/menit, scan tiket 120/menit, registrasi 10/menit.
- Membersihkan cache setelah deploy: `php artisan optimize:clear`.

---

## Deployment dengan Docker

Produksi menjalankan image aplikasi (Nginx + PHP-FPM) yang **di-build oleh GitHub Actions** dan disimpan di GitHub Container Registry (GHCR). VPS hanya menarik image jadi (tidak perlu Node, Composer, atau RAM besar untuk build). Host hanya menjalankan reverse proxy Nginx yang menangani TLS/Cloudflare, lalu meneruskan ke container di `127.0.0.1:8888` (port host bisa diubah lewat `APP_PORT`; container tetap listen di 8080).

Service yang tersedia:

| Service | Fungsi |
| --- | --- |
| `app` | Nginx + PHP-FPM, melayani aplikasi |
| `queue` | `php artisan queue:work` |
| `scheduler` | `php artisan schedule:work` |
| `db` | MariaDB 11, hanya aktif lewat profile `database` (fase 2) |

Port host default untuk aplikasi adalah **8888** (`127.0.0.1:8888` → container `8080`), bisa diubah lewat `APP_PORT` di `.env`. Port ini tidak bentrok dengan stack statkes yang ada di `127.0.0.1:8082`.

### 1. Build image di GitHub Actions

Workflow `.github/workflows/docker-publish.yml` otomatis build dan push image ke GHCR:

- push ke `main` → tag `latest`, `main`, dan `sha-<commit>`
- push ke `develop` → tag `develop` dan `sha-<commit>`
- tag `v*` → tag versi (mis. `v1.0.0`)
- pull request → hanya build untuk validasi, tidak di-push

Platform image saat ini `linux/amd64`. Jika VPS memakai ARM64, ubah `platforms` di workflow menjadi `linux/arm64` (atau keduanya, tapi build lebih lambat).

### 2. Persiapan di server

```bash
# dari direktori proyek di server
cp .env.docker.example .env
# isi APP_KEY, APP_URL, DB_*, SESSION_SECURE_COOKIE, dan kredensial lain
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"   # APP_KEY baru
```

Login ke GHCR bila package masih **private** (buat Personal Access Token dengan scope `read:packages`):

```bash
echo "$GHCR_TOKEN" | docker login ghcr.io -u <username-github> --password-stdin
```

Alternatif: buka halaman package di GitHub → **Package settings** → ubah visibility menjadi **Public**, sehingga VPS bisa pull tanpa login.

Tarik image (tidak ada proses build di VPS):

```bash
docker compose pull
```

Untuk deployment yang reproducible, pin versi di `.env`:

```env
APP_IMAGE=ghcr.io/justnaf/presensi-app:sha-1a2b3c4
```

Rollback cukup mengganti tag ke `sha-...` sebelumnya lalu `docker compose pull && docker compose up -d`.

Ambil `APP_KEY` dari `.env` produksi lama bila ingin cookie/session lama tetap valid.

### 3. Fase 1 — aplikasi container, MySQL masih di host

1. Buat user MySQL untuk container dan batasi aksesnya ke subnet Docker (jangan buka 3306 ke publik):
   ```sql
   CREATE USER 'presensi'@'172.%' IDENTIFIED BY 'password-kuat';
   GRANT ALL PRIVILEGES ON presensi.* TO 'presensi'@'172.%';
   FLUSH PRIVILEGES;
   ```
2. Pastikan MySQL host menerima koneksi dari gateway Docker (`host.docker.internal`). Sesuaikan firewall, misalnya hanya mengizinkan `172.16.0.0/12` ke port 3306.
3. Salin upload lama ke volume Docker:
   ```bash
   docker volume create presensi-pdm_storage
   docker run --rm \
     -v presensi-pdm_storage:/target \
     -v "$PWD/storage/app/public:/source:ro" \
     alpine sh -c 'cp -a /source/. /target/app/public/'
   ```
4. Jalankan stack:
   ```bash
   docker compose up -d
   docker compose ps
   docker compose logs -f app
   ```
5. Inisialisasi aplikasi (sekali saja):
   ```bash
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan db:seed --force   # hanya database baru
   docker compose exec app php artisan storage:link
   docker compose exec app php artisan optimize
   ```
6. Ganti server block Nginx host agar meneruskan ke container. Template lengkap
   ada di `docker/host-nginx.example.conf`; inti perubahannya:
   ```nginx
   location / {
       proxy_pass http://127.0.0.1:8888;
       proxy_http_version 1.1;
       proxy_set_header Connection '';
       proxy_set_header Host $host;
       proxy_set_header X-Forwarded-Proto $scheme;
       proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
       proxy_set_header X-Real-IP $remote_addr;
       proxy_set_header X-Forwarded-Host $host;
       proxy_set_header X-Forwarded-Port 443;
       client_max_body_size 10m;
   }
   ```
   Hapus `root`, `try_files`, dan `fastcgi_pass` ke PHP-FPM dari server block lama —
   container yang melayani PHP dan file statis. Contoh lengkap memakai Cloudflare
   Origin Certificate (mode **Full (strict)**) ada di
   `docker/host-nginx.example.conf`.
7. Uji: login, upload avatar, buat event, check-in dari HP, scanner, cetak QR, dan export Excel.

**Rollback fase 1:** `docker compose down`, kembalikan server block Nginx ke konfigurasi lama, host app berjalan lagi. Data tidak tersentuh.

### 4. Fase 2 — pindahkan MySQL ke container

1. Backup database host:
   ```bash
   mysqldump --single-transaction --routines --triggers -u root -p presensi > backup.sql
   ```
2. Stop service aplikasi sementara:
   ```bash
   docker compose stop app queue scheduler
   ```
3. Jalankan database container:
   ```bash
   docker compose --profile database up -d db
   ```
4. Restore dump:
   ```bash
   docker compose exec -T db sh -c 'exec mysql -u root -p"$MARIADB_ROOT_PASSWORD" presensi' < backup.sql
   ```
5. Set `DOCKER_DB_HOST=db` di `.env`, lalu:
   ```bash
   docker compose up -d
   docker compose exec app php artisan optimize
   ```
6. Verifikasi jumlah user/event/attendance, lalu hentikan MySQL host. Simpan dump lama sebagai cadangan.

**Rollback fase 2:** stop container `db`, start MySQL host, set `DOCKER_DB_HOST=host.docker.internal`, dan start ulang service aplikasi.

### 5. Update aplikasi

```bash
git pull                      # jika ada perubahan compose/konfigurasi
docker compose pull           # ambil image terbaru dari GHCR
docker compose up -d --force-recreate
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

Queue worker selalu di-recreate agar memuat kode baru. Untuk rollback, set `APP_IMAGE` ke tag `sha-` sebelumnya lalu jalankan ulang `docker compose pull && docker compose up -d`.

### 6. Build image secara lokal (opsional)

Jika ingin menguji image tanpa GitHub Actions:

```bash
docker compose -f compose.yaml -f compose.build.yaml build app
docker compose -f compose.yaml -f compose.build.yaml up -d
```

### 7. Backup & pemantauan

```bash
# database (fase 2)
docker compose exec -T db sh -c 'exec mysqldump -u root -p"$MARIADB_ROOT_PASSWORD" presensi' > backup-$(date +%F).sql

# upload
docker run --rm -v presensi-pdm_storage:/source:ro -v "$PWD/backup:/backup" \
  alpine tar czf /backup/storage-$(date +%F).tgz -C /source .

# kesehatan container
curl -fsS https://domain-anda.com/health
docker compose ps
docker compose logs --tail=100 app queue scheduler
```

Jadwalkan backup harian (cron host) dan simpan di luar server. Untuk event besar dengan banyak check-in bersamaan, pastikan MySQL container memakai disk yang cukup dan `pm.max_children` PHP-FPM disesuaikan dengan RAM server.
