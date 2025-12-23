<?php include "header.php"; ?>

<div class="page-header">
    <h1>AnimatedBuilder ve Kompleks UI</h1>
    <p>Flutter’da karmaşık animasyonları performanslı bir şekilde yönetmek için kullanılan temel yapı taşı.</p>
</div>

<div class="section">
    <h2>AnimatedBuilder Nedir?</h2>
    <p>
        AnimatedBuilder, animasyon güncellendiğinde belirli bir alt ağacı (subtree) yeniden oluşturarak, 
        animasyon değerlerini UI’a yansıtmak için tasarlanmış genel amaçlı bir widget’tır.
        Flutter belgelerinde, daha karmaşık widget’ların animasyonunu "build fonksiyonunun ayrıştırılmasıyla" 
        yönetmek için en kullanışlı yapı olarak tanımlanır.
    </p>
</div>

<div class="section">
    <h2>Neden Kullanmalıyız? (Avantajları)</h2>
    <ul style="margin-left:20px; line-height:1.7;">
        <li><strong>Çoklu Kontrol:</strong> Birden fazla Tween ve Animation değerini tek bir build fonksiyonu içerisinde yönetebilmenizi sağlar.</li>
        <li><strong>Performans:</strong> Animasyon dışındaki statik widget’ların (child parametresi ile verilenler) yeniden çizilmesini önleyerek performansı ciddi oranda iyileştirir.</li>
        <li><strong>Tam Kontrol:</strong> Animasyonun süresi, eğrisi (curve) ve başlama/bitiş anları üzerinde tam manuel kontrol sağlar.</li>
    </ul>
</div>

<div class="section">
    <h2>Gerçek Dünya Örneği: Spotify "Şu An Çalınan" Ekranı</h2>
    <p>
        Raporda incelendiği üzere, Spotify'ın "Now Playing" ekranındaki dönen albüm kapağı AnimatedBuilder için mükemmel bir örnektir.
        Bu senaryoda:
    </p>
    <ul style="margin-left:20px; line-height:1.7;">
        <li>Bir <code>AnimationController</code> albümün sürekli dönüşünü (0–2π radian) yönetir.</li>
        <li>İkinci bir kontrolcü waveform (ses dalgası) çubuklarını hareket ettirir.</li>
        <li>AnimatedBuilder sayesinde, albüm kapağı her karede yeniden çizilirken, arka plandaki sabit butonlar tekrar render edilmez.</li>
    </ul>
    <p>Bu yaklaşımın en büyük avantajı, Spotify tarzı sahnenin tamamen Flutter içinde, harici dosya olmadan oluşturulabilmesidir.</p>
</div>

<div class="section">
    <h2>Örnek Kod Yapısı</h2>
    <p>Aşağıdaki örnekte, bir widget'ın hem boyutunu hem de opaklığını aynı anda değiştiren bir AnimatedBuilder yapısı görülmektedir:</p>

    <pre class="code">
AnimationController controller =
    AnimationController(vsync: this, duration: Duration(seconds: 2));


Animation<double> scaleAnim = Tween(begin: 1.0, end: 1.5).animate(controller);
Animation<double> fadeAnim = Tween(begin: 0.5, end: 1.0).animate(controller);

@override
Widget build(BuildContext context) {
  return AnimatedBuilder(
    animation: controller, 
    builder: (context, child) {
      return Opacity(
        opacity: fadeAnim.value, 
        child: Transform.scale(
          scale: scaleAnim.value, 
          child: child, 
        ),
      );
    },
    child: Container(
        width: 100, 
        height: 100, 
        color: Colors.green, 
        child: Center(child: Text("Spotify Albüm"))
    ),
  );
}
    </pre>
</div>

<div class="section">
    <h2>Değerlendirme</h2>
    <p>
        AnimatedBuilder, tam kontrol ve Flutter API'leriyle sıkı entegrasyon sunar.
        Ancak tasarım yükü tamamen geliştiricidedir; [cite_start]çok karmaşık sahnelerde kod kalabalığına yol açabilir.
        Bu nedenle UI iskeleti için harika bir seçenekken, karakter animasyonları için Rive tercih edilebilir.
    </p>
</div>

<?php include "footer.php"; ?>