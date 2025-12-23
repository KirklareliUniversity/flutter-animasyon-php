<?php include "header.php"; ?>

<div class="page-header">
    <h1>Rive: Etkileşimli Vektör Animasyonlar</h1>
    <p>Sadece oynatılan değil, kullanıcıyla konuşan "akıllı" animasyonlar oluşturun.</p>
</div>

<div class="section">
    <h2>Rive Nedir ve Nasıl Çalışır?</h2>
    <p>
        Rive, web tabanlı bir tasarım aracı olup vektör grafikler üzerinde gerçek zamanlı animasyonlar üretir. 
        JSON yerine kendine has <strong>.riv</strong> formatını kullanır. 
        En önemli farkı, animasyonların merkezinde <strong>State Machine (Durum Makinesi)</strong> mantığının olmasıdır.
    </p>
</div>

<div class="section">
    <h2>State Machine (Durum Makinesi) Gücü</h2>
    <p>
        Rive, klasik animasyonların aksine statik bir zaman çizelgesi izlemek zorunda değildir. 
        Durum makinesi sayesinde "Bekleme", "Başarı", "Hata" gibi durumlar tanımlanır ve yazılımdan gelen 
        verilere (input) göre bu durumlar arasında geçiş yapılır.
    </p>
</div>

<div class="section">
    <h2>Gerçek Dünya Örneği: Duolingo</h2>
    <p>
        Duolingo karakterlerinin (örneğin Lily) kullanıcı cevaplarına anlık tepki vermesi Rive teknolojisi ile sağlanmaktadır. 
        Kullanıcı doğru bildiğinde karakter "mutlu" duruma, yanlış bildiğinde "üzgün" duruma kod ile değil, 
        State Machine içindeki bir değişken değiştirilerek geçer.
    </p>
</div>

<div class="section">
    <h2>Flutter İçinde Rive Kullanımı</h2>
    <pre class="code">
RiveAnimation.asset(
  'assets/character.riv',
  fit: BoxFit.cover,
  stateMachines: ['BirbStateMachine'], 
  onInit: (artboard) {
      var controller = StateMachineController.fromArtboard(
        artboard, 
        'BirbStateMachine'
      );
      artboard.addController(controller!);
  },
);
    </pre>
</div>

<div class="section">
    <h2>Neden Rive?</h2>
    <ul style="margin-left:20px; line-height:1.7;">
        <li><strong>Küçük Boyut:</strong> Vektör tabanlı olduğu için dosya boyutları çok düşüktür.</li>
        <li><strong>İşbirliği:</strong> Tasarımcı ve geliştirici arasındaki iş akışını kolaylaştırır.</li>
        <li><strong>Etkileşim:</strong> Oyunlaştırma ve karakter animasyonları için bir numaralı tercihtir.</li>
    </ul>
</div>

<?php include "footer.php"; ?>