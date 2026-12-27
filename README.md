# TokoKita — Aplikasi POS & Dashboard Admin (Laravel Super Canggih)

Aplikasi web **Point of Sales / Kasir + Dashboard Admin** berbasis **Laravel 13 (PHP 8.3)**.
Dirancang untuk **dijalankan di terminal WSL (Windows Subsystem for Linux)** dan **diakses dari HP / laptop lain lewat alamat IP WiFi** (localhost LAN), lengkap dengan REST API, struk cetak, grafik penjualan, dan data demo siap pakai.

---

## ✨ Fitur Unggulan

| Modul | Fitur |
|---|---|
| 🔐 Otentikasi | Login, Register kasir, Logout, Profil & ganti sandi, "Ingat saya", log aktivitas |
| 👑 Peran (Role) | **Admin** (kelola produk, kategori, pengaturan, hapus transaksi) & **Kasir** (transaksi & lihat produk) |
| 📊 Dashboard | Omzet bulan ini/hari ini, jumlah transaksi, produk aktif, peringatan stok menipis, **grafik omzet 7 hari** (Chart.js), produk terlaris, transaksi terakhir |
| 🛒 Produk | CRUD lengkap, pencarian + filter kategori, upload foto, stok, status aktif/nonaktif, soft delete, paginasi |
| 🗂 Kategori | CRUD, hitung jumlah produk, proteksi hapus bila dipakai |
| 🧾 Kasir / POS | Transaksi multi-item, validasi stok otomatis, pajak (PPN) sesuai pengaturan, metode pembayaran tunai/QRIS/kartu, hitung kembalian, **struk bisa dicetak / disimpan PDF** |
| ⚙ Pengaturan | Nama toko, mata uang, tarif pajak, ambang stok rendah, catatan kaki struk (DB-driven, ter-cache) |
| 🌐 REST API | Bearer token, endpoint produk/penjualan/stats, rate limit 30 request/menit, JSON Resource |
| 🩺 Health Check | `GET /health` JSON status server (cocok untuk tes koneksi dari HP) |
| 🤖 Data Demo | Seeder akun admin/kasir, 16 produk, riwayat penjualan 21 hari |
| 🛠 Perintah Artisan Kustom | `app:demo-data`, `app:weekly-report` |
| 🧪 Test Otomatis | 10 feature test (auth, otorisasi admin, validasi produk, health) |
| 📱 UI Responsif | Tailwind CSS (CDN, tanpa wajib build npm), sidebar mobile, siap dibuka di browser HP |

**Tech stack:** Laravel 13 · PHP 8.3 · SQLite (default, bisa ganti MySQL/MariaDB) · Blade · Tailwind CSS · Chart.js · Eloquent ORM · REST API Token.

---

## 📋 Prasyarat (di WSL Ubuntu)

Buka **Ubuntu** di WSL (Start Menu → "Ubuntu"), lalu pasang PHP 8.3, Composer, dan pendukungnya:

```bash
# 1. Tambah repository PHP 8.3 (ondrej)
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# 2. Install PHP + ekstensi wajib
sudo apt install -y php8.3-cli php8.3-mbstring php8.3-xml php8.3-curl \
  php8.3-sqlite3 php8.3-mysql php8.3-zip php8.3-gd php8.3-bcmath php8.3-intl \
  unzip git curl

# 3. Install Composer
curl -sSL https://getcomposer.org/installer -o /tmp/composer-setup.php
sudo php8.3 /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer

# 4. (Opsional) agar perintah "php" menunjuk ke PHP 8.3
sudo update-alternatives --set php /usr/bin/php8.3 2>/dev/null || true

php8.3 -v      # harus 8.3.x
composer -V    # harus 2.x
```

> Tanpa MySQL pun aplikasi jalan penuh: default memakai **SQLite** (cukup satu file database).

---

## 🚀 Instalasi & Menjalankan (langkah demi langkah)

