# ⌚ Dokumentasi Perancangan Sistem - NEXUS Time

Dokumentasi ini merinci pemodelan sistem fungsional dan struktural dari platform **NEXUS Time**, yaitu web store jual-beli **jam tangan pria dan wanita** yang dibangun berdasarkan pendekatan *Object-Oriented Analysis and Design (OOAD)*.

> 💡 **Catatan:** Diagram di bawah memakai sintaks **Mermaid** (otomatis tampil di GitHub/VS Code). Jika ingin versi gambar draw.io seperti dokumen sebelumnya, kamu bisa menggambar ulang berdasarkan penjelasan tiap bagian lalu mengganti blok Mermaid dengan tag `<img>`.

---

## 0. Konsep Sistem: Produk Berupa Barang Fisik

NEXUS Time menjual **barang fisik**, sehingga rancangannya berbeda dari toko produk digital. Sifat produk ini memengaruhi hampir semua diagram di bawah:

| Aspek | Jam tangan (barang fisik) | Dampak pada rancangan sistem |
|---|---|---|
| Stok | Jumlah terbatas dan berkurang setiap ada pembelian | Ada atribut `stok`; stok dicek saat checkout dan dikurangi setelah pembayaran sah |
| Kategori | Jam tangan **pria** dan **wanita** | Ada kelas `Kategori` agar katalog dapat dikelompokkan dan difilter |
| Pengiriman | Harus diantar ke alamat pembeli | Alamat pengiriman wajib saat checkout; ada aktor **Jasa Ekspedisi** dan nomor resi |
| Status pesanan | Lebih panjang dari produk digital | menunggu pembayaran → diproses → dikemas → dikirim → selesai (atau dibatalkan) |
| Penjualan berulang | Satu model dapat dibeli banyak kali selama stok masih ada | Relasi `JamTangan` ke `DetailPesanan` bersifat `0..*` |

---

## 1. Use Case Diagram (Interaksi Pengguna dengan Sistem)

```mermaid
%%{init: {'theme':'base','themeVariables':{'darkMode':true,'background':'#000000','mainBkg':'#000000','primaryColor':'#000000','primaryTextColor':'#ffffff','primaryBorderColor':'#ffffff','secondaryColor':'#000000','tertiaryColor':'#000000','lineColor':'#ffffff','textColor':'#ffffff','clusterBkg':'#000000','clusterBorder':'#ffffff','edgeLabelBackground':'#000000','noteBkgColor':'#000000','noteTextColor':'#ffffff','noteBorderColor':'#ffffff','actorBkg':'#000000','actorBorder':'#ffffff','actorTextColor':'#ffffff','actorLineColor':'#ffffff','signalColor':'#ffffff','signalTextColor':'#ffffff','labelBoxBkgColor':'#000000','labelBoxBorderColor':'#ffffff','labelTextColor':'#ffffff','loopTextColor':'#ffffff','activationBkgColor':'#000000','activationBorderColor':'#ffffff','sequenceNumberColor':'#000000','classText':'#ffffff','fontFamily':'Arial, sans-serif'}}}%%
flowchart LR
    P([Pelanggan])
    A([Admin])
    PG([Payment Gateway])
    EK([Jasa Ekspedisi])

    subgraph SYS[Sistem Website NEXUS Time]
        direction TB
        UC1(Registrasi Akun)
        UC2(Login)
        UC3(Lihat Katalog Jam Tangan)
        UC4(Lihat Detail Jam Tangan)
        UC5(Cari dan Filter Jam Tangan)
        UC6(Kelola Keranjang)
        UC7(Checkout Pesanan)
        UC8(Isi Alamat Pengiriman)
        UC9(Pilih Metode Pembayaran)
        UC10(Lihat Riwayat Pesanan)
        UC11(Kelola Data Jam Tangan)
        UC12(Lihat Daftar Pesanan)
        UC13(Ubah Status Pesanan)
        UC14(Kirim Pesanan via Ekspedisi)
    end

    P --- UC1 & UC2 & UC3 & UC4 & UC5 & UC6 & UC7 & UC10
    A --- UC11 & UC12 & UC13
    UC9 --- PG
    UC14 --- EK

    UC7 -. "«include»" .-> UC2
    UC7 -. "«include»" .-> UC8
    UC7 -. "«include»" .-> UC9
    UC5 -. "«extend»" .-> UC3
    UC14 -. "«extend»" .-> UC13
```

