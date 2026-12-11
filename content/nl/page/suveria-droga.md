---
tytul: De route van één bericht
opis: Kaart van de route van een bericht in de proefversie van Suveria, van je apparaat tot het opgeslagen antwoord: waar het gesprek zijn privékarakter kan verliezen, wat we hebben gecontroleerd, wat op goed vertrouwen moet worden aangenomen en wat we nog niet hebben opgelost
grupa: suveria
kolejnosc: 2.5
menu: Route van een bericht
---
# De route van één bericht

Deze kaart laat zien langs welke plaatsen één bericht in de proefversie van Suveria vandaag gaat: van het apparaat waarop je het schrijft, via het model dat antwoordt, tot de opslag van het antwoord. Bij elke plaats noemen we wat ertoe kan leiden dat het gesprek niet meer privé is, en in welke toestand elk van die punten is.

De proefversie van Suveria is een prototype: een lokale gesprekspagina met versleuteld geheugen. Sinds 10 november 2026 draait ze op de agentencomputer van de stichting en is ze alleen vanuit het thuisnetwerk bereikbaar. Er is één gebruiker, de oprichter, en hij gebruikt haar alleen voor inhoud zonder persoonsgegevens en zonder vertrouwelijke zaken. Het is een gebruiksvriendelijkheidstest, geen dienst en geen vertrouwelijke versie; niemand behalve de oprichter kan haar vandaag gebruiken. De beoogde route beschrijven de pagina [Privacy en beveiliging](suveria-prywatnosc.md) en de [whitepaper Suveria, hoofdstuk 3](../whitepaper-suveria.md#s3). Het resultatenlogboek in de whitepaper geeft de stand op 29 oktober; latere proeven beschrijven we in de [archieven van de stichting](acta.html).

Elk punt op de kaart heeft een van drie toestanden:

- {sprawdzone} We hebben dit zelf gecontroleerd, op de manier die we vermelden. Het resultaat geldt voor de dag en de versie die we noemen, niet voor elke toekomstige, en vervangt geen onafhankelijke audit.
- {na-slowo} We weten dit alleen uit een verklaring: van de aanbieder, van de fabrikant of van onszelf. Dat is vertrouwen, geen bewijs; vandaag kunnen we het niet van buitenaf controleren.
- {otwarte} Hier kan het gesprek ophouden privé te zijn, en dat hebben we nog niet beveiligd.

Op de kaart staan twee soorten plaatsen. Waar de inhoud zichtbaar is, kan iemand of iets haar lezen. Waar ze versleuteld is, stroomt ze in een vorm die zonder sleutel niet te lezen is.

Stand op 12 november 2026.

{{droga}}

## 1. Je apparaat

{jawna} Hier schrijf je het bericht en lees je het antwoord, dus de inhoud is hier volledig zichtbaar.

Vandaag is dat de computer van de oprichter in het thuisnetwerk. Hij opent de gesprekspagina in de browser via een tunnel: een versleutelde verbinding met de agentencomputer.

- {otwarte} Schadelijke software op het apparaat ziet hetzelfde als jij: de tekst vóór verzending en het antwoord op het scherm. Dat geldt ook voor browserextensies die alle pagina's mogen lezen. Geen enkele beveiliging verderop langs de route verhelpt dit, en de beveiliging van het apparaat valt buiten het bereik van Suveria.
- {sprawdzone} De gesprekspagina toont gegevens pas nadat het toegangsgeheim is ingevoerd: het lange wachtwoord van deze pagina. Het geheim blijft in het geheugen van het geopende tabblad en komt niet in het adres, de geschiedenis of de bestanden van de browser terecht. Gecontroleerd op 9 november in de browser Firefox, vóór het eerste gebruik.

## 2. Het thuisnetwerk

{szyfrowana} Het bericht gaat via een versleutelde tunnel naar de agentencomputer; in het netwerk is te zien wanneer en hoeveel gegevens er stromen, maar niet de inhoud.

- {sprawdzone} Versleutelde verbindingen voor werken op afstand (SSH) accepteert de agentencomputer alleen vanuit het thuisnetwerk en alleen met een sleutel: een bestand dat het wachtwoord vervangt. Gecontroleerd bij de installatie, op 7 november.
- {otwarte} Om met het scherm van de agentencomputer te werken, zet de oprichter voor een paar uur een extern bureaublad aan, waarop vanuit het thuisnetwerk met een wachtwoord wordt ingelogd. Zolang het aanstaat, wordt dat wachtwoord een tweede weg naar de computer.
- {otwarte} De agentencomputer deelt het thuisnetwerk met andere apparaten. Als iemand een daarvan zou overnemen, zou alleen de firewall hem nog van de agentencomputer scheiden: een programma op die computer dat ongewenste verbindingen weigert.

## 3. De agentencomputer: gesprekspagina en geheugen

{jawna} Hier draait de gesprekspagina. De inhoud is zichtbaar in het geheugen van het programma, en het opgeslagen gesprek staat in een versleutelde container.

De agentencomputer is een laptop van de stichting. Er werken ook agents op: programma's met digitale intelligentie die taken van de stichting uitvoeren, elk op een eigen account. De container is een versleutelde verzameling waarin de proefversie van Suveria notities en gesprekken bewaart. Aan elke vraag voegt het programma de datum en het tijdstip toe, dus de aanbieder van het model kent de tijd op deze computer.

- {sprawdzone} Alleen wat er hoort, komt bij het model terecht: de vraag met een regel met datum en tijd, eerdere berichten uit hetzelfde gesprek en de notities die je zelf selecteert. Dat hebben we gecontroleerd in de [acceptatieproeven](acta.html#z-2026-11-09-proby-odbiorowe-suverii) van 9 en 10 november, met verzonnen gegevens en op de versie van vóór de correcties van 11 november: een niet-geselecteerde notitie zat in geen enkel verzoek dat voor de aanbieder was voorbereid. De versie met de tijdregel is gecontroleerd door tests bij de installatie op 11 november.
- {sprawdzone} De schijf van de computer is versleuteld. Zonder wachtwoord opent alleen de in de laptop ingebouwde beveiligingsmodule (TPM) haar, en alleen als de instellingen voor beveiligd opstarten niet zijn veranderd. Gecontroleerd op 7 november: na een update van de sleutels voor beveiligd opstarten weigerde de module, zoals het hoort, en ging de schijf pas met het wachtwoord open.
- {otwarte} Een deel van de bestanden waarmee het opstarten van het systeem begint, is niet versleuteld en wordt niet gecontroleerd, en de hardware-instellingen (BIOS) hebben geen wachtwoord. Wie de laptop in handen heeft, kan ze veranderen.
- {sprawdzone} De accounts van de agents zijn van elkaar gescheiden: ze hebben geen beheerdersrechten en hun mappen zijn alleen toegankelijk voor de eigenaar. Gecontroleerd op 7 november, nog vóór de accounts van de proefversie van Suveria werden aangemaakt: vanuit elk account werd een poging om beheerdersrechten te gebruiken en in een gedeelde map te schrijven geweigerd.
- {otwarte} Elk account op deze computer ziet welke programma's op andere accounts draaien en kan verbinding maken met de gesprekspagina. Zonder het toegangsgeheim ziet het geen gegevens, dus hier beschermt alleen dat geheim.
- {otwarte} De sleutels van de container staan in een bestand op dezelfde computer, en daarnaast liggen ook delen van de sleutel voor het herstellen van toegang. Wie het account overneemt waarop de proefversie van Suveria draait, of de beheerdersrechten, leest alle opgeslagen gesprekken. In de beoogde opzet moeten de sleutels uitsluitend op jouw apparaten staan ([whitepaper, paragraaf 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} De beheerder van de computer, dus de stichting, inclusief de oprichter, kan opgeslagen gesprekken technisch lezen. Dat we dat niet doen, moet vandaag op goed vertrouwen worden aangenomen. De agents werken op accounts zonder beheerdersrechten. Na het eerste gesprek, op 10 november, hebben we de regel aangenomen dat de agents de container niet openen en geen gesprekken lezen, ook niet bij het verhelpen van storingen.
- {otwarte} Wanneer de computer aanstaat, is de schijf al geopend. Wie de draaiende laptop meeneemt, wordt alleen door het inlogscherm en de beveiliging van externe verbindingen van de gesprekken gescheiden.

## 4. De toegangspoort

{jawna} De toegangspoort is ons programma op dezelfde computer. Ze staat tussen de gesprekspagina en de aanbieder van het model: ze controleert de aanbieder, versleutelt het bericht voor hem en berekent de kosten. Daarom ziet ze de inhoud.

- {sprawdzone} Vóór elke vraag verzoekt de toegangspoort de server van de aanbieder om een vers bewijs (attestatie): een door de processor van de server ondertekende verklaring van welk programma daar precies draait. Ze vergelijkt het met waarden die we zelf hebben vastgepind, en als een van de controles niet klopt, wordt de vraag niet verzonden. De volgorde “eerst het bewijs, dan de vraag” hebben we live gecontroleerd in de [eerste test van de route](acta.html#z-2026-11-02-pierwszy-test-drogi) op 2 november, met het programma waaruit later de toegangspoort is ontstaan. De weigering van de toegangspoort hebben we gecontroleerd in de acceptatieproeven: een opgenomen bewijs dat op zes manieren was beschadigd, leidde elke keer tot een weigering, en de vraag werd niet verzonden.
- {otwarte} Bij elke vraag controleert de toegangspoort niet of de processor van de server nog alle beveiligingsupdates heeft en of de fabrikant geen certificaten heeft ingetrokken. Dat controleren we afzonderlijk, van tijd tot tijd (station 6).
- {sprawdzone} In het bewijs zijn deze specifieke verbinding en een eenmalige code vastgelegd die we bij elke controle meegeven. Een oud bewijs of dat van een ander kan dus niet worden ondergeschoven. Gecontroleerd op 2 november met ons eigen programma, zonder hulpmiddelen van de aanbieder.
- {sprawdzone} In de logboeken van onze programma's staat geen inhoud van gesprekken. Gecontroleerd in de acceptatieproef van 10 november, met verzonnen gegevens.
- {otwarte} We hebben de automatisch opgeslagen geheugenkopieën na een storing, het systeemlogboek en de rapporten die het systeem over zijn werking verstuurt niet gecontroleerd. Die kunnen per ongeluk fragmenten van een gesprek bevatten.
- {otwarte} Vandaag controleert onze toegangspoort de aanbieder, en niet een toepassing op het apparaat van de persoon die het gesprek voert. Zo iemand zou moeten geloven dat de toegangspoort dat zorgvuldig doet. In de beoogde opzet moet een toepassing op jouw apparaat dit doen ([whitepaper, hoofdstuk 3](../whitepaper-suveria.md#s3)).

## 5. Het internet

{szyfrowana} Tussen de toegangspoort en de aanbieder is de inhoud versleuteld tot in de vertrouwelijke omgeving. Wel is te zien wanneer en hoeveel we praten.

- {sprawdzone} De versleuteling eindigt pas binnen de vertrouwelijke omgeving van de aanbieder, en niet eerder op zijn servers: de verbinding is vastgelegd in het gecontroleerde bewijs.
- {otwarte} De internetaanbieder, de aanbieder van het model en iedereen die het netwerk observeert, zien gegevens over het gesprek, maar niet de inhoud ervan: het netwerkadres, het tijdstip, het aantal en de grootte van de vragen. De aanbieder van het model kan die gegevens opslaan. In de beoogde opzet moet een tussenpersoon het adres verbergen ([whitepaper, hoofdstuk 3](../whitepaper-suveria.md#s3)); vandaag is die er niet.
- {otwarte} Versleuteling verbergt de lengte van vraag en antwoord niet, en daaruit valt soms het onderwerp af te leiden. Het antwoord komt in zijn geheel, niet woord voor woord, dus van buiten is niet te zien hoe het model “schrijft”. Het gelijktrekken van lengtes is een plan, niet de huidige stand.

## 6. De aanbieder van het model: vertrouwelijke omgeving

{jawna} Hier, binnen een door hardware afgeschermd deel van de server, is de inhoud ontsleuteld en leest het model haar.

Vandaag is dat een externe aanbieder met servers in de VS en in El Salvador, naar wie ons programma de vragen stuurt, en het model DeepSeek-V4.1-Flash. De vertrouwelijke omgeving is een afgeschermd deel van de server dat zelfs voor de beheerder ervan gesloten moet zijn.

- {sprawdzone} De processor van de server werkt in een modus die het geheugen afsluit voor de beheerder van de server (Intel TDX), en had op de dag van de controle alle beveiligingsupdates die de fabrikant erkende. Gecontroleerd op 2 en 9 november met ons eigen programma, op basis van gegevens die bij de processorfabrikant zijn opgehaald.
- {sprawdzone} De server waarmee de toegangspoort verbinding maakt, draait op een systeemimage uit een gepubliceerde softwareversie van de aanbieder en laat alleen programma's toe van een gepubliceerde lijst waarop het model is vastgepind. Gecontroleerd op 2 november en opnieuw na de wijziging van de versie, op 9 november; de image ook op 10 november. Als de aanbieder de image of de lijst wijzigt, weigert de toegangspoort te verzenden: zo gedroeg ze zich in de acceptatieproeven toen we die in een opgenomen bewijs wijzigden.
- {otwarte} Het bewijs gaat over de server waarmee de toegangspoort verbinding maakt, niet over een afzonderlijke vraag. Het koppelt een concrete vraag dus niet aan de machine en de grafische kaarten die haar verwerken.
- {na-slowo} Het model rekent op grafische kaarten. De aanbieder controleert die bij het opstarten van de server met een programma dat hoort bij de softwareversie die wij controleren, maar het resultaat van die controle zelf zien we niet.
- {na-slowo} De aanbieder verklaart dat hij de inhoud van vragen en antwoorden niet bewaart. Hij geeft zelf aan dat het bewijs niet aantoont dat het programma nooit inhoud in een logboek zal schrijven.
- {otwarte} We weten niet of de gegevens die tussen de grafische kaarten stromen, versleuteld zijn ([whitepaper, hoofdstuk 5](../whitepaper-suveria.md#s5)).
- {otwarte} Volgens de beschrijving van de aanbieder onthoudt de server het begin van vragen om sneller te antwoorden, gezamenlijk voor alle klanten. Een andere klant krijgt de inhoud van iemand anders niet rechtstreeks, maar kan aan de snelheid van het antwoord vermoedens toetsen over hoe de vraag van een ander begint.
- {otwarte} De vertrouwelijke modus beschermt niet tegen iemand met fysieke toegang tot de server. In 2025 lieten onderzoekers zien hoe bij zulke toegang met een goedkoop apparaat het bewijs kan worden vervalst: de toegangspoort zou het als echt aanvaarden, terwijl de inhoud niet beschermd zou zijn.
- {otwarte} De servers staan in de VS en in El Salvador, en de dienst heeft nog geen regio in de Europese Unie. Tegen het recht van de plaats waar de servers staan en de aanbieder werkt, beschermt deze route niet.

## 7. Antwoord en opslag

{szyfrowana} Het antwoord komt langs dezelfde route terug. Opgeslagen komt het in de versleutelde container terecht, en de synchronisatie verplaatst alleen versleutelde gegevens.

- {sprawdzone} Een opgeslagen gesprek is zonder sleutel niet te lezen: een kopie gaat open op een tweede bevoegd apparaat, en zonder sleutel wordt het lezen geweigerd. Gecontroleerd in de acceptatieproeven van 9 en 10 november.
- {otwarte} Een verwijderd item verdwijnt meteen uit beeld, maar versleutelde kopieën ervan bij de operator van de opslag en in oude back-ups kunnen blijven bestaan. Zonder sleutel zijn ze onleesbaar, met de sleutel wel leesbaar.
- {otwarte} Kopieën van de container bevatten de sleutel van het apparaat, dus wie een kopie heeft, leest de gesprekken. Kopieën op de agentencomputer worden alleen beschermd door de vergrendeling en de beheerderstoegang, en de kopie daarbuiten alleen door een wachtwoord dat de oprichter kent. In de kopieën blijven ook items staan die later zijn verwijderd.
- {na-slowo} De kopieën worden gemaakt door programma's die alleen bestanden verplaatsen en controlesommen berekenen. Dat niemand de kopieën opent, moet op goed vertrouwen worden aangenomen.

## 8. Waar dit alles op rust

{podstawa} Elke route steunt op dingen die niet volledig te controleren zijn, en op werk dat we nog niet hebben afgerond.

- {na-slowo} Het bewijs van de server is zoveel waard als de eerlijkheid van de processorfabrikant en de veiligheid van zijn sleutels.
- {na-slowo} Op de agentencomputer nemen we op goed vertrouwen aan: de software van de fabrikant van de laptop en van de processor die onder het besturingssysteem draait, en het systeem Fedora met zijn updates.
- {otwarte} De code van de proefversie van Suveria is geschreven en wederzijds nagelezen door twee modellen van digitale intelligentie. Nog geen enkel mens heeft hem beoordeeld, en er is nog geen audit geweest.
- {otwarte} De repository van Suveria is nog niet openbaar, dus niemand buiten de stichting kan controleren welke code op de agentencomputer draait. In de beoogde opzet moet iedereen het programma zelf kunnen bouwen en het resultaat kunnen vergelijken met wat er draait ([whitepaper, hoofdstuk 3](../whitepaper-suveria.md#s3)).
- {otwarte} De belangrijkste proef heeft nog niet plaatsgevonden: mensen met operatorrechten zoeken in het systeem naar geheime tekenreeksen die in testgesprekken zijn verborgen. Als wie dan ook ze vindt, ook wij, werkt de bescherming niet ([whitepaper, hoofdstuk 9](../whitepaper-suveria.md#s9)).

## Wat hieruit volgt

De inhoud van het gesprek is vandaag op vier plaatsen leesbaar: op je apparaat, op de agentencomputer, in de toegangspoort en binnen de vertrouwelijke omgeving van de aanbieder. Onderweg daartussen is ze versleuteld. Naar het model gaan alleen de vraag, het gesprek en de geselecteerde notities, en alleen naar een omgeving waarvan de toegangspoort het bewijs zelf heeft gecontroleerd.

Vandaag is vertrouwen nodig in: de stichting, dat ze opgeslagen gesprekken niet leest; de aanbieder, dat hij de inhoud niet opslaat; de processorfabrikant. De proefversie van Suveria beschermt niet tegen wie de agentencomputer, de beheerdersrechten of een kopie van de container bemachtigt, en verbergt niet wanneer en hoeveel er wordt gepraat. Nog niemand onafhankelijks heeft de code gecontroleerd. Daarom dient ze uitsluitend voor inhoud zonder persoonsgegevens en zonder vertrouwelijke zaken.

De toestand van een punt veranderen we pas na een controle, en de resultaten van proeven, ook de mislukte, leggen we vast in de [archieven van de stichting](acta.html). Zie je op deze kaart een zwakke plek die we niet hebben genoemd, markeer dan het fragment en gebruik de knop “Ik heb een opmerking” of schrijf naar salve@novusignis.org.
