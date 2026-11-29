<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NEXUS TIME - Toko Jam Online</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#faf7f2;
    --ink:#1b1b1f;
    --mute:#777;
    --gold:#b8924a;
    --line:#e8e1d5;
    --card:#fff;
}

* { box-sizing:border-box; }

body {
    margin:0;
    background:var(--bg);
    color:var(--ink);
    font:15px Inter,sans-serif;
}

header {
    display:flex;
    align-items:center;
    padding:16px 6%;
    border-bottom:1px solid var(--line);
    position:sticky;
    top:0;
    background:var(--bg);
    z-index:5;
}

.logo {
    font:700 27px "Cormorant Garamond",serif;
    letter-spacing:4px;
}

.logo span { color:var(--gold); }

header button { margin-left:auto; }

button {
    cursor:pointer;
    border:0;
    border-radius:7px;
    padding:10px 16px;
    background:var(--gold);
    color:white;
    font:inherit;
}

button:disabled {
    opacity:.4;
    cursor:not-allowed;
}

main {
    max-width:1150px;
    margin:auto;
    padding:25px;
}

.hero {
    text-align:center;
    padding:65px 15px;
}

.hero small {
    color:var(--gold);
    letter-spacing:4px;
}

.hero h1 {
    font:600 clamp(38px,6vw,65px) "Cormorant Garamond",serif;
    margin:12px 0;
}

.hero p { color:var(--mute); }

.bar {
    display:flex;
    gap:10px;
    margin:20px 0;
}

input, textarea, select {
    padding:11px;
    border:1px solid var(--line);
    border-radius:7px;
    width:100%;
    font:inherit;
}

.grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card {
    background:var(--card);
    border:1px solid var(--line);
    border-radius:12px;
    overflow:hidden;
}

.pic {
    padding:20px;
    background:#f0e9dc;
    text-align:center;
}

.pic img {
    width:100%;
    height:180px;
    object-fit:contain;
}

.watch {
    width:150px;
    height:150px;
    margin:auto;
    border-radius:50%;
    background:var(--dial,#f4ecd8);
    border:12px solid var(--case,#c9a063);
    display:flex;
    justify-content:center;
    align-items:center;
    font:600 22px Georgia;
    color:#555;
}

.info { padding:16px; }
.info h3 { font:600 23px "Cormorant Garamond",serif; margin:5px 0; }
.info p { color:var(--mute); font-size:13px; min-height:38px; }
.cat { color:var(--gold); font-size:11px; text-transform:uppercase; }
.price { font-weight:600; margin:12px 0; }
.stok { color:var(--mute); font-size:12px; margin-bottom:10px; }

.shade {
    display:none;
    position:fixed;
    inset:0;
    background:#0008;
    z-index:10;
}

.shade.open { display:block; }

.drawer {
    position:fixed;
    z-index:11;
    top:0;
    right:-450px;
    width:min(420px,100%);
    height:100%;
    overflow:auto;
    background:var(--bg);
    padding:22px;
    transition:.3s;
}

.drawer.open { right:0; }

.cart-item {
    display:flex;
    justify-content:space-between;
    gap:10px;
    border-bottom:1px solid var(--line);
    padding:12px 0;
}

.cart-item button {
    padding:5px 10px;
}

label {
    display:block;
    margin:12px 0 5px;
    font-size:13px;
}

.total {
    font-size:20px;
    font-weight:bold;
    margin:20px 0;
}

footer {
    text-align:center;
    padding:30px;
    color:var(--mute);
}

.toast {
    position:fixed;
    bottom:20px;
    left:50%;
    transform:translateX(-50%);
    background:#222;
    color:white;
    padding:12px 20px;
    border-radius:30px;
    display:none;
    z-index:20;
}

.toast.show { display:block; }

@media(max-width:600px) {
    .bar { flex-direction:column; }
    main { padding:15px; }
}
</style>
</head>

<body>

<header>
    <div class="logo">NEXUS <span>TIME</span></div>
    <button onclick="openCart()">
        Keranjang (<span id="jumlah">0</span>)
    </button>
</header>

<main>

    <section class="hero">
        <small>KOLEKSI PRIA & WANITA</small>
        <h1>Setiap Detik<br>Layak Bergaya</h1>
        <p>Jam tangan pilihan dengan desain abadi dan kualitas terbaik.</p>
    </section>

    <h2>Koleksi Jam Tangan</h2>

    <div class="bar">
        <input id="cari" placeholder="Cari nama jam tangan..." oninput="tampilkanProduk()">

        <select id="kategori" onchange="tampilkanProduk()">
            <option value="">Semua Kategori</option>
            <option>Klasik</option>
            <option>Sport</option>
            <option>Minimalis</option>
            <option>Smartwatch</option>
        </select>
    </div>

    <div class="grid" id="produk">
        Memuat produk...
    </div>

</main>

<footer>
    © 2026 NEXUS TIME - Waktu adalah gaya.
</footer>

<div class="shade" id="shade" onclick="tutupCart()"></div>
<aside class="drawer" id="drawer"></aside>
<div class="toast" id="toast"></div>

<script>
const API = "api/admin.php?a=";

let produk = [];
let keranjang = [];

function rupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

function pesan(teks) {
    const el = document.getElementById("toast");
    el.textContent = teks;
    el.classList.add("show");

    setTimeout(() => el.classList.remove("show"), 2500);
}

async function ambilProduk() {
    try {
        const response = await fetch(API + "shop_data");
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "Gagal mengambil produk.");
        }

        produk = data.products;
        tampilkanProduk();
        hitungKeranjang();

    } catch (error) {
        document.getElementById("produk").innerHTML =
            "Gagal mengambil data produk: " + error.message;
    }
}

