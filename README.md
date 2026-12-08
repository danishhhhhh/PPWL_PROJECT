# Panduan Lengkap Terminal, GitHub, Deploy Laravel di Hostinger, MySQL & Cheatsheet Query

Dokumentasi ini merangkum alur kerja lengkap pengembangan hingga *deployment* aplikasi Laravel ke Hostinger, mulai dari login GitHub di terminal, perintah penting Git/Artisan/Composer, penggunaan SSH Hostinger, pengaturan *symlink* atau `.htaccess`, optimasi *inode*, ekspor-impor database MySQL, hingga *cheatsheet* query Laravel.

---

## Daftar Isi
1. [Login GitHub & Perintah Git Penting di Terminal](#1-login-github--perintah-git-penting-di-terminal)
2. [Perintah Penting Laravel (Artisan), Composer & NPM](#2-perintah-penting-laravel-artisan-composer--npm)
3. [Persiapan & Cara Menggunakan SSH di Hostinger](#3-persiapan--cara-menggunakan-ssh-di-hostinger)
4. [Deploy & Redeploy Laravel di Hostinger](#4-deploy--redeploy-laravel-di-hostinger)
5. [Export & Import Database MySQL ke Hostinger](#5-export--import-database-mysql-ke-hostinger)
6. [Cheatsheet Query Laravel (Eloquent ORM, Query Builder & Raw SQL)](#6-cheatsheet-query-laravel-eloquent-orm-query-builder--raw-sql)

---

## 1. Login GitHub & Perintah Git Penting di Terminal

### 1.1 Konfigurasi Identitas Git (Wajib Pertama Kali)
Jalankan di PowerShell / Terminal sebelum melakukan `commit`:

```powershell
# Set nama dan email untuk riwayat commit
git config --global user.name "Nama Anda"
git config --global user.email "emailgithub@example.com"

# Cek konfigurasi & remote yang aktif di folder proyek
git config --list
git remote -v
git branch --show-current
```

### 1.2 Cara Login GitHub di Terminal
Pilih salah satu dari 3 metode di bawah ini:

#### Opsi A — GitHub CLI (`gh`) *(Paling Praktis)*
1. Instal GitHub CLI (`winget install --id GitHub.cli` di Windows, atau `brew install gh` di macOS).
2. Jalankan login interaktif di terminal:
   ```powershell
   gh auth login
   ```
   Pilih: **GitHub.com** → **HTTPS** → **Yes** (authenticate Git with your GitHub credentials) → **Login with a web browser**, lalu masukkan kode sekali pakai di browser.
3. Perintah manajemen akun `gh`:
   | Perintah | Fungsi |
   | :--- | :--- |
   | `gh auth status` | Mengecek akun GitHub yang sedang login dan scope aksesnya. |
   | `gh auth switch` | Berpindah antar akun GitHub (jika login lebih dari 1 akun). |
   | `gh auth logout` | Keluar dari akun GitHub yang sedang aktif di CLI. |
   | `gh repo create nama-repo --private --source=. --push` | Membuat repo GitHub baru langsung dari folder proyek dan *push*. |

#### Opsi B — HTTPS + Personal Access Token (PAT) & Git Credential Manager
Saat pertama kali `git push` atau `git clone` ke repo private via HTTPS, Git Credential Manager di Windows akan memunculkan jendela login browser/token. Jika diminta *password* di terminal, **jangan masukkan password akun GitHub** — masukkan **Personal Access Token (classic / fine-grained)** yang dibuat di **GitHub → Settings → Developer settings → Personal access tokens**.

Jika salah akun atau token kedaluwarsa di Windows:
```powershell
# Hapus kredensial GitHub lama yang tersimpan di Windows Credential Manager
cmdkey /list
cmdkey /delete:git:https://github.com
```
Saat menjalankan `git push` berikutnya, Anda akan diminta login ulang dengan akun baru.

#### Opsi C — SSH Key *(Tanpa Login Ulang saat Push/Pull)*
```powershell
# 1. Buat SSH key baru (tekan Enter jika tidak ingin pakai passphrase)
ssh-keygen -t ed25519 -C "emailgithub@example.com"

# 2. Tampilkan public key lalu salin seluruh isinya
Get-Content ~/.ssh/id_ed25519.pub   # Windows PowerShell
# cat ~/.ssh/id_ed25519.pub          # macOS / Linux / Git Bash
```
3. Tempel public key tersebut ke **GitHub → Settings → SSH and GPG keys → New SSH key**.
4. Verifikasi koneksi & ubah remote repo ke format SSH:
   ```powershell
   ssh -T git@github.com
   git remote set-url origin git@github.com:USERNAME/NAMA-REPO.git
   ```

### 1.3 Perintah Git Penting Sehari-hari

> **Penting:** Pastikan `.env`, `vendor/`, `node_modules/`, dan `database/database.sqlite` ada di `.gitignore` agar rahasia aplikasi (`APP_KEY`, `GOOGLE_CLIENT_SECRET`, password DB) tidak ter-upload ke GitHub.

| Perintah | Fungsi |
| :--- | :--- |
| `git init` | Menginisialisasi folder proyek menjadi repositori Git baru. |
| `git clone https://github.com/user/repo.git` | Mengunduh repositori dari GitHub ke komputer lokal. |
| `git clone https://github.com/user/repo.git .` | Mengunduh repositori langsung ke folder aktif saat ini (folder harus kosong). |
| `git remote -v` | Mengecek URL repositori GitHub (`origin`) yang terhubung. |
| `git remote add origin URL_REPO` | Menghubungkan folder lokal ke repositori GitHub baru. |
| `git remote set-url origin URL_BARU` | Mengganti URL remote `origin` ke repositori atau metode (HTTPS/SSH) lain. |
| `git status` | Melihat daftar file yang diubah, ditambah, atau belum di-*commit*. |
| `git add .` | Menambahkan seluruh perubahan file ke area *staging*. |
| `git commit -m "Pesan perubahan"` | Menyimpan perubahan ke riwayat Git lokal. |
| `git branch` | Melihat daftar *branch* lokal dan menandai *branch* yang aktif. |
| `git checkout -b nama-branch` | Membuat *branch* baru sekaligus langsung berpindah ke dalamnya. |
| `git push -u origin main` | Mengirim *commit* pertama kali ke *branch* `main` di GitHub. |
| `git push` | Mengirim *commit* terbaru ke *branch* remote yang sudah terhubung. |
| `git pull origin main` | Mengambil dan menggabungkan pembaruan terbaru dari GitHub. |
| `git stash` / `git stash pop` | Menyimpan sementara perubahan yang belum di-*commit* lalu mengembalikannya lagi. |
| `git log --oneline -n 10` | Menampilkan 10 riwayat *commit* terakhir secara ringkas. |
| `git reset --soft HEAD~1` | Membatalkan *commit* terakhir tanpa menghapus perubahan kode di file. |

---

## 2. Perintah Penting Laravel (Artisan), Composer & NPM

### 2.1 Perintah Artisan (Pengembangan Lokal)

| Perintah | Fungsi |
| :--- | :--- |
| `php artisan serve --host=localhost --port=8000` | Menjalankan server lokal Laravel (gunakan `localhost` agar *session* OAuth Google konsisten). |
| `php artisan migrate` | Menjalankan file migrasi yang belum dieksekusi ke database. |
| `php artisan migrate:status` | Mengecek status setiap migrasi (*Ran* / *Pending*). |
| `php artisan migrate:fresh --seed` | Menghapus seluruh tabel, migrasi ulang dari awal, lalu menjalankan *seeder* *(hati-hati: data terhapus!)*. |
| `php artisan db:seed` | Menjalankan `DatabaseSeeder` untuk mengisi data awal (misal akun admin). |
| `php artisan make:controller NamaController` | Membuat file controller baru di `app/Http/Controllers/`. |
| `php artisan make:model NamaModel -m` | Membuat model baru beserta file migrasinya. |
| `php artisan make:migration nama_migrasi` | Membuat file migrasi database baru di `database/migrations/`. |
| `php artisan make:mail NamaMail --markdown=emails.nama` | Membuat Mailable beserta template email Markdown. |
| `php artisan make:notification NamaNotification` | Membuat kelas notifikasi baru di `app/Notifications/`. |
| `php artisan make:job NamaJob` | Membuat kelas *queue job* baru di `app/Jobs/`. |
| `php artisan queue:work` | Menjalankan *worker* untuk memproses antrian (*email/notification*) di tabel `jobs`. |
| `php artisan queue:failed` | Menampilkan daftar *job* yang gagal diproses beserta penyebabnya. |
| `php artisan route:list` | Menampilkan seluruh daftar *route*, method HTTP, URL, dan controller-nya. |
| `php artisan tinker` | Membuka REPL interaktif untuk menguji model Eloquent, query, atau config secara cepat. |
| `php artisan test` | Menjalankan seluruh pengujian otomatis PHPUnit di folder `tests/`. |
| `php artisan optimize:clear` | Menghapus seluruh cache (config, route, view, compiled, dan cache aplikasi). |
| `php artisan storage:link` | Membuat *symlink* dari `public/storage` ke `storage/app/public`. |

### 2.2 Perintah Composer & NPM

| Perintah | Fungsi |
| :--- | :--- |
| `composer install` | Menginstal seluruh dependensi di `composer.lock` (mode lokal/development). |
| `composer install --no-dev --optimize-autoloader` | Menginstal hanya paket *production* tanpa paket `dev` *(hemat inode di hosting)*. |
| `composer require vendor/paket` | Menambah paket baru ke bagian `require` di `composer.json`. |
| `composer remove --dev vendor/paket` | Menghapus paket dari `require-dev` (misal sebelum memindahkannya ke `require`). |
| `composer dump-autoload` | Meregenerasi autoload class PHP jika ada class baru yang tidak terbaca. |
| `npm install` | Menginstal dependensi frontend di `package.json` ke `node_modules/`. |
| `npm run dev` | Menjalankan Vite dev server untuk kompilasi CSS/JS *live* saat coding lokal. |
| `npm run build` | Membuild aset produksi terkompresi ke `public/build/` sebelum di-upload ke hosting. |

---

## 3. Persiapan & Cara Menggunakan SSH di Hostinger

### 3.1 Persiapan di hPanel Hostinger
1. **Buat Subdomain / Domain:** Buka **Domains → Subdomains** (misalnya `sso`), Hostinger otomatis menyiapkan folder di `~/domains/namadomain.com/public_html/sso`.
2. **Buat Database MySQL:** Buka **Databases → Management**, buat database baru dan catat:
   - **Database Name** (contoh: `u123456789_rental`)
   - **Username** (contoh: `u123456789_admin`)
   - **Password** database Anda
3. **Atur Versi PHP:** Buka **Advanced → PHP Configuration**, pilih **PHP 8.2 / 8.3** (sesuai kebutuhan Laravel 12), lalu pastikan ekstensi `pdo_mysql`, `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, dan `intl` aktif.
4. **Aktifkan SSH:** Buka **Advanced → SSH Access**, aktifkan status SSH, lalu catat **IP Server**, **Port (`65002`)**, dan **Username (`u123456789`)**.

### 3.2 Login ke SSH Hostinger dari Terminal
Buka PowerShell / Terminal di laptop lalu jalankan:

```powershell
ssh -p 65002 u123456789@IP_SERVER_HOSTINGER
```
Masukkan password SSH Anda saat diminta (karakter tidak terlihat saat diketik, ketik saja lalu tekan **Enter**).

#### Tips: Simpan Shortcut SSH di `~/.ssh/config`
Agar tidak perlu mengetik IP dan port berulang kali, tambahkan di file `~/.ssh/config` di laptop:
```sshconfig
Host hostinger
    HostName IP_SERVER_HOSTINGER
    User u123456789
    Port 65002
```
Setelah itu Anda cukup mengetik `ssh hostinger` untuk login, dan `exit` untuk keluar.

#### Cek Versi PHP CLI di Server
```bash
php -v
which php
```
*(Jika `php -v` di terminal SSH berbeda dengan PHP web di hPanel, gunakan binary spesifik Hostinger, misalnya `/opt/alt/php83/usr/bin/php` atau `/usr/bin/php8.3`.)*

### 3.3 Perintah Navigasi & Manajemen File di SSH (Linux)

> **Peringatan:** Selalu jalankan `pwd` sebelum memakai `rm -rf`. Jangan pernah menghapus folder `public_html` domain utama secara tidak sengaja.

| Perintah | Fungsi |
| :--- | :--- |
| `pwd` | Menampilkan jalur (*path*) lengkap folder Anda saat ini. |
| `cd ~/domains/namadomain.com/public_html` | Berpindah masuk ke folder `public_html`. |
| `cd ..` | Naik satu tingkat ke folder induk. |
| `ls -la` | Menampilkan semua file (termasuk `.env`, `.htaccess`), izin akses, dan target *symlink*. |
| `mkdir nama_folder` | Membuat folder baru. |
| `cp .env.example .env` | Menyalin file `.env.example` menjadi `.env`. |
| `mv file_lama file_baru` | Memindahkan atau mengganti nama file/folder. |
| `rm -f default.php` | Menghapus satu file secara paksa tanpa konfirmasi. |
| `rm -rf nama_folder` | Menghapus folder beserta seluruh isinya secara permanen. |
| `nano .env` | Mengedit file teks di terminal (`Ctrl+O` → `Enter` untuk simpan, `Ctrl+X` untuk keluar). |
| `cat nama_file` | Menampilkan seluruh isi file teks langsung di terminal. |
| `tail -n 50 storage/logs/laravel.log` | Membaca 50 baris log error terbaru Laravel. |
| `chmod -R 775 storage bootstrap/cache` | Memberikan izin tulis pada folder `storage` dan `bootstrap/cache`. |
| `ln -s /path/target /path/pintasan` | Membuat *symlink* (pintasan folder/file). |
| `unlink nama_symlink` | Menghapus *symlink* tanpa menghapus folder aslinya. |
| `du -sh *` | Mengecek ukuran penyimpanan tiap folder/file. |
| `du --inodes -d 2 \| sort -rn \| head -n 15` | Mengecek 15 folder dengan jumlah file (*inode*) terbanyak. |

---

## 4. Deploy & Redeploy Laravel di Hostinger

Terdapat dua metode penempatan folder yang umum dipakai di Shared Hosting Hostinger:

### Metode A — Symlink di Luar `public_html` *(Direkomendasikan)*
File proyek (`.env`, `app`, `database`) diletakkan di luar `public_html`, lalu folder subdomain di dalam `public_html` dijadikan *symlink* ke `public/`.

```text
~/domains/namadomain.com/
├── laravel_app/            # Proyek Laravel (app, config, .env, vendor, database)
│   └── public/             # Folder yang diekspos ke publik
└── public_html/
    └── sso -> ~/domains/namadomain.com/laravel_app/public  # Symlink subdomain
```

Perintah di SSH:
```bash
# 1. Clone repo ke luar public_html
cd ~/domains/namadomain.com
git clone https://github.com/USERNAME/NAMA-REPO.git laravel_app

# 2. Hapus folder bawaan subdomain di public_html, lalu buat symlink ke public/
cd ~/domains/namadomain.com/public_html
rm -rf sso
ln -s ~/domains/namadomain.com/laravel_app/public sso

# 3. Verifikasi arah symlink
ls -la
```

### Metode B — Clone Langsung di Folder Subdomain + `.htaccess` Pengaman
Jika proyek langsung di-*clone* ke dalam `~/domains/namadomain.com/public_html/sso`:

```bash
cd ~/domains/namadomain.com/public_html/sso
ls -la
rm -f default.php
git clone https://github.com/USERNAME/NAMA-REPO.git .
```

Wajib buat file `.htaccess` di `~/domains/namadomain.com/public_html/sso/.htaccess` untuk mengalihkan request ke `public/` sekaligus memblokir akses ke file sensitif:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On

    # 1. Blokir akses langsung ke file tersembunyi (.env, .git) dan file konfigurasi
    RewriteRule ^(\.|composer\.json|composer\.lock|artisan|package\.json|phpunit\.xml) - [F,L]

    # 2. Blokir akses langsung ke folder sensitif Laravel
    RewriteRule ^(app|bootstrap|config|database|resources|routes|storage|tests|vendor)(/.*)?$ - [F,L]

    # 3. Arahkan semua request lainnya ke folder public/
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

> **Verifikasi Keamanan Wajib:** Setelah setup selesai, coba akses `https://sso.namadomain.com/.env` di browser — server **harus** mengembalikan **403 Forbidden** (bukan mengunduh/menampilkan isi `.env`).

### 4.1 Setup `.env`, Dependency, Migrasi & Optimasi di Server
Masuk ke folder proyek Laravel Anda (`laravel_app` pada Metode A atau `public_html/sso` pada Metode B), lalu jalankan:

```bash
# 1. Install dependency production saja
composer install --no-dev --optimize-autoloader

# 2. Siapkan .env dan generate APP_KEY
cp .env.example .env
nano .env
php artisan key:generate --force
```

Contoh isi `.env` *production* (menggunakan MySQL Hostinger):
```env
APP_NAME="Rental Windmill App"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sso.namadomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u123456789_rental
DB_USERNAME=u123456789_admin
DB_PASSWORD=password_database_anda

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=no-reply@namadomain.com
MAIL_PASSWORD=password_email_anda
MAIL_FROM_ADDRESS="no-reply@namadomain.com"
MAIL_FROM_NAME="${APP_NAME}"

GOOGLE_CLIENT_ID=isi_client_id_anda.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=isi_client_secret_anda
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```
*(Jika memilih tetap memakai **SQLite** di server: set `DB_CONNECTION=sqlite`, beri `#` pada `DB_HOST`..`DB_PASSWORD`, lalu buat file `touch database/database.sqlite` dan `chmod 664 database/database.sqlite`.)*

Lanjutkan perintah setup Laravel di SSH:
```bash
# 3. Atur permission & jalankan migrasi + seeder + storage link
chmod -R 775 storage bootstrap/cache
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link

# 4. Bersihkan cache lama lalu cache ulang untuk production
php artisan optimize:clear
php artisan optimize
```

### 4.2 Cron Job (Queue & Scheduler) + Google OAuth Console
- **Cron Job Queue (agar pengiriman email/notifikasi otomatis berjalan di background):**
  Buka **hPanel → Advanced → Cron Jobs → Custom**, jadwalkan setiap menit (`* * * * *`):
  ```bash
  /usr/bin/php /home/u123456789/domains/namadomain.com/laravel_app/artisan queue:work --stop-when-empty --max-time=50 --tries=3
  ```
  *(Sesuaikan `/home/u123456789/...` dengan output `pwd` di folder proyek Anda.)*
- **Cron Job Scheduler (opsional jika menggunakan Laravel Task Scheduling):**
  ```bash
  cd /home/u123456789/domains/namadomain.com/laravel_app && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
  ```
- **Google Cloud Console:** Tambahkan `https://sso.namadomain.com` pada **Authorized JavaScript origins** dan `https://sso.namadomain.com/auth/google/callback` pada **Authorized redirect URIs**.

### 4.3 Cara Update Aplikasi (Redeploy)
Setiap kali ada perubahan kode yang sudah di-*push* ke GitHub, masuk ke SSH lalu jalankan:
```bash
cd ~/domains/namadomain.com/laravel_app
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan queue:restart
php artisan up
```

### 4.4 Tips Menurunkan Penggunaan Inode di Hostinger
Jika jumlah *inode* di hPanel melonjak setelah upload/deploy:
1. **Pastikan paket yang dipakai saat runtime tidak masuk `require-dev`** (misal `laravel/ui` yang dipakai `Auth::routes()` harus di `require` pada `composer.json`), lalu install hanya paket produksi:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
2. **Hapus folder yang tidak dipakai di server produksi** *(aset Vite/Tailwind sudah dikompilasi di `public/`)*.
   ```bash
   rm -rf node_modules .idea tests
   ```
3. **Bersihkan cache Composer & NPM di home directory Hostinger:**
   ```bash
   rm -rf ~/.cache/composer ~/.composer/cache ~/.npm
   ```
4. **Gunakan database untuk session & cache** (`SESSION_DRIVER=database`, `CACHE_STORE=database`) agar Laravel tidak menumpuk ribuan file session di `storage/framework/sessions/`.

---

## 5. Export & Import Database MySQL ke Hostinger

### 5.1 Export Database MySQL dari Lokal
- **Via Terminal (PowerShell / CMD di folder Laragon atau XAMPP):**
  ```powershell
  # Ekspor struktur & seluruh data ke file backup.sql
  mysqldump -u root -p nama_db_lokal > backup.sql
  ```
  *(Jika user `root` lokal tidak memakai password, hilangkan `-p`: `mysqldump -u root nama_db_lokal > backup.sql`. Di PowerShell Windows, jika karakter Unicode bermasalah, gunakan `mysqldump -u root -p --result-file=backup.sql nama_db_lokal`.)*
- **Via phpMyAdmin Lokal:**
  Buka `http://localhost/phpmyadmin` → pilih database lokal → tab **Export** → metode **Quick** (format **SQL**) → klik **Export / Go**.

### 5.2 Upload File `backup.sql` ke Server Hostinger
- **Via Terminal (`scp`) dari komputer lokal:**
  ```powershell
  scp -P 65002 backup.sql u123456789@IP_SERVER_HOSTINGER:~/domains/namadomain.com/
  ```
- **Via hPanel File Manager:** Upload `backup.sql` langsung ke folder proyek (atau impor langsung lewat phpMyAdmin hPanel di langkah berikut).

### 5.3 Import ke Database MySQL Hostinger
#### Cara 1 — Via SSH CLI *(Cepat & cocok untuk file `.sql` berukuran besar)*
```bash
cd ~/domains/namadomain.com
mysql -h 127.0.0.1 -u u123456789_admin -p u123456789_rental < backup.sql
```
Masukkan password database MySQL Hostinger Anda, lalu cek apakah tabel sudah masuk:
```bash
mysql -h 127.0.0.1 -u u123456789_admin -p -e "SHOW TABLES;" u123456789_rental
```
Setelah berhasil, hapus `backup.sql` dari server agar aman dan hemat *inode*/storage (`rm -f backup.sql`).

#### Cara 2 — Via phpMyAdmin di hPanel *(Cocok untuk file kecil < 128 MB)*
1. Buka **hPanel → Databases → Management**.
2. Klik **Enter phpMyAdmin** di sebelah database tujuan (`u123456789_rental`).
3. Pilih nama database di panel kiri → buka tab **Import** → pilih file `backup.sql` → klik **Import / Go**.

### 5.4 Backup / Export MySQL dari Hostinger ke Lokal
```bash
# 1. Di SSH Hostinger: dump database server ke file
mysqldump -h 127.0.0.1 -u u123456789_admin -p u123456789_rental > backup_server.sql

# 2. Di Terminal lokal: unduh file dari Hostinger
scp -P 65002 u123456789@IP_SERVER_HOSTINGER:~/backup_server.sql ./backup_server.sql
```

### 5.5 Penyesuaian `.env` & Troubleshooting Error Import MySQL
1. Pastikan `.env` di server memakai konfigurasi MySQL Hostinger (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu jalankan:
   ```bash
   php artisan config:clear
   ```
2. **Error `Unknown collation: 'utf8mb4_0900_ai_ci'`:**
   Sering terjadi saat export dari **MySQL 8** lokal lalu import ke **MariaDB** Hostinger. Perbaiki file `backup.sql` sebelum import:
   ```bash
   # Di SSH Linux / Git Bash: ganti collation MySQL 8 ke collation MariaDB
   sed -i 's/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g' backup.sql
   sed -i 's/utf8mb4_0900_as_cs/utf8mb4_unicode_ci/g' backup.sql
   ```
3. **Jika proyek lokal memakai SQLite (`database/database.sqlite`):**
   Cukup jalankan `php artisan migrate --force && php artisan db:seed --force` di SSH setelah `.env` diarahkan ke MySQL (untuk memindahkan struktur + akun admin). Bila perlu memindahkan isi data lama dari SQLite ke MySQL tanpa menulis ulang manual, gunakan `php artisan tinker` atau skrip ekspor JSON/seeder.

---

## 6. Cheatsheet Query Laravel (Eloquent ORM, Query Builder & Raw SQL)

### 6.1 Eloquent ORM (Dasar)

Menggunakan Model (contoh: model `User` untuk tabel `users`).

#### Mengambil Semua & Satu Data
```php
use App\Models\User;

// Ambil semua data
$users = User::all();

// Ambil berdasarkan primary key (id)
$user = User::find(1);

// Ambil berdasarkan id, lempar error 404 jika tidak ditemukan
$user = User::findOrFail(1);

// Ambil baris pertama yang cocok
$user = User::where('email', 'budi@example.com')->first();

// Ambil baris pertama atau lempar error 404
$user = User::where('email', 'budi@example.com')->firstOrFail();
```

#### Filter & Kondisi (`where`)
```php
// Kondisi dasar (=)
$users = User::where('status', 'active')->get();

// Dengan operator perbandingan (>, <, >=, !=, LIKE)
$users = User::where('age', '>=', 18)->get();
$users = User::where('name', 'LIKE', '%budi%')->get();

// Kondisi AND & OR
$users = User::where('status', 'active')
    ->where('role', 'admin')
    ->orWhere('is_superadmin', true)
    ->get();

// Kondisi dalam array (IN) & rentang (BETWEEN)
$users = User::whereIn('id', [1, 2, 3])->get();
$users = User::whereBetween('age', [20, 30])->get();

// Cek nilai NULL / NOT NULL
$users = User::whereNull('deleted_at')->get();
$users = User::whereNotNull('email_verified_at')->get();
```

#### Memilih Kolom Tertentu
```php
// Ambil kolom spesifik saja
$users = User::select('id', 'name', 'email')->get();

// Ambil daftar nilai dari satu kolom saja (hasilnya Collection)
$names = User::pluck('name'); // ['Budi', 'Siti', ...]
$emailsById = User::pluck('email', 'id'); // [1 => 'budi@...', 2 => 'siti@...']

// Ambil satu nilai tunggal dari satu kolom
$email = User::where('id', 1)->value('email');
```

#### Urutan (Abjad & Waktu), Limit, & Pagination
```php
// Urut abjad A - Z (default adalah 'asc')
$users = User::orderBy('name', 'asc')->get();
$users = User::orderBy('name')->get();

// Urut abjad terbalik Z - A
$users = User::orderBy('name', 'desc')->get();

// Urutkan dari yang terbaru / terlama (berdasarkan created_at)
$users = User::latest()->get();
$users = User::oldest()->get();

// Batasi jumlah data (LIMIT & OFFSET)
$users = User::take(5)->get(); // atau ->limit(5)
$users = User::skip(5)->take(5)->get(); // offset 5, limit 5

// Kombinasi Filter, Urutan, dan Pagination (10 data per halaman)
$users = User::where('status', 'active')
    ->orderBy('name', 'asc')
    ->paginate(10);
```

#### Agregasi
```php
$total = User::count();
$maxAge = User::max('age');
$avgAge = User::avg('age');
$totalSalary = User::sum('salary');
$exists = User::where('email', 'budi@example.com')->exists(); // true / false
```

### 6.2 Filter & Kondisi Lanjutan

```php
// Filter kondisional (hanya jalan jika parameter bernilai truthy)
$users = User::when($request->role, function ($query, $role) {
    return $query->where('role', $role);
})->get();

// Filter berdasarkan tanggal, bulan, atau tahun
$orders = Order::whereDate('created_at', '2026-12-08')->get();
$orders = Order::whereMonth('created_at', '12')
    ->whereYear('created_at', '2026')
    ->get();

// Membandingkan dua kolom dalam satu tabel
$users = User::whereColumn('updated_at', '>', 'created_at')->get();

// Cari kecocokan di beberapa kolom sekaligus (Laravel 10.47+ / 11+)
$users = User::whereAny(['name', 'email', 'phone'], 'LIKE', '%budi%')->get();

// Filter data di dalam kolom bertipe JSON
$users = User::whereJsonContains('options->languages', 'id')->get();
```

### 6.3 Query Relasi & Eager Loading

```php
// Ambil data beserta relasinya (menghindari masalah N+1 Query)
$users = User::with('posts')->get();
$users = User::with(['posts', 'profile'])->get();

// Ambil user yang punya minimal 1 post
$users = User::has('posts')->get();

// Ambil user yang punya post dengan syarat tertentu
$users = User::whereHas('posts', function ($query) {
    $query->where('status', 'published');
})->get();

// Ambil user yang TIDAK punya post
$users = User::doesntHave('posts')->get();

// Hitung jumlah atau total relasi tanpa mengambil seluruh data relasinya
$users = User::withCount('posts')->get(); // akses via $user->posts_count
$users = User::withSum('orders', 'total_price')->get();
```

### 6.4 Variasi Pencarian, Urutan & Collection

```php
// Shortcut where + first
$user = User::firstWhere('email', 'budi@example.com');

// Ambil beberapa data berdasarkan array ID
$users = User::findMany([1, 2, 3]);

// Pastikan hanya ada TEPAT 1 data (lempar error jika 0 atau > 1)
$user = User::where('email', 'budi@example.com')->sole();

// Hilangkan data duplikat
$cities = User::distinct()->pluck('city');

// Urutan acak
$randomUser = User::inRandomOrder()->first();

// Reset urutan sebelumnya dan ganti dengan urutan baru
$users = User::orderBy('name')->reorder('email', 'desc')->get();

// Mengurutkan Collection (jika data sudah terlanjur diambil ke memori)
// Catatan: Untuk performa terbaik pada data besar, utamakan orderBy() di query database.
$users = User::all()->sortBy('name'); // A - Z
$users = User::all()->sortByDesc('name'); // Z - A
```

### 6.5 Menangani Data Besar (Hemat Memori)

Gunakan metode ini untuk tabel dengan puluhan ribu hingga jutaan baris agar tidak kehabisan RAM:

```php
// Ambil per 100 data secara bertahap
User::chunk(100, function ($users) {
    foreach ($users as $user) {
        // proses data
    }
});

// Menggunakan LazyCollection (lebih hemat RAM)
foreach (User::lazy() as $user) {
    // proses data
}

// Menggunakan PHP generator (hanya 1 query, 1 model di memori per iterasi)
foreach (User::cursor() as $user) {
    // proses data
}
```

### 6.6 Soft Deletes

Jika model menggunakan trait `Illuminate\Database\Eloquent\SoftDeletes`:

```php
// Ambil semua data termasuk yang sudah di-soft delete
$users = User::withTrashed()->get();

// Ambil HANYA data yang sudah di-soft delete (tong sampah)
$users = User::onlyTrashed()->get();
```

### 6.7 Query Builder (`DB::table`)

Cocok untuk query yang lebih ringan tanpa overhead Model atau query `JOIN` yang kompleks.

```php
use Illuminate\Support\Facades\DB;

// Ambil semua data
$users = DB::table('users')->get();

// Urut abjad A - Z dan Z - A
$usersAsc = DB::table('users')->orderBy('name', 'asc')->get();
$usersDesc = DB::table('users')->orderBy('name', 'desc')->get();

// Filter & ambil satu data
$user = DB::table('users')->where('id', 1)->first();

// Join antar tabel
$data = DB::table('users')
    ->join('posts', 'users.id', '=', 'posts.user_id')
    ->select('users.name', 'posts.title')
    ->get();

// Group By & Having
$stats = DB::table('orders')
    ->select('status', DB::raw('count(*) as total'))
    ->groupBy('status')
    ->having('total', '>', 5)
    ->get();
```

### 6.8 Raw SQL (`DB::select`)

Digunakan untuk query SQL mentah yang sangat spesifik. Selalu gunakan *parameter binding* (`?` atau `:nama`) untuk mencegah SQL Injection.

```php
use Illuminate\Support\Facades\DB;

// Dengan positional binding (?)
$users = DB::select('SELECT * FROM users WHERE status = ? AND age > ?', ['active', 18]);

// Dengan named binding (:nama)
$users = DB::select('SELECT * FROM users WHERE email = :email', ['email' => 'budi@example.com']);
```
