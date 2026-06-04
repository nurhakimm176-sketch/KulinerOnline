<?php
session_start();
include '../koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Akses Ditolak'); window.location='../login.php';</script>";
    exit;
}

if(isset($_POST['ajax_update_stok'])){
    $id = $_POST['id_menu'];
    $perubahan = (int)$_POST['perubahan'];
    
    $res = mysqli_query($conn, "SELECT stok FROM menu WHERE id_menu='$id'");
    $row = mysqli_fetch_assoc($res);
    $stok_baru = $row['stok'] + $perubahan;
    if($stok_baru < 0) $stok_baru = 0;

    mysqli_query($conn, "UPDATE menu SET stok='$stok_baru' WHERE id_menu='$id'");
    echo $stok_baru;
    exit;
}

if(isset($_POST['tambah_atau_simpan'])){
    $id_menu     = $_POST['id_menu'];
    $nama_menu   = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $harga       = mysqli_real_escape_string($conn, $_POST['harga']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']); 
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stok        = mysqli_real_escape_string($conn, $_POST['stok']);
    $gambar      = mysqli_real_escape_string($conn, $_POST['gambar']);

    if(empty($id_menu) || $id_menu == ""){
        $query = "INSERT INTO menu (id_kategori, nama_menu, harga, deskripsi, gambar, stok) 
                  VALUES ('$id_kategori', '$nama_menu', '$harga', '$deskripsi', '$gambar', '$stok')";
        
        if(mysqli_query($conn, $query)){
            echo "<script>alert('Menu Berhasil Ditambahkan!'); window.location='menu.php';</script>";
            exit;
        } else {
            die("Gagal menyimpan ke database! Error: " . mysqli_error($conn));
        }
    } else {
        $query = "UPDATE menu SET 
                    id_kategori='$id_kategori', 
                    nama_menu='$nama_menu', 
                    harga='$harga', 
                    deskripsi='$deskripsi', 
                    gambar='$gambar', 
                    stok='$stok' 
                  WHERE id_menu='$id_menu'";
                  
        if(mysqli_query($conn, $query)){
            echo "<script>alert('Menu Berhasil Diupdate!'); window.location='menu.php';</script>";
            exit;
        } else {
            die("Gagal memperbarui database! Error: " . mysqli_error($conn));
        }
    }
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn,"DELETE FROM menu WHERE id_menu='$id'");
    echo "<script>alert('Menu Berhasil Dihapus'); window.location='menu.php';</script>";
    exit;
}

$query_menu = "SELECT menu.*, kategori.nama_kategori 
               FROM menu 
               LEFT JOIN kategori ON menu.id_kategori = kategori.id_kategori 
               ORDER BY menu.id_menu DESC";
$menu = mysqli_query($conn, $query_menu);

$daftar_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Menu - Admin Kuliner Online</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6">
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