---

## 👥 A. Identifikasi Aktor (Actors)

Sistem ini melibatkan empat aktor dengan batas hak akses dan peran yang terdefinisi secara jelas:

*   **Pelanggan (*Primary Actor*)**: Pengguna akhir yang menjelajahi katalog jam tangan, mengelola keranjang, serta melakukan transaksi pembelian.
*   **Admin (*Secondary Actor*)**: Pengelola internal yang memperbarui data jam tangan dan stok, serta memantau dan memperbarui status pesanan masuk.
*   **Payment Gateway (*External Actor*)**: Sistem pihak ketiga (QRIS, E-Wallet, Transfer Bank) yang memproses dan mengesahkan pembayaran.
*   **Jasa Ekspedisi (*External Actor*)**: Sistem pihak ketiga yang menerima permintaan pengiriman, mengantar paket ke alamat pembeli, dan memberikan nomor resi.

---

## ⚙️ B. Pembongkaran Fungsionalitas (Use Cases)

### a. Fitur Spesifik Pelanggan
*   **Registrasi Akun:** Pendaftaran pengguna baru agar data kredensial tersimpan dalam basis data.
*   **Login:** Otentikasi pelanggan terdaftar untuk mengakses hak istimewa transaksi.
*   **Lihat Katalog Jam Tangan:** Menampilkan daftar jam tangan pria dan wanita beserta ringkasan (nama, merek, harga, ketersediaan stok).
*   **Lihat Detail Jam Tangan:** Menampilkan informasi rinci produk: merek, tipe (analog/digital), warna, deskripsi, harga, dan stok.
*   **Cari dan Filter Jam Tangan:** Mempersempit katalog berdasarkan kata kunci, kategori (pria/wanita), merek, dan rentang harga.
*   **Kelola Keranjang:** Penampung pesanan sementara untuk menambah atau mengurangi item sebelum dibayar.
*   **Checkout Pesanan:** Mengubah isi keranjang menjadi pesanan, termasuk mengisi alamat pengiriman dan memilih metode pembayaran.
*   **Lihat Riwayat Pesanan:** Memantau status dan histori transaksi pelanggan, termasuk nomor resi pengiriman.

### b. Fitur Spesifik Admin
*   **Kelola Data Jam Tangan:** Operasi tambah, ubah, hapus (*CRUD*) data produk, termasuk memperbarui harga, kategori, dan stok.
*   **Lihat Daftar Pesanan:** Memantau antrean transaksi masuk secara *real-time*.
*   **Ubah Status Pesanan:** Memperbarui tahapan pesanan (diproses → dikemas → dikirim → selesai), termasuk memicu pengiriman lewat ekspedisi.

---

## 🔗 C. Analisis Logika Relasi Pembatas (`<<include>>` dan `<<extend>>`)

a.  **Checkout Pesanan `<<include>>` Login**
    *   *Analisis:* Pelanggan bebas melihat katalog dan mengelola keranjang. Namun sebelum `Checkout Pesanan`, sistem wajib memicu `Login`. Transaksi tidak dapat dilanjutkan jika pelanggan belum terverifikasi, karena pesanan perlu terhubung ke identitas dan riwayat pembeli.
b.  **Checkout Pesanan `<<include>>` Isi Alamat Pengiriman**
    *   *Analisis:* Karena jam tangan adalah barang fisik, setiap checkout wajib memuat alamat tujuan. Tanpa alamat, pesanan tidak dapat diproses dan tidak bisa diserahkan ke ekspedisi.
c.  **Checkout Pesanan `<<include>>` Pilih Metode Pembayaran**
    *   *Analisis:* Setelah checkout divalidasi, sistem otomatis mengarahkan pengguna ke `Pilih Metode Pembayaran`, yang sekaligus memicu keterlibatan aktor **Payment Gateway**.
