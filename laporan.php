<?php
session_start();
include '../koneksi.php';

if(
    !isset($_SESSION['role'])
    ||
    $_SESSION['role'] != 'admin'
){

    echo "
    <script>

        alert('Akses Ditolak');

        window.location='../login.php';

    </script>
    ";

    exit;

}

$pendapatan = mysqli_query($conn,
    "SELECT SUM(total_harga) AS total_pendapatan FROM pesanan"
);

$total = mysqli_fetch_array($pendapatan);
$data = mysqli_query($conn,
    "SELECT * FROM pesanan ORDER BY id_pesanan DESC"
);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Laporan Penjualan</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<nav id="admin-nav-override">
    <h2>Admin Kuliner</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="menu.php">Menu</a></li>
        <li><a href="pesanan.php">Pesanan</a></li>
        <li><a href="laporan.php">Laporan</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="cart-container">

    <h2>Laporan Penjualan</h2>

    <h3>
        Total Pendapatan :
        Rp <?php echo number_format($total['total_pendapatan']); ?>
    </h3>

    <table>

        <tr>

            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>

        </tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>

    <td>
        <?php echo $no++; ?>
    </td>

    <td>
        <?php echo $d['tanggal']; ?>
    </td>

    <td>
        Rp <?php echo number_format($d['total_harga']); ?>
    </td>

    <td>
        <?php echo $d['status']; ?>
    </td>

</tr>

<?php } ?>

    </table>

</div>

</body>
</html>
