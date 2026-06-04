<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); 

    $login = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    $cek = mysqli_num_rows($login);

    if($cek > 0){
        $data = mysqli_fetch_array($login);
        $_SESSION['user']    = $data['nama'];
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['role']    = $data['role'];

        if($data['role'] == 'admin'){
            echo "<script>alert('Login Admin Berhasil'); window.location='admin/dashboard.php';</script>";
        } else {
            echo "<script>alert('Login Berhasil'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Email atau Password Salah');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="form-container">
    <h2>Login</h2>
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group" style="position: relative;">
            <label>Password</label>
            <input type="password" name="password" id="password" required>
            <i class="fa fa-eye" id="togglePassword" 
               style="position: absolute; right: 15px; top: 38px; cursor: pointer; color: #888;"></i>
        </div>

        <button type="submit" name="login" class="btn">Login</button>
    </form>

    <div class="register-section">
        <p>Belum punya akun?</p>
        <a href="register.php" class="btn-register">Register</a>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>