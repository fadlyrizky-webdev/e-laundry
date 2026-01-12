<?php
session_start(); include 'koneksi.php';
if(!isset($_SESSION['status'])){ header("location:login.php"); exit; }

// Logic Update Status
if(isset($_POST['update_status'])){
    $id=$_POST['id_trx']; $st=$_POST['status_baru'];
    mysqli_query($koneksi, "UPDATE transaksi SET status='$st' WHERE id_transaksi='$id'");
    echo "<script>window.location='dashboard.php';</script>";
}

// Data Statistik
$trx = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi"));
$omset = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM transaksi"));
$proses = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE status='Proses'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-wrapper">
        
        <nav class="navbar">
            <div class="brand"><i class="fa-solid fa-chart-simple"></i> DASHBOARD</div>
            <div class="nav-links">
                <a href="dashboard.php" class="nav-item active">Overview</a>
                <a href="tambah.php" class="nav-item">Input Baru</a>
                <a href="laporan.php" target="_blank" class="nav-item">Laporan</a>
                <a href="logout.php" class="nav-item btn-danger" style="color:#ef4444; background:rgba(239,68,68,0.1);">Logout</a>
            </div>
        </nav>

        <div class="content">
            
            <div style="margin-bottom:30px;" class="slide-up">
                <h2 style="margin:0;">Halo, Administrator! 👋</h2>
                <p style="color:var(--text-body); margin-top:5px;">Berikut adalah laporan realtime laundry hari ini.</p>
            </div>

            <div class="grid-3" style="margin-bottom:40px;">
                <div class="card slide-up delay-1" style="display:flex; align-items:center; gap:20px;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div>
                        <small style="color:var(--text-body); font-weight:600;">TOTAL OMSET</small>
                        <h2 style="margin:0; font-size:1.8rem;">Rp <?php echo number_format($omset['total']??0); ?></h2>
                    </div>
                </div>

                <div class="card slide-up delay-2" style="display:flex; align-items:center; gap:20px;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#e0e7ff; color:var(--primary); display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <small style="color:var(--text-body); font-weight:600;">TOTAL TRANSAKSI</small>
                        <h2 style="margin:0; font-size:1.8rem;"><?php echo $trx; ?> <span style="font-size:1rem; color:#94a3b8">Nota</span></h2>
                    </div>
                </div>

                <div class="card slide-up delay-3" style="display:flex; align-items:center; gap:20px;">
                    <div style="width:60px; height:60px; border-radius:50%; background:#ffedd5; color:#c2410c; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                        <i class="fa-solid fa-shirt"></i>
                    </div>
                    <div>
                        <small style="color:var(--text-body); font-weight:600;">SEDANG CUCI</small>
                        <h2 style="margin:0; font-size:1.8rem;"><?php echo $proses; ?> <span style="font-size:1rem; color:#94a3b8">Paket</span></h2>
                    </div>
                </div>
            </div>

            <div class="slide-up delay-3">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <h3>Riwayat Pesanan Terbaru</h3>
                    <form method="GET" style="width:300px; position:relative;">
                        <i class="fa-solid fa-search" style="position:absolute; left:15px; top:18px; color:#94a3b8;"></i>
                        <input type="text" name="cari" placeholder="Cari Pelanggan..." style="padding-left:45px; border-radius:50px;">
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID TRX</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Alamat</th> <th>Layanan</th>
                                <th>Total</th>
                                <th style="text-align:center;">Status</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $kw = isset($_GET['cari']) ? $_GET['cari'] : '';
                            $q = mysqli_query($koneksi, "SELECT * FROM transaksi JOIN layanan ON transaksi.id_layanan=layanan.id_layanan WHERE nama_pelanggan LIKE '%$kw%' ORDER BY id_transaksi DESC");
                            while($d = mysqli_fetch_array($q)){
                                $badgeClass = match($d['status']){ 'Proses'=>'badge-proses', 'Selesai'=>'badge-selesai', default=>'badge-diambil' };
                            ?>
                            <tr>
                                <td style="font-weight:700; color:#94a3b8;">#<?php echo $d['id_transaksi']; ?></td>
                                <td><?php echo date('d M Y', strtotime($d['tgl_transaksi'])); ?></td>
                                <td>
                                    <div style="font-weight:600;"><?php echo $d['nama_pelanggan']; ?></div>
                                    <div style="font-size:0.8rem; color:var(--text-body);"><i class="fa-brands fa-whatsapp"></i> <?php echo $d['no_telp']; ?></div>
                                </td>
                                
                                <td style="font-size:0.9rem; max-width: 200px; color:var(--text-body);">
                                    <?php echo $d['alamat']; ?>
                                </td>

                                <td><span style="background:#f1f5f9; padding:5px 10px; border-radius:6px; font-size:0.8rem; font-weight:600;"><?php echo $d['nama_paket']; ?></span></td>
                                <td style="font-weight:700; color:var(--primary);">Rp <?php echo number_format($d['total_bayar']); ?></td>
                                <td style="text-align:center;">
                                    <form method="POST">
                                        <input type="hidden" name="id_trx" value="<?php echo $d['id_transaksi']; ?>">
                                        <input type="hidden" name="update_status" value="1">
                                        <select name="status_baru" onchange="this.form.submit()" class="badge <?php echo $badgeClass; ?>" style="border:none; cursor:pointer; width:auto; text-align-last:center;">
                                            <option value="Proses" <?php if($d['status']=='Proses') echo 'selected'; ?>>Proses</option>
                                            <option value="Selesai" <?php if($d['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
                                            <option value="Diambil" <?php if($d['status']=='Diambil') echo 'selected'; ?>>Diambil</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="text-align:center;">
                                    <a href="edit.php?id=<?php echo $d['id_transaksi']; ?>" style="color:#f59e0b; margin-right:10px; transition:0.2s;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"><i class="fa-solid fa-pen"></i></a>
                                    <a href="cetak.php?id=<?php echo $d['id_transaksi']; ?>" target="_blank" style="color:var(--primary); margin-right:10px;"><i class="fa-solid fa-print"></i></a>
                                    <a href="hapus.php?id=<?php echo $d['id_transaksi']; ?>" onclick="return confirm('Hapus?')" style="color:#ef4444;"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>