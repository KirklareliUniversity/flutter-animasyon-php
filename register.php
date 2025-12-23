<?php 

include "db.php"; 
include "header.php"; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $mail = trim($_POST['email']);
    $pass = $_POST['password'];

   
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user, $mail, $hashed_password]);

        
        header("Location: login.php?durum=basarili");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Bu kullanıcı adı zaten alınmış!";
        } else {
            $message = "Bir hata oluştu: " . $e->getMessage();
        }
    }
}
?>

<div class="page-header">
    <h1>Kayıt Ol</h1>
    <p>Veritabanına kaydolarak aramıza katıl.</p>
</div>

<div class="form-container">
    <form method="POST" action="">
        <?php if($message): ?>
            <p style="color: #ef4444; margin-bottom: 15px;"><?php echo $message; ?></p>
        <?php endif; ?>

        <div class="form-group">
            <label>Kullanıcı Adı</label>
            <input type="text" name="username" class="form-control" placeholder="Kullanıcı adını seç" required>
        </div>

        <div class="form-group">
            <label>E-posta Adresi</label>
            <input type="email" name="email" class="form-control" placeholder="ornek@email.com" required>
        </div>
        
        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="password" class="form-control" placeholder="Güçlü bir şifre gir" required>
        </div>

        <button type="submit" class="btn-submit">Kaydı Tamamla</button>

        <div class="auth-links">
            Zaten hesabın var mı? <a href="login.php">Giriş Yap</a>
        </div>
    </form>
</div>

<?php include "footer.php"; ?>