---
tytul: Il percorso di un messaggio
opis: Mappa del percorso di un messaggio nella Suveria di prova, dal tuo dispositivo alla risposta salvata: dove la conversazione può smettere di essere privata, che cosa abbiamo verificato, che cosa bisogna credere sulla parola e che cosa non abbiamo ancora risolto
grupa: suveria
kolejnosc: 2.5
menu: Percorso di un messaggio
---
# Il percorso di un messaggio

Questa mappa mostra attraverso quali luoghi passa oggi un messaggio nella Suveria di prova: dal dispositivo su cui lo scrivi, attraverso il modello che risponde, fino al salvataggio della risposta. Per ogni luogo elenchiamo che cosa può far sì che la conversazione smetta di essere privata e in che stato si trova ciascuna di queste questioni.

La Suveria di prova è un prototipo: una pagina di conversazione locale con memoria cifrata. Dal 10 novembre 2026 funziona sul computer degli agenti della fondazione ed è raggiungibile solo dalla rete di casa. La usa una sola persona, il fondatore, e solo per contenuti senza dati personali e senza questioni riservate. È una prova di usabilità, non un servizio né una versione confidenziale; oggi nessuno oltre al fondatore può usarla. Il percorso a cui puntiamo è descritto nella pagina [Privacy e sicurezza](suveria-prywatnosc.md) e nel [whitepaper di Suveria, capitolo 3](../whitepaper-suveria.md#s3). Il diario dei risultati nel whitepaper è aggiornato al 29 ottobre; le prove successive le descriviamo negli [atti della fondazione](acta.html).

Ogni questione sulla mappa ha uno di questi tre stati:

- {sprawdzone} L'abbiamo verificato noi stessi, nel modo che indichiamo. Il risultato riguarda il giorno e la versione che citiamo, non ogni versione futura, e non sostituisce un audit indipendente.
- {na-slowo} Lo sappiamo solo da una dichiarazione: del fornitore, del produttore o nostra. È fiducia, non una prova; oggi non sappiamo verificarlo dall'esterno.
- {otwarte} In questo punto la conversazione può smettere di essere privata e non lo abbiamo ancora messo in sicurezza.

Sulla mappa ci sono due tipi di luoghi. Dove il contenuto è visibile, qualcuno o qualcosa può leggerlo. Dove è cifrato, scorre in una forma che senza la chiave non si può leggere.

Situazione al 12 novembre 2026.

{{droga}}

## 1. Il tuo dispositivo

{jawna} Qui scrivi il messaggio e leggi la risposta, quindi qui il contenuto è interamente visibile.

Oggi è il computer del fondatore, nella rete di casa. Lui apre la pagina di conversazione nel browser tramite un tunnel, cioè una connessione cifrata con il computer degli agenti.

- {otwarte} Un software dannoso sul dispositivo vede la stessa cosa che vedi tu: il testo prima dell'invio e la risposta sullo schermo. Lo stesso vale per le estensioni del browser a cui è stato permesso di leggere tutte le pagine. Nessuna protezione più avanti lungo il percorso rimedia a questo, e la sicurezza del dispositivo resta fuori dalla portata di Suveria.
- {sprawdzone} La pagina di conversazione mostra i dati solo dopo l'inserimento del segreto di accesso, cioè una lunga password propria di questa pagina. Il segreto resta nella memoria della scheda aperta e non finisce nell'indirizzo, nella cronologia né nei file del browser. Verificato il 9 novembre nel browser Firefox, prima del primo utilizzo.

## 2. Rete di casa

{szyfrowana} Il messaggio viaggia verso il computer degli agenti in un tunnel cifrato; nella rete si vede quando e quanti dati passano, ma non il contenuto.

- {sprawdzone} Il computer degli agenti accetta le connessioni cifrate per il lavoro a distanza (SSH) solo dalla rete di casa e solo con una chiave, cioè un file che sostituisce la password. Verificato durante l'installazione, il 7 novembre.
- {otwarte} Per lavorare davanti allo schermo del computer degli agenti, il fondatore attiva per qualche ora un desktop remoto, a cui dalla rete di casa si accede con una password. Quando è attivo, quella password diventa una seconda via di accesso al computer.
- {otwarte} Il computer degli agenti condivide la rete di casa con altri dispositivi. Se qualcuno prendesse il controllo di uno di essi, a separarlo dal computer degli agenti ci sarebbe solo il firewall, cioè un programma su quel computer che respinge le connessioni indesiderate.

## 3. Computer degli agenti: pagina di conversazione e memoria

{jawna} Qui funziona la pagina di conversazione. Il contenuto è visibile nella memoria del programma, e la conversazione salvata si trova in un contenitore cifrato.

Il computer degli agenti è un portatile della fondazione. Ci lavorano anche gli agenti, cioè programmi con intelligenza digitale che svolgono compiti della fondazione, ciascuno su un account separato. Il contenitore è una raccolta cifrata in cui la Suveria di prova conserva note e conversazioni. A ogni domanda il programma aggiunge la data e l'ora, quindi il fornitore del modello conosce l'ora di questo computer.

- {sprawdzone} Al modello arriva solo ciò che deve arrivare: la domanda con la riga di data e ora, i messaggi precedenti della stessa conversazione e le note che selezioni tu. Lo abbiamo verificato nelle [prove di accettazione](acta.html#z-2026-11-09-proby-odbiorowe-suverii) del 9 e 10 novembre, su dati inventati e sulla versione precedente alle correzioni dell'11 novembre: la nota non selezionata non compariva in nessuna richiesta preparata per il fornitore. La versione con la riga dell'ora è stata verificata dai test durante l'installazione, l'11 novembre.
- {sprawdzone} Il disco del computer è cifrato. Senza password lo apre solo il modulo di sicurezza integrato nel portatile (TPM), e solo se le impostazioni dell'avvio protetto non sono cambiate. Verificato il 7 novembre: dopo l'aggiornamento delle chiavi dell'avvio protetto il modulo si è rifiutato, come doveva, e il disco si è aperto solo con la password.
- {otwarte} Una parte dei file da cui parte l'avvio del sistema non è né cifrata né verificata, e le impostazioni dell'hardware (BIOS) non hanno una password. Chi ha il portatile tra le mani può modificarli.
- {sprawdzone} Gli account degli agenti sono separati tra loro: non hanno privilegi di amministratore e le loro cartelle sono accessibili solo al proprietario. Verificato il 7 novembre, ancora prima della creazione degli account della Suveria di prova: da ogni account il tentativo di usare i privilegi di amministratore e di scrivere nella cartella comune è stato respinto.
- {otwarte} Ogni account su questo computer vede quali programmi girano sugli altri account e può collegarsi alla pagina di conversazione. Senza il segreto di accesso non vedrà i dati, quindi qui protegge solo quello.
- {otwarte} Le chiavi del contenitore si trovano in un file sullo stesso computer, e accanto ci sono anche parti della chiave per il recupero dell'accesso. Chi prende il controllo dell'account su cui funziona la Suveria di prova, o dei privilegi di amministratore, leggerà tutte le conversazioni salvate. L'obiettivo è che le chiavi stiano solo sui tuoi dispositivi ([whitepaper, punto 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} L'amministratore del computer, cioè la fondazione, fondatore compreso, può tecnicamente leggere le conversazioni salvate. Che non lo facciamo, oggi bisogna crederci sulla parola. Gli agenti lavorano su account senza privilegi di amministratore. Dopo la prima conversazione, il 10 novembre, abbiamo adottato la regola che gli agenti non aprono il contenitore e non leggono le conversazioni, nemmeno quando riparano guasti.
- {otwarte} Quando il computer è acceso, il disco è già aperto. Chi porta via il portatile in funzione è separato dalle conversazioni solo dalla schermata di accesso e dalle protezioni delle connessioni remote.

## 4. OmniPortal

{jawna} OmniPortal è un nostro programma sullo stesso computer. Sta tra la pagina di conversazione e il fornitore del modello: verifica il fornitore, cifra il messaggio per lui e calcola il costo. Per questo vede il contenuto.

- {sprawdzone} Prima di ogni domanda OmniPortal chiede al server del fornitore una nuova conferma (attestazione): una dichiarazione firmata dal processore del server su quale programma esatto vi gira. La confronta con valori che abbiamo fissato noi stessi e, se uno dei controlli non corrisponde, la domanda non parte. L'ordine «prima la conferma, poi la domanda» lo abbiamo verificato dal vivo nel [primo test del percorso](acta.html#z-2026-11-02-pierwszy-test-drogi), il 2 novembre, con il programma da cui poi è nato OmniPortal. Il rifiuto di OmniPortal lo abbiamo verificato nelle prove di accettazione: una conferma registrata, alterata in sei modi, ha portato ogni volta a un rifiuto, e la domanda non è partita.
- {otwarte} A ogni domanda OmniPortal non verifica se il processore del server ha ancora tutte le patch di sicurezza né se il suo produttore ha revocato dei certificati. Questo lo verifichiamo a parte, di tanto in tanto (tappa 6).
- {sprawdzone} Nella conferma sono iscritti questa specifica connessione e un codice monouso che forniamo a ogni verifica. Non è quindi possibile sostituirla con una conferma vecchia o altrui. Verificato il 2 novembre con un nostro programma, senza strumenti del fornitore.
- {sprawdzone} Nei log dei nostri programmi non c'è il contenuto delle conversazioni. Verificato nella prova di accettazione del 10 novembre, su dati inventati.
- {otwarte} Non abbiamo verificato i salvataggi automatici dello stato della memoria dopo un arresto anomalo, il log di sistema né i rapporti che il sistema invia sul proprio funzionamento. Possono contenere per caso frammenti della conversazione.
- {otwarte} Oggi il fornitore lo verifica il nostro OmniPortal, non un'applicazione sul dispositivo della persona che conversa. Questa persona dovrebbe credere che OmniPortal lo faccia in modo scrupoloso. L'obiettivo è che lo faccia un'applicazione sul tuo dispositivo ([whitepaper, capitolo 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Tra OmniPortal e il fornitore il contenuto è cifrato fino all'interno dell'ambiente confidenziale. Si vede però quando e quanto conversiamo.

- {sprawdzone} La cifratura termina solo all'interno dell'ambiente confidenziale del fornitore, e non prima sui suoi server: la connessione è iscritta nella conferma verificata.
- {otwarte} Il fornitore di accesso a internet, il fornitore del modello e chiunque osservi la rete vedono dati sulla conversazione, anche se non il suo contenuto: l'indirizzo di rete, l'ora, il numero e la dimensione delle domande. Il fornitore del modello può registrarli. L'obiettivo è che un intermediario nasconda l'indirizzo ([whitepaper, capitolo 3](../whitepaper-suveria.md#s3)); oggi non c'è.
- {otwarte} La cifratura non nasconde la lunghezza della domanda e della risposta, e da questa a volte si può indovinare l'argomento. La risposta arriva per intero, non parola per parola, quindi dall'esterno non si vede come il modello «scrive». Uniformare le lunghezze è un piano, non lo stato attuale.

## 6. Fornitore del modello: ambiente confidenziale

{jawna} Qui, all'interno di una parte del server isolata a livello hardware, il contenuto viene decifrato e lo legge il modello.

Oggi si tratta di un fornitore esterno con server negli Stati Uniti e in El Salvador, a cui il nostro programma invia le domande, e del modello DeepSeek-V4.1-Flash. L'ambiente confidenziale è una parte isolata del server che deve restare chiusa perfino a chi lo amministra.

- {sprawdzone} Il processore del server lavora in una modalità che separa la memoria da chi amministra il server (Intel TDX), e il giorno della verifica aveva tutte le patch di sicurezza riconosciute dal suo produttore. Verificato il 2 e il 9 novembre con un nostro programma, su dati ottenuti dal produttore del processore.
- {sprawdzone} Il server a cui si collega OmniPortal funziona con un'immagine di un rilascio pubblicato dal fornitore e ammette solo programmi di un elenco pubblicato, nel quale il modello è fissato. Verificato il 2 novembre e di nuovo dopo il cambio di rilascio, il 9 novembre; l'immagine anche il 10 novembre. Se il fornitore cambiasse l'immagine o l'elenco, OmniPortal si rifiuterebbe di inviare: così si è comportato nelle prove di accettazione, quando li abbiamo modificati nella conferma registrata.
- {otwarte} La conferma riguarda il server a cui OmniPortal si collega, non la singola domanda. Non lega quindi una domanda specifica alla macchina e alle GPU che la elaborano.
- {na-slowo} Il modello calcola sulle GPU. Il fornitore le verifica all'avvio del server con un programma che fa parte del rilascio da noi verificato, ma il risultato di questo controllo non lo vediamo.
- {na-slowo} Il fornitore dichiara di non conservare il contenuto delle domande e delle risposte. Lui stesso precisa che la conferma non dimostra che il programma non scriverà mai il contenuto in un log.
- {otwarte} Non sappiamo se i dati che passano tra le GPU sono cifrati ([whitepaper, capitolo 5](../whitepaper-suveria.md#s5)).
- {otwarte} Secondo la descrizione del fornitore, il server memorizza gli inizi delle domande per rispondere più velocemente, in comune per tutti i clienti. Un altro cliente non riceverà direttamente il contenuto altrui, ma dalla velocità della risposta può mettere alla prova ipotesi su come inizia la domanda di un altro.
- {otwarte} La modalità confidenziale non protegge da chi ha accesso fisico al server. Nel 2025 un gruppo di ricerca ha mostrato come, con un accesso del genere, falsificare una conferma con un dispositivo economico: OmniPortal la riterrebbe autentica, anche se il contenuto non sarebbe protetto.
- {otwarte} I server si trovano negli Stati Uniti e in El Salvador, e il servizio non ha ancora una regione nell'Unione europea. Dalla legge del luogo in cui si trovano i server e in cui opera il fornitore questo percorso non protegge.

## 7. Risposta e salvataggio

{szyfrowana} La risposta torna per la stessa strada. Una volta salvata finisce nel contenitore cifrato, e la sincronizzazione trasferisce solo dati cifrati.

- {sprawdzone} Una conversazione salvata non si può leggere senza la chiave: una copia si apre su un secondo dispositivo autorizzato, e senza la chiave la lettura viene rifiutata. Verificato nelle prove di accettazione del 9 e 10 novembre.
- {otwarte} Una voce eliminata scompare subito dalla vista, ma le sue copie cifrate presso il gestore dell'archiviazione e nei vecchi backup possono rimanere. Senza la chiave sono illeggibili, con la chiave invece si possono leggere.
- {otwarte} Le copie del contenitore contengono la chiave del dispositivo, quindi chi ha una copia legge le conversazioni. Le copie sul computer degli agenti sono protette solo da un blocco e dall'accesso di amministratore, e la copia fuori da esso solo da una password che conosce il fondatore. Nelle copie restano anche le voci eliminate in seguito.
- {na-slowo} Le copie le fanno programmi che si limitano a trasferire file e a calcolare somme di controllo. Che nessuno apra le copie bisogna crederci sulla parola.

## 8. Su che cosa poggia tutto questo

{podstawa} Ogni percorso si basa su cose che non si possono verificare fino in fondo e su un lavoro che non abbiamo ancora finito.

- {na-slowo} La conferma del server vale quanto l'onestà del produttore del processore e la sicurezza delle sue chiavi.
- {na-slowo} Sul computer degli agenti accettiamo sulla parola il software del produttore del portatile e del processore che funziona al di sotto del sistema operativo, nonché il sistema Fedora e i suoi aggiornamenti.
- {otwarte} Il codice della Suveria di prova l'hanno scritto e riletto a vicenda due modelli di intelligenza digitale. Nessuna persona e nessun audit lo ha ancora esaminato.
- {otwarte} Il repository di Suveria non è ancora pubblico, quindi nessuno al di fuori della fondazione può verificare quale codice gira sul computer degli agenti. L'obiettivo è che chiunque possa compilare il programma da sé e confrontare il risultato con quello in funzione ([whitepaper, capitolo 3](../whitepaper-suveria.md#s3)).
- {otwarte} Non si è ancora svolta la prova più importante: persone con i permessi del gestore cercano nel sistema sequenze segrete di caratteri nascoste in conversazioni di prova. Se le trova chiunque, noi compresi, la protezione non funziona ([whitepaper, capitolo 9](../whitepaper-suveria.md#s9)).

## Che cosa ne consegue

Oggi il contenuto della conversazione è leggibile in quattro luoghi: sul tuo dispositivo, sul computer degli agenti, in OmniPortal e all'interno dell'ambiente confidenziale del fornitore. Lungo il percorso tra l'uno e l'altro è cifrato. Al modello arrivano solo la domanda, la conversazione e le note selezionate, e solo in un ambiente di cui OmniPortal ha verificato da sé la conferma.

Oggi bisogna confidare che la fondazione non legga le conversazioni salvate e che il fornitore non conservi il contenuto, e bisogna fidarsi del produttore del processore. La Suveria di prova non protegge da chi prende il controllo del computer degli agenti, dei privilegi di amministratore o di una copia del contenitore, e non nasconde quando e quanto si conversa. Il codice non lo ha ancora verificato nessuno di indipendente. Per questo serve esclusivamente per contenuti senza dati personali e senza questioni riservate.

Cambiamo lo stato di una questione solo dopo averla verificata, e annotiamo i risultati delle prove, anche di quelle non riuscite, negli [atti della fondazione](acta.html). Se su questa mappa vedi una lacuna che non abbiamo elencato, seleziona il passo e usa il pulsante «Ho un'osservazione» oppure scrivi a salve@novusignis.org.