d.  **Cari dan Filter Jam Tangan `<<extend>>` Lihat Katalog Jam Tangan**
    *   *Analisis:* Pencarian dan filter bersifat opsional. Pelanggan dapat melihat katalog tanpa memakainya, dan fitur ini hanya berjalan **jika** pelanggan ingin mempersempit hasil.
e.  **Kirim Pesanan via Ekspedisi `<<extend>>` Ubah Status Pesanan**
    *   *Analisis:* Langkah ini hanya berjalan **jika** admin mengubah status pesanan menjadi *dikirim*. Pada saat itu sistem membuat permintaan pengiriman ke **Jasa Ekspedisi** dan menyimpan nomor resi yang diterima.

---

## 🔄 D. Penjelasan Runutan Logika Bisnis (Business Logic Flow)

*   **Fase Penjelajahan:** Pelanggan melihat katalog jam tangan, memakai pencarian dan filter, lalu membuka detail produk.
*   **Fase Akumulasi:** Item pilihan dimasukkan ke keranjang dan jumlahnya dapat diubah.
*   **Fase Validasi Transaksi:** Saat checkout, sistem memeriksa login dan stok, lalu pelanggan mengisi alamat pengiriman dan memilih metode pembayaran.
*   **Fase Pembayaran:** *Payment Gateway* mengesahkan pembayaran.
*   **Fase Pemenuhan Pesanan:**
    *   Setelah pembayaran sah, stok jam tangan berkurang dan status pesanan menjadi *diproses*.
    *   Admin mengemas pesanan, lalu mengubah status menjadi *dikirim*. Sistem meneruskan permintaan ke *Jasa Ekspedisi* dan menyimpan nomor resi.
    *   Pelanggan memantau resi di riwayat pesanan, dan status berubah menjadi *selesai* setelah paket diterima.

---

## 2. Context Diagram (Batasan & Aliran Data Sistem)

Diagram konteks memandang seluruh sistem sebagai satu proses tunggal dan memetakan aliran data masuk dan keluar dari entitas luar (*terminator*).

```mermaid
%%{init: {'theme':'base','themeVariables':{'darkMode':true,'background':'#000000','mainBkg':'#000000','primaryColor':'#000000','primaryTextColor':'#ffffff','primaryBorderColor':'#ffffff','secondaryColor':'#000000','tertiaryColor':'#000000','lineColor':'#ffffff','textColor':'#ffffff','clusterBkg':'#000000','clusterBorder':'#ffffff','edgeLabelBackground':'#000000','noteBkgColor':'#000000','noteTextColor':'#ffffff','noteBorderColor':'#ffffff','actorBkg':'#000000','actorBorder':'#ffffff','actorTextColor':'#ffffff','actorLineColor':'#ffffff','signalColor':'#ffffff','signalTextColor':'#ffffff','labelBoxBkgColor':'#000000','labelBoxBorderColor':'#ffffff','labelTextColor':'#ffffff','loopTextColor':'#ffffff','activationBkgColor':'#000000','activationBorderColor':'#ffffff','sequenceNumberColor':'#000000','classText':'#ffffff','fontFamily':'Arial, sans-serif'}}}%%
flowchart LR
    P([Pelanggan])
    A([Admin])
    PG([Payment Gateway])
    EK([Jasa Ekspedisi])
    S((Sistem Website NEXUS Time))

    P -- "Data registrasi/login, pencarian dan pilihan produk, keranjang, alamat pengiriman, metode pembayaran" --> S
    S -- "Katalog jam tangan & harga, konfirmasi & status pesanan, invoice, nomor resi" --> P

    A -- "Data jam tangan & stok, perubahan status pesanan" --> S
    S -- "Daftar pesanan masuk, data katalog terkini" --> A

    S -- "Permintaan pembayaran (metode & total)" --> PG
    PG -- "Status pembayaran (berhasil/gagal)" --> S

    S -- "Permintaan pengiriman (alamat & data paket)" --> EK
    EK -- "Nomor resi & status pengiriman" --> S
```