```bash
# 1. Masuk ke folder project (sesuaikan lokasi Anda)
cd ~/laravel-canggih

# 2. Install dependensi PHP (TIDAK perlu upload folder vendor ke GitHub)
composer install

# 3. Siapkan file konfigurasi
cp .env.example .env
php artisan key:generate

# 4. Siapkan database SQLite + isi data demo
touch database/database.sqlite
php artisan migrate --seed

# 5. Symlink folder foto produk
php artisan storage:link

# 6. Jalankan server WAJIB dengan host 0.0.0.0 agar bisa diakses dari perangkat lain
php artisan serve --host=0.0.0.0 --port=8000
```

> Ada shortcut: jalankan `composer setup` sekali untuk langkah 2–5 secara otomatis.

Buka di browser Windows: **http://localhost:8000**

### 👤 Akun demo bawaan

| Peran | Email | Kata Sandi | Hak akses |
|---|---|---|---|
| 👑 Admin | `admin@tokokita.test` | `admin123` | Semua modul + pengaturan |
| 🧾 Kasir | `kasir@tokokita.test` | `kasir123` | Transaksi & lihat produk |

---

## 📡 Menjalankan di WSL dan Mengakses lewat IP WiFi (PENTING)

Tujuan: HP / laptop / tablet lain yang terhubung ke **WiFi yang sama** bisa membuka aplikasi lewat alamat IP.

### Langkah dasar (selalu)

Jalankan server di WSL dengan host `0.0.0.0` (mendengarkan semua antarmuka jaringan):

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Cek alamat IP WSL:

```bash
hostname -I          # contoh keluaran: 172.25.123.45
ip addr show eth0   # alternatif
```

### Kasus A — WSL versi 1, atau diakses dari komputer Windows sendiri

- Dari **Windows browser**: `http://localhost:8000`
- Dari **HP/device lain di WiFi yang sama**: coba `http://<IP-WSL>:8000` (mis. `http://172.25.123.45:8000`). Pada WSL1 jaringan WSL biasanya sejajar dengan Windows sehingga langsung bisa.

### Kasus B — WSL versi 2 (default sekarang, jaringan NAT) ⚠

WSL2 hidup di dalam mesin virtual dengan IP privat, sehingga **device lain tidak bisa langsung** menjangkau IP WSL. Gunakan salah satu cara berikut:

#### Opsi B1 — Port Proxy di Windows (paling cepat, direkomendasikan)

1. Cari IP WSL dari langkah `hostname -I` di atas.
2. Buka **PowerShell sebagai Administrator** di Windows, jalankan:

```powershell
# GANTI 172.25.123.45 dengan IP WSL hasil hostname -I
netsh interface portproxy add v4tov4 listenaddress=0.0.0.0 listenport=8000 connectaddress=172.25.123.45 connectport=8000

# Izinkan lewat Windows Firewall
New-NetFirewallRule -DisplayName "Laravel 8000" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

3. Cari IP WiFi komputer Windows (IP yang dikenali di LAN):

```powershell
ipconfig
# cari adapter "Wireless LAN" / "Wi-Fi" → IPv4 Address, contoh 192.168.1.10
```

4. Di **HP/laptop lain (WiFi sama)**, buka: **`http://192.168.1.10:8000`**
5. Cek portproxy: `netsh interface portproxy show all`
6. Setelah selesai, hapus aturan (opsional):

```powershell
netsh interface portproxy delete v4tov4 listenaddress=0.0.0.0 listenport=8000
```

> IP WSL2 **berubah setiap `wsl --shutdown` / restart** — ulangi langkah portproxy dengan IP baru.

#### Opsi B2 — Mode jaringan Mirrored (sekali setting, permanen)

Buat file `C:\Users\<NamaUser>\.wslconfig` di Windows:

```ini
[wsl2]
networkingMode=mirrored
```

