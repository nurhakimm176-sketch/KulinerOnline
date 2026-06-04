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

if(isset($_GET['id']) && isset($_GET['status'])){

    $id = $_GET['id'];

    $status = $_GET['status'];

    mysqli_query($conn,"
        UPDATE pesanan
        SET status='$status'
        WHERE id_pesanan='$id'
    ");

}

$data = mysqli_query($conn,"
    SELECT pesanan.*, users.nama
    FROM pesanan
    JOIN users
    ON pesanan.id_user = users.id_user
    ORDER BY id_pesanan DESC
");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Pesanan</title>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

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

    <h2>Data Pesanan Customer</h2>

    <table>

        <tr>

            <th>No</th>
            <th>Customer</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Bukti Bayar</th>
            <th>Aksi</th>

        </tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['tanggal']; ?></td>
    <td> Rp <?php echo number_format($d['total_harga']); ?></td>
    <td>
    <?php
        if($d['status'] == 'Pending'){
            echo "<span class='status-pending'>Pending</span>";
        }elseif($d['status'] == 'Menunggu Verifikasi'){
            echo "<span class='status-verifikasi'>Menunggu Verifikasi</span>";
        }elseif($d['status'] == 'Diproses'){
            echo "<span class='status-diproses'>Diproses</span>";
        }elseif($d['status'] == 'Dikirim'){
            echo "<span class='status-dikirim'>Dikirim</span>";
        }elseif($d['status'] == 'Selesai'){
            echo "<span class='status-selesai'>Selesai</span>";
        }else{
            echo "<span>".$d['status']."</span>";
        }
        ?>
    </td>
    <td>
        <img
            src="../uploads/<?php echo $d['bukti_bayar']; ?>"
            class="bukti"
        >
    </td>
    <td>
        <a
            href="pesanan.php?id=<?php echo $d['id_pesanan']; ?>&status=Diproses"
            class="btn"
        >
            Diproses
        </a>
        <br><br>

        <a
            href="pesanan.php?id=<?php echo $d['id_pesanan']; ?>&status=Dikirim"
            class="btn"
        >
            Dikirim
        </a>
        <br><br>

        <a
            href="pesanan.php?id=<?php echo $d['id_pesanan']; ?>&status=Selesai"
            class="btn"
            onclick="return confirm('Pesanan Sudah Selesai?')"
        >
            Selesai
        </a>
    </td>
</tr>

<?php } ?>
    </table>
</div>

</body>
</html>