---

## 👥 A. Entitas Luar (External Entities)

*   **Pelanggan**: Memberikan data masukan pesanan dan menerima informasi timbal balik.
*   **Admin**: Menyuplai data pengaturan katalog dan stok, serta memperbarui progres pesanan.
*   **Payment Gateway**: Memproses validasi transaksi keuangan secara otomatis.
*   **Jasa Ekspedisi**: Menerima permintaan pengiriman dan mengantar paket ke alamat pembeli.

---

## 🔁 B. Aliran Data Masuk ke Sistem (Input Data Flows)

### a. Dari Pelanggan ke Sistem
*   **Data registrasi / login:** Kredensial akun pengguna untuk otentikasi.
*   **Pencarian dan pilihan produk:** Kata kunci, filter, serta jam tangan yang dipilih.
*   **Keranjang:** Item dan jumlah yang akan dibeli.
*   **Alamat pengiriman:** Alamat tujuan paket.
*   **Metode pembayaran:** Jalur transaksi keuangan pilihan pelanggan.

### b. Dari Admin ke Sistem
*   **Data jam tangan (tambah/ubah/hapus):** Detail produk seperti nama, merek, tipe, warna, kategori, harga, dan stok.
*   **Perubahan status pesanan:** Update tahapan pesanan (diproses/dikemas/dikirim/selesai).

### c. Dari Payment Gateway ke Sistem
*   **Status pembayaran (berhasil / gagal):** Respon sah atau tidaknya transaksi.

### d. Dari Jasa Ekspedisi ke Sistem
*   **Nomor resi & status pengiriman:** Nomor pelacakan dan perkembangan pengantaran paket.

---

## ↩️ C. Aliran Data Keluar dari Sistem (Output Data Flows)

### a. Dari Sistem ke Pelanggan
*   **Katalog jam tangan & harga:** Daftar produk beserta detailnya.
*   **Konfirmasi & status pesanan:** Nota transaksi dan progres pesanan.
*   **Invoice:** Bukti rincian pembelian.
*   **Nomor resi:** Informasi pelacakan paket (setelah pesanan dikirim).

### b. Dari Sistem ke Admin
*   **Daftar pesanan masuk:** Rincian pesanan baru yang harus diproses.
*   **Data katalog terkini:** Basis data produk dan stok yang sedang aktif.

### c. Dari Sistem ke Payment Gateway
*   **Permintaan pembayaran (metode & total):** Nominal tagihan dan metode pilihan pelanggan.

### d. Dari Sistem ke Jasa Ekspedisi
*   **Permintaan pengiriman (alamat & data paket):** Instruksi pengiriman setelah pesanan dikemas.

---

## 📌 D. Kesimpulan Batasan Sistem (System Boundary)

**Sistem Website NEXUS Time** bertindak sebagai **jembatan informasi otomatis**. Sistem tidak memproses uang secara mandiri (dialihkan ke *Payment Gateway*), dan tidak mengantar paket secara langsung (diteruskan ke *Jasa Ekspedisi*). Sistem hanya mengelola katalog, stok, pesanan, dan alur datanya.

---

## 3. Sequence Diagram (Alur Proses Checkout & Pembayaran)

Sequence diagram menggambarkan urutan kronologis pesan pada proses checkout hingga pembayaran selesai. Tahap pengiriman oleh ekspedisi berada di luar diagram ini dan dipicu admin lewat use case *Ubah Status Pesanan*.

