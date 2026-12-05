# NEXUS Time - Dokumentasi Proyek

[⬅ Kembali ke profil kelompok](../README.md)

<div align="center">
<img src="assets/stats.svg" alt="stats" width="100%">
</div>

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-about.svg" alt="SYSTEM OVERVIEW" width="480">
</div>

**NEXUS Time** adalah website toko jam tangan online untuk pria dan wanita dengan fitur **Digital Twin**: setiap jam fisik punya data digital sendiri berisi nomor seri, kondisi, masa garansi, jadwal servis, dan riwayat servis. Status unit berubah otomatis mengikuti transaksi.

**Masalah yang diselesaikan:** pembeli jam tangan, terutama jam preloved, sering ragu soal kondisi dan keaslian barang. Dengan Digital Twin, informasi tiap unit bisa dilihat sebelum membeli.

**Tujuan:**
1. Memudahkan pelanggan mencari dan membeli jam tangan secara online.
2. Memberi transparansi kondisi, garansi, dan riwayat servis tiap unit.
3. Membantu admin (penjual) mengelola stok, pesanan, dan servis dalam satu sistem.

**Pengguna:** Pelanggan (pembeli) dan Admin (penjual, satu role yang sama).

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-features.svg" alt="MODULES" width="480">
</div>

| 🧑 Pelanggan | 🛠️ Admin (Penjual) |
|---|---|
| Daftar dan login | Kelola model jam dan unit |
| Cari dan filter jam (pria / wanita / unisex, analog / digital / smartwatch) | Ubah status unit |
| Lihat Digital Twin tiap unit | Catat riwayat servis |
| Keranjang dan checkout | Lihat dan ubah status pesanan |
| Pembayaran (simulasi QRIS, E-Wallet, Transfer Bank) | Laporan penjualan |
| Riwayat pesanan | |

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-arch.svg" alt="ARCHITECTURE" width="480">
</div>

```mermaid
flowchart LR
    P([Pelanggan]) --> F[Website / Frontend]
    A([Admin]) --> F
    F -->|REST API| B[Backend API Flask]
    B --> D[(Database SQLite)]
    B -->|minta pembayaran| G[Payment Gateway Simulasi]
    G -->|sukses / gagal| B
```

| Komponen | Tugas |
|---|---|
| **Frontend** | Menampilkan halaman dan menerima input pengguna, lalu meneruskan ke backend |
| **Backend API** | Menjalankan aturan bisnis: validasi login, cek unit tersedia, hitung total, ubah status |
| **Database** | Menyimpan data permanen: users, jam, unit_jam, pesanan, dan lainnya |
| **Payment Gateway** | Memproses pembayaran (simulasi) dan membalas sukses atau gagal |

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-db.svg" alt="DATABASE" width="480">
</div>

<details>
<summary><b>ERD</b></summary>

```mermaid
erDiagram
    USERS { int id PK
        string nama
        string email
        string password_hash
        string no_hp
        string alamat
        string role
        datetime created_at }
    JAM { int id PK
        string nama
        string merek
        string kategori
        string tipe
        int harga
        string deskripsi
        string gambar
        datetime created_at }
    UNIT_JAM { int id PK
        int jam_id FK
        string nomor_seri
        string kondisi
        int skor_kondisi
        date tanggal_beli
        date garansi_sampai
        date jadwal_servis
        string status
        datetime updated_at }
    KERANJANG { int id PK
        int user_id FK
        int unit_id FK
        int jumlah
        datetime created_at }
    PESANAN { int id PK
        int user_id FK
        int total_harga
        string alamat_kirim
        string status
        datetime created_at }
    DETAIL_PESANAN { int id PK
        int pesanan_id FK
        int unit_id FK
        int harga
        int subtotal }
    PEMBAYARAN { int id PK
        int pesanan_id FK
        string metode
        int jumlah_bayar
        string status_pembayaran
        datetime waktu_bayar }
    LOG_SERVIS { int id PK
        int unit_id FK
        date tanggal
        string catatan
        int biaya }
    USERS ||--o{ KERANJANG : memiliki
    USERS ||--o{ PESANAN : membuat
    JAM ||--o{ UNIT_JAM : memiliki
    UNIT_JAM ||--o{ KERANJANG : dimasukkan_ke
    UNIT_JAM ||--o{ DETAIL_PESANAN : dibeli_pada
    UNIT_JAM ||--o{ LOG_SERVIS : memiliki
    PESANAN ||--|{ DETAIL_PESANAN : berisi
    PESANAN ||--o| PEMBAYARAN : dibayar_dengan
```
</details>

<details>
<summary><b>Class Diagram</b></summary>

