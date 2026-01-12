<?php
session_start(); include 'koneksi.php';
if(!isset($_SESSION['status'])) header("location:login.php");

if(isset($_POST['simpan'])){
    $nama=$_POST['nama']; $wa=$_POST['wa']; $alamat=$_POST['alamat']; $lay=$_POST['layanan']; $brt=$_POST['berat'];
    $h=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT harga_per_kg FROM layanan WHERE id_layanan='$lay'"));
    $tot=$h['harga_per_kg']*$brt;
    mysqli_query($koneksi,"INSERT INTO transaksi (nama_pelanggan,no_telp,alamat,id_layanan,berat_kg,total_bayar) VALUES ('$nama','$wa','$alamat','$lay','$brt','$tot')");
    echo "<script>window.location='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Transaksi Baru</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <div class="brand"><i class="fa-solid fa-circle-plus"></i> INPUT DATA</div>
            <div class="nav-links">
                <a href="dashboard.php" class="nav-item btn-danger" style="background:rgba(239,68,68,0.1); color:#ef4444;"><i class="fa-solid fa-xmark"></i> Batal</a>
            </div>
        </nav>

        <div class="content">
            <form method="POST">
                <div class="grid-2">
                    <div class="card slide-up delay-1">
                        <h3 style="margin-top:0; color:var(--primary); border-bottom:1px solid #f1f5f9; padding-bottom:15px; margin-bottom:20px;">
                            <i class="fa-regular fa-id-card"></i> Informasi Pelanggan
                        </h3>
                        
                        <div style="margin-bottom:20px;">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div style="margin-bottom:20px;">
                            <label>WhatsApp / Telp</label>
                            <input type="number" name="wa" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div style="margin-bottom:10px;">
                            <label>Alamat Penjemputan</label>
                            <textarea name="alamat" rows="4" placeholder="Jalan, Nomor Rumah, Patokan..."></textarea>
                        </div>
                    </div>

                    <div class="card slide-up delay-2">
                        <h3 style="margin-top:0; color:var(--primary); border-bottom:1px solid #f1f5f9; padding-bottom:15px; margin-bottom:20px;">
                            <i class="fa-solid fa-basket-shopping"></i> Detail Cucian
                        </h3>
                        
                        <div style="margin-bottom:20px;">
                            <label>Pilih Layanan</label>
                            <select name="layanan" required>
                                <option value="">-- Pilih Paket Laundry --</option>
                                <?php $q=mysqli_query($koneksi,"SELECT * FROM layanan"); while($r=mysqli_fetch_array($q)){ ?>
                                    <option value="<?php echo $r['id_layanan']; ?>">
                                        <?php echo $r['nama_paket']; ?> (Rp <?php echo number_format($r['harga_per_kg']); ?>/kg)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div style="margin-bottom:30px;">
                            <label>Berat (Kg)</label>
                            <div style="position:relative;">
                                <input type="number" step="0.1" name="berat" placeholder="0.0" required style="padding-right:50px;">
                                <span style="position:absolute; right:15px; top:15px; color:#94a3b8; font-weight:600;">KG</span>
                            </div>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-primary" style="width:100%;">
                            <i class="fa-solid fa-check-circle"></i> PROSES TRANSAKSI
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>