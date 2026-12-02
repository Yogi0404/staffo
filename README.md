# STAFFO – Human Resource Information System (HRIS)

**STAFFO** adalah aplikasi berbasis web untuk membantu perusahaan mengelola administrasi dan operasional sumber daya manusia secara terintegrasi. Aplikasi ini dirancang untuk mempermudah pengelolaan data karyawan, absensi, pengajuan cuti, lembur, hingga penggajian dalam satu sistem.

STAFFO dikembangkan menggunakan **Laravel** dengan database **MySQL**, serta menerapkan sistem hak akses berdasarkan peran pengguna.

---

## ✨ Fitur Utama

### 1. Authentication & Role Management
- Login dan logout pengguna.
- Pengelolaan hak akses berdasarkan role.
- Pembagian akses Administrator, HR, dan Employee.
- Pengaturan akun pengguna.

### 2. Employee Management
- Pengelolaan data karyawan.
- Informasi departemen dan jabatan.
- Status kepegawaian.
- Detail profil karyawan.

### 3. Attendance Management
- Pengelolaan data kehadiran karyawan.
- Pencatatan dan pemantauan absensi.
- Rekapitulasi kehadiran.
- Pengelolaan jadwal kerja.

### 4. Leave Management
- Pengajuan cuti oleh karyawan.
- Persetujuan atau penolakan pengajuan.
- Pemantauan status pengajuan cuti.
- Riwayat pengajuan cuti.

### 5. Overtime Management
- Pengajuan lembur oleh karyawan.
- Validasi dan persetujuan lembur.
- Pencatatan durasi lembur.
- Perhitungan nominal upah lembur berdasarkan ketentuan yang dikonfigurasi.

### 6. Payroll Management
- Pengelolaan periode penggajian.
- Pengaturan komponen gaji.
- Perhitungan gaji pokok dan tunjangan.
- Perhitungan pendapatan lembur yang telah disetujui.
- Perhitungan potongan dan gaji bersih.
- Persetujuan payroll.
- Export data payroll ke CSV untuk simulasi transfer.

### 7. Dashboard & Reporting
- Dashboard berdasarkan role pengguna.
- Ringkasan informasi karyawan.
- Statistik kehadiran.
- Informasi pengajuan yang menunggu persetujuan.
- Rekapitulasi dan laporan HR.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.5.4 | Backend |
| Laravel 13 | Backend Framework |
| MySQL | Database |
| HTML5 | Struktur halaman |
| CSS3 | Styling |
| JavaScript | Interaksi antarmuka |
| Tailwind CSS | UI Framework |
| Composer | Dependency Management |

---

## 👥 Hak Akses Pengguna

STAFFO memiliki tiga role utama:

| Role | Hak Akses |
|---|---|
| Administrator | Mengelola sistem, pengguna, data karyawan, konfigurasi, dan payroll |
| HR | Mengelola administrasi SDM, data karyawan, serta validasi pengajuan |
| Employee | Mengakses profil, absensi, pengajuan cuti, lembur, dan informasi payroll pribadi |

---

## ⚙️ Instalasi dan Konfigurasi

### Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP 8.5 atau versi yang kompatibel.
- Composer.
- MySQL.
- Web browser.
- Ekstensi PHP yang dibutuhkan Laravel.

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/STAFFO.git
```

Masuk ke direktori project:

```bash
cd STAFFO
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows:

```bash
copy .env.example .env
```

Linux / macOS:

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

```sql
CREATE DATABASE nexthris;
```

Sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME=STAFFO
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexthris
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password database dengan konfigurasi lokal.

### 6. Jalankan Migration

```bash
php artisan migrate
```

Jika project menyediakan seeder:

```bash
php artisan db:seed
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://localhost:8000
```

---

## 📁 Struktur Direktori

Struktur utama aplikasi Laravel:

```text
STAFFO/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Administrator/
│   │       ├── HR/
│   │       └── Employee/
│   │
│   └── Models/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│
├── resources/
│   └── views/
│       ├── administrator/
│       ├── hr/
│       ├── employee/
│       └── layouts/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

---

## 💰 Sistem Perhitungan Payroll

STAFFO menggunakan pendekatan perhitungan payroll berdasarkan komponen pendapatan dan potongan.

**Rumus gaji kotor:**

```text
Gaji Kotor = Gaji Pokok + Total Pendapatan
```

**Rumus gaji bersih:**

```text
Gaji Bersih = Gaji Kotor - Total Potongan
```

Komponen pendapatan dapat mencakup:
- Gaji pokok.
- Tunjangan tetap.
- Tunjangan variabel.
- Insentif.
- Upah lembur yang telah disetujui.

Upah lembur dihitung berdasarkan dasar upah lembur, durasi, dan tarif pengali yang diterapkan.

---

## 📌 Catatan Pengembangan

- Export payroll CSV saat ini digunakan untuk kebutuhan rekapitulasi dan simulasi transfer.
- Nomor rekening pada export simulasi masih menggunakan data dummy.
- Aplikasi belum terintegrasi langsung dengan layanan perbankan.
- Konfigurasi perhitungan payroll perlu disesuaikan dengan kebijakan perusahaan dan ketentuan ketenagakerjaan yang berlaku.

---

## 🚀 Pengembangan Selanjutnya

Beberapa pengembangan yang dapat dilakukan:

- Integrasi notifikasi secara real-time.
- Pengembangan sistem approval bertingkat.
- Integrasi mesin fingerprint atau perangkat absensi.
- Integrasi payment gateway atau layanan perbankan.
- Pengembangan laporan dan analitik HR.
- Peningkatan keamanan dan audit aktivitas pengguna.

---

## 👨‍💻 Developer

**STAFFO – Human Resource Information System**

Developed as a web-based Human Resource Information System project.

**Technology:** Laravel · PHP · MySQL · Tailwind CSS

---

## 📄 License

Project ini dikembangkan untuk kebutuhan pembelajaran dan pengembangan sistem informasi manajemen sumber daya manusia. Ketentuan penggunaan dan distribusi dapat disesuaikan oleh pemilik repository.
