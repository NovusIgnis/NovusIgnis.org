---
tytul: Tek bir mesajın yolu
opis: Suveria deneme sürümünde bir mesajın cihazından kaydedilen yanıta kadar izlediği yolun haritası: konuşma nerede özel olmaktan çıkabilir, neyi sınadık, neyi söze güvenerek kabul etmek gerekiyor ve neyi henüz çözmedik
grupa: suveria
kolejnosc: 2.5
menu: Mesajın yolu
---
# Tek bir mesajın yolu

Bu harita, Suveria deneme sürümünde tek bir mesajın bugün hangi yerlerden geçtiğini gösteriyor: onu yazdığın cihazdan, yanıt veren modelden geçerek yanıtın kaydedilmesine kadar. Her yerde, konuşmanın özel olmaktan çıkmasına neyin yol açabileceğini ve bu konuların her birinin hangi durumda olduğunu sıralıyoruz.

Suveria deneme sürümü bir prototiptir: şifreli belleğe sahip yerel bir konuşma sayfası. 10 Kasım 2026’dan beri vakfın ajan bilgisayarında çalışıyor ve yalnızca ev ağından erişilebiliyor. Onu tek bir kişi, kurucu kullanıyor; o da yalnızca kişisel veri ve gizli konu içermeyen içerikler için. Bu bir kullanılabilirlik testidir; bir hizmet ya da gizlilik korumalı bir sürüm değildir. Bugün kurucu dışında kimse onu kullanamaz. Hedeflenen yolu [Mahremiyet ve güvenlik](suveria-prywatnosc.md) sayfası ve [Suveria teknik raporu, 3. bölüm](../whitepaper-suveria.md#s3) anlatıyor. Teknik rapordaki sonuç günlüğü 29 Ekim itibarıyla durumu gösteriyor; sonraki denemeleri [vakfın kayıtlarında](acta.html) anlatıyoruz.

Haritadaki her konu üç durumdan birindedir:

- {sprawdzone} Bunu, belirttiğimiz yolla kendimiz sınadık. Sonuç, andığımız gün ve sürüm için geçerlidir, gelecekteki her sürüm için değil; bağımsız bir denetimin yerini de tutmaz.
- {na-slowo} Bunu yalnızca bir beyandan biliyoruz: sağlayıcının, üreticinin ya da bizim beyanımızdan. Bu bir güvendir, kanıt değil; bugün bunu dışarıdan sınayamıyoruz.
- {otwarte} Konuşma bu noktada özel olmaktan çıkabilir ve biz bunu henüz güvence altına almadık.

Haritada iki tür yer var. İçeriğin görünür olduğu yerde biri ya da bir şey onu okuyabilir. Şifreli olduğu yerde ise içerik, anahtar olmadan okunamayan bir biçimde akar.

12 Kasım 2026 itibarıyla durum.

{{droga}}

## 1. Cihazın

{jawna} Mesajı burada yazıyor, yanıtı burada okuyorsun; bu yüzden içerik burada tamamen görünür.

Bugün bu, kurucunun ev ağındaki bilgisayarı. Kurucu konuşma sayfasını tarayıcıda bir tünel, yani ajan bilgisayarıyla kurulan şifreli bir bağlantı üzerinden açıyor.

- {otwarte} Cihazdaki zararlı yazılım senin gördüğünü görür: gönderilmeden önceki metni ve ekrandaki yanıtı. Tüm sayfaları okumasına izin verilmiş tarayıcı eklentileri de öyle. Yolun ilerisindeki hiçbir güvenlik önlemi bunu düzeltmez; cihazın güvenliği Suveria’nın erişiminin dışında kalır.
- {sprawdzone} Konuşma sayfası verileri ancak erişim sırrı, yani bu sayfanın uzun parolası girildikten sonra gösterir. Sır, açık sekmenin belleğinde kalır; adrese, geçmişe veya tarayıcının dosyalarına geçmez. 9 Kasım’da, ilk kullanımdan önce Firefox tarayıcısında sınandı.

## 2. Ev ağı

{szyfrowana} Mesaj ajan bilgisayarına şifreli bir tünelden gider; ağda ne zaman ve ne kadar veri aktığı görünür, ama içerik görünmez.

- {sprawdzone} Ajan bilgisayarı, uzaktan çalışma için şifreli bağlantıları (SSH) yalnızca ev ağından ve yalnızca anahtarla, yani parolanın yerini tutan bir dosyayla kabul eder. Kurulum sırasında, 7 Kasım’da sınandı.
- {otwarte} Kurucu, ajan bilgisayarının ekranında çalışmak için birkaç saatliğine uzak masaüstünü açar; buna ev ağından parolayla girilir. Açık olduğu sürece bu parola bilgisayara giden ikinci bir yol olur.
- {otwarte} Ajan bilgisayarı ev ağını başka cihazlarla paylaşıyor. Biri bunlardan birini ele geçirseydi, onu ajan bilgisayarından yalnızca güvenlik duvarı, yani bu bilgisayarda istenmeyen bağlantıları reddeden program ayırırdı.

## 3. Ajan bilgisayarı: konuşma sayfası ve bellek

{jawna} Konuşma sayfası burada çalışır. İçerik programın belleğinde görünür; kaydedilen konuşma ise şifreli bir kapsayıcıda durur.

Ajan bilgisayarı vakfın dizüstü bilgisayarıdır. Üzerinde ayrıca ajanlar, yani vakfın görevlerini yerine getiren dijital zekâlı programlar çalışır; her biri ayrı bir hesapta. Kapsayıcı, Suveria deneme sürümünün notları ve konuşmaları sakladığı şifreli bir veri kümesidir. Program her soruya tarih ve saati ekler; bu yüzden model sağlayıcısı bu bilgisayardaki saati bilir.

- {sprawdzone} Modele yalnızca gitmesi gereken şey gider: tarih ve saat satırıyla birlikte soru, aynı konuşmadaki önceki iletiler ve kendi işaretlediğin notlar. Bunu 9 ve 10 Kasım’daki [kabul denemelerinde](acta.html#z-2026-11-09-proby-odbiorowe-suverii), uydurma verilerle ve 11 Kasım düzeltmelerinden önceki sürümde sınadık: sağlayıcı için hazırlanan hiçbir istekte işaretlenmemiş not yoktu. Saat satırlı sürümü 11 Kasım’daki kurulumda yapılan testler sınadı.
- {sprawdzone} Bilgisayarın diski şifrelidir. Diski parola olmadan yalnızca dizüstü bilgisayara yerleşik güvenlik modülü (TPM) açar, o da ancak güvenli önyükleme ayarları değişmemişse. 7 Kasım’da sınandı: güvenli önyükleme anahtarları güncellendikten sonra modül, olması gerektiği gibi reddetti ve disk ancak parolayla açıldı.
- {otwarte} Sistemin başlatılmasının başladığı dosyaların bir kısmı ne şifreli ne de denetleniyor; donanım ayarlarının (BIOS) da parolası yok. Dizüstü bilgisayarı eline geçiren kişi bunları değiştirebilir.
- {sprawdzone} Ajanların hesapları birbirinden ayrıdır: yönetici yetkileri yoktur ve klasörlerine yalnızca sahipleri erişebilir. 7 Kasım’da, Suveria deneme sürümünün hesapları açılmadan önce sınandı: her hesaptan yönetici yetkilerini kullanma ve ortak klasöre yazma denemesi reddedildi.
- {otwarte} Bu bilgisayardaki her hesap, diğer hesaplarda hangi programların çalıştığını görür ve konuşma sayfasına bağlanabilir. Erişim sırrı olmadan verileri göremez; yani burada yalnızca o sır korur.
- {otwarte} Kapsayıcının anahtarları aynı bilgisayardaki bir dosyada duruyor; yanında erişimi geri kazanma anahtarının parçaları da var. Suveria deneme sürümünün çalıştığı hesabı veya yönetici yetkilerini ele geçiren, kaydedilmiş tüm konuşmaları okur. Hedeflenen yapıda anahtarların yalnızca senin cihazlarında bulunması amaçlanıyor ([teknik rapor, 2.2. madde](../whitepaper-suveria.md#s2-2)).
- {na-slowo} Bilgisayarın yöneticisi, yani kurucu dâhil vakıf, kaydedilmiş konuşmaları teknik olarak okuyabilir. Bunu yapmadığımızı bugün söze güvenerek kabul etmek gerekiyor. Ajanlar yönetici yetkisi olmayan hesaplarda çalışır. 10 Kasım’daki ilk konuşmadan sonra, ajanların arızaları giderirken bile kapsayıcıyı açmaması ve konuşmaları okumaması kuralını benimsedik.
- {otwarte} Bilgisayar açıkken disk zaten açıktır. Çalışır durumdaki dizüstü bilgisayarı alıp götüren biri ile konuşmalar arasında yalnızca oturum açma ekranı ve uzak bağlantıların güvenlik önlemleri kalır.

## 4. OmniPortal

{jawna} OmniPortal, aynı bilgisayardaki programımızdır. Konuşma sayfası ile model sağlayıcısı arasında durur: sağlayıcıyı denetler, mesajı onun için şifreler ve maliyeti hesaplar. Bu yüzden içeriği görür.

- {sprawdzone} OmniPortal her sorudan önce sağlayıcının sunucusundan taze bir tasdik ister: sunucunun işlemcisinin imzaladığı, orada tam olarak hangi programın çalıştığını gösteren belge. Bu tasdiki kendi sabitlediğimiz değerlerle karşılaştırır; denetimlerden biri uyuşmazsa soru gönderilmez. “Önce tasdik, sonra soru” sırasını 2 Kasım’daki [ilk yol testinde](acta.html#z-2026-11-02-pierwszy-test-drogi), OmniPortal’ın sonradan ondan doğduğu programla canlı olarak sınadık. OmniPortal’ın reddini kabul denemelerinde sınadık: altı farklı biçimde bozulmuş kayıtlı bir tasdik her seferinde retle sonuçlandı ve soru gönderilmedi.
- {otwarte} OmniPortal her soruda, sunucunun işlemcisinde hâlâ tüm güvenlik yamalarının bulunup bulunmadığını ve üreticisinin sertifikaları iptal edip etmediğini denetlemez. Bunu ayrıca, zaman zaman denetliyoruz (6. durak).
- {sprawdzone} Tasdikin içine bu belirli bağlantı ve her denetimde verdiğimiz tek kullanımlık bir kod yazılıdır. Bu yüzden eski ya da başkasına ait bir tasdik yerine konamaz. 2 Kasım’da, sağlayıcının araçları olmadan kendi programımızla sınandı.
- {sprawdzone} Programlarımızın günlüklerinde konuşma içeriği yok. 10 Kasım’daki kabul denemesinde, uydurma verilerle sınandı.
- {otwarte} Çökme sonrası otomatik bellek dökümlerini, sistem günlüğünü ve sistemin kendi işleyişi hakkında gönderdiği raporları sınamadık. Bunlar yanlışlıkla konuşma parçaları içerebilir.
- {otwarte} Bugün sağlayıcıyı, konuşan kişinin cihazındaki uygulama değil, bizim OmniPortal’ımız denetliyor. Böyle bir kişi OmniPortal’ın bunu titizlikle yaptığına inanmak zorunda kalırdı. Hedeflenen yapıda bunu senin cihazındaki uygulamanın yapması amaçlanıyor ([teknik rapor, 3. bölüm](../whitepaper-suveria.md#s3)).

## 5. İnternet

{szyfrowana} OmniPortal ile sağlayıcı arasında içerik, gizlilik korumalı ortamın içine kadar şifrelidir. Yine de ne zaman ve ne kadar konuştuğumuz görünür.

- {sprawdzone} Şifreleme sağlayıcının sunucularında daha önce değil, ancak gizlilik korumalı ortamın içinde sona erer: bağlantı, sınanmış tasdikin içine yazılıdır.
- {otwarte} İnternet sağlayıcısı, model sağlayıcısı ve ağı gözleyen herkes, içeriğini görmese de konuşmayla ilgili verileri görür: ağ adresini, zamanı, soruların sayısını ve büyüklüğünü. Model sağlayıcısı bunları kaydedebilir. Hedeflenen yapıda adresi bir aracının gizlemesi amaçlanıyor ([teknik rapor, 3. bölüm](../whitepaper-suveria.md#s3)); bugün böyle bir aracı yok.
- {otwarte} Şifreleme sorunun ve yanıtın uzunluğunu gizlemez; bundan bazen konu tahmin edilebilir. Yanıt kelime kelime değil, bütün hâlinde gelir; bu yüzden modelin nasıl “yazdığı” dışarıdan görünmez. Uzunlukları eşitlemek bir plandır, mevcut durum değil.

## 6. Model sağlayıcısı: gizlilik korumalı ortam

{jawna} Burada, sunucunun donanımla yalıtılmış bölümünün içinde içerik çözülmüş durumdadır ve model onu okur.

Bugün bu, programımızın soruları gönderdiği, ABD’de ve El Salvador’da sunucuları olan dış bir sağlayıcı ve DeepSeek-V4.1-Flash modelidir. Gizlilik korumalı ortam, sunucunun, yöneticisine bile kapalı olması amaçlanan yalıtılmış bölümüdür.

- {sprawdzone} Sunucunun işlemcisi, belleği sunucu yöneticisinden ayıran bir kipte (Intel TDX) çalışır ve denetim günü üreticisinin kabul ettiği tüm güvenlik yamalarına sahipti. 2 ve 9 Kasım’da, işlemci üreticisinden alınan verilerle kendi programımızla sınandı.
- {sprawdzone} OmniPortal’ın bağlandığı sunucu, sağlayıcının yayımlanmış bir sürümüne ait imajla çalışır ve yalnızca, modelin sabitlendiği yayımlanmış listedeki programlara izin verir. 2 Kasım’da ve sürüm değiştikten sonra 9 Kasım’da yeniden sınandı; imaj ayrıca 10 Kasım’da. Sağlayıcı imajı veya listeyi değiştirirse OmniPortal göndermeyi reddeder: kabul denemelerinde, bunları kayıtlı tasdikte değiştirdiğimizde böyle davrandı.
- {otwarte} Tasdik tek bir soruyla değil, OmniPortal’ın bağlandığı sunucuyla ilgilidir. Bu yüzden belirli bir soruyu, onu hesaplayan makineye ve ekran kartlarına bağlamaz.
- {na-slowo} Model ekran kartlarında hesaplama yapar. Sağlayıcı bunları sunucu başlatılırken, bizim sınadığımız sürüme ait bir programla denetler; ancak bu denetimin sonucunu biz göremiyoruz.
- {na-slowo} Sağlayıcı, soruların ve yanıtların içeriğini saklamadığını beyan ediyor. Kendisi de tasdikin, programın içeriği hiçbir zaman günlüğe yazmayacağını kanıtlamadığını belirtiyor.
- {otwarte} Ekran kartları arasında akan verilerin şifrelenip şifrelenmediğini bilmiyoruz ([teknik rapor, 5. bölüm](../whitepaper-suveria.md#s5)).
- {otwarte} Sağlayıcının açıklamasına göre sunucu, daha hızlı yanıt vermek için soruların başlangıçlarını tüm müşteriler için ortak olarak hatırlar. Başka bir müşteri başkasının içeriğini doğrudan almaz; ancak yanıt hızına bakarak başkasının sorusunun nasıl başladığına dair tahminlerini sınayabilir.
- {otwarte} Gizlilik korumalı kip, sunucuya fiziksel erişimi olan birine karşı korumaz. Araştırmacılar 2025’te, böyle bir erişimle ucuz bir cihaz kullanarak tasdikin nasıl sahtesinin yapılabileceğini gösterdi: OmniPortal onu gerçek sayardı, oysa içerik korunmuyor olurdu.
- {otwarte} Sunucular ABD’de ve El Salvador’da bulunuyor; hizmetin henüz Avrupa Birliği’nde bir bölgesi yok. Bu yol, sunucuların bulunduğu ve sağlayıcının faaliyet gösterdiği yerin hukukuna karşı korumaz.

## 7. Yanıt ve kayıt

{szyfrowana} Yanıt aynı yoldan geri döner. Kaydedildiğinde şifreli kapsayıcıya girer; eşitleme yalnızca şifreli verileri taşır.

- {sprawdzone} Kaydedilmiş konuşma anahtar olmadan okunamaz: kopya ikinci bir yetkili cihazda açılır, anahtar olmadan ise okuma reddedilir. 9 ve 10 Kasım’daki kabul denemelerinde sınandı.
- {otwarte} Silinen kayıt görünümden hemen kaybolur; ancak depolama işletmecisindeki ve eski yedeklerdeki şifreli kopyaları kalabilir. Bunlar anahtar olmadan okunamaz, anahtarla okunabilir.
- {otwarte} Kapsayıcının kopyaları cihazın anahtarını içerir; yani kopyası olan, konuşmaları okur. Ajan bilgisayarındaki kopyaları yalnızca kilit ve yönetici erişimi, bilgisayarın dışındaki kopyanın tek koruması ise kurucunun bildiği bir paroladır. Kopyalarda sonradan silinen kayıtlar da kalır.
- {na-slowo} Kopyaları, yalnızca dosyaları taşıyan ve sağlama toplamlarını hesaplayan programlar yapar. Kopyaları kimsenin açmadığını söze güvenerek kabul etmek gerekiyor.

## 8. Bütün bunlar neye dayanıyor

{podstawa} Her yol, tam olarak sınanamayan şeylere ve henüz bitirmediğimiz işlere dayanır.

- {na-slowo} Sunucunun tasdiki, işlemci üreticisinin dürüstlüğü ve anahtarlarının güvenliği kadar değerlidir.
- {na-slowo} Ajan bilgisayarında, dizüstü bilgisayar ve işlemci üreticisinin işletim sisteminin altında çalışan yazılımını, ayrıca Fedora sistemini ve güncellemelerini söze güvenerek kabul ediyoruz.
- {otwarte} Suveria deneme sürümünün kodunu iki dijital zekâ modeli yazdı ve karşılıklı okudu. Kodu henüz hiçbir insan incelemedi, hiçbir denetimden de geçmedi.
- {otwarte} Suveria’nın deposu henüz herkese açık değil; bu yüzden vakıf dışından kimse ajan bilgisayarında hangi kodun çalıştığını sınayamaz. Hedeflenen yapıda herkesin programı kendisi derleyip sonucu çalışan programla karşılaştırabilmesi amaçlanıyor ([teknik rapor, 3. bölüm](../whitepaper-suveria.md#s3)).
- {otwarte} En önemli deneme henüz yapılmadı: işletmeci yetkilerine sahip kişiler, test konuşmalarına gizlenmiş gizli karakter dizilerini sistemde arar. Biz de dâhil herhangi biri bunları bulursa koruma çalışmıyor demektir ([teknik rapor, 9. bölüm](../whitepaper-suveria.md#s9)).

## Bundan ne çıkıyor

Konuşmanın içeriği bugün dört yerde okunabilir: senin cihazında, ajan bilgisayarında, OmniPortal’da ve sağlayıcının gizlilik korumalı ortamının içinde. Bunların arasındaki yolda şifrelidir. Modele yalnızca soru, konuşma ve işaretlenen notlar gider; o da yalnızca tasdikini OmniPortal’ın kendisinin denetlediği ortama.

Bugün şunlara güvenmek gerekiyor: kaydedilmiş konuşmaları okumadığı konusunda vakfa; içeriği kaydetmediği konusunda sağlayıcıya; işlemci üreticisine. Suveria deneme sürümü, ajan bilgisayarını, yönetici yetkilerini veya kapsayıcının bir kopyasını ele geçiren hiç kimseye karşı korumaz; ne zaman ve ne kadar konuşulduğunu da gizlemez. Kodu henüz bağımsız hiç kimse sınamadı. Bu yüzden yalnızca kişisel veri ve gizli konu içermeyen içerikler için kullanılıyor.

Konuların durumunu ancak sınadıktan sonra değiştiriyoruz; başarısız olanlar dâhil denemelerin sonuçlarını [vakfın kayıtlarına](acta.html) yazıyoruz. Bu haritada bizim sıralamadığımız bir açık görürsen ilgili bölümü seç ve “Bir yorumum var” düğmesini kullan ya da salve@novusignis.org adresine yaz.
