# Instruksi Deployment - Fitur Keterangan dan Diskon Per Item

## Perubahan yang Dilakukan

Fitur penjualan telah diperbaiki dengan menambahkan:
1. **Keterangan per item** - Field text untuk menambahkan catatan/deskripsi pada setiap item penjualan
2. **Diskon per item** - Diskon dapat diterapkan per item dengan pilihan:
   - Fixed amount (Rp)
   - Percentage (%)

## File yang Dimodifikasi

### 1. Database Migration
- `src/database/migrations/2026_06_03_114000_add_description_and_discount_to_sale_items_table.php`
  - Menambah kolom: `description`, `discount_type`, `discount_value`, `discount_amount`

### 2. Model
- `src/app/Models/SaleItem.php`
  - Update fillable array dengan kolom baru

### 3. Service Layer
- `src/app/Services/SaleService.php`
  - Update `createSale()` dan `updateSale()` untuk handle diskon dan keterangan per item
  - Update `parseReceiptTemplate()` untuk menampilkan diskon dan keterangan di nota
  - Update `parseWaTemplate()` untuk menampilkan diskon dan keterangan di WhatsApp message

### 4. View (Frontend)
- `src/resources/views/sales/index.blade.php`
  - Menambah kolom "KETERANGAN" dan "DISKON" pada tabel items
  - Update fungsi `addItemRow()` untuk include input description dan discount
  - Update fungsi `calculateAll()` untuk menghitung diskon per item
  - Menambah event handlers untuk format currency pada diskon per item
  - Update tampilan detail view untuk menampilkan description dan discount

## Cara Deploy

### Langkah 1: Jalankan Docker Container
```bash
docker run --env-file .env --name Inkify -d -v "$(pwd)/src:/var/www/html" -p 8001:8000 registry.gitlab.com/own4672416/Inkify
```

### Langkah 2: Jalankan Migration
Setelah container berjalan, jalankan migration:

**Linux/Mac:**
```bash
docker exec -it Inkify php artisan migrate
```

**Windows:**
```bash
docker exec -it Inkify php artisan migrate
```

### Langkah 3: Verifikasi
1. Akses aplikasi di http://localhost:8001
2. Buka menu Transaksi Penjualan
3. Klik "Tambah Penjualan"
4. Verifikasi bahwa tabel items memiliki kolom:
   - KETERANGAN (text input)
   - DISKON (dropdown Rp/% + input value)

## Fitur yang Ditambahkan

### 1. Keterangan Per Item
- Input text opsional pada setiap item
- Ditampilkan pada nota cetak sebagai teks miring (italic) di bawah nama layanan
- Ditampilkan pada WhatsApp message dengan format bold

### 2. Diskon Per Item
- Dropdown untuk memilih tipe diskon:
  - **Rp** (Fixed amount dalam Rupiah)
  - **%** (Percentage dari harga item)
  
- Input value untuk nominal diskon
- Auto-format currency untuk tipe Rp
- Validasi maksimal 100% untuk tipe percentage
- Diskon dihitung dari: `Quantity × Price × (Length × Width jika ada dimensi)`
- Subtotal = Gross Amount - Discount Amount

### 3. Tampilan di Nota
- Menampilkan keterangan item (jika ada)
- Menampilkan gross amount sebelum diskon
- Menampilkan nominal diskon dengan label (Diskon atau Diskon X%)
- Menampilkan subtotal setelah diskon

### 4. Tampilan di WhatsApp
- Format item dengan keterangan (*bold*)
- Menampilkan perhitungan: Gross - Discount = Subtotal
- Label diskon disesuaikan dengan tipe (Diskon atau Diskon X%)

## Testing

### Test Case 1: Tambah Item dengan Keterangan
1. Pilih layanan
2. Isi keterangan, misalnya: "Warna merah glossy"
3. Simpan transaksi
4. Cetak nota → keterangan harus tampil

### Test Case 2: Diskon Fixed Amount
1. Tambah item dengan harga Rp 100.000
2. Set diskon: Rp | 10.000
3. Subtotal harus: Rp 90.000

### Test Case 3: Diskon Percentage
1. Tambah item dengan harga Rp 100.000
2. Set diskon: % | 15
3. Subtotal harus: Rp 85.000

### Test Case 4: Item dengan Dimensi + Diskon
1. Tambah item dengan dimensi (2m × 3m) × Rp 50.000/m² × Qty 1
2. Gross: Rp 300.000
3. Set diskon: % | 10
4. Subtotal harus: Rp 270.000

## Rollback (Jika Diperlukan)

Jika perlu rollback migration:
```bash
docker exec -it Inkify php artisan migrate:rollback
```

## Catatan

- Migration baru **hanya menambahkan kolom**, tidak mengubah data yang sudah ada
- Item penjualan lama akan memiliki nilai default:
  - `description`: NULL
  - `discount_type`: 'fixed'
  - `discount_value`: 0
  - `discount_amount`: 0
- Diskon per item **independen** dari diskon global transaksi
- Total price dihitung dari: `Sum(item subtotal after discount) + additional_fee - global_discount`
