<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Laundry Premium</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="app-wrapper">
        
        <header class="header-banner">
            <div class="header-content">
                
                <img src="header.png" alt="Logo Laundry" class="logo-custom">
                
                <div class="text-container">
                </div>

            </div>
        </header>

        <nav class="navbar">
            <div class="nav-links" style="margin: 0 auto;"> 
                <a href="#home" class="nav-item active">Beranda</a>
                <a href="#tentang" class="nav-item">Tentang</a> 
                <a href="#harga" class="nav-item">Paket</a>
                <a href="#lokasi" class="nav-item">Lokasi</a>
                <a href="login.php" class="nav-item btn-login" style="margin-left: 20px;">Login Admin</a>
            </div>
        </nav>

        <div class="content" id="home">
            
            <div style="text-align:center; padding: 30px 0 50px;">
                <h2 style="font-size:2rem; margin-bottom:10px;">Solusi Pakaian Bersih</h2>
                <p style="color:var(--text-body); max-width:600px; margin:0 auto;">
                    Kami merawat pakaian Anda dengan teknologi modern dan deterjen premium. 
                    Fokus kami adalah kualitas kebersihan dan kepuasan pelanggan.
                </p>
            </div>

            <div id="tentang" style="margin-bottom:60px; scroll-margin-top: 100px;">
                <div class="grid-2">
                    <div class="card slide-up delay-1" style="display:flex; align-items:center; justify-content:center; background:#e0e7ff; height: 300px;">
                        <img src="ilustrasi toko.png" style="  height: 300px;%;"  alt="Tentang Kami" style="width:100%; max-width:400px;">
                    </div>
                    
                    <div class="slide-up delay-2" style="display:flex; flex-direction:column; justify-content:center;">
                        <span style="color:var(--accent); font-weight:700; letter-spacing:1px; margin-bottom:10px;">TENTANG KAMI</span>
                        <h2 style="margin-top:0; margin-bottom:20px; font-size:2rem;">Profesionalitas dalam Setiap Helai Kain.</h2>
                        <p style="color:var(--text-body); line-height:1.8; margin-bottom:20px;">
                            Laundry Pro berdiri sejak 2026 dengan visi memberikan layanan pencucian terbaik di kota Medan. Kami menggunakan air yang telah difilterisasi dan deterjen ramah lingkungan yang aman bagi kulit sensitif dan bayi.
                        </p>
                        <ul style="list-style:none; padding:0; color:var(--text-body);">
                            <li style="margin-bottom:10px;"><i class="fa-solid fa-check-circle" style="color:#16a34a; margin-right:10px;"></i> Teknisi berpengalaman</li>
                            <li style="margin-bottom:10px;"><i class="fa-solid fa-check-circle" style="color:#16a34a; margin-right:10px;"></i> Jaminan 100% Bersih & Rapi</li>
                            <li style="margin-bottom:10px;"><i class="fa-solid fa-check-circle" style="color:#16a34a; margin-right:10px;"></i> Gratis Antar Jemput (Radius 3KM)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="grid-3">
                <div class="card slide-up delay-1">
                    <div style="text-align:center; margin-bottom:15px;">
                        <i class="fa-solid fa-bolt" style="font-size:2.5rem; color:var(--accent);"></i>
                    </div>
                    <h3 style="text-align:center;">Kilat 3 Jam</h3>
                    <p style="text-align:center; color:var(--text-body);">Layanan express super cepat untuk kebutuhan mendesak.</p>
                </div>
                <div class="card slide-up delay-2">
                    <div style="text-align:center; margin-bottom:15px;">
                        <i class="fa-solid fa-soap" style="font-size:2.5rem; color:var(--primary);"></i>
                    </div>
                    <h3 style="text-align:center;">Premium Wash</h3>
                    <p style="text-align:center; color:var(--text-body);">Menggunakan deterjen import yang menjaga serat kain.</p>
                </div>
                <div class="card slide-up delay-3">
                    <div style="text-align:center; margin-bottom:15px;">
                        <i class="fa-solid fa-truck-fast" style="font-size:2.5rem; color:var(--secondary);"></i>
                    </div>
                    <h3 style="text-align:center;">Antar Jemput</h3>
                    <p style="text-align:center; color:var(--text-body);">Tidak perlu repot keluar rumah, kurir kami siap menjemput.</p>
                </div>
            </div>

           <div id="harga" style="margin-top:60px; scroll-margin-top: 100px;">
                <h2 style="text-align:center; margin-bottom:30px; border-top:1px solid #e2e8f0; padding-top:40px;">Pilihan Paket Hemat</h2>
                <div class="grid-3">
                     <?php
                    // Ambil 3 paket termurah
                    $q = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY harga_per_kg ASC LIMIT 3");
                    while($L = mysqli_fetch_array($q)){
                        
                        // --- LOGIKA PESAN OTOMATIS WA ---
                        $nomor_wa = "6282261198910"; // Ganti jika nomor berubah
                        
                        // Isi pesan: Halo, saya mau pesan paket [Nama Paket]...
                        $teks_pesan = "Halo Kyy.Maks Laundry, saya berminat pesan paket *" . $L['nama_paket'] . "* seharga Rp " . number_format($L['harga_per_kg']) . "/kg. Mohon info penjemputan.";
                        
                        // Ubah spasi menjadi kode %20 agar link valid
                        $pesan_encoded = urlencode($teks_pesan);
                        
                        // Gabungkan menjadi Link Lengkap
                        $link_wa = "https://wa.me/$nomor_wa?text=$pesan_encoded";
                    ?>
                    
                    <div class="card" style="text-align:center; transition:0.3s;">
                        <h3 style="margin-top:0;"><?php echo $L['nama_paket']; ?></h3>
                        <h2 style="color:var(--primary); font-size:2.2rem; margin:15px 0;">Rp <?php echo number_format($L['harga_per_kg']); ?></h2>
                        <p style="color:#94a3b8; margin-bottom:20px;">per Kilogram</p>
                        
                        <a href="<?php echo $link_wa; ?>" target="_blank" class="btn btn-primary" style="width:100%; display:block;">
                            <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
                        </a>
                    </div>
                    <?php } ?>
                </div>
            </div>
            
            <div id="lokasi" style="margin-top:60px; margin-bottom:40px; scroll-margin-top: 100px;">
                <h2 style="text-align:center; margin-bottom:10px;">Lokasi Outlet</h2>
                <p style="text-align:center; color:var(--text-body); margin-bottom:30px;">Kunjungi outlet kami di Jl. Willem Iskandar, Medan Estate.</p>

                 <div class="card" style="padding:10px; height:450px; overflow:hidden;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.923497871234!2d98.7123412!3d3.6034123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031318d12345678%3A0x1234567890abcdef!2sMedan%2C%20North%20Sumatra!5e0!3m2!1sen!2sid!4v1678901234567!5m2!1sen!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0; border-radius:12px;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <footer style="text-align:center; padding-top:40px; border-top:1px solid #f1f5f9; color:var(--text-body); padding-bottom:20px;">
                <small>© 2026 Kyy.Maks Laundry.</small>
                <p> M. Fadly Rizky Pratama (0701232111)</p>
            </footer>
        </div>
    </div>
</body>
</html>