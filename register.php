<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama     = htmlspecialchars(trim($_POST['nama']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = md5($_POST['password']);
    $alamat   = htmlspecialchars(trim($_POST['alamat']));
    $no_hp    = htmlspecialchars(trim($_POST['no_hp']));

    if(strlen($_POST['password']) < 6){

        echo "
        <script>

            alert('Password Minimal 6 Karakter');

        </script>
        ";

    }

    elseif(!is_numeric($no_hp)){

        echo "
        <script>

            alert('Nomor HP Harus Angka');

        </script>
        ";

    }

    else{

        $cek = mysqli_query($conn,"
            SELECT * FROM users
            WHERE email='$email'
        ");

        if(mysqli_num_rows($cek) > 0){

            echo "
            <script>

                alert('Email Sudah Digunakan');

            </script>
            ";

        }else{

            mysqli_query($conn,"
                INSERT INTO users
                VALUES(
                    '',
                    '$nama',
                    '$email',
                    '$password',
                    'user',
                    '$alamat',
                    '$no_hp'
                )
            ");

            echo "
            <script>

                alert('Registrasi Berhasil');

                window.location='login.php';

            </script>
            ";

            exit;

        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>
<body>

<div class="form-container">
    <h2>Register</h2>
    <form method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan Nama"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Masukkan Email"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan Password"
                required
            >
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea
                name="alamat"
                placeholder="Masukkan Alamat"
            ></textarea>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input
                type="text"
                name="no_hp"
                placeholder="Masukkan Nomor HP"
                required
            >
        </div>

        <button
            type="submit"
            name="register"
            class="btn"
        >
            Register
        </button>
    </form>
    <br>

    <p style="text-align:center;">
        Sudah punya akun?
        <a href="login.php">
            Login Disini
        </a>
    </p>
</div>

</body>
</html>