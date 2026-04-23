# 📚 PANDUAN LENGKAP MENJALANKAN PROGRAM SPK SAW

## ⚙️ PERSIAPAN AWAL

### 1️⃣ Pastikan XAMPP Sudah Jalan
```
- Buka XAMPP Control Panel
- Start Apache ✅
- Start MySQL ✅
```

### 2️⃣ Setup Database
```
- Buka http://localhost/phpmyadmin
- Klik database spksaw
- Tab SQL
- Copy-paste seluruh isi file: setup_database.sql
- Klik Go/Execute
- Tunggu sampai selesai ✅
```

---

## 🚀 LANGKAH-LANGKAH MENJALANKAN PROGRAM

### TAHAP 1: LOGIN
**URL:** `http://localhost/spk-metode-saw-php-master`

```
Username: admin
Password: admin123
Klik Login
```

**Harapan:** Masuk ke halaman utama (Beranda)

---

### TAHAP 2: INPUT KELAS
**Menu:** Klik "Kelas" di sidebar

**Form Input Kelas:**
```
Nama Kelas: X-A
Klik Simpan
```

**Harapan:** 
- Muncul alert "Kelas berhasil ditambahkan"
- Data muncul di tabel "Daftar Kelas"
- Bisa ubah/hapus data

**Tambah Beberapa Kelas Lagi:**
```
- X-B
- XI-A
- XI-B
- XII-A
```

---

### TAHAP 3: INPUT SISWA
**Menu:** Klik "Siswa" di sidebar

**Form Input Siswa:**
```
Nama Siswa: Ahmad Rizki
NISN: 1001001001
Klik Simpan
```

**Harapan:**
- Muncul alert "Siswa berhasil ditambahkan"
- Data muncul di tabel "Daftar Siswa"

**Tambah Beberapa Siswa Lagi:**
```
1. Budi Santoso (NISN: 1001001002)
2. Citra Dewi (NISN: 1001001003)
3. Dina Putri (NISN: 1001001004)
4. Eka Putra (NISN: 1001001005)
```

---

### TAHAP 4: KRITERIA
**Menu:** Klik "Kriteria" di sidebar

**Info Penting:** Kriteria sudah ada dari setup database:
```
✅ Nilai Akademik (Benefit)
✅ Kehadiran (Benefit)
✅ Kedisiplinan (Benefit)
✅ Jumlah Pelanggaran (Cost)
```

**Jika ingin tambah/edit/hapus:**
- Klik tombol Tambah/Ubah/Hapus di tabel

---

### TAHAP 5: SUB KRITERIA (Nilai Kriteria)
**Menu:** Klik "Sub Kriteria" di sidebar

**Info Penting:** Sub-kriteria sudah ada dari setup database

**Contoh nilai yang sudah ada:**

**Nilai Akademik (Benefit):**
```
0.25 = 50-60
0.50 = 61-75
0.75 = 76-85
1.00 = 86-100
```

**Kehadiran (Benefit):**
```
0.25 = < 75%
0.50 = 75-84%
0.75 = 85-94%
1.00 = 95-100%
```

**Kedisiplinan (Benefit):**
```
0.25 = Kurang Disiplin
0.50 = Cukup Disiplin
0.75 = Disiplin
1.00 = Sangat Disiplin
```

**Jumlah Pelanggaran (Cost):**
```
0.25 = 0 Pelanggaran
0.50 = 1-2 Pelanggaran
0.75 = 3-4 Pelanggaran
1.00 = 5+ Pelanggaran
```

---

### TAHAP 6: BOBOT KRITERIA
**Menu:** Klik "Bobot" di sidebar

**Form Input Bobot:**
```
Pilih Kelas: X-A

Kriteria:
- Nilai Akademik: 0.30 (30%)
- Kehadiran: 0.25 (25%)
- Kedisiplinan: 0.25 (25%)
- Jumlah Pelanggaran: 0.20 (20%)
  
Total Bobot: 1.00 ✅

Klik Simpan
```

**Catatan Penting:** 
- Total bobot harus = 1.00 (atau 100%)
- Bisa berbeda untuk setiap kelas

**Ulangi untuk kelas lain:**
```
Lakukan hal yang sama untuk kelas: X-B, XI-A, XI-B, XII-A
```

---

### TAHAP 7: INPUT PENILAIAN SISWA
**Menu:** Klik "Penilaian" di sidebar

**Form Input Penilaian:**
```
Pilih Kelas: X-A
Pilih Siswa: Ahmad Rizki

Nilai Kriteria:
- Nilai Akademik: 1.00 (86-100)
- Kehadiran: 1.00 (95-100%)
- Kedisiplinan: 0.75 (Disiplin)
- Jumlah Pelanggaran: 0.25 (0 Pelanggaran)

Klik Simpan
```