```mermaid
%%{init: {'theme':'base','themeVariables':{'darkMode':true,'background':'#000000','mainBkg':'#000000','primaryColor':'#000000','primaryTextColor':'#ffffff','primaryBorderColor':'#ffffff','secondaryColor':'#000000','tertiaryColor':'#000000','lineColor':'#ffffff','textColor':'#ffffff','clusterBkg':'#000000','clusterBorder':'#ffffff','edgeLabelBackground':'#000000','noteBkgColor':'#000000','noteTextColor':'#ffffff','noteBorderColor':'#ffffff','actorBkg':'#000000','actorBorder':'#ffffff','actorTextColor':'#ffffff','actorLineColor':'#ffffff','signalColor':'#ffffff','signalTextColor':'#ffffff','labelBoxBkgColor':'#000000','labelBoxBorderColor':'#ffffff','labelTextColor':'#ffffff','loopTextColor':'#ffffff','activationBkgColor':'#000000','activationBorderColor':'#ffffff','sequenceNumberColor':'#000000','classText':'#ffffff','fontFamily':'Arial, sans-serif'}}}%%
sequenceDiagram
    actor C as Pelanggan
    participant F as Website (Frontend)
    participant B as Backend API
    participant D as Database
    participant PG as Payment Gateway

    C->>F: 1. Klik Checkout
    F-->>C: 2. Tampilkan form alamat dan metode bayar
    C->>F: 3. Isi alamat, pilih metode, klik Bayar
    F->>B: 4. POST /api/pesanan
    B->>D: 5. Cek stok jam tangan
    D-->>B: 6. Return stok

    alt stok tersedia
        B->>D: 7. INSERT pesanan (menunggu pembayaran)
        D-->>B: 8. Return id pesanan
        B->>PG: 9. Minta pembayaran (total, metode)
        PG-->>B: 10. Status pembayaran

        alt pembayaran berhasil
            B->>D: 11. UPDATE status -> diproses dan kurangi stok
            B-->>F: 12. Sukses + no pesanan
            F-->>C: 13. Tampilkan konfirmasi
        else pembayaran gagal
            B-->>F: 14. Respon pembayaran gagal
            F-->>C: 15. Tampilkan pesan gagal
        end
    else stok tidak cukup
        B-->>F: 16. Respon stok tidak cukup
        F-->>C: 17. Tampilkan pesan stok habis
    end
```

---

## 🏗️ A. Komponen & Objek Sistem (Lifelines)

1.  **Pelanggan**: Aktor yang menginisiasi tindakan dan menerima respon visual.
2.  **Website (Frontend)**: Antarmuka tempat pengguna berinteraksi.
3.  **Backend API**: Logika bisnis yang memproses permintaan frontend dan menjembatani data.
4.  **Database**: Penyimpanan terpusat data pesanan, produk dan stok, serta pembayaran.
5.  **Payment Gateway**: Pihak ketiga yang memvalidasi transaksi keuangan.

---

## 🔄 B. Kronologi Urutan Alur Utama (Sequential Messages)

a.  **Klik Checkout**: `Pelanggan` menekan tombol checkout.
b.  **Tampilkan form alamat dan metode bayar**: `Frontend` menampilkan isian alamat dan pilihan pembayaran.
c.  **Isi alamat, pilih metode, klik Bayar**: `Pelanggan` melengkapi data lalu menekan Bayar.
d.  **POST /api/pesanan**: `Frontend` mengirim data transaksi ke `Backend API`.
e.  **Cek stok jam tangan**: `Backend API` memeriksa ke `Database` apakah stok setiap item masih cukup.
f.  **Return stok**: `Database` mengembalikan data stok terkini.

---

## 🔀 C. Analisis Percabangan Kondisi (Fragment Alt)

### Kondisi A: [stok tersedia]
*   **7. INSERT pesanan (menunggu pembayaran)**: `Backend API` menyimpan pesanan berstatus *menunggu pembayaran*.
*   **8. Return id pesanan**: `Database` mengembalikan ID unik pesanan.
*   **9. Minta pembayaran (total, metode)** dan **10. Status pembayaran**: `Backend API` meminta otorisasi ke `Payment Gateway` dan menerima hasilnya.
*   **Cabang bersarang (alt):**
    *   *[pembayaran berhasil] (11-13)*: status pesanan menjadi *diproses* dan stok dikurangi, lalu pelanggan menerima nomor pesanan dan konfirmasi.
    *   *[pembayaran gagal] (14-15)*: pelanggan diberi notifikasi agar dapat mencoba kembali.

### Kondisi B: [stok tidak cukup]
*   **16. Respon stok tidak cukup** dan **17. Tampilkan pesan stok habis**: pesanan tidak dibuat dan pelanggan diminta menyesuaikan jumlah atau memilih produk lain.

