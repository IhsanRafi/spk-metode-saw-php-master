# Panduan Migrasi SPK dari Pemilihan Supplier ke Pemilihan Siswa Terbaik

## Ringkasan Perubahan

Website SPK (Sistem Pendukung Keputusan) telah diubah dari **Pemilihan Supplier** menjadi **Pemilihan Siswa Terbaik** dengan metode SAW (Simple Additive Weighting).

## Perubahan Struktur Database

### Perubahan Tabel Utama:
- `supplier` → `siswa`
  - Field: `namaSupplier` → `namaSiswa`, `nisn` (NISN siswa)
  
- `jenis_barang` → `kelas`
  - Field: `namaBarang` → `namaKelas`

- `nilai_supplier` → `nilai_siswa`
  - Foreign key: `id_supplier` → `id_siswa`, `id_jenisbarang` → `id_kelas`

- `bobot_kriteria`
  - Field: `id_jenisbarang` → `id_kelas`

- `hasil`
  - Field: `id_supplier` → `id_siswa`, `id_jenisbarang` → `id_kelas`

### Kriteria Penilaian Siswa:
1. **Nilai Akademik** (Benefit) - 30%
   - 50-60: 0.25
   - 61-75: 0.5
   - 76-85: 0.75
   - 86-100: 1.0

2. **Kehadiran** (Benefit) - 25%
   - < 75%: 0.25
   - 75-84%: 0.5
   - 85-94%: 0.75
   - 95-100%: 1.0

3. **Kedisiplinan** (Benefit) - 25%
   - Kurang Disiplin: 0.25
   - Cukup Disiplin: 0.5
   - Disiplin: 0.75
   - Sangat Disiplin: 1.0

4. **Jumlah Pelanggaran Ketertiban** (Cost) - 20%
   - 0 Pelanggaran: 0.25
   - 1-2 Pelanggaran: 0.5
   - 3-4 Pelanggaran: 0.75
   - 5 Pelanggaran atau Lebih: 1.0

## Setup Database Baru

### Langkah 1: Backup Database Lama (Opsional)
Jika Anda masih membutuhkan data pemilihan supplier lama, backup file `spksaw.sql`

### Langkah 2: Hapus Database Lama
```sql
DROP DATABASE spksaw;
```

### Langkah 3: Buat Database Baru
```sql
CREATE DATABASE spksaw;
```

### Langkah 4: Import SQL Siswa
1. Buka phpMyAdmin (`http://localhost/phpmyadmin`)
2. Pilih database `spksaw`
3. Klik tab **Import**
4. Pilih file `spksaw_siswa.sql`
5. Klik **Go**

### Langkah 5: Verifikasi Data Awal
Database sekarang sudah berisi:
- **Kelas**: X-A, X-B, XI-A (dapat dihapus/ditambahkan sesuai kebutuhan)
- **Siswa**: 3 data contoh (dapat dihapus/ditambahkan sesuai kebutuhan)
- **Kriteria**: 4 kriteria penilaian siswa
- **Nilai Kriteria**: Skala penilaian untuk setiap kriteria
- **User Admin**: username: `admin`, password: gunakan panel login

## Navigasi Menu Baru

```
Beranda          → Halaman utama
├── Kelas        → Mengelola data kelas (sebelumnya Barang)
├── Siswa        → Mengelola data siswa (sebelumnya Supplier)
├── Kriteria     → Mengelola kriteria penilaian
├── Sub Kriteria → Mengelola nilai/skala kriteria
├── Bobot        → Mengelola bobot kriteria per kelas (sebelumnya per barang)
├── Penilaian    → Inputkan nilai siswa (sebelumnya nilai supplier)
├── Hasil        → Lihat peringkat siswa berdasarkan nilai
└── Keluar       → Logout
```

## File yang Telah Diubah/Dibuat

### File Baru:
- `spksaw_siswa.sql` - Database dump untuk siswa
- `page/siswa.php` - Halaman manajemen siswa
- `page/tambahsiswa.php` - Form tambah siswa
- `page/ubahsiswa.php` - Form edit siswa
- `page/kelas.php` - Halaman manajemen kelas
- `page/tambahkelas.php` - Form tambah kelas
- `page/ubahkelas.php` - Form edit kelas
- `MIGRASI_SISWA.md` - File dokumentasi ini

### File yang Dimodifikasi:
- `admin.php` - Title halaman
- `nav.php` - Menu utama
- `page.php` - Routing halaman (supplier→siswa, barang→kelas)
- `page/bobot.php` - Tampilan bobot
- `page/tambahbobot2.php` - Form bobot
- `page/ubahbobot2.php` - Form edit bobot
- `page/lihatbobot.php` - Lihat detail bobot
- `page/nilai.php` - Halaman penilaian
- `page/tambahnilai.php` - Form input nilai
- `page/ubahnilai.php` - Form edit nilai
- `page/lihatnilai.php` - Lihat detail nilai
- `page/hasil.php` - Halaman hasil penilaian
- `proses/prosestambah.php` - Tambah data (case siswa & kelas)
- `proses/prosesubah.php` - Edit data (case siswa & kelas)
- `proses/proseshapus.php` - Hapus data (case siswa & kelas)
- `proses/proseslihat.php` - Load data via AJAX (nilai siswa)

## Langkah Selanjutnya

1. **Hapus Data Contoh** (Opsional)
   - Buka menu Kelas → hapus X-A, X-B, XI-A
   - Buka menu Siswa → hapus 3 siswa contoh
   - Tambahkan kelas dan siswa Anda

2. **Setup Bobot Kriteria**
   - Menu Bobot → Tambah data
   - Pilih kelas, set bobot untuk setiap kriteria
   - Pastikan total bobot = 1.0 (atau sesuai kebutuhan)

3. **Input Nilai Siswa**
   - Menu Penilaian → Tambah data
   - Pilih siswa dan kelas
   - Input nilai untuk setiap kriteria

4. **Lihat Hasil**
   - Menu Hasil → Pilih kelas
   - Sistem akan menampilkan peringkat siswa berdasarkan nilai

## Catatan Penting

- Login menggunakan: **admin** / (password ada di database)
- Database kompatibel dengan MySQL/MariaDB
- File `.sql` dapat di-import ulang kapan saja untuk reset
- Jangan ubah struktur database secara manual, gunakan menu aplikasi

## Troubleshooting

### Error: "Database Error"
- Pastikan MySQL running
- Pastikan database `spksaw` sudah dibuat
- Check file `connect.php` untuk konfigurasi database

### Halaman tidak menampilkan data
- Clear browser cache (Ctrl+F5)
- Pastikan data sudah diinput melalui menu
- Check file permissions folder `page/` dan `proses/`

### Lupa Password Admin
Edit di database:
```sql
UPDATE user SET password=MD5('password_baru') WHERE username='admin';
```

Atau gunakan password default yang sudah di-hash di SQL file `spksaw_siswa.sql`

## Support

Untuk pertanyaan atau masalah, silakan referensi dokumentasi SPK metode SAW dan hubungi developer.

---
*Dokumentasi Migrasi SPK - Pemilihan Siswa Terbaik*
*Database Version: spksaw_siswa.sql*
