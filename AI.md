## Kullanılan Araçlar

- **Model:** Google Gemini

## Konuşmalar

**1. Soru:** motifi eklediğimde resim bağlantısı çalışmadığı zaman dikeyde motif kartı sıkışıyor ve üstündeki tuşlara basamıyorum resim yüklenemese bile bilgi kartı sabit yükseklikte kalacak şekilde düzenle

<br>**1. Cevap:** Adım 1: home.php içindeki CSS'i Güncelle

<style> etiketleri arasındaki .pattern-card ve .pattern-img kısımlarını şu kodlarla değiştir:

CSS
        .pattern-card {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            min-height: 250px; /* BÜYÜK KURTARICI: Resim yüklenmese bile kart asla bu boyuttan küçük olamaz */
            background-color: #e2e8f0; /* Resim yüklenmezse görünecek çok açık mat bir gri/mavi */
        }
        .pattern-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
            display: block; /* Yüklenemeyen resimlerin düzeni bozmasını engeller */
        }
Adım 2: Kartların HTML Yapısına onerror Ekle
home.php dosyasında kartların ekrana basıldığı yerlerde (hem pazar yeri hem de desenlerim döngüsünün içinde) <img> etiketini bul ve sonuna onerror özelliğini ekle.

Şu anki hali:

HTML
<img src="<?= htmlspecialchars($pattern['pic_url']) ?>" alt="Örgü Deseni" class="pattern-img">
Olması gereken yeni hali (İki kısımdaki döngüde de değiştirmelisin):

HTML
<img src="<?= htmlspecialchars($pattern['pic_url']) ?>" alt="Örgü Deseni" class="pattern-img" onerror="this.style.display='none';">
Bu Bize Ne Sağlayacak?
Eğer resim url'si kırıkça, onerror kodu anında devreye girip o kırık resim ikonunu gizleyecek (display='none'). Resim gizlendiği anda alttaki .pattern-card devreye girecek, o belirlediğimiz şık mat rengi (#e2e8f0) gösterecek ve min-height: 250px sayesinde kart sapasağlam ayakta duracak. Sen de üzerine geldiğinde butonlara ve yazılara rahatça erişip "Sil" veya "Düzenle" diyebileceksin.

<br><br>

**2. Soru:** kullanıcı hesabını sildiğinde veya yüklediği motifi sildiğinde diğer kullanıcalarda kalıyo bunu nasıl çözeriz

<br>**1. Cevap:** Bu problem, ilişkisel veritabanı mimarisinde Referans Bütünlüğü (Referential Integrity) ilkeleri doğrultusunda, Yabancı Anahtar (Foreign Key) kısıtlamalarına Kademeli Silme (ON DELETE CASCADE) kuralı eklenerek çözülür.

SQL
CREATE TABLE purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    pattern_id INT,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pattern_id) REFERENCES pattern(id) ON DELETE CASCADE
);

Projedeki users, pattern ve satın almaları tutan ara tablo olan purchases arasındaki ilişkiler veritabanı seviyesinde şu şekilde yönetilmektedir:

Motif Silindiğinde: Bir kullanıcı kendi yüklediği deseni sildiğinde, pattern tablosundaki ilgili satır silinir. Bu tabloya ON DELETE CASCADE ile bağlı olan purchases ara tablosundaki o desene ait tüm geçmiş satın alma kayıtları veritabanı tarafından otomatik olarak temizlenir. Böylece diğer kullanıcıların kütüphanesinde geçersiz veya ölü bir bağlantı kalmaz.

Hesap Silindiğinde: Bir kullanıcı hesabını tamamen sildiğinde, users tablosundaki ana kaydı silinir. Bu işlemle birlikte ON DELETE CASCADE kuralı zincirleme bir reaksiyon başlatır: Kullanıcının purchases tablosundaki tüm satın alma geçmişi ve pattern tablosundaki yüklediği tüm motifler otomatik olarak silinir. pattern tablosundan silinen bu motifler yüzünden, o motifleri satın almış olan diğer tüm kullanıcıların ara tablodaki ilgili satın alma kayıtları da kademeli olarak temizlenir.
