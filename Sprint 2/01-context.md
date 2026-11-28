> Sprint 2 · **Context** | [Use Case](02-usecase.md) | [Sequence](03-sequence.md) | [Class](04-class.md) | [State](05-state.md) · [README](README.md)

# Context Diagram — NEXUS Time

### 1.1 Tujuan
Menunjukkan NEXUS Time sebagai satu sistem utuh beserta entitas eksternal yang berinteraksi dengannya dan aliran data di antaranya.

### 1.2 Diagram
```mermaid
%%{init: {"theme":"base","themeVariables":{"fontFamily":"Helvetica, Arial, sans-serif","fontSize":"15px","lineColor":"#2b2b2b","edgeLabelBackground":"#ffffff"},"flowchart":{"curve":"linear","nodeSpacing":70,"rankSpacing":150,"padding":18}}}%%
flowchart LR
    PB["<b>Pembeli</b><br/><i>aktor</i>"]
    PG["<b>Payment Gateway</b><br/><i>sistem eksternal</i>"]
    NT(("<b>NEXUS Time</b><br/>Sistem Toko<br/>Jam Tangan"))
    AD["<b>Admin</b><br/><i>aktor</i>"]
    EM["<b>Layanan Email</b><br/><i>sistem eksternal</i>"]
    EK["<b>Jasa Ekspedisi</b><br/><i>sistem eksternal</i>"]

    PB -- "Registrasi, login, pencarian, pesanan,<br/>alamat, bukti bayar, ulasan" --> NT
    NT -- "Katalog jam tangan, invoice,<br/>status pesanan, nomor resi" --> PB

    PG -- "Status pembayaran" --> NT
    NT -- "Permintaan pembayaran" --> PG

    NT -- "Daftar pesanan,<br/>laporan penjualan dan stok" --> AD
    AD -- "Data produk, verifikasi<br/>pembayaran, pengiriman pesanan" --> NT

    NT -- "Permintaan kirim notifikasi" --> EM
    EM -- "Status pengiriman email" --> NT

    NT -- "Permintaan pengiriman<br/>(alamat dan data paket)" --> EK
    EK -- "Nomor resi dan<br/>status pengiriman" --> NT

    classDef aktor fill:#D3E3F3,stroke:#2b2b2b,stroke-width:1.5px,color:#1b1b1b
    classDef eksternal fill:#F6E6B4,stroke:#2b2b2b,stroke-width:1.5px,color:#1b1b1b
    classDef sistem fill:#D8EBD0,stroke:#2b2b2b,stroke-width:2.5px,color:#1b1b1b
    class PB,AD aktor
    class PG,EM,EK eksternal
    class NT sistem
    linkStyle default stroke:#2b2b2b,stroke-width:1.5px
```

### 1.3 Penjelasan Entitas Eksternal
| Entitas | Peran | Input ke sistem | Output dari sistem |
|---|---|---|---|
| Pembeli | Pengguna yang membeli jam tangan | Registrasi, login, pencarian, checkout, alamat pengiriman, bukti bayar, ulasan | Katalog, invoice, status pesanan, nomor resi |
| Admin | Pengelola toko | Data produk jam tangan, verifikasi pembayaran, pengiriman pesanan | Daftar pesanan, laporan penjualan dan stok |
| Payment Gateway | Layanan pembayaran pihak ketiga | Status pembayaran | Permintaan pembayaran |
| Layanan Email | Pengirim notifikasi | Status pengiriman email | Permintaan kirim notifikasi |
| Jasa Ekspedisi | Pengantar paket ke alamat pembeli | Nomor resi dan status pengiriman | Permintaan pengiriman (alamat dan data paket) |

### 1.4 Batas Sistem
- **Di dalam sistem:** katalog jam tangan pria dan wanita, keranjang, checkout, alamat pengiriman, verifikasi pembayaran, pengiriman pesanan, ulasan, laporan.
- **Di luar sistem:** proses di bank/e-wallet, pengantaran fisik paket oleh ekspedisi, penyedia email.
