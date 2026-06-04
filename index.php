<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuliner Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="nav-left">
        <h2>Kuliner Online</h2>
        <?php if(isset($_SESSION['user'])){ ?>
            <div class="user-greeting">Halo, <strong><?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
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
                <li><a href="register.php">Register</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>

<section class="hero">
    <h1>Selamat Datang di Aplikasi Kuliner Online</h1>
    <p>Pesan makanan favoritmu dengan mudah dan cepat</p>
</section>

<div class="menu-container">
    <h2 style="padding: 20px; width: 100%; border-top: 1px solid #eee; margin-top: 20px;">Daftar Makanan</h2>
    <div class="menu">
        <?php
        $data = mysqli_query($conn, "SELECT * FROM menu WHERE id_kategori = 1 ORDER BY id_menu DESC");
        while($d = mysqli_fetch_array($data)){
            renderMenuCard($d);
        }
        ?>
    </div>
</div>

<div class="menu-container">
    <h2 style="padding: 20px; width: 100%; border-top: 1px solid #eee; margin-top: 20px;">Daftar Minuman</h2>
    <div class="menu">
        <?php
        $data = mysqli_query($conn, "SELECT * FROM menu WHERE id_kategori = 2 ORDER BY id_menu DESC");
        while($d = mysqli_fetch_array($data)){
            renderMenuCard($d);
        }
        ?>
    </div>
</div>

<div class="menu-container">
    <h2 style="padding: 20px; width: 100%; border-top: 1px solid #eee; margin-top: 20px;">Daftar Cemilan</h2>
    <div class="menu">
        <?php
        $data = mysqli_query($conn, "SELECT * FROM menu WHERE id_kategori = 3 ORDER BY id_menu DESC");
        while($d = mysqli_fetch_array($data)){
            renderMenuCard($d);
        }
        ?>
    </div>
</div>

<?php
function renderMenuCard($d) {
    $id_menu = $d['id_menu'];
    $nama_menu = htmlspecialchars($d['nama_menu'], ENT_QUOTES, 'UTF-8');
    $deskripsi = htmlspecialchars($d['deskripsi'], ENT_QUOTES, 'UTF-8');
    $gambar = htmlspecialchars($d['gambar'], ENT_QUOTES, 'UTF-8');
    ?>
    <div class="card">
        <img src="assets/images/<?php echo $gambar; ?>" alt="<?php echo $nama_menu; ?>">
        <div class="card-body">
            <h3><?php echo $nama_menu; ?></h3>
            <p style="font-weight: bold; color: #333; margin: 5px 0;">Harga : Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></p>
            <p class="deskripsi-text" style="min-height: 60px; margin-bottom: 5px;">
                <?php 
                $deskripsi_full = $d['deskripsi'];
                echo htmlspecialchars(substr($deskripsi_full, 0, 90), ENT_QUOTES, 'UTF-8') . (strlen($deskripsi_full) > 90 ? '...' : '');
                ?>
            </p>
            <?php if (strlen($deskripsi_full) > 90) { ?>
                <span class="baca-selengkapnya" style="color: #007bff; cursor: pointer; text-decoration: underline; font-size: 14px; display: block; margin-bottom: 10px;"
                      onclick="bukaModal('<?php echo base64_encode($d['deskripsi']); ?>', '<?php echo base64_encode($d['nama_menu']); ?>')">Selengkapnya</span>
            <?php } ?>
            <div class="card-footer-action">
                <p style="color:#777; font-size:14px; margin-bottom:10px;">Stok : <?php echo $d['stok']; ?></p>
                <form onsubmit="tambahKeKeranjang(event, this)">
                    <input type="hidden" name="id_menu" value="<?php echo $id_menu; ?>">
                    <input type="hidden" name="action" value="tambah">
                    <div style="margin-bottom: 10px;">
                        <input type="number" name="jumlah" value="1" min="1" max="<?php echo $d['stok']; ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
                    </div>
                    <button type="submit" class="btn">Pesan</button>
                </form>
            </div>
        </div>
    </div>
<?php } ?>

<footer>
    <p>© 2026 Kuliner Online | Aplikasi Pemesanan Makanan</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>