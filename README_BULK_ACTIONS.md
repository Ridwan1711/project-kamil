# Fitur Bulk Actions - Pilih Banyak Pengguna

## Deskripsi
Fitur untuk memilih dan mengelola banyak siswa sekaligus dengan kemampuan update dan delete massal.

## Fitur Utama

### ✅ Checkbox Selection
- Checkbox di setiap baris data siswa
- Checkbox "Pilih Semua" di header tabel
- Indikator jumlah siswa yang dipilih
- Auto-hide/show bulk actions panel

### ✅ Bulk Actions Panel
- Muncul otomatis ketika ada siswa dipilih
- Menampilkan jumlah siswa terpilih
- Tombol "Pilih Semua" dan "Batal Pilih"
- Tombol "Update Terpilih" dan "Hapus Terpilih"

### ✅ Bulk Update
- Update kelas untuk siswa terpilih
- Update saldo untuk siswa terpilih
- Modal konfirmasi dengan detail update
- Validasi minimal satu field diisi

### ✅ Bulk Delete
- Hapus siswa terpilih beserta data terkait
- Konfirmasi sebelum penghapusan
- Cascade delete (transaksi, tabungan, siswa)
- Menggunakan database transaction

## Cara Penggunaan

### 1. Memilih Siswa
```javascript
// Pilih individual
- Klik checkbox di setiap baris siswa

// Pilih semua
- Klik checkbox "Pilih Semua" di header

// Batal pilih
- Klik "Batal Pilih" di bulk actions panel
```

### 2. Bulk Update
```javascript
// Klik "Update Terpilih"
- Modal akan muncul dengan form update
- Pilih kelas baru (opsional)
- Masukkan saldo baru (opsional)
- Klik "Update Siswa"
```

### 3. Bulk Delete
```javascript
// Klik "Hapus Terpilih"
- Konfirmasi dialog akan muncul
- Klik "OK" untuk melanjutkan
- Semua data terkait akan dihapus
```

## File yang Dibuat

### 1. `functions/bulkupdatesiswa.php`
- Function untuk update massal siswa
- Update kelas dan/atau saldo
- Validasi input dan error handling
- Session messages untuk feedback

### 2. `functions/bulkdeletesiswa.php`
- Function untuk delete massal siswa
- Cascade delete dengan transaction
- Hapus transaksi → tabungan → siswa
- Error handling dengan rollback

### 3. Update `views/pengguna.php`
- Tambah checkbox di setiap baris
- Tambah bulk actions panel
- Tambah modal bulk update
- JavaScript untuk interaksi

## Struktur Database

### Bulk Update
```sql
-- Update kelas
UPDATE siswa SET kelas = ? WHERE id = ?

-- Update saldo
UPDATE tabungans SET balance = ? WHERE siswa_id = ?
```

### Bulk Delete (Cascade)
```sql
-- Hapus transaksi
DELETE FROM transaksis WHERE siswa_id = ?

-- Hapus tabungan
DELETE FROM tabungans WHERE siswa_id = ?

-- Hapus siswa
DELETE FROM siswa WHERE id = ?
```

## Keamanan

### ✅ Validasi Input
- Cek array user_ids tidak kosong
- Validasi tipe data (intval)
- Minimal satu field untuk update

### ✅ Database Transaction
- Menggunakan transaction untuk bulk delete
- Rollback jika terjadi error
- Konsistensi data terjamin

### ✅ Prepared Statements
- Anti SQL injection
- Parameter binding yang aman
- Error handling yang proper

## UI/UX Features

### ✅ Responsive Design
- Bulk actions panel responsive
- Modal yang mobile-friendly
- Checkbox yang mudah diakses

### ✅ Visual Feedback
- Indikator jumlah terpilih
- Loading state saat proses
- Success/error messages
- Konfirmasi sebelum delete

### ✅ Accessibility
- Keyboard navigation
- Screen reader friendly
- Clear visual indicators

## JavaScript Functions

### Core Functions
```javascript
updateBulkActions()     // Update UI berdasarkan selection
selectAll()            // Pilih semua checkbox
deselectAll()          // Batal pilih semua
bulkUpdate()           // Buka modal update
bulkDelete()           // Proses bulk delete
```

### Event Handlers
```javascript
// Select all checkbox
selectAllCheckbox.addEventListener('change')

// Individual checkboxes
document.addEventListener('change')

// Search and filter
searchInput.addEventListener('input')
classFilter.addEventListener('change')
```

## Error Handling

### ✅ Client-side
- Validasi sebelum submit
- Konfirmasi untuk delete
- Disable button jika tidak ada selection

### ✅ Server-side
- Validasi input data
- Database transaction
- Detailed error messages
- Session feedback

## Performance

### ✅ Optimized Queries
- Prepared statements
- Batch processing
- Transaction management
- Minimal database calls

### ✅ UI Performance
- Debounced search
- Efficient DOM manipulation
- Lazy loading (jika diperlukan)
- Smooth animations