```mermaid
classDiagram
    class User { <<abstract>>
        -int id
        -String nama
        -String email
        -String passwordHash
        +login() boolean
        +logout() void }
    class Pelanggan { +register() boolean
        +cariJam(keyword) List
        +lihatDigitalTwin(unitId) UnitJam
        +checkout(alamatKirim) Pesanan
        +bayar(pesananId, metode) Pembayaran }
    class Admin { +kelolaJam() void
        +kelolaUnit() void
        +catatServis(unitId, catatan, biaya) LogServis
        +kelolaPesanan() void
        +lihatLaporan(periode) Laporan }
    class Jam { -int id
        -String nama
        -String merek
        -String kategori
        -String tipe
        -int harga }
    class UnitJam { -int id
        -String nomorSeri
        -String kondisi
        -int skorKondisi
        -Date garansiSampai
        -Date jadwalServis
        -String status
        +ubahStatus(status) void
        +cekGaransi() boolean }
    class LogServis { -int id
        -Date tanggal
        -String catatan
        -int biaya }
    class Keranjang { -int id
        -int jumlah }
    class Pesanan { -int id
        -int totalHarga
        -String alamatKirim
        -String status
        +buat() void
        +batalkan() void }
    class DetailPesanan { -int id
        -int harga
        -int subtotal }
    class Pembayaran { -int id
        -String metode
        -int jumlahBayar
        -String statusPembayaran
        +proses() void }
    User <|-- Pelanggan
    User <|-- Admin
    Jam "1" --> "0..*" UnitJam : memiliki
    UnitJam "1" --> "0..*" LogServis : riwayat servis
    Pelanggan "1" --> "0..*" Keranjang : memiliki
    Keranjang "0..*" --> "1" UnitJam : memuat
    Pelanggan "1" --> "0..*" Pesanan : membuat
    Pesanan "1" *-- "1..*" DetailPesanan : berisi
    DetailPesanan "0..*" --> "1" UnitJam : merujuk
    Pesanan "1" --> "0..1" Pembayaran : dibayar dengan
    Admin ..> Jam : mengelola
    Admin ..> UnitJam : mengelola
    Admin ..> LogServis : mencatat
```
</details>

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-life.svg" alt="UNIT LIFECYCLE" width="480">
</div>

Status tiap unit jam (Digital Twin) berubah otomatis mengikuti transaksi dan servis:

```mermaid
stateDiagram-v2
    [*] --> tersedia : unit ditambahkan admin
    tersedia --> di_booking : checkout dibuat
    di_booking --> terjual : pembayaran sukses
    di_booking --> tersedia : pembayaran gagal / pesanan dibatalkan
    tersedia --> perlu_servis : jadwal servis tiba
    perlu_servis --> tersedia : servis dicatat admin
    terjual --> [*]
```

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-flow.svg" alt="USER FLOW" width="480">
</div>

<div align="center">
<b>Use Case Diagram</b><br>
<img src="docs/Use_Case_NEXUS_Time.png" alt="Use Case" width="85%">
<br><br>
<b>Sequence Diagram: Login dan Checkout</b><br>
<img src="docs/Sequence_NEXUS_Time.png" alt="Sequence" width="85%">
</div>

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-api.svg" alt="API ENDPOINTS" width="480">
</div>

| Method | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | `/api/users/register` | Publik | Daftar akun |
| POST | `/api/users/login` | Publik | Login |
| GET | `/api/jam` | Publik | Katalog (filter `kategori`, `tipe`, `q`) |
| GET | `/api/jam/<id>` | Publik | Detail jam beserta unit fisiknya |
| GET | `/api/unit/<id>` | Publik | Digital Twin: kondisi, garansi, riwayat servis |
| GET / POST / DELETE | `/api/keranjang` | Pelanggan | Kelola keranjang |
| POST | `/api/pesanan` | Pelanggan | Checkout dan pembayaran |
| GET | `/api/pesanan` | Pelanggan | Riwayat pesanan |
| GET / PUT | `/api/admin/pesanan` | Admin | Lihat dan ubah status pesanan |
| POST | `/api/admin/jam`, `/api/admin/unit` | Admin | Tambah model jam dan unit |
| POST | `/api/admin/unit/<id>/servis` | Admin | Catat servis |
| GET | `/api/admin/laporan` | Admin | Laporan penjualan |

<div align="center">
<img src="assets/divider.svg" width="90%">
<br>
<img src="assets/title-log.svg" alt="MISSION LOG" width="480">
</div>

| Tahap | Hasil | Status |
|---|---|---|
| Sprint 1 | Context, ERD | ✅ Selesai |
| Sprint 2 | Use Case, Sequence, Class Diagram | ✅ Selesai |
| Sprint 2 | State Diagram | 🔄 Dalam proses |
| Implementasi | Backend (Flask + SQLite) dan Frontend | ✅ Selesai |
| Pengembangan lanjut | Upload foto produk, ulasan, pengiriman, payment gateway asli | 📝 Rencana |

## Cara Menjalankan

```bash
pip install -r requirements.txt
python app.py
```

Buka `http://localhost:5000`. Database dan data contoh dibuat otomatis.

| Role | Email | Password |
|---|---|---|
| Admin | admin@nexustime.id | admin123 |
| Pelanggan | pelanggan@nexustime.id | user123 |

> Pilih metode bayar **"Simulasi Gagal"** saat checkout untuk mencoba alur pembayaran gagal.

## Struktur Folder

```
repo/
├── README.md               # Profil kelompok
└── nexus-time/
    ├── DOKUMENTASI.md      # Dokumentasi proyek (file ini)
    ├── ERD_NEXUS_Time.md
    ├── docs/               # Gambar Use Case dan Sequence
    ├── assets/             # Gambar untuk README
    └── tools/
        └── generate_roster.py   # Pembuat kartu anggota
```


[⬅ Kembali ke profil kelompok](../README.md)