---

## 4. Class Diagram (Struktur Objek & Basis Data)

```mermaid
%%{init: {'theme':'base','themeVariables':{'darkMode':true,'background':'#000000','mainBkg':'#000000','primaryColor':'#000000','primaryTextColor':'#ffffff','primaryBorderColor':'#ffffff','secondaryColor':'#000000','tertiaryColor':'#000000','lineColor':'#ffffff','textColor':'#ffffff','clusterBkg':'#000000','clusterBorder':'#ffffff','edgeLabelBackground':'#000000','noteBkgColor':'#000000','noteTextColor':'#ffffff','noteBorderColor':'#ffffff','actorBkg':'#000000','actorBorder':'#ffffff','actorTextColor':'#ffffff','actorLineColor':'#ffffff','signalColor':'#ffffff','signalTextColor':'#ffffff','labelBoxBkgColor':'#000000','labelBoxBorderColor':'#ffffff','labelTextColor':'#ffffff','loopTextColor':'#ffffff','activationBkgColor':'#000000','activationBorderColor':'#ffffff','sequenceNumberColor':'#000000','classText':'#ffffff','fontFamily':'Arial, sans-serif'}}}%%
classDiagram
    class User {
        <<abstract>>
        +int id
        +String name
        +String email
        +String password
        +login()
        +logout()
    }
    class Pelanggan {
        +registrasi()
        +lihatKatalog()
        +checkout()
        +lihatStatusPesanan()
    }
    class Admin {
        +kelolaJamTangan()
        +ubahStatusPesanan()
        +buatPengiriman()
    }
    class Keranjang {
        +int idKeranjang
        +List items
        +tambahItem()
        +ubahJumlah()
        +hapusItem()
        +hitungTotal()
    }
    class Kategori {
        +int id
        +String namaKategori
    }
    class JamTangan {
        +int id
        +String nama
        +String merek
        +String tipe
        +String warna
        +int harga
        +int stok
        +getDetail()
        +ubahHarga()
        +ubahStok()
    }
    class Pesanan {
        +int id
        +DateTime tanggal
        +String status
        +int totalHarga
        +String alamatPengiriman
        +buatPesanan()
        +hitungTotal()
        +ubahStatus()
    }
    class DetailPesanan {
        +int id
        +int jumlah
        +int hargaSatuan
        +int subtotal
        +hitungSubtotal()
    }
    class Pembayaran {
        +int id
        +String metode
        +int jumlahBayar
        +String status
        +DateTime waktuBayar
        +prosesPembayaran()
        +cekStatus()
    }
    class Pengiriman {
        +int id
        +String namaEkspedisi
        +String noResi
        +String statusPengiriman
        +DateTime tanggalKirim
        +buatPermintaan()
        +cekStatus()
    }

    User <|-- Pelanggan
    User <|-- Admin
    Pelanggan "1" --> "1" Keranjang : memiliki
    Pelanggan "1" --> "0..*" Pesanan : membuat
    Admin "1" --> "1..*" JamTangan : mengelola
    Kategori "1" --> "0..*" JamTangan : mengelompokkan
    Keranjang "1" --> "0..*" JamTangan : berisi
    Pesanan "1" --> "1..*" DetailPesanan : terdiri dari
    JamTangan "1" --> "0..*" DetailPesanan : termasuk
    Pesanan "1" --> "1" Pembayaran : memiliki
    Pesanan "1" --> "0..1" Pengiriman : dikirim melalui
```

---

## 🏛️ A. Struktur Kelas Utama dan Atribut (Classes & Attributes)

Sistem didukung oleh 10 kelas yang saling terhubung:

