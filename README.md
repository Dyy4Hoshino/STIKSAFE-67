# 🛡️ STIKSAFE-67

> 🔍 **Sistem Pemeriksaan Keamanan Berkas & Tautan (File & URL)**  
> Analisis ancaman dini menggunakan Machine Learning dan analisis statis tanpa mengeksekusi file di perangkat pengguna.

---

## 📑 Daftar Isi
1. [Tentang Sistem](#-tentang-sistem)
2. [Prasyarat](#-prasyarat)
3. [Instalasi Cepat](#-instalasi-cepat)
4. [Menjalankan Aplikasi](#-menjalankan-aplikasi-3-terminal)
5. [Akun Demo](#-akun-demo-seeder)
6. [Klasifikasi Hasil Scan](#-klasifikasi-hasil-scan)
7. [Solusi Masalah (Troubleshooting)](#-solusi-masalah-troubleshooting)

---

## 📌 Tentang Sistem

STIKSAFE-67 menggabungkan:
- 🌐 **Web Backend:** Laravel 12 (PHP 8.2+)
- 🤖 **ML Service:** Python FastAPI (EMBER2024 & Heuristic Rules)
- 🗄️ **Database:** MySQL
- ⚡ **Antrean Background:** Laravel Database Queue Worker
- 🛡️ **Offline Fallback:** Otomatis memakai *Heuristic Engine* jika service ML nonaktif

---

## ⚙️ Prasyarat

Pastikan telah terpasang:
- [x] **PHP >= 8.2** (ekstensi: `pdo_mysql`, `curl`, `mbstring`, `fileinfo`, `openssl`)
- [x] **Composer**
- [x] **MySQL Server** (Laragon / XAMPP / MySQL Service aktif)
- [x] **Python 3.11**
- [x] Browser modern (Chrome / Edge / Firefox)

---

## 🚀 Instalasi Cepat

### 1️⃣ Clone & Siapkan Database
```powershell
git clone https://github.com/Dyy4Hoshino/STIKSAFE-67.git
cd STIKSAFE-67
```

Nyalakan MySQL (misal klik **Start All** di Laragon), lalu buat database:
```sql
CREATE DATABASE stiksafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### 2️⃣ Setup Backend (Laravel)
```powershell
cd STIKSAFE-67-Laravel

# Pasang dependency
composer install

# Environment & Key
copy .env.example .env
php artisan key:generate
```

> 💡 **Catatan `.env`:** Pastikan konfigurasi database di file `.env` sudah benar:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=stiksafe
> DB_USERNAME=root
> DB_PASSWORD=
> ```

Lanjutkan migrasi database & link storage:
```powershell
php artisan migrate:fresh --seed
php artisan storage:link
```

---

### 3️⃣ Setup Machine Learning (Python)
Buka terminal baru di folder `STIKSAFE-67-ML`:
```powershell
cd STIKSAFE-67-ML

# Buat & aktifkan virtual environment
python -m venv .venv
Set-ExecutionPolicy -Scope Process -ExecutionPolicy RemoteSigned
.\.venv\Scripts\Activate.ps1

# Pasang pustaka
pip install -r requirements.txt
```

---

## 🖥️ Menjalankan Aplikasi (3 Terminal)

> ⚠️ **Penting:** Jalankan ketiganya secara bersamaan di terminal terpisah.

### 🟢 Terminal 1 — ML Service (Port 8001)
```powershell
cd STIKSAFE-67-ML
.\.venv\Scripts\Activate.ps1
.\run_real.bat
```
*(Berjalan di: `http://127.0.0.1:8001`)*

### 🔵 Terminal 2 — Website Utama (Port 8000)
```powershell
cd STIKSAFE-67-Laravel
php artisan serve --port=8000
```
*(Buka di browser: `http://127.0.0.1:8000`)*

### 🟠 Terminal 3 — Queue Worker (Pemroses Scan)
```powershell
cd STIKSAFE-67-Laravel
php artisan queue:work --queue=scans
```
*(Memproses file scan di latar belakang secara asynchronous)*

---

## 🔑 Akun Demo (Seeder)

| Role | Email | Password |
|---|---|---|
| 👑 **Administrator** | `adminstiksafe@stiksafe.local` | `TuDeYa22` |
| 👤 **User Biasa** | `userstiksafe@stiksafe.local` | `UserStikSafe2026!` |

---

## 📊 Klasifikasi Hasil Scan

| Label | Arti |
|---|---|
| 🟢 **Aman** | Tidak ditemukan indikasi ancaman berbahaya. |
| 🟡 **Mencurigakan** | Ada keanehan struktur kode/anomali; perlu diwaspadai. |
| 🔴 **Berbahaya** | Terdeteksi pola virus, malware, atau signature berbahaya. |
| ⚪ **Indikasi netral** | Pola belum dikenali secara spesifik; belum dijamin aman sepenuhnya. |

---

## 🛠️ Solusi Masalah (Troubleshooting)

### ❓ Scan file statusnya "Menunggu antrean (queued)" terus dan tidak selesai?
- **Penyebab:** Worker belum menyala.
- **Solusi:** Jalankan **Terminal 3** (`php artisan queue:work --queue=scans`).

### ❓ Radar ML di beranda berwarna merah / Offline?
- **Penyebab:** Python ML Service belum dijalankan atau port 8001 terblokir.
- **Solusi:** Jalankan **Terminal 1** (`.\run_real.bat`).  
- *Catatan:* Aplikasi tetap bisa memindai file via sistem darurat **Offline Heuristic Engine**.

### ❓ Gambar profil/avatar rusak (404 Not Found)?
- **Solusi:** Jalankan perintah `php artisan storage:link` di folder `STIKSAFE-67-Laravel`.

### ❓ Error `SQLSTATE[HY000] [2002] Connection refused`?
- **Penyebab:** MySQL belum aktif atau port bukan 3306.
- **Solusi:** Pastikan MySQL di Laragon/XAMPP sudah status **Running** dan nilai `DB_PORT` di `.env` sudah pas.

### ❓ Script PowerShell diblokir (`cannot be loaded because running scripts is disabled`)?
- **Solusi:** Jalankan ini sebelum aktivasi venv:
  ```powershell
  Set-ExecutionPolicy -Scope Process -ExecutionPolicy RemoteSigned
  ```

---

## 🔒 Catatan Keamanan
- ❌ **Jangan commit/push** file `.env`, file rahasia, atau kredensial produksi ke GitHub publik.
- ❌ **Hindari `php artisan migrate:fresh`** di server produksi karena akan menghapus seluruh data pengguna.
- ℹ️ Hasil pemindaian adalah deteksi dini mitigasi, bukan pengganti eksekusi sandbox dinamis penuh.
