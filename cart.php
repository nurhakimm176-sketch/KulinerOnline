<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        http_response_code(403);
        exit;
    }
    echo "<script>alert('Silahkan Login Terlebih Dahulu'); window.location='login.php';</script>";
    exit;
}

if(isset($_POST['action']) && $_POST['action'] == 'tambah'){
    $id = $_POST['id_menu'];
    $jumlah = (int)$_POST['jumlah'];
    
    if($jumlah > 0){
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $jumlah;
    }

    if(isset($_POST['ajax'])) {
        exit; 
    }

    header("Location: cart.php");
    exit;
}

if(isset($_GET['hapus'])){
    unset($_SESSION['cart'][$_GET['hapus']]);
    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="nav-left">
        <h2>Kuliner Online</h2>
        <?php if(isset($_SESSION['user'])){ ?>
            <div class="user-greeting">
                Halo, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>
            </div>
        <?php } ?>
    </div>

    <div class="nav-right">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Keranjang</a></li>
            <?php if(isset($_SESSION['user'])){ ?>
                <li><a href="riwayat.php">Riwayat</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php } else { ?>
                <li><a href="login.php">Login</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>

<div class="cart-container">
    <h2>Keranjang Belanja</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        if(!empty($_SESSION['cart'])){
            foreach($_SESSION['cart'] as $id_menu => $jumlah){
                $ambil = mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id_menu'");
                $data = mysqli_fetch_array($ambil);
                if($data){
                    $subtotal = $data['harga'] * $jumlah;
                    $total += $subtotal;
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama_menu']); ?></td>
            <td>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
            <td><?php echo $jumlah; ?></td>
            <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
            <td><a href="cart.php?hapus=<?php echo $id_menu; ?>" class="btn-hapus">Hapus</a></td>
        </tr>
        <?php
                }
            }
        }else{
            echo "<tr><td colspan='6'>Keranjang Masih Kosong</td></tr>";
        }
        ?>

        <tr>
            <td colspan="4"><b>Total</b></td>
            <td colspan="2"><b>Rp <?php echo number_format($total, 0, ',', '.'); ?></b></td>
        </tr>
    </table>

    <br>
    <?php if(!empty($_SESSION['cart'])){ ?>
        <a href="checkout.php" class="btn">Checkout Sekarang</a>
    <?php } else { ?>
        <a href="index.php" class="btn" style="background-color: #666;">Belanja Sekarang</a>
    <?php } ?>
</div>

</body>
</html>