**Input Penilaian Untuk Siswa Lain di Kelas X-A:**
```
2. Budi Santoso
   - Nilai Akademik: 0.75 (76-85)
   - Kehadiran: 0.75 (85-94%)
   - Kedisiplinan: 0.75 (Disiplin)
   - Jumlah Pelanggaran: 0.50 (1-2 Pelanggaran)

3. Citra Dewi
   - Nilai Akademik: 0.75 (76-85)
   - Kehadiran: 0.75 (85-94%)
   - Kedisiplinan: 0.50 (Cukup Disiplin)
   - Jumlah Pelanggaran: 0.50 (1-2 Pelanggaran)

4. Dina Putri
   - Nilai Akademik: 0.50 (61-75)
   - Kehadiran: 0.50 (75-84%)
   - Kedisiplinan: 0.75 (Disiplin)
   - Jumlah Pelanggaran: 0.50 (1-2 Pelanggaran)

5. Eka Putra
   - Nilai Akademik: 0.50 (61-75)
   - Kehadiran: 0.50 (75-84%)
   - Kedisiplinan: 0.50 (Cukup Disiplin)
   - Jumlah Pelanggaran: 0.75 (3-4 Pelanggaran)
```

---

### TAHAP 8: LIHAT HASIL PENILAIAN
**Menu:** Klik "Hasil" di sidebar

**Langkah-langkah:**
```
1. Klik dropdown "Pilih Kelas"
2. Pilih: X-A
3. Tunggu hasil muncul
```

**Hasil yang Akan Ditampilkan:**

1. **Matriks Keputusan**
   - Tabel dengan nilai asli setiap siswa per kriteria

2. **Normalisasi Matriks Keputusan**
   - Nilai dinormalisasi berdasarkan rumus:
     - Benefit: nilai / max(nilai)
     - Cost: min(nilai) / nilai

3. **Perangkingan**
   - Hasil akhir = Σ (nilai normalisasi × bobot)
   - Menampilkan total skor per siswa

4. **Kesimpulan**
   - "Rekomendasi siswa terbaik di kelas X-A adalah: [Nama Siswa] dengan nilai [Skor]"

**Contoh Perhitungan Manual untuk Ahmad Rizki (X-A):**
```
Normalisasi:
- Nilai Akademik: 1.00/1.00 = 1.00
- Kehadiran: 1.00/1.00 = 1.00
- Kedisiplinan: 0.75/1.00 = 0.75
- Jumlah Pelanggaran: 0.25/1.00 = 0.25

Perangkingan:
= (1.00 × 0.30) + (1.00 × 0.25) + (0.75 × 0.25) + (0.25 × 0.20)
= 0.30 + 0.25 + 0.1875 + 0.05
= 0.7875 ✅

Ahmad Rizki seharusnya menjadi siswa terbaik!
```

---

### TAHAP 9: CETAK PDF (Opsional)
**Di halaman Hasil:**
```
1. Pilih Kelas: X-A
2. Klik Tombol "Cetak PDF"
3. Akan membuka tab baru dengan laporan PDF
4. Bisa print atau download
```

---

## 📋 CHECKLIST VERIFIKASI

```
✅ Database sudah dibuat (13 tabel)
✅ User admin bisa login
✅ Bisa tambah kelas (minimal 5)
✅ Bisa tambah siswa (minimal 5)
✅ Kriteria sudah ada (4 kriteria)
✅ Sub kriteria sudah ada (16 nilai)
✅ Bisa input bobot per kelas
✅ Bisa input penilaian siswa per kelas
✅ Hasil penilaian menampilkan 3 tabel (matriks, normalisasi, perangkingan)
✅ Hasil akhir menunjukkan siswa terbaik
✅ Bisa cetak PDF
```

---

## 🐛 TROUBLESHOOTING

### ❌ Error: "Database Error"
**Solusi:**
```
1. Pastikan MySQL running di XAMPP
2. Cek file connect.php:
   - localhost → benar
   - root → benar (nama user)
   - spksaw → benar (nama database)
3. Jalankan setup_database.sql lagi
```

### ❌ Data tidak tersimpan
**Solusi:**
```
1. Buka F12 → Console
2. Lihat error message
3. Cek form sudah diisi semua atau belum
4. Verifikasi di phpMyAdmin table sudah terisi
```

### ❌ Hasil tidak muncul
**Solusi:**
```
1. Pastikan sudah input penilaian siswa
2. Pastikan sudah set bobot kriteria untuk kelas tersebut
3. Refresh halaman (Ctrl+F5)
4. Coba kelas lain
```

### ❌ Login gagal
**Solusi:**
```
Username: admin
Password: admin123

(Bukan password lain, harus exactly ini)
```

---

## 💾 BACKUP DATABASE

Setelah selesai entry data, backup database:

**Via phpMyAdmin:**
```
1. Klik database spksaw
2. Tab Export
3. Format: SQL
4. Klik Go
5. File .sql akan terdownload
```

---

## 📞 KETERANGAN PENTING

- **Database:** MySQL/MariaDB
- **Framework:** Vanilla PHP
- **Method:** Simple Additive Weighting (SAW)
- **Total Tabel:** 13 tabel
- **User Default:** admin / admin123

---

**Selamat menjalankan program! 🚀**

