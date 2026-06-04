<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    echo "<script>alert('Silahkan Login Terlebih Dahulu'); window.location='login.php';</script>";
    exit;
}

if(empty($_SESSION['cart'])){
    echo "<script>alert('Keranjang Masih Kosong'); window.location='cart.php';</script>";
    exit;
}

$total = 0;
foreach($_SESSION['cart'] as $id_menu => $jumlah){
    $data = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id_menu'");
    $d = mysqli_fetch_array($data);
    $total += ($d['harga'] * $jumlah);
}

if(isset($_POST['checkout'])){
    $id_user = $_SESSION['id_user'];
    $tanggal = date('Y-m-d');
    $metode = $_POST['metode']; 

    // 1. Simpan ke tabel pesanan
    mysqli_query($conn, "INSERT INTO pesanan (id_user, tanggal, total_harga, status, metode_pembayaran) 
                          VALUES ('$id_user', '$tanggal', '$total', 'Menunggu Pembayaran', '$metode')");
 
    // Mendapatkan ID pesanan yang baru saja dibuat
    $id_pesanan = mysqli_insert_id($conn); 

    // 2. Simpan setiap item keranjang ke tabel detail_pesanan
    foreach($_SESSION['cart'] as $id_menu => $jumlah){
        // Ambil harga satuan menu untuk menghitung subtotal
        $data_menu = mysqli_query($conn, "SELECT harga FROM menu WHERE id_menu='$id_menu'");
        $d_menu = mysqli_fetch_array($data_menu);
        $subtotal = $d_menu['harga'] * $jumlah;

        // Simpan ke tabel detail_pesanan
        mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal) 
                             VALUES ('$id_pesanan', '$id_menu', '$jumlah', '$subtotal')");
        
        // Update stok menu
        mysqli_query($conn, "UPDATE menu SET stok = stok - $jumlah WHERE id_menu = '$id_menu'");
    }

    // 3. Selesaikan proses
    unset($_SESSION['cart']);
    echo "<script>window.location='pembayaran.php?id=$id_pesanan';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Checkout</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="checkout-container">
    <h2>Checkout</h2>
    <h3>Total Bayar : Rp <?php echo number_format($total, 0, ',', '.'); ?></h3>
    <br>
    <form method="POST">
        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode" required>
                <option value="">-- Pilih Metode Pembayaran --</option>
                
                <optgroup label="E-Wallet">
                    <option value="Dana">Dana</option>
                    <option value="Gopay">Gopay</option>
                    <option value="Ovo">Ovo</option>
                    <option value="ShopeePay">ShopeePay</option>
                </optgroup>

                <optgroup label="Transfer Bank/VA">
                    <option value="BCA">BCA</option>
                    <option value="BRI">BRI</option>
                    <option value="BNI">BNI</option>
                    <option value="Mandiri">Mandiri</option>
                </optgroup>

                <optgroup label="Metode Lainnya">
                    <option value="QRIS">QRIS</option>
                    <option value="COD">Cash on Delivery (COD)</option>
                </optgroup>
            </select>
        </div>
        <br>
        <button type="submit" name="checkout" class="btn">Checkout Sekarang</button>
    </form>
</div>

</body>
</html>