<?php include "header.php"; ?>

<div class="page-header">
    <h1>Karşılaştırmalı Değerlendirme</h1>
    <p>Hangi teknoloji nerede kullanılmalı? Performans, esneklik ve kullanım kolaylığı analizi.</p>
</div>

<div class="section">
    <h2>Teknolojilerin Karşılaştırması</h2>
    <p>Rapordaki analizlere göre üç teknolojinin güçlü ve zayıf yönleri şöyledir:</p>
    
    <div class="table-container">
        <table class="comparison-table">
            <thead>
                <tr>
                    <th>Özellik</th>
                    <th>AnimatedBuilder</th>
                    <th>Rive</th>
                    <th>Lottie</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Kontrol Seviyesi</strong></td>
                    <td>Tam Kontrol (Kod ile) </td>
                    <td>Yüksek (State Machine) </td>
                    <td>Orta (After Effects) </td>
                </tr>
                <tr>
                    <td><strong>Performans</strong></td>
                    <td>Yüksek (Optimize kodla) </td>
                    <td>Çok Yüksek (Vektör) </td>
                    <td>Değişken (CPU yükü olabilir) </td>
                </tr>
                <tr>
                    <td><strong>Dosya Boyutu</strong></td>
                    <td>Yok (Kod tabanlı)</td>
                    <td>Çok Küçük (.riv) </td>
                    <td>Küçük (JSON) </td>
                </tr>
                <tr>
                    <td><strong>Etkileşim</strong></td>
                    <td>Kod ile her şey mümkün</td>
                    <td>Mükemmel (Oyun/Karakter) </td>
                    <td>Kısıtlı (Tek yönlü) </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="section">
    <h2>Hangi Durumda Hangisi?</h2>
    <ul style="margin-left:20px; line-height:1.7;">
        <li><strong>Spotify Tarzı UI:</strong> <span>AnimatedBuilder</span> tercih edilmelidir. ,UI elemanlarını kodla yönetmek daha performanslıdır,.</li>
        <li><strong>Duolingo Tarzı Karakterler:</strong> <span>Rive</span> en iyi seçenektir. ,Karakterin kullanıcıya tepki vermesi (gülme, üzülme) State Machine ile çok kolaydır.</li>
        <li><strong>Onboarding / Loading:</strong> <span>Lottie</span> yeterlidir. Tasarımcıdan gelen hazır animasyonu hemen eklemek için idealdir.</li>
    </ul>
</div>

<div class="section">
    <h2>Tasarım İlkeleri ve Sonuç</h2>
    <p>
        Animasyon sadece süs değildir; bir amacı olmalıdır. 
        Yapılan araştırmalar, doğru zamanlama ve hız eğrilerinin (ease-in/out) uygulamanın "akıcılık" algısını doğrudan etkilediğini göstermekted.
    </p>
    <p>
        <strong>Sonuç Olarak:</strong> Tek bir "en iyi" araç yoktur. Projenin ihtiyacına göre AnimatedBuilder, Rive ve Lottie hibrit bir şekilde kullanılmalıdır.
    </p>
</div>

<?php include "footer.php"; ?>