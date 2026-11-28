> Sprint 2 · [Context](01-context.md) | [Use Case](02-usecase.md) | [Sequence](03-sequence.md) | **Class** | [State](05-state.md) · [README](README.md)

# Class Diagram — NEXUS Time

### 4.1 Diagram
```mermaid
classDiagram
    class User {
        <<abstract>>
        -int id
        -String nama
        -String email
        -String passwordHash
        -String noHp
        -String alamat
        -Date createdAt
        +login() boolean
        +logout() void
    }
    class Pelanggan {
        +register() boolean
        +cariJam(keyword) List
        +filterJam(kategori, tipe, harga) List
        +lihatDigitalTwin(unitId) UnitJam
        +checkout(alamatKirim) Pesanan
        +bayar(pesananId, metode) Pembayaran
    }
    class Admin {
        +kelolaJam() void
        +kelolaUnit() void
        +jadwalkanServis(unitId, tanggal) void
        +catatServis(unitId, catatan, biaya) LogServis
        +kelolaPesanan() void
        +lihatLaporan(periode) Laporan
    }
    class Jam {
        -int id
        -String nama
        -String merek
        -String kategori
        -String tipe
        -int harga
        -String deskripsi
        -String gambar
        +tampilDetail() String
        +hitungStokTersedia() int
    }
    class UnitJam {
        -int id
        -String nomorSeri
        -String kondisi
        -int skorKondisi
        -Date tanggalBeli
        -Date garansiSampai
        -Date jadwalServis
        -String status
        -Date updatedAt
        +ubahStatus(status) void
        +cekGaransi() boolean
        +perluServis() boolean
        +updateSkorKondisi(skor) void
    }
    class LogServis {
        -int id
        -Date tanggal
        -String catatan
        -int biaya
    }
    class Keranjang {
        -int id
        -int jumlah
        -Date createdAt
        +tambahUnit(unit) void
        +hapusUnit(unit) void
        +hitungSubtotal() int
    }
    class Pesanan {
        -int id
        -int totalHarga
        -String alamatKirim
        -String status
        -Date createdAt
        +buat() void
        +hitungTotal() int
        +ubahStatus(status) void
        +batalkan() void
    }
    class DetailPesanan {
        -int id
        -int harga
        -int subtotal
    }
    class Pembayaran {
        -int id
        -String metode
        -int jumlahBayar
        -String statusPembayaran
        -Date waktuBayar
        +proses() void
        +tandaiSukses() void
        +tandaiGagal() void
    }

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
    Admin ..> Pesanan : memproses
```

### 4.2 Penjelasan Relationship
| Relasi | Jenis | Keterangan |
|---|---|---|
| User → Pelanggan, Admin | Inheritance | Dibedakan lewat kolom `role` pada tabel `users`; atribut login diwarisi dari User |
| Jam → UnitJam | Association (1 ke 0..*) | Satu model jam punya banyak unit fisik dengan `nomorSeri` berbeda |
| UnitJam → LogServis | Association (1 ke 0..*) | Satu unit punya banyak riwayat servis (digital twin) |
| Pelanggan → Keranjang | Association (1 ke 0..*) | Setiap baris keranjang memuat satu unit jam |
| Keranjang → UnitJam | Association (0..* ke 1) | Satu unit bisa masuk keranjang beberapa pelanggan sebelum dipesan |
| Pesanan ◆— DetailPesanan | Composition | DetailPesanan tidak bisa ada tanpa Pesanan; `harga` disimpan sebagai snapshot saat checkout |
| DetailPesanan → UnitJam | Association (0..* ke 1) | Setiap detail merujuk ke satu unit fisik |
| Pesanan → Pembayaran | Association (1 ke 0..1) | Pembayaran dibuat saat pelanggan membayar (simulasi QRIS, E-Wallet, Transfer Bank) |
| Admin ⇢ Jam, UnitJam, LogServis, Pesanan | Dependency | Admin memakai class tersebut untuk kelola katalog, unit, servis, dan pesanan |

> **Digital twin** diwakili class `UnitJam`: satu objek = satu jam tangan fisik, dengan `nomorSeri`, `kondisi`, `skorKondisi`, `garansiSampai`, `jadwalServis`, dan `status` (`tersedia`, `di-booking`, `terjual`, `perlu_servis`) yang berubah mengikuti transaksi.

Class di atas selaras dengan tabel pada ERD (users, jam, unit_jam, keranjang, pesanan, detail_pesanan, pembayaran, log_servis).
