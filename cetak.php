<?php
include 'koneksi.php';
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM transaksi JOIN layanan ON transaksi.id_layanan=layanan.id_layanan WHERE id_transaksi='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk #<?php echo $id; ?></title>
    <style>
        body { font-family: monospace; width: 300px; margin: 20px auto; border: 1px solid #000; padding: 20px; }
        hr { border: 0; border-bottom: 1px dashed #000; margin: 15px 0; }
        .text-center { text-align: center; }
        .flex { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .bold { font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    
    <div class="text-center">
        <h3 style="margin:0;">E-LAUNDRY PRO</h3>
        <small>Jl. Williem Iskandar No.1 Medan</small>
        <br><small>WA: 0812-3456-7890</small>
    </div>
    
    <hr>
    
    <div class="flex"><span>No Order</span> <span>#<?php echo $d['id_transaksi']; ?></span></div>
    <div class="flex"><span>Tanggal</span> <span><?php echo date('d/m/y H:i', strtotime($d['tgl_transaksi'])); ?></span></div>
    
    <hr>

    <div style="margin-bottom: 10px;">
        <div class="bold"><?php echo $d['nama_pelanggan']; ?></div>
        <div><?php echo $d['no_telp']; ?></div>
        <div style="font-size: 0.9em; margin-top:3px;"><?php echo $d['alamat']; ?></div>
    </div>
    
    <hr>
    
    <div class="flex">
        <span><?php echo $d['nama_paket']; ?></span>
    </div>
    <div class="flex">
        <span><?php echo $d['berat_kg']; ?>kg x <?php echo number_format($d['harga_per_kg']); ?></span>
        <span><?php echo number_format($d['total_bayar']); ?></span>
    </div>
    
    <hr>
    
    <div class="flex bold" style="font-size: 1.2em;">
        <span>TOTAL</span>
        <span>Rp <?php echo number_format($d['total_bayar']); ?></span>
    </div>
    
    <br>
    <div class="text-center">
        <small>*** TERIMA KASIH ***</small><br>
        <small>Simpan struk ini sebagai bukti pengambilan.</small>
    </div>
    
    <div class="no-print" style="margin-top:20px; text-align:center;">
        <button onclick="window.close()" style="cursor:pointer; padding:5px 10px;">Tutup Window</button>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
        window.onafterprint = function() {
            window.close();
        }
    </script>

</body>
</html>