Lalu di PowerShell: `wsl --shutdown`, buka Ubuntu lagi, jalankan `php artisan serve --host=0.0.0.0 --port=8000`. Dengan mode ini WSL memakai jaringan yang sama dengan Windows, sehingga `localhost:8000` Windows dan IP WiFi Windows langsung diteruskan ke WSL.

### Syarat & tips jaringan

- HP dan komputer **harus di WiFi yang sama** (atau satu subnet yang sama).
- Matikan **AP Isolation / Client Isolation** di router bila ada (pengaturan "Guest Network" biasanya memblokir antar perangkat).
- Tes cepat dari HP: buka `http://<IP>:8000/health` → harus muncul JSON `{"status":"ok",...}`.
- Jika port 8000 dipakai aplikasi lain, ganti: `php artisan serve --host=0.0.0.0 --port=8080` (sesuaikan port di portproxy/firewall).
- Untuk pemakaian di jaringan yang tidak dipercaya, jangan diekspos ke internet; gunakan VPN atau hosting terproteksi.

---

## 📂 Struktur Direktori Inti

```
laravel-canggih/
├── app/
│   ├── Console/Commands/     # app:demo-data, app:weekly-report
│   ├── Http/
│   │   ├── Controllers/      # Web + Api/*
│   │   ├── Middleware/       # EnsureUserRole, EnsureApiToken
│   │   ├── Requests/         # Validasi form & API
│   │   └── Resources/        # Transformasi JSON
│   ├── Models/               # User, Product, Category, Sale, SaleItem, Setting, ActivityLog
│   ├── Services/SaleService.php
│   └── helpers.php           # fungsi money()
├── database/
│   ├── migrations/
│   ├── seeders/DemoDataSeeder.php
├── resources/views/          # layout, auth, dashboard, products, sales, dll.
├── routes/web.php            # Route web
├── routes/api.php            # Route REST API
├── public/                   # Entry point + symlink storage
└── .env.example
```

---

## 🌐 Dokumentasi REST API

Base URL: `http://<IP-WINDOWS-ATAU-WSL>:8000/api` · Semua respon JSON (tambahkan header `Accept: application/json`).

### Autentikasi

`POST /api/auth/login` — menghasilkan Bearer token:

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@tokokita.test","password":"admin123","device_name":"Aplikasi HP"}'
```

Contoh respons:

```json
{
  "token": "7f3a...(80 karakter)",
  "token_type": "Bearer",
  "user": { "id": 1, "name": "Admin Utama", "email": "admin@tokokita.test", "role": "admin" }
}
```

Sisanya gunakan header: `Authorization: Bearer <token>`.

### Daftar endpoint

| Method | Endpoint | Keterangan | Hak |
|---|---|---|---|
| POST | `/api/auth/login` | Login, dapat token | Publik |
| POST | `/api/auth/logout` | Cabut token aktif | Terautentikasi |
| GET | `/api/me` | Profil pengguna saat ini | Terautentikasi |
| GET | `/api/stats` | Statistik omzet & grafik 7 hari | Terautentikasi |
| GET | `/api/products` | Daftar produk (`.q=`, `.category_id=`, `.per_page=`) | Terautentikasi |
| POST | `/api/products` | Tambah produk | Admin |
| GET | `/api/products/{slug}` | Detail produk | Terautentikasi |
| PUT/PATCH | `/api/products/{slug}` | Ubah produk | Admin |
| DELETE | `/api/products/{slug}` | Hapus produk | Admin |
| GET | `/api/sales` | Riwayat transaksi (paginasi) | Terautentikasi |
| POST | `/api/sales` | Buat transaksi baru (kurangi stok) | Terautentikasi |
| GET | `/api/sales/{id}` | Detail transaksi + item | Terautentikasi |

### Contoh buat transaksi via API

```bash
curl -X POST http://localhost:8000/api/sales \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_ANDA" \
  -H "Content-Type: application/json" \
  -d '{
    "payment_method": "tunai",
    "paid_amount": 100000,
    "customer_name": "Budi",
    "items": [
      { "product_id": 1, "quantity": 2 },
      { "product_id": 5, "quantity": 1 }
    ]
  }'
