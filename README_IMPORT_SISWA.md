# Import Data Siswa

## Deskripsi
Function untuk import data siswa secara massal dengan saldo awal 0. Function ini mendukung import dari file CSV dan input manual.

## Fitur
- Import data siswa dari file CSV
- Import data siswa dari input manual (array)
- Validasi data sebelum import
- Pengecekan duplikasi data
- Saldo awal otomatis 0 untuk semua siswa
- Pesan feedback sukses/error yang detail

## Format CSV
File CSV harus memiliki format sebagai berikut:
```csv
nama,kelas
Ahmad Rizki,10A
Budi Santoso,10A
Citra Dewi,10B
```

## Cara Penggunaan

### 1. Import dari File CSV
```html
<form action="/db_tabungan/functions/importsiswa.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="csv_file" accept=".csv" required>
    <button type="submit">Import CSV</button>
</form>
```

### 2. Import Manual (Array)
```html
<form action="/db_tabungan/functions/importsiswa.php" method="POST">
    <div id="siswa-container">
        <div class="siswa-row">
            <input type="text" name="name[]" placeholder="Nama Siswa" required>
            <input type="text" name="kelas[]" placeholder="Kelas" required>
        </div>
    </div>
    <button type="button" onclick="addSiswaRow()">Tambah Siswa</button>
    <button type="submit" name="import_manual">Import Data</button>
</form>
```

## Validasi
- Nama dan kelas tidak boleh kosong
- Cek duplikasi data (nama + kelas)
- Validasi format file CSV
- Pesan error yang informatif

## Output
- Redirect ke halaman pengguna.php
- Session message untuk feedback:
  - `$_SESSION["succes"]` - Jumlah data berhasil diimport
  - `$_SESSION["gagal"]` - Detail error jika ada

## Struktur Database
Function ini akan insert data ke 2 tabel:
1. `siswa` - Menyimpan data siswa (id, name, kelas)
2. `tabungans` - Menyimpan saldo awal 0 (siswa_id, balance)

## Keamanan
- Menggunakan prepared statements untuk mencegah SQL injection
- Validasi input data
- Sanitasi data sebelum insert
- Pengecekan tipe file untuk upload CSV
