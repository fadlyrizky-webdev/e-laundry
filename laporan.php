<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Laundry</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eee; }
        .header { text-align: center; margin-bottom: 30px; }
        
        /* Sembunyikan tombol saat di-print */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    
    <div class="no-print" style="text-align:right; margin-bottom:20px;">
        <button onclick="window.close()" style="padding:10px 20px; cursor:pointer;">❌ Tutup Laporan</button>
    </div>

    <div class="header">
        <h2>LAPORAN REKAPITULASI TRANSAKSI</h2>
        <h3>E-LAUNDRY SYSTEM</h3>
        <p>Tanggal Cetak: <?php echo date('d F Y'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Berat</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM transaksi JOIN layanan ON transaksi.id_layanan=layanan.id_layanan ORDER BY tgl_transaksi DESC");
            $no = 1; $total_omset = 0;
            while($d = mysqli_fetch_array($query)){
                $total_omset += $d['total_bayar'];
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo date('d/m/Y', strtotime($d['tgl_transaksi'])); ?></td>
                <td><?php echo $d['nama_pelanggan']; ?></td>
                <td><?php echo $d['nama_paket']; ?></td>
                <td><?php echo $d['berat_kg']; ?> kg</td>
                <td><?php echo $d['status']; ?></td>
                <td style="text-align:right">Rp <?php echo number_format($d['total_bayar']); ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="6" style="text-align:right; font-weight:bold;">TOTAL PENDAPATAN</td>
                <td style="text-align:right; font-weight:bold;">Rp <?php echo number_format($total_omset); ?></td>
            </tr>
        </tbody>
    </table>

    <script>
        window.onload = function() {
            // Munculkan dialog print otomatis
            window.print();
        }

        // Event ini mendeteksi setelah dialog print tertutup (baik print atau cancel)
        window.onafterprint = function() {
            // Tutup tab saat ini
            window.close();
            
            // Jika window.close() diblokir browser, kita redirect balik ke dashboard sebagai cadangan
            // window.location.href = 'dashboard.php'; 
        }
    </script>
</body>
</html>