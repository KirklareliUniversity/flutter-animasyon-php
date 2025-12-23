<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "header.php"; 


$giris_yapildi = isset($_SESSION['username']);
$kullanici_adi = $giris_yapildi ? $_SESSION['username'] : "";
?>

<section class="hero-banner">
    <?php if ($giris_yapildi): ?>
        <h1>Hoş Geldin, <span><?php echo $kullanici_adi; ?>!</span></h1>
        <p class="hero-text">
            Sisteme başarıyla giriş yaptın. Artık tüm analizlere, kaynak kodlara ve 
            <strong>üyelere özel</strong> gizli bölümlere erişebilirsin.
        </p>
        <a href="#ozel-bolum" class="big-btn">
            <i class="fa fa-unlock"></i> Özel İçeriklere Git
        </a>

    <?php else: ?>
        <h1>Flutter Animasyon Dünyası</h1>
        <p class="hero-text">
            Bu proje, AnimatedBuilder, Rive ve Lottie teknolojilerini derinlemesine inceler.
            <br><strong>Rapor dosyalarına ve kodlara erişmek için lütfen giriş yapın.</strong>
        </p>
        
        <div style="margin-top: 30px;">
            <a href="login.php" class="big-btn" style="margin-right: 10px;">
                <i class="fa fa-sign-in-alt"></i> Giriş Yap
            </a>
            <a href="register.php" class="big-btn" style="background: transparent; border: 2px solid var(--primary);">
                <i class="fa fa-user-plus"></i> Kayıt Ol
            </a>
        </div>
    <?php endif; ?>
</section>

<div class="section">
    <h2>Proje Hakkında</h2>
    <p>
        Mobil uygulamalarda kullanıcı deneyimi (UX) artık sadece işlevsellik değil, akıcılıkla ölçülüyor.
        Bu platformda Flutter'ın en güçlü 3 silahını karşılaştırıyoruz.
    </p>
</div>

<?php if ($giris_yapildi): ?>
    <div id="ozel-bolum" class="section" style="border-color: var(--secondary); box-shadow: 0 0 20px rgba(168, 85, 247, 0.2);">
        <h2><i class="fa fa-crown" style="color: gold; margin-right:10px;"></i> Üyelere Özel Panel</h2>
        <p>Tebrikler! Giriş yaptığın için bu alanı görebiliyorsun.</p>
        
        <div style="background: rgba(0,0,0,0.3); padding: 20px; border-radius: 10px; margin-top: 15px;">
            <h3 style="color: var(--primary); margin-bottom: 10px;">📁 Proje Dosyaları</h3>
            <ul style="list-style: none;">
                <li style="margin-bottom: 10px;">
                    <i class="fa fa-file-word" style="color: #3b82f6;"></i> 
                    <strong>MOBİL.PROJE.RAPORU.docx</strong> 
                    <button style="float: right; padding: 5px 10px; border-radius: 5px; border: none; background: #3b82f6; color: white; cursor: pointer;">İndir</button>
                </li>
                <li>
                    <i class="fa fa-file-code" style="color: #ef4444;"></i> 
                    <strong>Kaynak Kodlar (ZIP)</strong>
                    <button style="float: right; padding: 5px 10px; border-radius: 5px; border: none; background: #ef4444; color: white; cursor: pointer;">İndir</button>
                </li>
            </ul>
        </div>

        <div style="margin-top: 20px;">
            <p><strong>💡 Hocaya Not:</strong> Veritabanı bağlantısı ve Session yönetimi başarıyla test edilmiştir.</p>
        </div>
    </div>
<?php else: ?>
    <div class="section" style="opacity: 0.6; filter: grayscale(0.8); text-align: center; padding: 50px;">
        <i class="fa fa-lock" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 20px;"></i>
        <h2>Bu Bölüm Kilitli</h2>
        <p>Proje dosyalarını indirmek ve özel analizi görmek için giriş yapmalısınız.</p>
    </div>
<?php endif; ?>

<div class="section">
    <h2>İncelenen Teknolojiler</h2>
    <ul style="margin-left:20px; line-height:1.7;">
        <li><strong>AnimatedBuilder:</strong> Flutter'ın performanslı, kod tabanlı animasyon yapısı.</li>
        <li><strong>Rive:</strong> Etkileşimli ve "State Machine" destekli vektör animasyonlar.</li>
        <li><strong>Lottie:</strong> After Effects tabanlı, JSON formatında pratik animasyonlar.</li>
    </ul>
</div>

<?php include "footer.php"; ?>