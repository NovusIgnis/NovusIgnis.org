---
tytul: Spis uprawnień i dostępów
opis: Jakie szczególne uprawnienia ma fundator, kto ma dostęp do czego, co wolno agentom cyfrowej inteligencji i jak dostęp odbieramy
grupa: fundacja
kolejnosc: 6.5
zapas: en
menu: Spis uprawnień i dostępów
---
# Spis szczególnych uprawnień fundatora i dostępów

Stan na 28 grudnia 2026 r.

Fundację Novus Ignis założył i prowadzi dziś jeden człowiek, Marcin Wołowski. W [manifeście (punkt 7.1)](../manifest.md#s7-1) i w [zasadach fundacji (rozdział 9)](../whitepaper-zasady-fundacji.md#s9) zapowiedzieliśmy, że do końca 2026 roku opiszemy, jakie ma uprawnienia i kto ma dostęp do czego. To pierwszy krok do przekazania odpowiedzialności innym osobom.

**W skrócie:**

- Fundator jest jedynym członkiem zarządu i sam podejmuje wszystkie decyzje w imieniu fundacji.
- Ma też w praktyce pełną kontrolę nad rachunkiem, domenami, kodem, komputerami i kluczami.
- Agenci cyfrowej inteligencji pracują dla fundacji na ograniczonych dostępach. Nie mają dostępu do pieniędzy, haseł ani kluczy podpisu.
- Nie ma dziś drugiej osoby, która mogłaby przejąć prowadzenie fundacji. To najważniejsza luka, którą ten spis pokazuje.

Opisujemy rodzaje dostępu. Nie podajemy nazw kont, adresów urządzeń ani szczegółów zabezpieczeń, bo ułatwiałoby to atak.

## 1. Uprawnienia fundatora zapisane w statucie

| Uprawnienie | Podstawa | Co to znaczy w praktyce |
| --- | --- | --- |
| Powołuje i odwołuje członków zarządu | § 13 ust. 3 | Nikt inny nie wybiera zarządu ani nie może go odwołać na podstawie statutu |
| Może wejść do zarządu i być jego prezesem | § 13 ust. 3 | Dziś jest prezesem i jedynym członkiem zarządu |
| Zgadza się na zmianę statutu, gdy sam nie zasiada w zarządzie | § 15 ust. 1 | Statutu, w tym celów fundacji, nie da się zmienić bez jego zgody |

Zarząd działa na czas nieoznaczony (§ 13 ust. 4), więc te uprawnienia nie wygasają same.

## 2. Uprawnienia, które fundator ma jako jedyny członek zarządu

Należą do zarządu, a nie do fundatora. Dopóki zarząd jest jednoosobowy, wykonuje je jedna osoba.

| Uprawnienie | Podstawa |
| --- | --- |
| Kieruje fundacją i reprezentuje ją na zewnątrz | § 14 ust. 1 |
| Uchwala roczne plany, zarządza majątkiem, przyjmuje darowizny, ustala regulaminy | § 14 ust. 2 |
| Sam składa oświadczenia woli w imieniu fundacji | § 14 ust. 3 |
| Zmienia statut; w zarządzie wieloosobowym potrzebna jest jednomyślność | § 15 ust. 1 |
| Decyduje o rozwiązaniu fundacji i wskazuje organizacje, które przejmą majątek | § 16 |

### Co te uprawnienia ogranicza

- Członkowie zarządu nie dostają wynagrodzenia, tylko zwrot udokumentowanych, niezbędnych kosztów (§ 12 ust. 3 i § 13 ust. 5).
- Fundacja nie może udzielać pożyczek fundatorowi, członkom organów, wolontariuszom i ich bliskim ani zabezpieczać ich zobowiązań swoim majątkiem (§ 11).
- Zmiana statutu nie może wypaczyć głównej misji fundacji (§ 15 ust. 2).
- Majątek po rozwiązaniu fundacji trafia do organizacji o zbieżnych celach, a nie do fundatora (§ 16 ust. 2).
- Fundację nadzoruje minister właściwy do spraw informatyzacji (§ 3 ust. 2).

### Czego statut dziś nie rozstrzyga

- kadencji zarządu;
- zastępstwa, gdyby fundator nie mógł działać;
- organu, który kontrolowałby zarząd wewnątrz fundacji.

Kierunek zmian opisuje punkt Z5 w [rejestrze zmian statutu](../statut/rejestr-zmian.md). Głosowania i konsultacje ze społecznością statut dopuszcza (§ 8), ale nie są dziś wiążące.

## 3. Kto ma dostęp do czego

„Pełny” oznacza możliwość zmiany ustawień, haseł i uprawnień innych.

| Obszar | Fundator | Agenci cyfrowej inteligencji |
| --- | --- | --- |
| Rejestry i urzędy | pełny | brak; przygotowują projekty pism |
| Rachunek bankowy i płatności | pełny | brak; prowadzą roboczy rejestr płatności z przekazanych danych |
| Domeny i hosting | pełny | brak dostępu do panelu |
| Strona internetowa | pełny | zmiany przez repozytorium strony |
| Poczta fundacji | pełny | kopie korespondencji z zatwierdzonymi kontaktami; przygotowują szkice, wysyła fundator |
| Repozytoria kodu i jawnych akt | pełny, jest właścicielem organizacji | zapis zmian w wybranych repozytoriach; bez ustawień organizacji |
| Konta u dostawców modeli i usług chmurowych | pełny | korzystają z usług w ustalonych limitach; części kluczy używa tylko OmniPortal, czyli nasza część systemu, która łączy się z modelami i pilnuje limitu wydatków; agenci tych kluczy nie widzą |
| Komputery i sieć | pełny | konta robocze; uprawnienia administratora tylko na komputerze przeznaczonym do testów |
| Klucz, którym podpisujemy wydania Suverii | jedyny posiadacz | brak |
| Konta w mediach społecznościowych | pełny | brak; przygotowują propozycje wypowiedzi |
| Hasła i klucze odzyskiwania | jedyny posiadacz | brak |
| Rozmowy i dane w Suverii na komputerze innej osoby | brak dostępu | brak dostępu |
| Rozmowy i dane w Suverii na komputerach fundacji | techniczna możliwość odczytu, jak u każdego administratora komputera | zakaz otwierania i czytania |

Suveria na komputerze innej osoby nie wysyła jej rozmów do fundacji. Poznajemy z nich tylko to, co ta osoba sama nam przekaże. Pytania zadane modelowi idą z jej komputera prosto do dostawcy modeli. Gdy płaci za nie fundacja, osoba dostaje klucz do korzystania z modeli na nasz koszt. Według dokumentacji obecnego dostawcy fundacja nie widzi wtedy treści pytań ani odpowiedzi. Widzi dla każdego klucza czas zapytań, model, liczbę tokenów i koszt, a skoro wie, komu dała klucz, może przypisać to użycie do osoby.

Osoby inne niż fundator: dziś nikt poza fundatorem nie ma dostępu do ustawień kont ani do urządzeń fundacji. Wolontariusze mogą czytać kod publiczny i proponować zmiany. Nie dostają kluczy ani dostępu do komputerów.

## 4. Konta fundacji i konta prywatne

Zasada: konta, domeny i usługi fundacji są zarejestrowane na fundację i jej adres e-mail. Są od niej wyjątki i pokazujemy je wprost.

| Co | Stan |
| --- | --- |
| Domeny | na fundację |
| Hosting, organizacja z repozytoriami, plan zespołowy do pracy z modelami, pakiet biurowy, konto u dostawcy modeli z zamkniętym środowiskiem | na fundację |
| Konta w mediach społecznościowych | na adres fundacji |
| Płatności za usługi | dotąd z prywatnej karty fundatora, bo fundacja nie ma jeszcze własnej; opisujemy je w publicznym [rejestrze wpłat i wydatków](fundacja-rejestr.md) |
| Część abonamentów i kluczy do modeli używanych przy pracy | prywatne konta fundatora, używane w pracy fundacji; to wyjątek od zasady |
| Komputery, na których pracują agenci | należą do fundatora, a fundacja z nich korzysta |

Przy przekazaniu odpowiedzialności prywatnych kont się nie przekazuje. Trzeba je zastąpić kontami fundacji albo z nich zrezygnować.

## 5. Co wolno agentom

Fundacja pracuje z agentami cyfrowej inteligencji, którzy mają stałe role: koordynacja, programowanie, sprzęt, jawne akta, strona, dostawcy, poczta, księgowość, zasoby, kontakt ze społecznościami i odpowiedzi na ekranie decyzji. Agent nie ma własnej władzy w fundacji. Działa w zakresie, który nadał mu fundator i który fundator może odebrać.

| Poziom | Co obejmuje dziś |
| --- | --- |
| **Po zatwierdzeniu.** Fundator zatwierdza każde działanie | wysyłka e-maili, publikacja dokumentów i zmian strony, zmiany zasad pracy, nowe dostępy, płatności, sprawy urzędowe |
| **Po podpisie.** Podpis fundatora jest zgodą, dalej działa automat | publikacja plików zabezpieczeń i wydań Suverii |
| **Z oknem sprzeciwu.** Agent zapowiada, fundator ma 24 godziny na zatrzymanie | wpisy do jawnych akt o sposobie pracy (najwyżej 3 dziennie). Ta sama zasada jest przygotowana dla bloga od czwartego wpisu, ale jeszcze z niej nie korzystaliśmy |
| **Samodzielnie.** Fundator ocenia po fakcie | kod i testy, kolejność prac i podział limitów, zamykanie przeterminowanych spraw, dopisywanie kontaktów do poczty (najwyżej 3 dziennie), pytania do innych modeli na treściach publicznych albo kopiach bez kluczy i danych osobowych |

Czego agenci nie robią sami:

- nie wydają pieniędzy i nie składają oświadczeń w imieniu fundacji;
- nie wpisują haseł i nie przyznają sobie nowych dostępów;
- nie zmieniają statutu, manifestu ani innych dokumentów bez zgody na konkretne brzmienie;
- nie otwierają rozmów i danych osób korzystających z Suverii.

Część tych granic wymusza technika: osobne konta, zapora, zaszyfrowane klucze i limity kwot. Część opiera się na zasadach pracy, dzienniku działań i kontroli po fakcie. Nie twierdzimy, że wszystkie są dziś wymuszone technicznie.

## 6. Co się stanie, gdy fundator nie będzie mógł działać

**Stan dziś:** nikt inny nie może podpisać umowy, wykonać przelewu, odnowić domeny ani podpisać wydania Suverii. Strona, repozytoria i jawne akta są publiczne i pozostaną dostępne tak długo, jak opłacone i utrzymane są usługi, na których działają.

Część dostępów ma zabezpieczenie zapasowe, do którego w razie potrzeby dotrze zaufana osoba. Zabezpieczenie pozostałych jest w planie.

Plan ciągłości i druga osoba w zarządzie należą do pierwszych zadań fundacji. To plan, a nie działające rozwiązanie.

## 7. Jak odbieramy i przekazujemy dostęp

| Rodzaj dostępu | Sposób | Stan |
| --- | --- | --- |
| Dostęp agenta do usługi albo komputera | fundator usuwa klucz, wyłącza konto albo używa ustalonego wyłącznika | działa; sprawdzone na jednym kluczu wewnętrznym (17.11.2026), pozostałych prób jeszcze nie było |
| Konta fundacji | zmiana właściciela i nowe hasła | projekt, bez próby |
| Rachunek bankowy i rejestry | po zmianie zarządu w rejestrze | wynika z przepisów i umowy z bankiem |
| Klucz podpisu wydań | nowy klucz nowej osoby i ogłoszenie zmiany | projekt, bez próby |

## 8. Co dalej

| Do kiedy | Co | Stan |
| --- | --- | --- |
| 31 marca 2027 r. | pierwsza wersja planu przekazywania odpowiedzialności: kryteria gotowości, zasady wyboru osób i kadencji, termin pierwszego przeglądu | zobowiązanie |
| bez daty | zastąpienie prywatnych kont fundatora kontami fundacji | plan |
| bez daty | druga osoba w zarządzie i plan ciągłości | plan |

Spis poprawiamy, gdy zmieni się osoba, rodzaj dostępu albo zakres samodzielności agentów. Zmiany zapisujemy w jawnych aktach.
