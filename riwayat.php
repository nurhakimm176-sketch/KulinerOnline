<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    echo "<script>alert('Silahkan Login'); window.location='login.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_user='$id_user' ORDER BY id_pesanan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Pesanan</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="nav-left">
        <h2>Kuliner Online</h2>
        <div class="user-greeting">
            Halo, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>
        </div>
    </div>

    <div class="nav-right">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Keranjang</a></li>
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="cart-container">
    <h2>Riwayat Pesanan</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Bukti</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['tanggal']; ?></td>
            
            <td>Rp <?php echo number_format($d['total_harga'], 0, ',', '.'); ?></td>           
            <td>
                <?php if(!empty($d['bukti_bayar'])) { ?>
                    <img src="uploads/<?php echo $d['bukti_bayar']; ?>" class="bukti" alt="Bukti" style="width:50px;">
                <?php } else { ?>
                    <?php if($d['status'] == 'Menunggu Pembayaran'): ?>
                        <a href="pembayaran.php?id=<?php echo $d['id_pesanan']; ?>" class="btn-sm" style="font-size:12px;">Upload Bukti</a>
                    <?php else: ?>
                        <span style="color:#999; font-size:12px;">Belum ada</span>
                    <?php endif; ?>
                <?php } ?>
            </td>
            <td>
                <?php
                $status_class = strtolower(str_replace(' ', '-', $d['status']));
                echo "<span class='status-{$status_class}'>{$d['status']}</span>";
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>