<div class="menu-container">
    <h1>Manajemen Menu</h1>

    <div class="tambah-menu">
        <form action="menu.php" method="POST" id="mainForm">
            <input type="hidden" name="id_menu" id="form_id_menu" value="">
            
            <div class="grid-form">
                <input type="text" name="nama_menu" id="form_nama_menu" placeholder="Nama Menu" required>
                <input type="number" name="harga" id="form_harga" placeholder="Harga (Rp)" required>
                <input type="number" name="stok" id="form_stok" placeholder="Stok" required>
                
                <select name="id_kategori" id="form_id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php 
                    if(mysqli_num_rows($daftar_kategori) > 0){
                        mysqli_data_seek($daftar_kategori, 0);
                        while($kat = mysqli_fetch_array($daftar_kategori)){ ?>
                            <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php 
                        }
                    } 
                    ?>
                </select>
                
                <textarea name="deskripsi" id="form_deskripsi" placeholder="Deskripsi Menu" required></textarea>
                <input type="text" name="gambar" id="form_gambar" placeholder="Contoh: ayam-geprek.jpg" required>
            </div>
            
            <button type="submit" name="tambah_atau_simpan" id="form_btn" class="btn-tambah">Tambah Menu</button>
        </form>
    </div>

    <div class="menu-grid">
        <?php 
        if(mysqli_num_rows($menu) > 0){
            while($data = mysqli_fetch_array($menu)){ 
                $id_menu       = $data['id_menu'];
                $nama_menu     = htmlspecialchars($data['nama_menu'], ENT_QUOTES, 'UTF-8');
                $harga         = $data['harga'];
                $stok          = $data['stok'];
                $id_kategori   = $data['id_kategori'];
                $nama_kategori = htmlspecialchars($data['nama_kategori'] ?? 'Tanpa Kategori', ENT_QUOTES, 'UTF-8');
                $deskripsi     = htmlspecialchars($data['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8');
                $gambar        = htmlspecialchars($data['gambar'], ENT_QUOTES, 'UTF-8');
            ?>
                <div class="menu-card">
                    <img src="../assets/images/<?= $gambar; ?>" class="card-img cursor-pointer" title="Klik gambar untuk edit data"
                         onclick="pemicuEdit('<?= $id_menu; ?>', '<?= $nama_menu; ?>', '<?= $harga; ?>', '<?= $stok; ?>', '<?= $id_kategori; ?>', '<?= $deskripsi; ?>', '<?= $gambar; ?>')">
                    
                    <div class="menu-card-details">
                        <h3><?= $nama_menu; ?></h3>
                        <p style="font-size: 12px; color: #2196F3; margin-bottom: 5px; font-weight: bold; text-transform: uppercase;">
                            <?= $nama_kategori; ?>
                        </p>
                        <p class="harga-stok">Rp <?= number_format($harga, 0, ',', '.'); ?></p>
                        <p class="stok-text">Stok: <span id="stok-id-<?= $id_menu; ?>"><?= $stok; ?></span></p>
                    </div>

                    <div class="aksi-card">
                        <button type="button" onclick="ubahStokRealtime(<?= $id_menu; ?>, 1)" class="btn-stok-plus">+</button>
                        <button type="button" onclick="ubahStokRealtime(<?= $id_menu; ?>, -1)" class="btn-stok-minus">-</button>
                        <a href="menu.php?hapus=<?= $id_menu; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</a>
                    </div>
                </div>
            <?php 
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align: center; color: #888; padding: 20px;'>Belum ada data menu di database.</p>";
        }
        ?>
    </div>
</div>

<script>
    function pemicuEdit(id, nama, harga, stok, id_kategori, deskripsi, gambar) {
        document.getElementById('form_id_menu').value = id;
        document.getElementById('form_nama_menu').value = nama;
        document.getElementById('form_harga').value = harga;
        document.getElementById('form_stok').value = stok;
        document.getElementById('form_id_kategori').value = id_kategori;
        document.getElementById('form_deskripsi').value = deskripsi;
        document.getElementById('form_gambar').value = gambar;
        
        const btnUtama = document.getElementById('form_btn');
        btnUtama.innerText = "Simpan Perubahan Menu (ID: " + id + ")";
        btnUtama.style.background = "#ff8800"; 
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function ubahStokRealtime(id, nilaiPerubahan) {
        const elemenStok = document.getElementById(`stok-id-${id}`);
        if (!elemenStok) return;

        // Baca stok saat ini dari layar browser
        let stokSekarang = parseInt(elemenStok.innerText) || 0;
        let stokBaruPerkiraan = stokSekarang + nilaiPerubahan;
        if (stokBaruPerkiraan < 0) stokBaruPerkiraan = 0;

        // Siapkan pengiriman data latar belakang (AJAX)
        const dataForm = new FormData();
        dataForm.append('ajax_update_stok', '1');
        dataForm.append('id_menu', id);
        dataForm.append('perubahan', nilaiPerubahan);

        fetch('menu.php', { 
            method: 'POST', 
            body: dataForm 
        })
        .then(response => response.text())
        .then(stokTerbaruDariServer => {
            // Jika server merespons dengan angka bersih, perbarui visualnya
            if (!stokTerbaruDariServer.includes("<!DOCTYPE html>")) {
                elemenStok.innerText = stokTerbaruDariServer.trim();
            } else {
                elemenStok.innerText = stokBaruPerkiraan;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            elemenStok.innerText = stokBaruPerkiraan;
        });
    }
</script>

</body>
</html>