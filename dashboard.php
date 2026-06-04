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

$total_menu = mysqli_num_rows(
     mysqli_query($conn,"SELECT * FROM menu")
);

$total_pesanan = mysqli_num_rows(
     mysqli_query($conn,"SELECT * FROM pesanan")
);

$total_user = mysqli_num_rows(
     mysqli_query($conn,"SELECT * FROM users")
);

$pendapatan = mysqli_query($conn,
    "SELECT SUM(total_harga) AS total_pendapatan FROM pesanan"
);

$data_pendapatan = mysqli_fetch_array($pendapatan);
?>

<!DOCTYPE html>
<html>
<head>

     <title>Dashboard Admin</title>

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

<div class="dashboard">

     <div class="dashboard-card">

         <h2>Total Menu</h2>

         <p>
             <?php echo $total_menu; ?>
         </p>

     </div>

     <div class="dashboard-card">

         <h2>Total Pesanan</h2>

        <p>
            <?php echo $total_pesanan; ?>
        </p>

    </div>

    <div class="dashboard-card">

        <h2>Total User</h2>

        <p>
            <?php echo $total_user; ?>
        </p>

    </div>

    <div class="dashboard-card">

        <h2>Total Pendapatan</h2>

        <p>
            Rp <?php echo number_format($data_pendapatan['total_pendapatan']); ?>
        </p>

    </div>

</div>

</body>
</html>