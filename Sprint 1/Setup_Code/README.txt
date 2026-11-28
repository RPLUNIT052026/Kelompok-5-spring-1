# Setup Kode - NEXUS Time (Toko Jam Tangan Online)

Folder ini menandakan proyek siap masuk tahap development.

## Struktur Rencana

```
nexus-time/
├── backend/
│   ├── controllers/   # Logika alur (auth, produk, keranjang, pesanan)
│   ├── models/        # Model data (User, Produk, Pesanan)
│   ├── routes/        # Endpoint API
│   └── config/        # Konfigurasi database & environment (.env.example)
├── frontend/
│   ├── pages/         # Halaman (beranda, katalog, detail, keranjang, checkout)
│   ├── components/    # Komponen UI (kartu produk, filter, navbar)
│   └── assets/        # Gambar & style
├── database/
│   └── schema.sql     # Skema database
└── docs/              # Dokumen (function point, product backlog, diagram)
```

## Skema Database (Rencana)

| Tabel         | Keterangan                                                          |
| ------------- | ------------------------------------------------------------------- |
| `users`       | Data pembeli dan admin                                              |
| `categories`  | Kategori jam tangan (Pria, Wanita)                                  |
| `products`    | Jam tangan yang dijual (nama, merek, tipe, warna, harga, stok)      |
| `cart_items`  | Isi keranjang pembeli                                               |
| `orders`      | Data pesanan, alamat pengiriman, dan status pesanan                 |
| `order_items` | Rincian produk dalam satu pesanan                                   |
| `payments`    | Metode pembayaran, bukti transfer, dan status verifikasi            |
| `reviews`     | Ulasan pembeli terhadap produk                                      |

## Fitur Utama (Rencana)

- Registrasi & login pengguna
- Katalog jam tangan pria dan wanita dengan filter (kategori, merek, harga)
- Detail produk & keranjang / checkout
- Pengisian alamat pengiriman
- Pembayaran dan verifikasi pembayaran oleh admin
- Pengiriman pesanan dan pelacakan status
- Dashboard admin (kelola produk, pesanan, pengguna)

## Cara Menyiapkan Database

```bash
mysql -u root -p < database/schema.sql
```

Lalu salin `backend/config/.env.example` menjadi `backend/config/.env` dan isi sesuai komputer masing-masing.

## Status

- [x] Struktur folder dibuat
- [x] Skema database dirancang
- [ ] Implementasi kode