*   **User**: Super-class abstrak. *Atribut:* `id`, `name`, `email`, `password`. *Metode:* `login()`, `logout()`.
*   **Pelanggan**: Turunan User (konsumen). *Metode:* `registrasi()`, `lihatKatalog()`, `checkout()`, `lihatStatusPesanan()`.
*   **Admin**: Turunan User (pengelola). *Metode:* `kelolaJamTangan()`, `ubahStatusPesanan()`, `buatPengiriman()`.
*   **Keranjang**: Wadah item sementara. *Atribut:* `idKeranjang`, `items`. *Metode:* `tambahItem()`, `ubahJumlah()`, `hapusItem()`, `hitungTotal()`.
*   **Kategori**: Pengelompokan produk. *Atribut:* `id`, `namaKategori` (Pria/Wanita).
*   **JamTangan**: Produk yang dijual. *Atribut:* `id`, `nama`, `merek`, `tipe` (analog/digital), `warna`, `harga`, `stok`. *Metode:* `getDetail()`, `ubahHarga()`, `ubahStok()`.
*   **Pesanan**: Rekaman transaksi pembelian. *Atribut:* `id`, `tanggal`, `status`, `totalHarga`, `alamatPengiriman`. *Metode:* `buatPesanan()`, `hitungTotal()`, `ubahStatus()`.
*   **DetailPesanan**: Kelas perantara rincian item. *Atribut:* `id`, `jumlah`, `hargaSatuan`, `subtotal`. *Metode:* `hitungSubtotal()`.
*   **Pembayaran**: Rekaman validasi keuangan. *Atribut:* `id`, `metode`, `jumlahBayar`, `status`, `waktuBayar`. *Metode:* `prosesPembayaran()`, `cekStatus()`.
*   **Pengiriman**: Rekaman pengiriman paket. *Atribut:* `id`, `namaEkspedisi`, `noResi`, `statusPengiriman`, `tanggalKirim`. *Metode:* `buatPermintaan()`, `cekStatus()`.

---

## 🔗 B. Analisis Hubungan Pewarisan (Generalization / Inheritance)

*   **User** adalah *Parent Class*.
*   **Pelanggan** dan **Admin** adalah *Child Class* yang mewarisi atribut (`id`, `name`, `email`, `password`) dan fungsi (`login()`, `logout()`) dari User.

---

## 🔀 C. Hubungan Antar-Kelas dan Multiplisitas (Associations & Multiplicity)

*   **Pelanggan - Keranjang (`memiliki`)**: `1` ke `1`. Satu pelanggan hanya punya satu keranjang aktif.
*   **Pelanggan - Pesanan (`membuat`)**: `1` ke `0..*`. Satu pelanggan dapat membuat banyak pesanan (atau belum ada).
*   **Admin - JamTangan (`mengelola`)**: `1` ke `1..*`. Satu admin mengelola banyak data produk.
*   **Kategori - JamTangan (`mengelompokkan`)**: `1` ke `0..*`. Satu kategori memuat banyak jam tangan (atau belum ada).
*   **Keranjang - JamTangan (`berisi`)**: `1` ke `0..*`. Satu keranjang dapat berisi banyak jam tangan.
*   **Pesanan - DetailPesanan (`terdiri dari`)**: `1` ke `1..*`. Satu pesanan wajib punya minimal satu rincian.
*   **JamTangan - DetailPesanan (`termasuk`)**: `1` ke `0..*`. Satu model jam tangan dapat tercatat pada banyak rincian pesanan selama stok masih ada.
*   **Pesanan - Pembayaran (`memiliki`)**: `1` ke `1`. Satu pesanan dipasangkan dengan satu catatan pembayaran.
*   **Pesanan - Pengiriman (`dikirim melalui`)**: `1` ke `0..1`. Pengiriman baru tercatat setelah pesanan dikemas dan diserahkan ke ekspedisi, sehingga pesanan yang belum dikirim belum memiliki data pengiriman.

> 🔎 **Poin pembeda penting:** relasi `JamTangan` ke `DetailPesanan` bersifat `0..*` karena jam tangan adalah barang berstok yang bisa dibeli berulang kali, dibatasi oleh atribut `stok`. Sedangkan relasi `Pesanan` ke `Pengiriman` bersifat `0..1` karena tahap pengiriman hanya ada pada barang fisik dan baru terbentuk setelah pesanan dikemas.

*Developed with ⌚ by Kelompok ___ - Rekayasa Perangkat Lunak*
