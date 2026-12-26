# Integrasi Stok RentalAdhijasa ↔ PenjualanApp

Integrasi berjalan dua arah dengan database masing-masing. Kedua aplikasi tidak mengakses database satu sama lain. Pertukaran dilakukan melalui API dengan shared secret dan mapping UUID.

## Konfigurasi RentalAdhijasa

Tambahkan ke `.env`:

```dotenv
STOCK_INTEGRATION_SYSTEM=rental
STOCK_INTEGRATION_SHARED_SECRET=buat-secret-random-panjang-yang-sama-di-kedua-aplikasi
PENJUALAN_APP_URL=https://alamat-penjualan-app.example
```

PenjualanApp memakai secret yang sama dan `ADHIJASA_RENTAL_URL` yang menunjuk ke root RentalAdhijasa. Jangan commit nilai secret ke Git.

## Mapping

Di RentalAdhijasa, Employe membuka menu Integrasi Penjualan → Mapping Barang. Buat mapping lokal Rental untuk Accessories dan Item. Masukkan ID lokal barang PenjualanApp pada field remote ID. UUID yang dihasilkan Rental harus disalin ke mapping barang pasangannya di PenjualanApp.

- Accessories: cocokkan record Accessories pada kedua aplikasi menggunakan UUID yang sama.
- Item: serial number harus sama di kedua aplikasi dan UUID mapping harus sama.
- ID database lokal boleh berbeda; API memvalidasi UUID, remote ID, tipe barang, dan serial number.

## Alur dua arah

**Rental meminta dari PenjualanApp**
1. Employe Rental membuat permintaan.
2. PenjualanApp menerima dan menyetujui permintaan.
3. PenjualanApp menyiapkan dan mengirim barang; stok Accessories berkurang dan Item ditandai eksternal.
4. Rental mengonfirmasi penerimaan; stok Accessories bertambah dan Item tersedia di Rental.
5. Jika dikembalikan, Rental mencatat retur; stok Rental berkurang dan PenjualanApp memulihkan stoknya.

**PenjualanApp meminta dari Rental**
1. Gudang PenjualanApp membuat permintaan.
2. Rental menerima, menyetujui, menyiapkan, dan mengirim.
3. Saat dikirim, stok Accessories Rental berkurang dan Item ditandai eksternal.
4. PenjualanApp mengonfirmasi penerimaan; stok Accessories bertambah dan Item menjadi tersedia di PenjualanApp.
5. Jika dikembalikan, PenjualanApp mencatat retur; stok PenjualanApp berkurang dan Rental memulihkan stoknya.

Mutasi stok dilakukan dalam transaksi database dengan row lock dan penanda waktu agar tidak terproses dua kali. Item memakai flag `items.is_external` di RentalAdhijasa; PenjualanApp memakai `items.is_external` dan `item_ins.is_external`. Flag tersebut mencegah Item yang sedang berada di aplikasi lain dipakai bersamaan dalam daftar ketersediaan dan permintaan internal.

## API

Semua endpoint memakai header `X-Integration-Key`:

- `POST /api/integration/v1/transfers`
- `PATCH /api/integration/v1/transfers/{transfer_uuid}/status`

UUID transfer idempotent: retry dengan UUID dan payload yang sama tidak membuat transfer duplikat; UUID sama dengan payload berbeda ditolak. Callback status menerima hanya transisi yang sah sesuai arah transfer.

## Migrasi dan pengujian

Backup database sebelum deploy. Jalankan migrasi normal pada kedua aplikasi:

```bash
php artisan migrate --force
php artisan route:list
php artisan test
```

Jangan gunakan `migrate:fresh` pada database berisi data. GitHub Actions pada MySQL 8 telah lulus: Composer install, seluruh migrasi, tes API dan mutasi stok dua arah, serta PHP syntax check. Uji live antar-server dengan URL, secret, mapping, dan data staging tetap wajib sebelum merge/produksi.
