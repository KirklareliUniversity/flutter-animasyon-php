##  Proje Hakkında

Mobil uygulamalarda kullanıcı deneyimi (UX) artık sadece işlevsellik değil, akıcılıkla ölçülmektedir. Bu proje, Flutter ekosistemindeki üç temel animasyon yaklaşımını ele alır:

1. **AnimatedBuilder:** Flutter'ın performanslı, kod tabanlı animasyon yapısı.
2. **Rive:** State Machine (Durum Makinesi) destekli, etkileşimli vektör animasyonlar.
3. **Lottie:** Adobe After Effects tabanlı, JSON formatında pratik animasyonlar.

##  Özellikler

* * Kullanıcı İşlemleri:** PHP Session ve MySQL kullanılarak güvenli **Giriş Yap (Login)** ve **Kayıt Ol (Register)** sistemi.
* * Güvenlik:** Parolalar veritabanında `password_hash` (Bcrypt) ile kriptolanarak saklanır.
* * Modern Arayüz:** "Glassmorphism" (Buzlu Cam) tasarım dili, CSS3 animasyonları ve Karanlık Mod (Dark Mode).
* * Kısıtlı Erişim:** Proje raporu ve kaynak kodlara erişim sadece üye girişi yapan kullanıcılara açıktır.
* * Responsive:** Mobil ve masaüstü uyumlu tasarım.

##  Kullanılan Teknolojiler

* **Backend:** PHP 8.x (PDO Veritabanı Bağlantısı)
* **Veritabanı:** MySQL
* **Frontend:** HTML5, CSS3 (Custom Design)
* **Sunucu:** Apache (XAMPP/WAMP)

##  Kurulum ve Çalıştırma

Bu projeyi kendi bilgisayarınızda (Localhost) çalıştırmak için adımları izleyin:

### 1. Dosyaları Hazırlayın
Proje klasörünü yerel sunucunuzun kök dizinine kopyalayın:
* **XAMPP:** `C:\xampp\htdocs\flutterfx`
* **WAMP:** `C:\wamp64\www\flutterfx`

### 2. Veritabanını Kurun
1.  `http://localhost/phpmyadmin` adresine gidin.
2.  **`flutterfx_db`** adında yeni bir veritabanı oluşturun.
3.  Oluşturduğunuz veritabanına tıklayın ve üst menüden **İçe Aktar (Import)** deyin.
4.  Proje klasöründeki **`flutterfx_db.sql`** dosyasını seçip yükleyin.

### 3. Bağlantı Ayarları
Eğer MySQL şifreniz varsayılan (boş) değilse, `db.php` dosyasını düzenleyin:

```php
$host = "localhost";
$dbname = "flutterfx_db";
$username = "root";
$password = ""; // Şifrenizi buraya yazın
4. Başlatın
Tarayıcınızda http://localhost/flutterfx/index.php adresine gidin.

Örnek Kullanıcı: admin

Şifre: 123

 Dosya Yapısı
assets/ - Görsel dosyalar

index.php - Ana sayfa (Giriş kontrolü)

login.php & register.php - Kimlik doğrulama sayfaları

animatedbuilder.php - AnimatedBuilder incelemesi

rive.php - Rive ve State Machine incelemesi

lottie.php - Lottie ve After Effects incelemesi

karsilastirma.php - Teknolojilerin performans karşılaştırması

kaynakca.php - Yararlanılan kaynaklar 

db.php - Veritabanı bağlantı dosyası


style.css - Tasarım dosyası

-**Buğsenur Gençer**
