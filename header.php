<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flutter Animasyon Projesi</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header>
        <h1><a href="index.php" style="text-decoration:none; color:inherit;">FlutterFX</a></h1>
        
        <nav>
            <a href="index.php">Ana Sayfa</a>
            <a href="animatedbuilder.php">AnimatedBuilder</a>
            <a href="rive.php">Rive</a>
            <a href="lottie.php">Lottie</a>
            <a href="karsilastirma.php">Karşılaştırma</a>
            <a href="kaynakca.php">Kaynakça</a>

            <?php if(isset($_SESSION['username'])): ?>
                
                <span style="margin-left:20px; color: var(--text-muted); font-size: 0.95rem; border-left: 1px solid #333; padding-left: 15px;">
                    <i class="fa fa-user-circle" style="color: var(--primary);"></i> 
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                
                <a href="cikis.php" style="color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.5); padding: 5px 15px; border-radius: 20px; margin-left: 10px; font-size: 0.9rem;">
                    <i class="fa fa-sign-out-alt"></i> Çıkış
                </a>

            <?php else: ?>
                
                <a href="login.php" style="color: var(--primary); border: 1px solid var(--primary); padding: 5px 15px; border-radius: 20px; margin-left: 20px;">
                    Giriş Yap
                </a>
                <a href="register.php" style="background: var(--primary); color: #000; padding: 5px 15px; border-radius: 20px;">
                    Kaydol
                </a>

            <?php endif; ?>
            </nav>
    </header>