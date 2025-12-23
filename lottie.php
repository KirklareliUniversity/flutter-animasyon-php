<?php include "header.php"; ?>

<div class="page-header">
    <h1>Lottie: After Effects'ten Flutter'a</h1>
    <p>Hafif, JSON tabanlı ve vektörel yapısıyla modern mobil uygulamaların vazgeçilmezi.</p>
</div>

<div class="section">
    <h2>Lottie Nedir?</h2>
    <p>
        Lottie, Adobe After Effects ile hazırlanan animasyonların Bodymovin eklentisi ile JSON formatında dışa aktarılması 
        ve bu JSON verisinin mobil cihazlarda vektör olarak "render" edilmesi mantığına dayanır.
        GIF'lere kıyasla çok daha küçük dosya boyutuna sahiptir ve kalite kaybı olmadan her boyutta ölçeklenebilir.
    </p>
</div>

<div class="section">
    <h2>Neden Lottie? (Performans ve Avantajlar)</h2>
    <ul style="margin-left:20px; line-height:1.7;">
        <li><strong>Tasarım Gücü:</strong> After Effects'in zengin araç setiyle hazırlanan karmaşık animasyonlar doğrudan kullanılabilir.</li>
        <li><strong>Yüksek Performans:</strong> Yapılan akademik çalışmalar, Flutter'da Lottie kullanımının CPU tüketimi açısından "native" (yerel) android uygulamalarına çok yakın performans verdiğini göstermektedir.</li>
        <li><strong>Pratik Kullanım:</strong> Yükleme ekranları (loading), boş durumlar (empty state) ve onboarding ekranları için idealdir.</li>
    </ul>
</div>

<div class="section">
    <h2>Gerçek Dünya Örneği: Duolingo Kutlamaları</h2>
    <p>
        Duolingo ders bitimindeki konfeti, yıldız patlaması gibi "kutlama" efektleri için 
        Lottie benzeri yapılar kullanır. Amaç, kullanıcıya anlık ve çarpıcı bir başarı hissi vermektir.
        Flutter tarafında bu efekt, bir soru doğru bilindiğinde <code>Lottie.asset</code> tetiklenerek kolayca sağlanabilir.
    </p>
</div>

<div class="section">
    <h2>Flutter İçinde Lottie Kullanımı</h2>
    <p>Basit bir başarı animasyonunu ekrana yerleştirmek için gereken kod bloğu şöyledir:</p>

    <pre class="code">
Lottie.asset(
  'assets/success_confetti.json', // JSON dosya yolu
  repeat: false,                 // Sadece bir kez oynat
  animate: true,                 // Otomatik başlat
);
    </pre>
</div>

<?php include "footer.php"; ?>