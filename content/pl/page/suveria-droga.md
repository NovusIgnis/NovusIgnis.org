---
tytul: Droga jednej wiadomości
opis: Mapa drogi wiadomości w Suverii próbnej, od Twojego urządzenia do zapisanej odpowiedzi: gdzie rozmowa może przestać być prywatna, co sprawdziliśmy, w co trzeba wierzyć na słowo i czego jeszcze nie rozwiązaliśmy
grupa: suveria
kolejnosc: 2.5
menu: Droga wiadomości
---
# Droga jednej wiadomości

Ta mapa pokazuje, przez jakie miejsca przechodzi dziś jedna wiadomość w Suverii próbnej: od urządzenia, na którym ją piszesz, przez model, który odpowiada, aż do zapisu odpowiedzi. Przy każdym miejscu wypisujemy, co może sprawić, że rozmowa przestanie być prywatna, i w jakim stanie jest każda z tych spraw.

Suveria próbna to prototyp: lokalna strona rozmowy z zaszyfrowaną pamięcią. Od 10 listopada 2026 r. działa na komputerze agentów fundacji i jest dostępna tylko z sieci domowej. Korzysta z niej jedna osoba, fundator, i tylko do treści bez danych osobowych i bez spraw poufnych. To próba użyteczności, a nie usługa ani wydanie poufne; nikt poza fundatorem nie może dziś z niej korzystać. Drogę docelową opisują strona [Prywatność i bezpieczeństwo](suveria-prywatnosc.md) i [whitepaper Suverii, rozdział 3](../whitepaper-suveria.md#s3). Dziennik wyników w whitepaperze ma stan na 29 października; późniejsze próby opisujemy w [aktach fundacji](acta.html).

Każda sprawa na mapie ma jeden z trzech stanów:

- {sprawdzone} Sprawdziliśmy to sami, w sposób, który podajemy. Wynik dotyczy dnia i wersji, które wymieniamy, a nie każdej przyszłej, i nie zastępuje niezależnego audytu.
- {na-slowo} Wiemy to tylko z deklaracji: dostawcy, producenta albo naszej. To zaufanie, a nie dowód; dziś nie umiemy tego sprawdzić z zewnątrz.
- {otwarte} W tym miejscu rozmowa może przestać być prywatna, a my jeszcze tego nie zabezpieczyliśmy.

Na mapie są dwa rodzaje miejsc. Tam, gdzie treść jest widoczna, ktoś albo coś może ją przeczytać. Tam, gdzie jest zaszyfrowana, płynie w postaci, której bez klucza nie da się odczytać.

Stan na 12 listopada 2026 r.

{{droga}}

## 1. Twoje urządzenie

{jawna} Tu piszesz wiadomość i czytasz odpowiedź, więc treść jest tu w całości widoczna.

Dziś to komputer fundatora w sieci domowej. Stronę rozmowy otwiera on w przeglądarce przez tunel, czyli szyfrowane połączenie z komputerem agentów.

- {otwarte} Szkodliwe oprogramowanie na urządzeniu widzi to samo co Ty: tekst przed wysłaniem i odpowiedź na ekranie. Tak samo rozszerzenia przeglądarki, którym pozwolono czytać wszystkie strony. Żadne zabezpieczenie dalej na drodze tego nie naprawia, a bezpieczeństwo urządzenia pozostaje poza zasięgiem Suverii.
- {sprawdzone} Strona rozmowy pokazuje dane dopiero po wpisaniu sekretu dostępu, czyli długiego hasła tej strony. Sekret zostaje w pamięci otwartej karty i nie trafia do adresu, do historii ani do plików przeglądarki. Sprawdzone 9 listopada w przeglądarce Firefox, przed pierwszym użyciem.

## 2. Sieć domowa

{szyfrowana} Wiadomość płynie do komputera agentów zaszyfrowanym tunelem; w sieci widać, kiedy i ile danych płynie, ale nie treść.

- {sprawdzone} Szyfrowane połączenia do zdalnej pracy (SSH) komputer agentów przyjmuje tylko z sieci domowej i tylko z kluczem, czyli plikiem, który zastępuje hasło. Sprawdzone przy instalacji, 7 listopada.
- {otwarte} Do pracy przy ekranie komputera agentów fundator włącza na kilka godzin pulpit zdalny, do którego z sieci domowej wchodzi się hasłem. Gdy jest włączony, hasło staje się drugą drogą do komputera.
- {otwarte} Komputer agentów dzieli sieć domową z innymi urządzeniami. Gdyby ktoś przejął jedno z nich, od komputera agentów oddzielałaby go tylko zapora, czyli program na tym komputerze, który odrzuca niechciane połączenia.

## 3. Komputer agentów: strona rozmowy i pamięć

{jawna} Tu działa strona rozmowy. Treść jest widoczna w pamięci programu, a zapisana rozmowa leży w zaszyfrowanym kontenerze.

Komputer agentów to laptop fundacji. Pracują na nim także agenci, czyli programy z cyfrową inteligencją, które wykonują zadania fundacji, każdy na osobnym koncie. Kontener to zaszyfrowany zbiór, w którym Suveria próbna trzyma notatki i rozmowy. Do każdego pytania program dopisuje datę i godzinę, więc dostawca modelu zna czas na tym komputerze.

- {sprawdzone} Do modelu trafia tylko to, co powinno: pytanie z wierszem daty i godziny, wcześniejsze wypowiedzi tej samej rozmowy i notatki, które sam zaznaczysz. Sprawdziliśmy to w [próbach odbiorowych](acta.html#z-2026-11-09-proby-odbiorowe-suverii) 9 i 10 listopada, na wymyślonych danych i na wersji sprzed poprawek z 11 listopada: notatki niezaznaczonej nie było w żadnym żądaniu przygotowanym dla dostawcy. Wersję z wierszem czasu sprawdziły testy przy instalacji 11 listopada.
- {sprawdzone} Dysk komputera jest zaszyfrowany. Bez hasła otwiera go tylko moduł bezpieczeństwa wbudowany w laptop (TPM), i to tylko wtedy, gdy ustawienia bezpiecznego rozruchu się nie zmieniły. Sprawdzone 7 listopada: po aktualizacji kluczy bezpiecznego rozruchu moduł odmówił, tak jak powinien, i dysk otworzyło dopiero hasło.
- {otwarte} Część plików, od których zaczyna się start systemu, nie jest ani zaszyfrowana, ani sprawdzana, a ustawienia sprzętu (BIOS) nie mają hasła. Kto ma laptop w rękach, może je zmienić.
- {sprawdzone} Konta agentów są od siebie oddzielone: nie mają uprawnień administratora, a ich foldery są dostępne tylko dla właściciela. Sprawdzone 7 listopada, jeszcze przed założeniem kont Suverii próbnej: z każdego konta próba użycia uprawnień administratora i zapisu w folderze wspólnym została odrzucona.
- {otwarte} Każde konto na tym komputerze widzi, jakie programy działają na innych kontach, i może połączyć się ze stroną rozmowy. Danych nie zobaczy bez sekretu dostępu, więc tu chroni tylko on.
- {otwarte} Klucze kontenera leżą w pliku na tym samym komputerze, a obok są też części klucza do odzyskiwania dostępu. Kto przejmie konto, na którym działa Suveria próbna, albo uprawnienia administratora, przeczyta wszystkie zapisane rozmowy. Docelowo klucze mają być wyłącznie na Twoich urządzeniach ([whitepaper, punkt 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} Administrator komputera, czyli fundacja, w tym fundator, może technicznie odczytać zapisane rozmowy. Że tego nie robimy, trzeba dziś przyjąć na słowo. Agenci pracują na kontach bez uprawnień administratora. Po pierwszej rozmowie, 10 listopada, przyjęliśmy zasadę, że agenci nie otwierają kontenera i nie czytają rozmów, także przy naprawianiu usterek.
- {otwarte} Gdy komputer jest włączony, dysk jest już otwarty. Kto zabierze działający laptop, od rozmów będzie oddzielony tylko ekranem logowania i zabezpieczeniami połączeń zdalnych.

## 4. OmniPortal

{jawna} OmniPortal to nasz program na tym samym komputerze. Stoi między stroną rozmowy a dostawcą modelu: sprawdza dostawcę, szyfruje dla niego wiadomość i liczy koszt. Dlatego widzi treść.

- {sprawdzone} Przed każdym pytaniem OmniPortal prosi serwer dostawcy o świeże poświadczenie (atestację): zaświadczenie podpisane przez procesor serwera, jaki dokładnie program tam działa. Porównuje je z wartościami, które sami przypięliśmy, i gdy któraś kontrola się nie zgadza, pytanie nie wychodzi. Kolejność „najpierw poświadczenie, potem pytanie” sprawdziliśmy na żywo w [pierwszym teście drogi](acta.html#z-2026-11-02-pierwszy-test-drogi) 2 listopada, programem, z którego potem powstał OmniPortal. Odmowę OmniPortalu sprawdziliśmy w próbach odbiorowych: nagrane poświadczenie zepsute na sześć sposobów za każdym razem kończyło się odmową, a pytanie nie wychodziło.
- {otwarte} Przy każdym pytaniu OmniPortal nie sprawdza, czy procesor serwera ma nadal wszystkie poprawki bezpieczeństwa ani czy jego producent nie unieważnił certyfikatów. To sprawdzamy osobno, od czasu do czasu (stacja 6).
- {sprawdzone} W poświadczenie wpisane jest to konkretne połączenie i jednorazowy kod, który podajemy przy każdym sprawdzeniu. Starego ani cudzego poświadczenia nie da się więc podstawić. Sprawdzone 2 listopada własnym programem, bez narzędzi dostawcy.
- {sprawdzone} W dziennikach naszych programów nie ma treści rozmów. Sprawdzone w próbie odbiorowej 10 listopada, na wymyślonych danych.
- {otwarte} Nie sprawdziliśmy automatycznych zapisów stanu pamięci po awarii, dziennika systemowego ani raportów, które system wysyła o swojej pracy. Mogą przypadkiem zawierać fragmenty rozmowy.
- {otwarte} Dziś dostawcę sprawdza nasz OmniPortal, a nie aplikacja na urządzeniu osoby, która rozmawia. Taka osoba musiałaby wierzyć, że OmniPortal robi to rzetelnie. Docelowo ma to robić aplikacja na Twoim urządzeniu ([whitepaper, rozdział 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Między OmniPortalem a dostawcą treść jest zaszyfrowana aż do wnętrza poufnego środowiska. Widać jednak, kiedy i ile rozmawiamy.

- {sprawdzone} Szyfrowanie kończy się dopiero wewnątrz poufnego środowiska dostawcy, a nie wcześniej na jego serwerach: połączenie jest wpisane w sprawdzone poświadczenie.
- {otwarte} Dostawca internetu, dostawca modelu i każdy, kto obserwuje sieć, widzą dane o rozmowie, choć nie jej treść: adres sieciowy, czas, liczbę i wielkość pytań. Dostawca modelu może je zapisywać. Docelowo adres ma ukrywać pośrednik ([whitepaper, rozdział 3](../whitepaper-suveria.md#s3)); dziś go nie ma.
- {otwarte} Szyfrowanie nie ukrywa długości pytania i odpowiedzi, a z niej da się czasem odgadnąć temat. Odpowiedź przychodzi w całości, a nie słowo po słowie, więc z zewnątrz nie widać, jak model „pisze”. Wyrównywanie długości to plan, a nie stan.

## 6. Dostawca modelu: poufne środowisko

{jawna} Tu, wewnątrz odizolowanej sprzętowo części serwera, treść jest odszyfrowana i czyta ją model.

Dziś to zewnętrzny dostawca z serwerami w USA i w Salwadorze, do którego nasz program wysyła pytania, i model DeepSeek-V4.1-Flash. Poufne środowisko to odizolowana część serwera, która ma być zamknięta nawet przed jego administratorem.

- {sprawdzone} Procesor serwera pracuje w trybie, który odcina pamięć od administratora serwera (Intel TDX), i w dniu sprawdzenia miał wszystkie poprawki bezpieczeństwa, które jego producent uznawał. Sprawdzone 2 i 9 listopada własnym programem, na danych pobranych od producenta procesora.
- {sprawdzone} Serwer, z którym łączy się OmniPortal, działa na obrazie z opublikowanego wydania dostawcy i dopuszcza tylko programy z opublikowanej listy, na której przypięty jest model. Sprawdzone 2 listopada i ponownie po zmianie wydania, 9 listopada; obraz także 10 listopada. Gdyby dostawca zmienił obraz albo listę, OmniPortal odmówi wysłania: tak zachował się w próbach odbiorowych, gdy zmieniliśmy je w nagranym poświadczeniu.
- {otwarte} Poświadczenie dotyczy serwera, z którym OmniPortal się łączy, a nie pojedynczego pytania. Nie wiąże więc konkretnego pytania z maszyną i kartami graficznymi, które je liczą.
- {na-slowo} Model liczy na kartach graficznych. Dostawca sprawdza je przy starcie serwera programem, który należy do sprawdzanego przez nas wydania, ale samego wyniku tej kontroli nie widzimy.
- {na-slowo} Dostawca deklaruje, że nie przechowuje treści pytań i odpowiedzi. Sam zaznacza, że poświadczenie nie dowodzi, że program nigdy nie zapisze treści do dziennika.
- {otwarte} Nie wiemy, czy dane płynące między kartami graficznymi są szyfrowane ([whitepaper, rozdział 5](../whitepaper-suveria.md#s5)).
- {otwarte} Według opisu dostawcy serwer zapamiętuje początki pytań, żeby odpowiadać szybciej, wspólnie dla wszystkich klientów. Inny klient nie dostanie cudzej treści wprost, ale po szybkości odpowiedzi może sprawdzać przypuszczenia, jak zaczyna się cudze pytanie.
- {otwarte} Tryb poufny nie chroni przed kimś, kto ma fizyczny dostęp do serwera. W 2025 r. badacze pokazali, jak przy takim dostępie tanim urządzeniem podrobić poświadczenie: OmniPortal uznałby je za prawdziwe, choć treść nie byłaby chroniona.
- {otwarte} Serwery stoją w USA i w Salwadorze, a usługa nie ma jeszcze regionu w Unii Europejskiej. Przed prawem miejsca, w którym stoją serwery i działa dostawca, ta droga nie chroni.

## 7. Odpowiedź i zapis

{szyfrowana} Odpowiedź wraca tą samą drogą. Zapisana trafia do zaszyfrowanego kontenera, a synchronizacja przenosi tylko dane zaszyfrowane.

- {sprawdzone} Zapisanej rozmowy nie da się odczytać bez klucza: kopia otwiera się na drugim uprawnionym urządzeniu, a bez klucza odczyt jest odmawiany. Sprawdzone w próbach odbiorowych 9 i 10 listopada.
- {otwarte} Usunięty wpis znika z widoku od razu, ale jego zaszyfrowane kopie u operatora magazynu i w starych kopiach zapasowych mogą zostać. Bez klucza są nieczytelne, a z kluczem tak.
- {otwarte} Kopie kontenera zawierają klucz urządzenia, więc kto ma kopię, czyta rozmowy. Kopie na komputerze agentów chroni tylko blokada i dostęp administratora, a kopię poza nim tylko hasło, które zna fundator. W kopiach zostają też wpisy usunięte później.
- {na-slowo} Kopie robią programy, które tylko przenoszą pliki i liczą sumy kontrolne. Że nikt kopii nie otwiera, trzeba przyjąć na słowo.

## 8. Na czym to wszystko stoi

{podstawa} Każda droga opiera się na rzeczach, których nie da się w pełni sprawdzić, i na pracy, której jeszcze nie skończyliśmy.

- {na-slowo} Poświadczenie serwera jest tyle warte, ile uczciwość producenta procesora i bezpieczeństwo jego kluczy.
- {na-slowo} Na komputerze agentów przyjmujemy na słowo oprogramowanie producenta laptopa i procesora, które działa poniżej systemu, oraz system Fedora i jego aktualizacje.
- {otwarte} Kod Suverii próbnej napisały i wzajemnie przeczytały dwa modele cyfrowej inteligencji. Nie przejrzał go jeszcze żaden człowiek ani audyt.
- {otwarte} Repozytorium Suverii nie jest jeszcze publiczne, więc nikt spoza fundacji nie może sprawdzić, jaki kod działa na komputerze agentów. Docelowo każdy ma móc zbudować program sam i porównać wynik z tym, który działa ([whitepaper, rozdział 3](../whitepaper-suveria.md#s3)).
- {otwarte} Nie odbyła się jeszcze najważniejsza próba: osoby z uprawnieniami operatora szukają w systemie ukrytych w rozmowach testowych tajnych ciągów znaków. Jeśli znajdzie je ktokolwiek, także my, ochrona nie działa ([whitepaper, rozdział 9](../whitepaper-suveria.md#s9)).

## Co z tego wynika

Treść rozmowy jest dziś czytelna w czterech miejscach: na Twoim urządzeniu, na komputerze agentów, w OmniPortalu i wewnątrz poufnego środowiska dostawcy. W drodze między nimi jest zaszyfrowana. Do modelu trafia tylko pytanie, rozmowa i zaznaczone notatki, i tylko do środowiska, którego poświadczenie OmniPortal sam sprawdził.

Trzeba dziś ufać: fundacji, że nie czyta zapisanych rozmów; dostawcy, że nie zapisuje treści; producentowi procesora. Suveria próbna nie chroni przed nikim, kto przejmie komputer agentów, uprawnienia administratora albo kopię kontenera, i nie ukrywa, kiedy i ile się rozmawia. Kodu nie sprawdził jeszcze nikt niezależny. Dlatego służy wyłącznie do treści bez danych osobowych i bez spraw poufnych.

Stan spraw zmieniamy dopiero po sprawdzeniu, a wyniki prób, także nieudanych, zapisujemy w [aktach fundacji](acta.html). Jeśli widzisz na tej mapie lukę, której nie wypisaliśmy, zaznacz fragment i skorzystaj z przycisku „Mam uwagę” albo napisz na salve@novusignis.org.
