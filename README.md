# 🏢 Sistem Informasi Booking Ruang Meeting

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/Filament-5.x-FDAE4B?style=for-the-badge&logoColor=white"/>
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
  <img src="https://img.shields.io/badge/Spatie_Permission-8.x-9E489D?style=for-the-badge"/>
</p>

Sistem Informasi berbasis web untuk melakukan **reservasi atau booking ruang meeting secara online**. Dibangun sebagai Final Project mata kuliah dengan stack modern Laravel 13 + Filament 5.

---

## ✨ Fitur Utama

### 👑 Admin
- Login ke dashboard Filament
- CRUD Ruang Meeting (beserta upload gambar)
- CRUD Fasilitas Ruangan
- CRUD Pegawai & Departemen
- Manajemen User & Role (RBAC)
- Menyetujui / Menolak booking
- Melihat seluruh riwayat booking
- Dashboard statistik & grafik booking
- Audit log perubahan status booking

### 👤 User
- Registrasi & login akun
- Melihat daftar dan detail ruangan
- Melihat fasilitas tiap ruangan
- Melakukan booking ruangan
- Validasi bentrok jadwal otomatis
- Melihat & membatalkan booking (status pending)
- Riwayat booking pribadi
- Edit profil

---

## 🛠️ Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 13.x |
| PHP | 8.4 |
| Admin Panel | Filament 5.x |
| Database | MySQL |
| RBAC | Spatie Laravel Permission v8 |
| Frontend User | Blade + Tailwind CSS (CDN) |
| Storage | Laravel Storage (public disk) |

---

## 🗄️ Struktur Database

```
departemen          → Data departemen/divisi perusahaan
pegawai             → Data pegawai (linked ke users)
ruang_meeting       → Data ruang meeting
fasilitas           → Master fasilitas ruangan
ruang_fasilitas     → Pivot many-to-many ruang ↔ fasilitas
booking             → Transaksi booking ruangan
audit_log           → Log perubahan status booking
users               → Akun autentikasi
```

**Relasi:**
- `departemen` → `pegawai` : One-to-Many
- `pegawai` → `booking` : One-to-Many
- `ruang_meeting` → `booking` : One-to-Many
- `ruang_meeting` ↔ `fasilitas` : **Many-to-Many** (via `ruang_fasilitas`)
- `booking` → `audit_log` : One-to-Many
- `users` ↔ `pegawai` : One-to-One

---

## ⚙️ Instalasi & Setup

### 1. Clone Repository

```bash
git clone https://github.com/mutazs21/project_booking_ruang_meeting.git
cd project_booking_ruang_meeting
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`, sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_booking_ruang
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Import Database

```bash
# Import file SQL yang tersedia
mysql -u root -p db_booking_ruang < db_booking_ruang.sql
```

### 5. Jalankan Migration & Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 6. Link Storage (untuk upload gambar)

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## 🔑 Akun Default

| Role | Email | Password | Akses |
|---|---|---|---|
| Admin | admin@gmail.com | password | `/admin` (Filament Dashboard) |
| User | user@gmail.com | password | `/` (Frontend) |

---

## 📁 Struktur Direktori Penting

```
app/
├── Filament/
│   ├── Resources/          # Filament CRUD Resources
│   │   ├── BookingResource.php
│   │   ├── DepartemenResource.php
│   │   ├── FasilitasResource.php
│   │   ├── PegawaiResource.php
│   │   ├── RuangMeetingResource.php
│   │   └── UserResource.php
│   └── Widgets/            # Dashboard Widgets
│       ├── StatsOverview.php
│       └── BookingChart.php
├── Http/Controllers/
│   ├── Auth/               # Login & Register
│   ├── BookingController.php
│   ├── HomeController.php
│   ├── RuangController.php
│   └── ProfilController.php
├── Models/                 # Eloquent Models
│   ├── Booking.php
│   ├── Departemen.php
│   ├── Fasilitas.php
│   ├── Pegawai.php
│   ├── RuangMeeting.php
│   ├── AuditLog.php
│   └── User.php
database/
├── migrations/             # Skema database
└── seeders/                # Data awal
resources/views/
├── layouts/app.blade.php   # Layout utama frontend
├── home.blade.php
├── auth/                   # Login & Register
├── ruangan/                # Daftar & detail ruangan
├── booking/                # Form & riwayat booking
└── profil/                 # Halaman profil user
routes/
└── web.php                 # Semua route aplikasi
```

---

## 🔒 RBAC (Role Based Access Control)

Menggunakan **Spatie Laravel Permission v8**.

| Hak Akses | Admin | User |
|---|:---:|:---:|
| Akses Filament Dashboard | ✅ | ❌ |
| CRUD Ruang Meeting | ✅ | ❌ |
| CRUD Fasilitas | ✅ | ❌ |
| CRUD Pegawai & Departemen | ✅ | ❌ |
| Manajemen User | ✅ | ❌ |
| Lihat semua booking | ✅ | ❌ |
| Setujui / Tolak booking | ✅ | ❌ |
| Lihat daftar ruangan | ✅ | ✅ |
| Buat booking | ✅ | ✅ |
| Lihat booking sendiri | ✅ | ✅ |
| Batalkan booking sendiri | ✅ | ✅ |

---

## ✅ Validasi Booking

Sistem secara otomatis memastikan:

- ❌ Tidak boleh booking tanggal yang sudah lewat
- ❌ Jam selesai harus lebih besar dari jam mulai
- ❌ Tidak boleh booking ruangan yang sudah terisi pada slot waktu yang sama
- ❌ Jumlah peserta tidak boleh melebihi kapasitas ruangan
- ❌ Tidak bisa booking ruangan berstatus nonaktif / maintenance

---

## 📊 Dashboard Admin

Widget yang tersedia di halaman dashboard Filament:

- 📦 Total Ruangan
- 📅 Total Booking
- ⏳ Booking Pending
- ✅ Booking Disetujui
- ❌ Booking Ditolak
- 👥 Total User
- 📈 Grafik Booking per Bulan (Bar Chart)

---

## 🌐 Halaman Frontend User

| Halaman | URL | Keterangan |
|---|---|---|
| Beranda | `/` | Landing page & ruangan unggulan |
| Login | `/login` | Form login |
| Register | `/register` | Form registrasi akun baru |
| Daftar Ruangan | `/ruangan` | List semua ruangan + filter |
| Detail Ruangan | `/ruangan/{id}` | Info lengkap & form booking |
| Form Booking | `/booking/create/{id}` | Formulir pengajuan booking |
| Riwayat Booking | `/booking` | Daftar booking milik user |
| Profil | `/profil` | Edit profil & password |

---

## 👨‍💻 Pengembang

| Nama | GitHub |
|---|---|
| mutazs21 | [@mutazs21](https://github.com/mutazs21) |

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan **Final Project** mata kuliah Sistem Informasi Berbasis Web.

---

<p align="center">Dibuat dengan ❤️ menggunakan Laravel 13 + Filament 5</p>
