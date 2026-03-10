<!DOCTYPE html>
<html>
<head>
    <title>Login - Perpustakaan Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container" style="width: 300px; margin: 100px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="text-align: center;">Login Petugas</h2>
        
        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                echo "<p style='color:red; text-align:center;'>Username atau Password salah!</p>";
            } else if($_GET['pesan'] == "logout"){
                echo "<p style='color:green; text-align:center;'>Berhasil keluar.</p>";
            } else if($_GET['pesan'] == "belum_login"){
                echo "<p style='color:orange; text-align:center;'>Silahkan login terlebih dahulu.</p>";
            }
        }
        ?>

        <form action="proses_login.php" method="POST">
            <div style="margin-bottom: 10px;">
                <label>Username</label>
                <input type="text" name="username" style="width: 100%; padding: 8px;" required>
            </div>
            <div style="margin-bottom: 10px;">
                <label>Password</label>
                <input type="password" name="password" style="width: 100%; padding: 8px;" required>
            </div>
            <button type="submit" name="login" style="width: 100%; padding: 10px; background: #2c3e50; color: white; border: none; cursor: pointer;">Login</button>
        </form>
    </div>
</body>
</html>