```

Rate limit: **30 request/menit per IP**. Kode error: `401` belum/tidak valid token, `403` bukan admin, `422` validasi (stok kurang / data tidak lengkap).

---

## 🛠 Perintah Artisan Berguna

```bash
php artisan serve --host=0.0.0.0 --port=8000   # Jalankan server LAN
php artisan migrate --seed                       # Migrasi + data demo
php artisan app:demo-data                        # Isi ulang data demo
php artisan app:weekly-report --days=7           # Laporan penjualan di terminal
php artisan storage:link                         # Tautkan folder foto publik
php artisan test                                 # Jalankan test otomatis
php artisan route:list                            # Lihat semua route
php artisan optimize:clear                        # Bersihkan cache (jika aneh-aneh)
```

### Ganti ke MySQL / MariaDB (opsional)

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_kita
DB_USERNAME=root
DB_PASSWORD=password_anda
```

Lalu: `php artisan migrate --seed`.

---

## 📤 Cara Upload ke GitHub

Folder `vendor/`, `node_modules/`, file `.env`, dan file `*.sqlite` **tidak** diunggah (sudah diatur di `.gitignore`); cukup `composer install` ulang di tempat lain.

```bash
cd ~/laravel-canggih
git init -b main
git add .
git commit -m "Initial commit: aplikasi POS Laravel TokoKita (WSL + LAN access)"

# Buat repo kosong di github.com (tanpa README), lalu:
git remote add origin https://github.com/<username>/<nama-repo>.git
git push -u origin main
```

Setiap update:

```bash
git add .
git commit -m "Pesan perubahan"
git push
```

### 🌐 Alternatif: upload langsung lewat website GitHub (tanpa perintah git)

Kalau Anda tidak ingin mengetik perintah `git`, gunakan unggahan web:

1. **Extract** file zip dulu di komputer, lalu buka folder hasil ekstrak.
2. Buat repo baru di github.com — **jangan** centang "Add a README file" / `.gitignore` agar tidak bentrok.
3. Klik **Add file → Upload files**, lalu **drag seluruh isi folder** (bukan zip-nya) ke halaman.
4. File yang diabaikan otomatis dilewati dengan tulisan **"file is hidden"** — itu normal (lihat tabel di bawah), biarkan saja, lalu klik **Commit changes**.
5. Ulangi langkah upload untuk setiap perubahan file.

**Upload foto produk lewat web:**

1. Di halaman repo, buka folder `storage/app/public/products/` (buka lewat `storage` → `app` → `public` → `products`).
2. Klik **Add file → Upload files**, drag foto (jpg/png/webp), **Commit changes**.
3. Folder ini sudah dibebaskan dari `.gitignore` (lihat `storage/app/public/.gitignore`), jadi tidak akan muncul "hidden".

**Kalau sebuah file tetap muncul "hidden" di web:**

1. Buka file `.gitignore` yang relevan di website (ikon pensil ✏️).
2. Hapus atau beri tanda `#` pada baris yang mengunci file/folder tersebut, lalu **Commit**.
3. Upload ulang file-nya.
4. Khusus `.env` dan `*.sqlite` sebaiknya **tetap** jangan diunggah.

> Catatan web: GitHub web tidak membuat symlink `public/storage` dan tidak mengunggah `vendor/` — keduanya beres di WSL dengan `composer install` dan `php artisan storage:link`. Ukuran satu file lewat web maksimal ±25 MB.

> Jangan pernah commit file `.env` asli (berisi `APP_KEY` & rahasia database). File yang dibagikan cukup `.env.example`.

---

## 🖼 Menyertakan folder `storage` / foto produk ke GitHub (mengatasi "file is hidden")

