---
# 📄 PRD: Sistem Pendukung Keputusan (SPK) Siswa Eligible SNBP
**Versi:** 1.0 (Final)
**Studi Kasus:** SMKN 5 Malang
---
## 1. Pendahuluan & Tujuan
Sistem ini dirancang untuk mengotomatisasi proses seleksi siswa *eligible* SNBP di SMKN 5 Malang yang sebelumnya dilakukan secara manual menggunakan Excel.
### 🎯 Tujuan Utama
* Menyeleksi **40% siswa terbaik** (±40 dari 105 siswa)
* Proses seleksi dilakukan secara **objektif, cepat, dan transparan**
### ⚙️ Metode Keputusan
* Menggunakan metode **Simple Additive Weighting (SAW)**
### 📊 Kriteria Utama
* Akumulasi nilai rata-rata pengetahuan rapor Semester 1 hingga Semester 5
---
## 2. Alur Pengguna (User Flow)
Sistem menggunakan mode *single-user* tanpa login untuk efisiensi operasional.
1. **Akses Dashboard**
User membuka halaman utama sistem
2. **Persiapan Data**
User mengunduh template CSV
3. **Unggah & Konfigurasi**
* Upload data siswa
* Input bobot tiap semester (S1–S5)
4. **Eksekusi Sistem**
* Validasi nilai minimum ≥ 85
* Jalankan perhitungan SAW
5. **Manajemen Hasil**
* Melihat ranking siswa
* Mengelola penggantian siswa
* Export laporan akhir
---
## 3. Arsitektur Teknologi
### 🧱 Backend
* **Framework:** Laravel 11 (PHP 8.2+)
### 🗄️ Database
* MySQL
### 🎨 Frontend
* Tailwind CSS
* JavaScript (interaktif tabel)
### 📦 Library Pendukung
* `Maatwebsite/Laravel-Excel` → Import/Export data
* `DomPDF` / `Snappy` → Generate PDF
---
## 4. Database Schema (MySQL)
| Tabel | Kolom Utama | Deskripsi |
| --------------- | ------------------------------------------ | ------------------------------------------ |
| **students** | id, nisn, nama, is_active | Data siswa, `is_active` untuk status aktif |
| **criterias** | id, name, weight, type | Kriteria (S1–S5), semua bertipe benefit |
| **grades** | id, student_id, criteria_id, score | Nilai per semester |
| **spk_results** | id, student_id, v_score, rank, is_eligible | Hasil akhir SAW |
---
## 5. Struktur Logika Backend (Laravel)
### 📂 Controller
* **StudentController**
* Download template
* Import data CSV
* Sinkronisasi ke database
* **ExportController**
* Export hasil ke Excel / PDF
### 🧠 Service
* **SAWService**
* `normalize()` → Hitung matriks R
* `calculatePreference()` → Hitung nilai V
* `filterEligible()` → Ranking & seleksi 40%
---
## 6. Implementasi Algoritma SAW
### 1. Matriks Keputusan (X)
Nilai rata-rata tiap semester sebagai alternatif
### 2. Normalisasi (R)
Semua kriteria adalah **benefit**
```math
R_{ij} = \frac{x_{ij}}{\max(x_j)}
```
### 3. Nilai Preferensi (V)
```math
V_i = \sum_{j=1}^{n} (W_j \times R_{ij})
```
---
## 7. Fitur Utama & UX Dashboard
### 🔽 Download Template
* CSV dengan format kolom standar
### 📤 Bulk Upload
* Drag & drop file CSV
### 📊 Summary Cards
* Total siswa
* Siswa lolos ≥ 85
* Kuota tersedia
### ⚖️ Weight Configuration
* Input bobot per semester
* Validasi total bobot = **100%**
---
## 8. Fitur Penggantian Siswa
### 🔁 Mekanisme
* User menonaktifkan `is_active`
### ⚙️ Otomatisasi
* Sistem menghitung ulang ranking
### 📈 Escalation
* Ranking berikutnya naik menggantikan
* Tetap harus memenuhi nilai ≥ 85
---
## 9. Pelaporan (Export)
### 📁 Format
* Excel → Arsip data
* PDF → Dokumen resmi
### 📄 Isi Laporan
* NISN
* Nama
* Skor SAW
* Ranking
* Status (Eligible / Tidak)
---
## ✅ Status Dokumen
PRD ini telah mencakup seluruh kebutuhan:
* Fungsional ✔️
* Teknis ✔️
* Algoritma ✔️
* UX ✔️
---

