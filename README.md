# 🧶 Motif Sepeti - Örgü ve Motif Paylaşım Platformu

Motif Sepeti, örgü ve amigurumi severlerin kendi tasarladıkları benzersiz motifleri/tarifleri listeleyebileceği, satabileceği ve diğer kullanıcıların tasarımlarını satın alarak dijital kütüphanelerine ekleyebileceği dinamik bir Web tabanlı platformdur.

---

## 📺 Proje Tanıtım Videosu & Ekran Görüntüleri

- **Proje Tanıtım Videosu:** (https://drive.google.com/file/d/1SSSexkLHR2N3m8lpPAcwqI0ShB3pHLF_/view?usp=drive_link)

### Siteden Kesitler

![Ana Sayfa - Pazar Yeri](img/anasayfa.png)
![Desen Detay ve Yapılış Aşamaları](img/desen_detay.png)

---

## 🚀 Öne Çıkan Teknik Özellikler

### 1. Güvenlik ve Oturum Yönetimi (Session Control)

- **Oturum Koruması:** Kullanıcı girişi yapılmadan ana sayfaya (`home.php`) veya profil ayarlarına doğrudan URL yazılarak erişilmesi engellenmiştir. Yetkisiz girişler otomatik olarak `index.php`'ye yönlendirilir.
- **Güvenli Şifreleme:** Kullanıcı şifreleri veritabanına açık metin olarak değil, PHP'nin `password_hash()` fonksiyonu ile güçlü bir şekilde şifrelenerek kaydedilir. Giriş esnasında `password_verify()` ile doğrulanır.
- **Veri Güvenliği (XSS & SQL Injection Koruması):** Veritabanı sorgularının tamamında `PDO` sürücüsü ve `bindParam` yöntemi kullanılarak SQL Injection zafiyetleri kapatılmıştır. Kullanıcıdan alınan veriler ekrana basılırken `htmlspecialchars()` fonksiyonundan geçirilerek XSS (Cross-Site Scripting) saldırıları engellenmiştir.

### 2. İlişkisel Veritabanı Mimarisi ve Varlık-İlişki (ER) Modeli

Sistem, veri tekrarını önlemek ve tutarlılığı sağlamak amacıyla normalize edilmiş, birbiriyle tam entegre 3 temel tablo (`users`, `pattern`, `purchases`) üzerinde çalışmaktadır.

- **Varlıklar ve Birincil Anahtarlar (Primary Keys):** Kullanıcıların (`users.id`) ve platforma yüklenen desenlerin (`pattern.id`) benzersiz kimlikleri bulunmaktadır.
- **1:N (Bire-Çok) İlişki (Oluşturma İşlemi):** Bir kullanıcı platforma birden fazla desen yükleyebilir, ancak her desenin yalnızca bir tek tasarımcısı vardır. Bu yapı, `pattern` tablosundaki `creator_id` Yabancı Anahtarının (Foreign Key) `users` tablosuna bağlanmasıyla kurulmuştur.
- **M:N (Çoka-Çok) İlişkinin Çözümlenmesi (Satın Alma İşlemi):** Bir kullanıcı birden fazla farklı desen satın alabilir ve popüler bir desen birden fazla kullanıcı tarafından kütüphaneye eklenebilir. Veritabanı tasarım prensipleri gereği bu karmaşık ilişki, doğrudan kurulamayacağı için `purchases` adında bir **Ara Tablo (Associative Entity)** yaratılarak çözümlenmiştir. Bu ara tablo, hem `user_id` hem de `pattern_id` yabancı anahtarlarını barındırarak M:N ilişkiyi iki adet yönetilebilir 1:N ilişkiye dönüştürür. Veriler ekrana basılırken `INNER JOIN` sorguları ile tablolar birleştirilir.
- **Referans Bütünlüğü (Referential Integrity) ve Kademeli Silme (`ON DELETE CASCADE`):** Veritabanında yetim veri (orphan data) kalmasını ve olası çökme risklerini engellemek için sıkı Foreign Key kısıtlamaları uygulanmıştır.
  - Bir kullanıcı hesabını tamamen sildiğinde (`delete_account.php`), `users` tablosundaki kaydı silinirken, ona bağlı olan `pattern` ve `purchases` kayıtları zincirleme bir reaksiyonla otomatik temizlenir.
  - Bir tasarımcı kendi desenini sildiğinde (`delete_pattern.php`), o deseni daha önce almış kişilerin kütüphanesindeki ölü bağlantılar da anında ve hatasız olarak veritabanından silinir.

### 3. CRUD Mimarisi

- **Create (Oluştur):** Kullanıcılar platforma başlık, açıklama, fiyat, yapım aşamaları ve görsel linki içeren yeni desenler yükleyebilir.
- **Read (Oku):** Ana sayfada sekmeli (tabbed) bir yapıyla; pazaryerinde sadece diğer kullanıcıların desenleri, "Desenlerim" sekmesinde ise kullanıcının kendi yükledikleri ve satın aldıkları ayrı bloklar halinde listelenir.
- **Update (Güncelle):** Kullanıcılar sadece kendilerine ait olan desenlerin bilgilerini ve gizli tarif içeriğini güncelleyebilir.
- **Delete (Sil):** Kullanıcılar kendi yükledikleri desenleri sistemden tamamen kaldırabilir veya hesaplarını tüm verileriyle birlikte kalıcı olarak silebilir.

### 4. Dijital Ürün Koruma ve UI/UX Çözümleri

- **Gizli İçerik Mantığı:** Bir desenin ilmek ilmek yapılış aşamaları (`instructions`), detay sayfasında sadece o deseni yükleyen tasarımcıya veya ürünü satın almış olan müşteriye gösterilir. Ürünü satın almayan kişiler bu gizli içeriğe erişemez.
- **UI Fallback Mekanizması (Arayüz Koruma):** Kullanıcıların yüklediği harici görsel linklerinin kırılması veya hotlink korumasına takılması durumunda, CSS `min-height` ve HTML `onerror="this.style.display='none';"` özellikleri kullanılarak kart tasarımlarının çökmesi engellenmiş, resim yüklenemese dahi pastel tonlu şık bir alt katman rengiyle butonların erişilebilir kalması sağlanmıştır.

---

## 🛠 Kullanılan Teknolojiler

- **Backend:** PHP 8.x
- **Database:** MySQL (PDO Veritabanı Sürücüsü)
- **Frontend:** HTML5, CSS3, JavaScript (Bootstrap 5 Tasarım Kütüphanesi)

---

## 💻 Yerel Kurulum Adımları

1.  Bu repoyu bilgisayarınıza indirin veya clone edin.
2.  Proje klasörünü yerel sunucunuzun kök dizinine (`var/www/html` veya `xampp/htdocs`) taşıyın.
3.  Tarayıcınızdan `phpMyAdmin` paneline girin ve `orgu_yonetim` adında yeni bir veritabanı oluşturun.
4.  Proje kök klasöründe yer alan `orgu_yonetim.sql` dosyasını oluşturduğunuz veritabanına **İçe Aktar (Import)** seçeneğiyle yükleyin.
5.  `db_connection.php` dosyasını açarak yerel veritabanı kullanıcı adı ve şifre bilgilerinizi doğrulayın.
6.  Tarayıcınızdan `localhost/[klasor_adi]/index.php` adresine giderek platformu test etmeye başlayın.

_(Not: Test sürecini hızlandırmak adına veritabanında hazır olarak gelen `ayse@example.com`, `fatma@example.com` veya `ustad@example.com` hazır tasarımcı hesaplarına `123456` şifresiyle giriş yaparak pazaryeri etkileşimlerini ve satın alma fonksiyonunu doğrudan deneyimleyebilirsiniz.)_
