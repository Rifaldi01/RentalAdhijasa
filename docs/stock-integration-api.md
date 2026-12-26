# Integrasi Stok RentalAdhijasa ↔ PenjualanApp

Dokumen ini menjelaskan kontrak API integrasi dua arah. Implementasi pada dokumen ini berada di RentalAdhijasa. PenjualanApp harus mengimplementasikan endpoint pasangan sebelum pertukaran data berjalan end-to-end.

## Konfigurasi RentalAdhijasa

Tambahkan ke file .env:

```dotenv
STOCK_INTEGRATION_SYSTEM=rental
STOCK_INTEGRATION_SHARED_SECRET=buat-secret-random-panjang-yang-sama-di-kedua-aplikasi
PENJUALAN_APP_URL=https://alamat-penjualan-app.example
```

Jangan commit nilai secret ke Git. Kedua aplikasi harus menggunakan secret yang sama dan URL harus menunjuk ke root aplikasi PenjualanApp.

## Autentikasi

Semua endpoint integrasi memakai header X-Integration-Key berisi shared secret, serta Accept dan Content-Type application/json. Permintaan tanpa secret valid ditolak HTTP 401.

## Membuat permintaan dari PenjualanApp ke RentalAdhijasa

POST /api/integration/v1/transfers

Payload wajib berisi transfer_uuid, requester_system=penjualan, provider_system=rental, dan lines. Setiap baris berisi item_type (accessory atau item), remote_item_id, integration_uuid, name, serial_number (wajib untuk item), dan quantity.

Endpoint bersifat idempotent berdasarkan transfer_uuid. Kirim ulang UUID yang sama untuk retry, bukan membuat permintaan duplikat.

## Perubahan status permintaan Rental ke PenjualanApp

PATCH /api/integration/v1/transfers/{transfer_uuid}/status

Status yang didukung: approved, rejected, preparing, shipped, received, returned, cancelled.

Alur normal: pending → approved → preparing → shipped → received. Retur dapat dicatat setelah barang diterima.

## Catatan penting sebelum produksi

- Endpoint pasangan pada PenjualanApp belum dibuat. Tanpa endpoint tersebut, permintaan keluar akan tersimpan sebagai sync_pending atau gagal sinkron.
- Menu Employe menyediakan pencatatan permintaan, persetujuan, pengiriman, penerimaan, dan retur.
- Perubahan kuantitas stok belum dijalankan otomatis oleh modul ini. Sebelum produksi, kedua aplikasi perlu menerapkan reservasi/pengurangan stok ketika barang dikirim dan penambahan stok ketika penerima mengonfirmasi barang diterima, dengan transaksi database dan audit movement.
- Mapping Accessories menggunakan integration_uuid; mapping Item menggunakan UUID dan nomor seri. Jangan mencocokkan barang hanya berdasarkan nama.
- Uji integrasi di staging dengan backup database. Jangan gunakan migrate:fresh pada database yang berisi data.