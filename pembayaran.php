<?php
session_start();
include 'koneksi.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<script>alert('ID Pesanan tidak valid'); window.location='riwayat.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id'");
$d = mysqli_fetch_array($query);

$sudah_kirim = false;

if(isset($_POST['submit_bukti'])){
    $nama_file = time().'-'.$_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];
    
    if(move_uploaded_file($tmp, "uploads/".$nama_file)){
        mysqli_query($conn, "UPDATE pesanan SET bukti_bayar='$nama_file', status='Menunggu Verifikasi' WHERE id_pesanan='$id'");
        $sudah_kirim = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pembayaran</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="checkout-container">
    <?php if ($sudah_kirim): ?>
        <div class="struk-wrapper" style="text-align: center;">
            <div class="struk-box" style="text-align:center; padding:20px; border:1px solid #000; width:350px; margin:auto; font-family: 'Courier New', Courier, monospace; background:#fff;">
                
                <div style="font-weight:bold; font-size: 16px;">
                    KULINER ONLINE
                </div>
                <div style="font-weight:bold; font-size: 12px;">
                    Kuliner Favorit Anda
                </div>
                <div style="border-top: 1px dashed #000; margin: 10px 0;"></div>
                
                <div style="text-align: left; font-size: 12px; line-height: 1.5;">
                    No. Transaksi : #<?php echo $id; ?><br>
                    Tanggal       : <?php echo date('d-m-Y'); ?><br>
                    Kasir         : Kuliner Online
                </div>

                <div style="border-top: 1px dashed #000; margin: 10px 0;"></div>

                <table style="width:100%; font-size: 12px; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #000;">
                            <th style="padding: 5px;">Menu</th>
                            <th style="padding: 5px;">Qty</th>
                            <th style="padding: 5px;">Harga</th>
                            <th style="padding: 5px;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $detail = mysqli_query($conn, "
                            SELECT dp.*, m.nama_menu, m.harga 
                            FROM detail_pesanan dp 
                            JOIN menu m ON dp.id_menu = m.id_menu 
                            WHERE dp.id_pesanan = '$id'
                        ");
                        
                        while($row = mysqli_fetch_array($detail)){
                            echo "<tr>
                                <td style='padding: 5px;'>{$row['nama_menu']}</td>
                                <td style='padding: 5px;'>{$row['jumlah']}</td>
                                <td style='padding: 5px;'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                <td style='padding: 5px;'>Rp " . number_format($row['subtotal'], 0, ',', '.') . "</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div style="border-top: 1px dashed #000; margin: 10px 0;"></div>

                <div style="text-align: right; font-size: 13px; font-weight: bold;">
                    TOTAL BAYAR : Rp <?php echo number_format($d['total_harga'], 0, ',', '.'); ?>
                </div>

                <div style="border-top: 1px dashed #000; margin: 10px 0;"></div>
                <div style="font-size: 12px;">Terima Kasih telah berbelanja di Kuliner Online kami. Selamat menikmati hidangan Anda!</div>
                
            </div>
            <div style="text-align: center; margin: 20px 0;">
                <button onclick="window.print()" class="btn" style="width: auto; display: inline-block; padding: 10px 20px;">
                    Cetak Struk
                </button>
            </div>

            <div style="margin-top: 20px;">
                <a href="riwayat.php" style="color: #007bff; text-decoration: underline; font-weight: bold;">Kembali ke Riwayat</a>
            </div>
        </div>
    <?php else: ?>
        <h2>Detail Pembayaran</h2>
        <p>Total Tagihan: <b>Rp <?php echo number_format($d['total_harga'], 0, ',', '.'); ?></b></p>
        <p>Metode: <b><?php echo $d['metode_pembayaran']; ?></b></p>
        
        <div class="instruksi-box" style="padding:20px; border:1px solid #ddd; margin:20px 0;">
            <?php 
            $metode = $d['metode_pembayaran'];
            if(in_array($metode, ['Dana', 'Gopay', 'Ovo', 'ShopeePay'])): ?>
                <p>Silahkan transfer ke nomor E-Wallet: <b>123456789</b> (a/n KULINER ONLINE)</p>
            <?php elseif(in_array($metode, ['BCA', 'BRI', 'BNI', 'Mandiri'])): ?>
                <p>Silahkan transfer ke Bank <?php echo $metode; ?> No. Rek: <b>987654321</b> (a/n KULINER ONLINE)</p>
            <?php elseif($metode == 'QRIS'): ?>
                <p>Scan QR berikut:</p>
                <img src="assets/images/qris_code.jpg" style="width:200px;">
            <?php elseif($metode == 'COD'): ?>
                <p>Mohon siapkan uang tunai saat kurir tiba.</p>
            <?php endif; ?>
        </div>

        <?php if($metode != 'COD'): ?>
            <form method="POST" enctype="multipart/form-data">
                <label>Upload Bukti Pembayaran:</label>
                <input type="file" name="bukti" required>
                <button type="submit" name="submit_bukti" class="btn">Kirim Bukti</button>
            </form>
        <?php else: ?>
            <a href="riwayat.php" class="btn">Kembali ke Riwayat</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>