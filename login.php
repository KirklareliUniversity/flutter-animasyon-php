<?php 
include "db.php";
include "header.php"; 

$error = "";


if(isset($_GET['durum']) && $_GET['durum'] == 'basarili') {
    echo "<script>alert('Kayıt başarılı! Şimdi giriş yapabilirsin.');</script>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $kullanici = $stmt->fetch();

   
    if ($kullanici && password_verify($pass, $kullanici['password'])) {
       
        $_SESSION['username'] = $kullanici['username'];
        $_SESSION['user_id'] = $kullanici['id'];
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>

<div class="page-header">
    <h1>Giriş Yap</h1>
    <p>Veritabanı bağlantılı güvenli giriş.</p>
</div>

<div class="form-container">
    <form method="POST" action="">
        <?php if($error): ?>
            <p style="color: #ef4444; margin-bottom: 15px; background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 5px;">
                <i class="fa fa-circle-exclamation"></i> <?php echo $error; ?>
            </p>
        <?php endif; ?>

        <div class="form-group">
            <label>Kullanıcı Adı</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn-submit">Giriş Yap</button>

        <div class="auth-links">
            Hesabın yok mu? <a href="register.php">Hemen Kaydol</a>
        </div>
    </form>
</div>

<?php include "footer.php"; ?>