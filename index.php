<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Joee Joki Arena Break Out - Pink Theme</title>
<style>
    
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #FFE4F0; 
        color: #880E4F; 
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    
    header {
        background-color: #EC407A;
        padding: 15px 30px;
        color: white;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 3px 6px rgba(236, 64, 122, 0.5);
    }
    header nav a {
        color: white;
        text-decoration: none;
        margin-right: 25px;
        font-weight: 700;
        transition: color 0.3s ease;
    }
    header nav a:last-child {
        margin-right: 0;
    }
    header nav a:hover {
        color: #F48FB1;
        text-decoration: underline;
    }
   
    .profile-section {
        background-color: #F8BBD0;
        padding: 50px 20px;
        text-align: center;
        position: relative;
        box-shadow: inset 0 -6px 20px rgba(255, 182, 193, 0.4);
        border-bottom-left-radius: 50% 20%;
        border-bottom-right-radius: 50% 20%;
    }
    .profile-pic {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;      
        display: block;
        margin: 0 auto 15px auto;
        box-shadow: 0 4px 18px rgba(216,27,96,0.35);
        border: 4px solid #FCE4EC;
        background-color: #D81B60;   
        user-select: none;
    }

    
    .profile-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:56px;
        color:#FCE4EC;
        margin:0 auto 15px auto;
        box-shadow:0 4px 18px rgba(216,27,96,0.35);
        background:#D81B60;
    }

    .profile-name {
        font-size: 28px;
        font-weight: 800;
        margin-top: 0;
        color: #880E4F;
        text-shadow: 1px 1px 3px #F48FB1;
    }
    
    .intro-section {
        background-color: #FCE4EC; 
        padding: 50px 25px;
        text-align: center;
        max-width: 960px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        gap: 65px;
        flex-wrap: wrap;
    }
    .intro-text {
        flex: 1 1 300px;
        color: #AD1457; 
        font-size: 16px;
        line-height: 1.6;
        max-width: 440px;
    }
    .intro-title {
        font-weight: 800;
        font-size: 22px;
        margin-bottom: 30px;
        color: #880E4F;
        width: 100%;
        text-align: center;
        text-shadow: 0 0 2px #F48FB1;
    }
   
    .product-section {
        background-color: #F8BBD0; 
        padding: 50px 25px;
        max-width: 1080px;
        margin: 0 auto;
        text-align: center;
        box-shadow: 0 0 20px rgba(216, 27, 96, 0.15);
        border-radius: 20px;
    }
    .product-section h2 {
        font-weight: 800;
        font-size: 24px;
        margin-bottom: 40px;
        color: #880E4F;
        text-shadow: 0 0 3px #F48FB1;
    }
    .product-cards {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
    }
    .product-card {
        background: #fff0f6;
        border-radius: 15px;
        padding: 20px;
        width: 280px;
        box-shadow: 0 8px 20px rgba(216, 27, 96, 0.2);
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .product-card:hover {
        box-shadow: 0 12px 28px rgba(216, 27, 96, 0.4);
        transform: translateY(-8px);
    }
    .product-card img {
        width: 100%;
        height: 150px;
        border-radius: 12px;
        object-fit: cover;
        margin-bottom: 15px;
        border: 3px solid #EC407A;
    }
    .product-card h3 {
        font-weight: 700;
        font-size: 20px;
        margin-bottom: 14px;
        color: #880E4F;
    }
    .product-card p {
        font-size: 15px;
        color: #AD1457;
        margin-bottom: 18px;
        text-align: center;
        min-height: 60px;
    }
    .product-card .price {
        font-weight: 800;
        font-size: 18px;
        color: #D81B60;
        margin-bottom: 20px;
    }
    .btn {
        cursor: pointer;
        background: #D81B60;
        color: white;
        border: none;
        font-weight: 700;
        padding: 12px 26px;
        border-radius: 8px;
        transition: background-color 0.35s ease, box-shadow 0.3s ease;
        user-select: none;
        box-shadow: 0 5px 10px rgba(216, 27, 96, 0.5);
    }
    .btn:hover {
        background: #880E4F;
        box-shadow: 0 8px 18px rgba(136, 14, 79, 0.7);
        transform: scale(1.05);
    }
 
    .contact-section {
        background-color: #FCE4EC; 
        padding: 50px 30px;
        max-width: 600px;
        margin: 0 auto 60px auto;
        text-align: center;
        border-radius: 15px;
        box-shadow: 0 0 26px rgba(216, 27, 96, 0.25);
    }
    .contact-section h2 {
        font-weight: 800;
        font-size: 24px;
        margin-bottom: 30px;
        color: #880E4F;
        text-shadow: 0 0 3px #F48FB1;
    }
    .product-preview img {
        max-width: 100%;
        border-radius: 12px;
        box-shadow: 0 5px 12px rgba(216, 27, 96, 0.3);
    }
    .product-preview p {
        font-weight: 700;
        font-size: 18px;
        color: #D81B60;
        margin-top: 12px;
    }
    form {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }
    label {
        text-align: left;
        font-weight: 600;
        color: #880E4F;
        font-size: 16px;
    }
    input[type="text"],
    input[type="email"] {
        padding: 12px 15px;
        font-size: 16px;
        border: 2.5px solid #F48FB1;
        border-radius: 10px;
        transition: border-color 0.3s ease;
        width: 100%;
    }
    input[type="text"]:focus,
    input[type="email"]:focus {
        border-color: #D81B60;
        outline: none;
        box-shadow: 0 0 8px rgba(216, 27, 96, 0.5);
    }
    input#total-cost {
        font-weight: 700;
        color: #D81B60;
        background:#fff0f6;
        border:none;
    }
    input#total-cost:focus {
        outline: none;
        box-shadow: none;
    }
    /* Footer */
    footer {
        background-color: #EC407A; /* pink cerah */
        color: white;
        text-align: center;
        padding: 18px 0;
        font-weight: 800;
        font-size: 14px;
        box-shadow: 0 -3px 6px rgba(236, 64, 122, 0.5);
        margin-top: auto;
    }
    /* Responsive */
    @media (max-width: 720px) {
        .intro-section {
            flex-direction: column;
            gap: 25px;
        }
        .product-cards {
            flex-direction: column;
            gap: 25px;
        }
        .contact-section {
            width: 90%;
            margin-bottom: 40px;
        }
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<header>
    <nav>
        <a href="#">Home</a>
        <a href="#">Joki Breakout</a>
        <a href="#">Promo</a>
        <a href="#">Kontak</a>
    </nav>
</header>

<section class="profile-section">
    
    <img class="profile-pic" src="joee.png" alt="Foto Profil" title="Avatar" />
    <h1 class="profile-name">Joee Joki Arena Break Out</h1>
</section>

<section class="intro-section">
    <h2 class="intro-title">Layanan Jasa Joki Breakout Terbaik</h2>
    <p class="intro-text">
        Kami menyediakan jasa joki online untuk membantu kamu naik level dalam game Arena Breakout dengan cepat dan terpercaya.
    </p>
    <p class="intro-text">
        Tim kami sudah berpengalaman dan menggunakan strategi terbaik agar akunnya aman dan peningkatan level berjalan optimal.
    </p>
</section>

<section class="product-section">
    <h2>Paket Joki Breakout</h2>
    <div class="product-cards">
        <div class="product-card">
            <img src="mandor.jpg" alt="Jasa joki mandor" />
            <h3>Jasa joki mandor</h3>
            <p>"Jasa joki mandor , customer ikut dalam pertarungan serta dan hanya menunggu untuk menerima barang rampasan.(35000/1m)"</p>
            <p class="price">Rp 35.000</p>
            <button class="btn order-btn" data-package="Jasa Joki Mandor" data-price="35000" data-img="mandor.jpg">Pesan Sekarang</button>
        </div>
        <div class="product-card">
            <img src="value.jpg" alt="Jasa joki value" />
            <h3>Jasa joki value</h3>
            <p> jasa joki ini akan dikerjakan oleh worker sepenuhnya dan customer hanya tinggal memberi id/password akunnya.(40000/1m)</p>
            <p class="price">Rp 40.000</p>
            <button class="btn order-btn" data-package="Jasa joki value" data-price="40000" data-img="value.jpg">Pesan Sekarang</button>
        </div>
        <div class="product-card">
            <img src="koen.jpg" alt="Jasa Joki Koen" />
            <h3>Jasa joki koen</h3>
            <p>jasa joki koen disini akun akan dikerjakan oleh worker sepenuhnya dan untuk jasa joki koen sendiri akan menerima koen sepenuhnya bukan asset, customer hanya tinggal memberi akunnya.(50000/1m)</p>
            <p class="price">Rp 50.000</p>
            <button class="btn order-btn" data-package="Paket Pro" data-price="50000" data-img="koen.jpg">Pesan Sekarang</button>
        </div>
    </div>
</section>

<section class="contact-section">
    <h2>Pesan Jasa Joki</h2>

    <div id="product-preview" class="product-preview" style="display:none; margin-bottom: 25px; text-align:center;">
        <img id="preview-img" src="" alt="Preview Produk" style="width:200px; border-radius:12px; box-shadow: 0 5px 12px rgba(216,27,96,0.3);" />
        <p id="preview-price" style="font-weight: 700; font-size: 18px; color: #D81B60; margin-top: 12px;"></p>
    </div>

    <form id="order-form">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" required />
        
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required />
        
        <label for="gameid">ID Game Arena Breakout</label>
        <input type="text" id="gameid" name="gameid" placeholder="Masukkan ID game kamu" required />

        <label for="package">Paket Jasa</label>
        <input type="text" id="package" name="package" readonly placeholder="Pilih paket lewat tombol 'Pesan Sekarang'" required />

        <label for="total-cost">Total Biaya</label>
        <input type="text" id="total-cost" name="total-cost" readonly placeholder="Total biaya akan muncul di sini" style="font-weight:700; color:#D81B60; background:#fff0f6; border:none;"/>
        
        <button type="submit" class="btn">Kirim Pesanan</button>
    </form>
</section>

<footer>
    &copy; 2024 Arena Joki Breakout. All rights reserved.
</footer>

<script>
document.querySelectorAll('.order-btn').forEach(button => {
    button.addEventListener('click', () => {
        const packageName = button.getAttribute('data-package');
        const packagePrice = parseInt(button.getAttribute('data-price'), 10);
        const packageImg = button.getAttribute('data-img');

        // Isi form paket dan total biaya
        const packageInput = document.getElementById('package');
        const totalCostInput = document.getElementById('total-cost');
        packageInput.value = packageName;
        totalCostInput.value = `Rp ${packagePrice.toLocaleString('id-ID')}`;

        // Tampilkan preview gambar dan harga
        const previewDiv = document.getElementById('product-preview');
        const previewImg = document.getElementById('preview-img');
        const previewPrice = document.getElementById('preview-price');

        previewImg.src = packageImg;
        previewImg.alt = packageName;
        previewPrice.textContent = `Harga Paket: Rp ${packagePrice.toLocaleString('id-ID')}`;
        previewDiv.style.display = "block";

        // Scroll ke form
        document.getElementById('order-form').scrollIntoView({behavior: "smooth"});

        // Tampilkan info sederhana
        Swal.fire({
            icon: 'info',
            title: 'Paket Dipilih',
            text: `Anda memilih paket: ${packageName}. Lengkapi data dan kirim pesanan.`,
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false,
        });
    });
});

// Event listener form submit
document.getElementById('order-form').addEventListener('submit', e => {
    e.preventDefault();

    const name = e.target.name.value.trim();
    const email = e.target.email.value.trim();
    const gameId = e.target.gameid.value.trim();
    const paket = e.target.package.value.trim();
    const biaya = e.target['total-cost'].value.trim();

    if (!paket) {
        Swal.fire({
            icon: 'error',
            title: 'Pilih Paket',
            text: 'Silakan pilih paket dengan klik "Pesan Sekarang".'
        });
        return;
    }

    Swal.fire({
        icon: 'success',
        title: 'Pesanan Terkirim!',
        html: `
            <p>Terima kasih, <strong>${name}</strong>.</p>
            <p>Email: <em>${email}</em></p>
            <p>ID Game: <em>${gameId}</em></p>
            <p>Paket: <strong>${paket}</strong></p>
            <p>Total Biaya: <strong>${biaya}</strong></p>
            <br>
            <p>Tim kami akan segera menghubungi Anda.</p>
        `,
        confirmButtonText: 'OK'
    }).then(() => {
        e.target.reset();
        document.getElementById('product-preview').style.display = 'none';
        document.getElementById('preview-img').src = '';
        document.getElementById('preview-price').textContent = '';
        document.getElementById('package').value = '';
        document.getElementById('total-cost').value = '';
    });
});
</script>

</body>
</html>