Secara bawaan Laravel menaruh `.gitignore` di dalam `storage/` supaya **cache, log, dan file sementara tidak ikut ke GitHub**. Akibatnya saat drag-and-drop file ke web GitHub muncul pesan **"file is hidden"** — itu normal, bukan rusak.

### Aturan di repo ini

| Lokasi | Di-commit? | Keterangan |
|---|---|---|
| `storage/app/public/products/` | ✅ Ya | **Foto produk hasil upload** — sudah diizinkan lewat `storage/app/public/.gitignore` |
| `public/storage` | ❌ Tidak | Itu *symlink*, bukan file; dibuat ulang dengan `php artisan storage:link` |
| `storage/logs/` | ❌ Tidak | Log aplikasi, jangan di-push |
| `storage/framework/` | ❌ Tidak | Cache view/session/route hasil kompilasi |
| `database/*.sqlite` | ❌ Tidak | Data lokal; bangun ulang dengan `php artisan migrate --seed` |
| `.env` | ❌ Tidak | Konfigurasi rahasia; gunakan `.env.example` |
| `vendor/`, `node_modules/` | ❌ Tidak | Dependensi, dipulihkan via `composer install` / `npm install` |

### Cara commit foto produk

```bash
# 1. Pastikan foto ada di storage/app/public/products/
#    (otomatis saat upload lewat menu Produk di aplikasi)

# 2. Stage foto (folder products sudah dikecualikan dari ignore)
git add storage/app/public/products

# 3. Commit & push
git commit -m "Tambah foto produk"
git push
```

Kalau ada file yang tetap ditolak / masih ter-ignore karena aturan lama, paksa satu file:

```bash
git add -f storage/app/public/products/nama-foto.jpg
```

> Catatan: antarmuka web GitHub (drag & drop) **tidak bisa** menampilkan file yang cocok dengan `.gitignore`. Selalu pakai perintah `git add` di terminal WSL seperti di atas.

### Setelah repo di-clone di komputer baru

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan storage:link      # WAJIB: membuat tautan public/storage ke folder foto
php artisan migrate --seed
```

Setelah itu gambar tampil di `http://<IP>:8000/storage/products/namafile.jpg`.

---

## 🧯 Troubleshooting

| Gejala | Solusi |
|---|---|
| `Address already in use` saat serve | Ganti port: `--port=8080` |
| HP tidak bisa membuka aplikasi WSL2 | Pastikan portproxy + firewall (Opsi B1), atau mode mirrored (B2) |
| `could not find driver` (SQLite) | Install `php8.3-sqlite3`, lalu `sudo systemctl restart` tidak perlu; jalankan ulang serve |
| Foto produk tidak muncul | `php artisan storage:link` |
| Tampilan secache/error aneh | `php artisan optimize:clear` lalu refresh |
| Error 419 saat login | Bersihkan cookie browser / pastikan session DB termigrasi (`php artisan migrate`) |
| Stok ditolak saat transaksi | Stok produk kurang dari qty; naikkan stok di menu Produk |
| `composer install` gagal versi PHP | Pastikan PHP 8.3: `php8.3 -v` |
| Foto produk muncul **"file is hidden"** di GitHub | Web GitHub tidak bisa upload file yang match `.gitignore`; pakai `git add storage/app/public/products` lalu `git push`, atau `git add -f <file>` |
| Gambar produk tidak tampil setelah clone | Jalankan `php artisan storage:link` di komputer baru |

---

## 🗺 Pengembangan Lanjutan (opsional)

- Build aset modern: `npm install && npm run build` (saat ini UI memakai Tailwind CDN sehingga npm tidak wajib).
- Aktivitas email/notifikasi, antrian (`QUEUE_CONNECTION=database` sudah disiapkan).
- Multi-gudang / supplier, laporan Excel/PDF, dashboard Charts lanjutan.

## Lisensi

Proyek contoh ini berlisensi **MIT** — bebas dipakai, dimodifikasi, dan dikembangkan.