function gambarJam(p) {
    if (p.img) {
        return `<img src="${p.img}" alt="${p.name}">`;
    }

    return `
        <div class="watch"
            style="--case:${p.c || '#c9a063'};
                   --dial:${p.d || '#f4ecd8'}">
            ${p.name.substring(0,1)}
        </div>
    `;
}

function tampilkanProduk() {
    const cari = document.getElementById("cari").value.toLowerCase();
    const kategori = document.getElementById("kategori").value;

    const hasil = produk.filter(p => {
        return p.name.toLowerCase().includes(cari) &&
        (!kategori || p.cat === kategori);
    });

    const tempat = document.getElementById("produk");

    if (hasil.length === 0) {
        tempat.innerHTML = "Produk tidak ditemukan.";
        return;
    }

    tempat.innerHTML = hasil.map(p => `
        <div class="card">
            <div class="pic">${gambarJam(p)}</div>

            <div class="info">
                <div class="cat">${p.g} - ${p.cat}</div>
                <h3>${p.name}</h3>
                <p>${p.desc || ""}</p>

                <div class="price">${rupiah(p.price)}</div>
                <div class="stok">Stok: ${p.stock}</div>

                <button
                    onclick="tambahKeranjang(${p.id})"
                    ${p.stock <= 0 ? "disabled" : ""}>
                    + Keranjang
                </button>
            </div>
        </div>
    `).join("");
}

function tambahKeranjang(id) {
    const p = produk.find(x => Number(x.id) === Number(id));

    const ada = keranjang.find(x => x.id === Number(id));

    if (ada) {
        if (ada.qty >= Number(p.stock)) {
            pesan("Stok tidak mencukupi.");
            return;
        }

        ada.qty++;
    } else {
        keranjang.push({id:Number(id), qty:1});
    }

    hitungKeranjang();
    pesan("Produk ditambahkan ke keranjang.");
}

function hitungKeranjang() {
    const jumlah = keranjang.reduce((a,b) => a+b.qty, 0);
    document.getElementById("jumlah").textContent = jumlah;
}

function totalBelanja() {
    return keranjang.reduce((total,item) => {
        const p = produk.find(x => Number(x.id) === item.id);
        return total + (p ? Number(p.price)*item.qty : 0);
    }, 0);
}

function ubahJumlah(id, perubahan) {
    const item = keranjang.find(x => x.id === id);
    const p = produk.find(x => Number(x.id) === id);

    if (!item || !p) return;

    item.qty += perubahan;

    if (item.qty > Number(p.stock)) {
        item.qty = Number(p.stock);
    }

    if (item.qty <= 0) {
        keranjang = keranjang.filter(x => x.id !== id);
    }

    hitungKeranjang();
    openCart();
}

function openCart() {
    const drawer = document.getElementById("drawer");

    let isi = `
        <h2>Keranjang Belanja</h2>
        <button onclick="tutupCart()">Tutup</button>
    `;

    if (keranjang.length === 0) {
        isi += "<p>Keranjang masih kosong.</p>";
    } else {
        keranjang.forEach(item => {
            const p = produk.find(x => Number(x.id) === item.id);

            if (!p) return;

            isi += `
                <div class="cart-item">
                    <div>
                        <b>${p.name}</b><br>
                        ${rupiah(p.price)}<br>
                        Jumlah: ${item.qty}
                    </div>

                    <div>
                        <button onclick="ubahJumlah(${item.id},-1)">-</button>
                        <button onclick="ubahJumlah(${item.id},1)">+</button>
                    </div>
                </div>
            `;
        });

        isi += `
            <div class="total">
                Total: ${rupiah(totalBelanja())}
            </div>

            <h3>Data Pemesanan</h3>

            <label>Nama Lengkap</label>
            <input id="nama" placeholder="Masukkan nama">

            <label>Nomor WhatsApp</label>
            <input id="telepon" placeholder="Masukkan nomor WhatsApp">

            <label>Alamat Pengiriman</label>
            <textarea id="alamat" rows="3"></textarea>

            <button style="width:100%;margin-top:15px"
                onclick="checkout()">
                Pesan Sekarang
            </button>
        `;
    }

    drawer.innerHTML = isi;
    drawer.classList.add("open");
    document.getElementById("shade").classList.add("open");
}

function tutupCart() {
    document.getElementById("drawer").classList.remove("open");
    document.getElementById("shade").classList.remove("open");
}

async function checkout() {
    const nama = document.getElementById("nama").value.trim();
    const telepon = document.getElementById("telepon").value.trim();
    const alamat = document.getElementById("alamat").value.trim();

    if (!nama || !telepon || !alamat) {
        pesan("Lengkapi semua data pemesanan.");
        return;
    }

    try {
        const response = await fetch(API + "checkout", {
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify({
                name:nama,
                phone:telepon,
                address:alamat,
                items:keranjang
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "Pemesanan gagal.");
        }

        keranjang = [];
        hitungKeranjang();
        tutupCart();

        pesan("Pesanan berhasil! Nomor: " + data.order_id);

        await ambilProduk();

    } catch (error) {
        pesan(error.message);
    }
}

ambilProduk();
</script>

</body>
</html>
