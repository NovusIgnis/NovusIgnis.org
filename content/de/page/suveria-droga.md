---
tytul: Der Weg einer Nachricht
opis: Karte des Weges einer Nachricht in der Test-Suveria, von deinem Gerät bis zur gespeicherten Antwort: wo das Gespräch aufhören kann, privat zu sein, was wir geprüft haben, was man auf Vertrauen hinnehmen muss und was wir noch nicht gelöst haben
grupa: suveria
kolejnosc: 2.5
menu: Weg einer Nachricht
---
# Der Weg einer Nachricht

Diese Karte zeigt, über welche Stellen eine einzelne Nachricht in der Test-Suveria heute läuft: von dem Gerät, auf dem du sie schreibst, über das Modell, das antwortet, bis zur Speicherung der Antwort. Zu jeder Stelle führen wir auf, wodurch das Gespräch aufhören kann, privat zu sein, und wie es um jeden dieser Punkte steht.

Die Test-Suveria ist ein Prototyp: eine lokale Gesprächsseite mit verschlüsseltem Gedächtnis. Seit dem 10. November 2026 läuft sie auf dem Agentenrechner der Stiftung und ist nur aus dem Heimnetz erreichbar. Sie wird von einer einzigen Person genutzt, dem Stifter, und nur für Inhalte ohne personenbezogene Daten und ohne vertrauliche Angelegenheiten. Das ist ein Test der Nutzbarkeit, kein Dienst und keine vertrauliche Fassung; außer dem Stifter kann sie heute niemand nutzen. Den angestrebten Weg beschreiben die Seite [Privatsphäre und Sicherheit](suveria-prywatnosc.md) und das [Whitepaper zu Suveria, Kapitel 3](../whitepaper-suveria.md#s3). Das Ergebnisprotokoll im Whitepaper hat den Stand vom 29. Oktober; spätere Versuche beschreiben wir in den [Akten der Stiftung](acta.html).

Jeder Punkt auf der Karte hat einen von drei Zuständen:

- {sprawdzone} Das haben wir selbst geprüft, auf die Weise, die wir angeben. Das Ergebnis gilt für den Tag und die Version, die wir nennen, nicht für jede künftige, und es ersetzt kein unabhängiges Audit.
- {na-slowo} Das wissen wir nur aus einer Erklärung: des Anbieters, des Herstellers oder unserer eigenen. Das ist Vertrauen, kein Beweis; heute können wir es von außen nicht prüfen.
- {otwarte} An dieser Stelle kann das Gespräch aufhören, privat zu sein, und wir haben das noch nicht abgesichert.

Auf der Karte gibt es zwei Arten von Stellen. Wo der Inhalt sichtbar ist, kann jemand oder etwas ihn lesen. Wo er verschlüsselt ist, fließt er in einer Form, die sich ohne Schlüssel nicht lesen lässt.

Stand am 12. November 2026.

{{droga}}

## 1. Dein Gerät

{jawna} Hier schreibst du die Nachricht und liest die Antwort, deshalb ist der Inhalt hier vollständig sichtbar.

Heute ist das der Computer des Stifters im Heimnetz. Er öffnet die Gesprächsseite im Browser über einen Tunnel, also eine verschlüsselte Verbindung zum Agentenrechner.

- {otwarte} Schadsoftware auf dem Gerät sieht dasselbe wie du: den Text vor dem Senden und die Antwort auf dem Bildschirm. Ebenso Browsererweiterungen, denen erlaubt wurde, alle Seiten zu lesen. Keine Schutzmaßnahme weiter hinten auf dem Weg behebt das, und die Sicherheit des Geräts liegt außerhalb der Reichweite von Suveria.
- {sprawdzone} Die Gesprächsseite zeigt Daten erst nach Eingabe des Zugangsgeheimnisses, also eines langen Passworts dieser Seite. Das Geheimnis bleibt im Speicher des geöffneten Tabs und gelangt weder in die Adresse noch in den Verlauf noch in die Dateien des Browsers. Geprüft am 9. November im Browser Firefox, vor der ersten Nutzung.

## 2. Heimnetz

{szyfrowana} Die Nachricht fließt durch einen verschlüsselten Tunnel zum Agentenrechner; im Netz sieht man, wann und wie viele Daten fließen, aber nicht den Inhalt.

- {sprawdzone} Verschlüsselte Verbindungen für die Fernarbeit (SSH) nimmt der Agentenrechner nur aus dem Heimnetz und nur mit einem Schlüssel an, also einer Datei, die das Passwort ersetzt. Geprüft bei der Installation, am 7. November.
- {otwarte} Für die Arbeit am Bildschirm des Agentenrechners schaltet der Stifter für einige Stunden einen Remotedesktop ein, auf den man aus dem Heimnetz mit einem Passwort zugreift. Solange er eingeschaltet ist, wird dieses Passwort zu einem zweiten Weg zum Rechner.
- {otwarte} Der Agentenrechner teilt das Heimnetz mit anderen Geräten. Übernähme jemand eines davon, trennte ihn vom Agentenrechner nur die Firewall, also ein Programm auf diesem Rechner, das unerwünschte Verbindungen abweist.

## 3. Agentenrechner: Gesprächsseite und Gedächtnis

{jawna} Hier läuft die Gesprächsseite. Der Inhalt ist im Arbeitsspeicher des Programms sichtbar, und das gespeicherte Gespräch liegt in einem verschlüsselten Container.

Der Agentenrechner ist ein Laptop der Stiftung. Auf ihm arbeiten auch die Agenten, also Programme mit digitaler Intelligenz, die Aufgaben der Stiftung erledigen, jeder unter einem eigenen Benutzerkonto. Der Container ist eine verschlüsselte Sammlung, in der die Test-Suveria Notizen und Gespräche aufbewahrt. Zu jeder Frage fügt das Programm Datum und Uhrzeit hinzu, daher kennt der Modellanbieter die Uhrzeit dieses Rechners.

- {sprawdzone} Zum Modell gelangt nur, was dorthin gehört: die Frage mit der Zeile für Datum und Uhrzeit, frühere Beiträge desselben Gesprächs und die Notizen, die du selbst markierst. Das haben wir in den [Abnahmetests](acta.html#z-2026-11-09-proby-odbiorowe-suverii) am 9. und 10. November geprüft, mit erfundenen Daten und an der Version vor den Korrekturen vom 11. November: Eine nicht markierte Notiz war in keiner für den Anbieter vorbereiteten Anfrage enthalten. Die Version mit der Zeitzeile haben Tests bei der Installation am 11. November geprüft.
- {sprawdzone} Der Datenträger des Rechners ist verschlüsselt. Ohne Passwort öffnet ihn nur das im Laptop eingebaute Sicherheitsmodul (TPM), und auch nur dann, wenn sich die Einstellungen des sicheren Starts nicht geändert haben. Geprüft am 7. November: Nach einer Aktualisierung der Schlüssel für den sicheren Start verweigerte das Modul, wie es sollte, und erst das Passwort öffnete den Datenträger.
- {otwarte} Ein Teil der Dateien, mit denen der Systemstart beginnt, ist weder verschlüsselt noch geprüft, und die Hardware-Einstellungen (BIOS) haben kein Passwort. Wer den Laptop in den Händen hat, kann sie ändern.
- {sprawdzone} Die Konten der Agenten sind voneinander getrennt: Sie haben keine Administratorrechte, und ihre Ordner sind nur für den jeweiligen Eigentümer zugänglich. Geprüft am 7. November, noch bevor die Konten der Test-Suveria angelegt wurden: Von jedem Konto aus wurde der Versuch abgewiesen, Administratorrechte zu nutzen und in einen gemeinsamen Ordner zu schreiben.
- {otwarte} Jedes Konto auf diesem Rechner sieht, welche Programme in anderen Konten laufen, und kann sich mit der Gesprächsseite verbinden. Die Daten sieht es ohne das Zugangsgeheimnis nicht, hier schützt also nur dieses.
- {otwarte} Die Schlüssel des Containers liegen in einer Datei auf demselben Rechner, und daneben liegen auch Teile des Schlüssels zur Wiederherstellung des Zugangs. Wer das Konto übernimmt, unter dem die Test-Suveria läuft, oder Administratorrechte erlangt, liest alle gespeicherten Gespräche. Angestrebt ist, dass die Schlüssel ausschließlich auf deinen Geräten liegen ([Whitepaper, Abschnitt 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} Der Administrator des Rechners, also die Stiftung, darunter der Stifter, kann die gespeicherten Gespräche technisch lesen. Dass wir das nicht tun, muss man uns heute aufs Wort glauben. Die Agenten arbeiten in Konten ohne Administratorrechte. Nach dem ersten Gespräch, am 10. November, haben wir die Regel eingeführt, dass die Agenten den Container nicht öffnen und keine Gespräche lesen, auch nicht bei der Fehlerbehebung.
- {otwarte} Wenn der Rechner eingeschaltet ist, ist der Datenträger bereits geöffnet. Wer den laufenden Laptop mitnimmt, ist von den Gesprächen nur durch den Anmeldebildschirm und die Absicherung der Fernverbindungen getrennt.

## 4. Gateway

{jawna} Das Gateway ist unser Programm auf demselben Rechner. Es steht zwischen der Gesprächsseite und dem Modellanbieter: Es prüft den Anbieter, verschlüsselt die Nachricht für ihn und berechnet die Kosten. Deshalb sieht es den Inhalt.

- {sprawdzone} Vor jeder Frage bittet das Gateway den Server des Anbieters um einen frischen Nachweis (Attestierung): eine vom Prozessor des Servers signierte Bestätigung, welches Programm dort genau läuft. Es vergleicht ihn mit Werten, die wir selbst fest hinterlegt haben, und wenn eine der Kontrollen nicht übereinstimmt, geht die Frage nicht hinaus. Die Reihenfolge „erst der Nachweis, dann die Frage“ haben wir am 2. November im [ersten Test des Weges](acta.html#z-2026-11-02-pierwszy-test-drogi) live geprüft, mit dem Programm, aus dem später das Gateway entstand. Die Verweigerung durch das Gateway haben wir in den Abnahmetests geprüft: Ein aufgezeichneter Nachweis, auf sechs Arten manipuliert, führte jedes Mal zur Verweigerung, und die Frage ging nicht hinaus.
- {otwarte} Bei den einzelnen Fragen prüft das Gateway nicht, ob der Prozessor des Servers noch alle Sicherheitskorrekturen hat und ob sein Hersteller keine Zertifikate widerrufen hat. Das prüfen wir separat, von Zeit zu Zeit (Station 6).
- {sprawdzone} In den Nachweis sind genau diese Verbindung und ein Einmalcode eingetragen, den wir bei jeder Prüfung angeben. Ein alter oder fremder Nachweis lässt sich daher nicht unterschieben. Geprüft am 2. November mit einem eigenen Programm, ohne Werkzeuge des Anbieters.
- {sprawdzone} In den Protokollen unserer Programme stehen keine Gesprächsinhalte. Geprüft im Abnahmetest am 10. November, mit erfundenen Daten.
- {otwarte} Nicht geprüft haben wir automatische Abbilder des Speicherzustands nach Abstürzen, das Systemprotokoll und die Berichte, die das System über seinen Betrieb verschickt. Sie können zufällig Teile eines Gesprächs enthalten.
- {otwarte} Heute prüft unser Gateway den Anbieter, nicht eine Anwendung auf dem Gerät der Person, die das Gespräch führt. Diese Person müsste darauf vertrauen, dass das Gateway das gewissenhaft tut. Angestrebt ist, dass das eine Anwendung auf deinem Gerät übernimmt ([Whitepaper, Kapitel 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Zwischen dem Gateway und dem Anbieter ist der Inhalt bis ins Innere der vertraulichen Umgebung verschlüsselt. Sichtbar ist jedoch, wann und wie viel wir kommunizieren.

- {sprawdzone} Die Verschlüsselung endet erst innerhalb der vertraulichen Umgebung des Anbieters und nicht schon vorher auf seinen Servern: Die Verbindung ist in den geprüften Nachweis eingetragen.
- {otwarte} Der Internetanbieter, der Modellanbieter und alle, die das Netz beobachten, sehen Daten über das Gespräch, wenn auch nicht seinen Inhalt: die Netzwerkadresse, den Zeitpunkt, die Anzahl und die Größe der Fragen. Der Modellanbieter kann sie speichern. Angestrebt ist, dass eine Zwischenstation die Adresse verbirgt ([Whitepaper, Kapitel 3](../whitepaper-suveria.md#s3)); heute gibt es sie nicht.
- {otwarte} Die Verschlüsselung verbirgt nicht die Länge der Frage und der Antwort, und daraus lässt sich manchmal das Thema erraten. Die Antwort kommt vollständig an, nicht Wort für Wort, deshalb ist von außen nicht zu sehen, wie das Modell „schreibt“. Das Angleichen der Längen ist ein Plan, nicht der heutige Stand.

## 6. Modellanbieter: vertrauliche Umgebung

{jawna} Hier, im hardwareseitig abgeschotteten Teil des Servers, ist der Inhalt entschlüsselt, und das Modell liest ihn.

Heute sind das ein externer Anbieter mit Servern in den USA und in El Salvador, an den unser Programm die Fragen schickt, und das Modell DeepSeek-V4.1-Flash. Die vertrauliche Umgebung ist ein abgeschotteter Teil des Servers, der sogar vor seiner Administration verschlossen sein soll.

- {sprawdzone} Der Prozessor des Servers arbeitet in einem Modus, der den Speicher gegen die Serveradministration abschottet (Intel TDX), und hatte am Tag der Prüfung alle Sicherheitskorrekturen, die sein Hersteller anerkannte. Geprüft am 2. und 9. November mit einem eigenen Programm, anhand von Daten, die vom Prozessorhersteller abgerufen wurden.
- {sprawdzone} Der Server, mit dem sich das Gateway verbindet, läuft mit einem Image aus einer veröffentlichten Fassung des Anbieters und lässt nur Programme aus einer veröffentlichten Liste zu, auf der das Modell fest eingetragen ist. Geprüft am 2. November und erneut nach dem Wechsel der Fassung, am 9. November; das Image auch am 10. November. Ändert der Anbieter das Image oder die Liste, verweigert das Gateway das Senden: So verhielt es sich in den Abnahmetests, als wir beides im aufgezeichneten Nachweis verändert hatten.
- {otwarte} Der Nachweis betrifft den Server, mit dem sich das Gateway verbindet, nicht die einzelne Frage. Er verknüpft also eine bestimmte Frage nicht mit der Maschine und den Grafikkarten, die sie berechnen.
- {na-slowo} Das Modell rechnet auf Grafikkarten. Der Anbieter prüft sie beim Serverstart mit einem Programm, das zu der von uns geprüften Fassung gehört, aber das Ergebnis dieser Kontrolle selbst sehen wir nicht.
- {na-slowo} Der Anbieter erklärt, dass er die Inhalte von Fragen und Antworten nicht speichert. Er weist selbst darauf hin, dass der Nachweis nicht beweist, dass das Programm niemals Inhalte in ein Protokoll schreibt.
- {otwarte} Wir wissen nicht, ob die Daten, die zwischen den Grafikkarten fließen, verschlüsselt sind ([Whitepaper, Kapitel 5](../whitepaper-suveria.md#s5)).
- {otwarte} Laut der Beschreibung des Anbieters merkt sich der Server die Anfänge von Fragen, um schneller zu antworten, und zwar gemeinsam für alle Kunden. Ein anderer Kunde erhält fremde Inhalte nicht direkt, kann aber an der Antwortgeschwindigkeit Vermutungen darüber prüfen, wie eine fremde Frage beginnt.
- {otwarte} Der vertrauliche Modus schützt nicht vor jemandem, der physischen Zugang zum Server hat. 2025 zeigten Forschende, wie sich bei solchem Zugang mit einem preiswerten Gerät ein Nachweis fälschen lässt: Das Gateway würde ihn für echt halten, obwohl der Inhalt nicht geschützt wäre.
- {otwarte} Die Server stehen in den USA und in El Salvador, und der Dienst hat noch keine Region in der Europäischen Union. Vor dem Recht des Ortes, an dem die Server stehen und der Anbieter tätig ist, schützt dieser Weg nicht.

## 7. Antwort und Speicherung

{szyfrowana} Die Antwort kommt auf demselben Weg zurück. Gespeichert landet sie im verschlüsselten Container, und die Synchronisierung überträgt nur verschlüsselte Daten.

- {sprawdzone} Ein gespeichertes Gespräch lässt sich ohne Schlüssel nicht lesen: Eine Kopie öffnet sich auf einem zweiten berechtigten Gerät, und ohne Schlüssel wird das Lesen verweigert. Geprüft in den Abnahmetests am 9. und 10. November.
- {otwarte} Ein gelöschter Eintrag verschwindet sofort aus der Ansicht, aber seine verschlüsselten Kopien beim Betreiber des Speichers und in alten Sicherungskopien können bleiben. Ohne Schlüssel sind sie unlesbar, mit Schlüssel lesbar.
- {otwarte} Die Kopien des Containers enthalten den Geräteschlüssel, wer also eine Kopie hat, liest die Gespräche. Die Kopien auf dem Agentenrechner schützen nur eine Sperre und der Administratorzugang, die Kopie außerhalb davon nur ein Passwort, das der Stifter kennt. In den Kopien bleiben auch Einträge, die später gelöscht wurden.
- {na-slowo} Die Kopien erstellen Programme, die nur Dateien übertragen und Prüfsummen berechnen. Dass niemand die Kopien öffnet, muss man uns aufs Wort glauben.

## 8. Worauf das alles beruht

{podstawa} Jeder Weg stützt sich auf Dinge, die sich nicht vollständig prüfen lassen, und auf Arbeit, die wir noch nicht abgeschlossen haben.

- {na-slowo} Der Nachweis des Servers ist so viel wert wie die Redlichkeit des Prozessorherstellers und die Sicherheit seiner Schlüssel.
- {na-slowo} Auf dem Agentenrechner vertrauen wir ungeprüft der Software des Laptop- und des Prozessorherstellers, die unterhalb des Betriebssystems läuft, sowie dem System Fedora und seinen Aktualisierungen.
- {otwarte} Den Code der Test-Suveria haben zwei Modelle digitaler Intelligenz geschrieben und wechselseitig gegengelesen. Noch hat ihn kein Mensch und kein Audit durchgesehen.
- {otwarte} Das Repository von Suveria ist noch nicht öffentlich, daher kann niemand außerhalb der Stiftung prüfen, welcher Code auf dem Agentenrechner läuft. Angestrebt ist, dass alle das Programm selbst bauen und das Ergebnis mit dem vergleichen können, das läuft ([Whitepaper, Kapitel 3](../whitepaper-suveria.md#s3)).
- {otwarte} Der wichtigste Versuch hat noch nicht stattgefunden: Personen mit Betreiberberechtigungen suchen im System nach geheimen Zeichenfolgen, die in Testgesprächen versteckt sind. Findet sie irgendjemand, auch wir, funktioniert der Schutz nicht ([Whitepaper, Kapitel 9](../whitepaper-suveria.md#s9)).

## Was daraus folgt

Der Inhalt eines Gesprächs ist heute an vier Stellen lesbar: auf deinem Gerät, auf dem Agentenrechner, im Gateway und im Inneren der vertraulichen Umgebung des Anbieters. Auf dem Weg dazwischen ist er verschlüsselt. Zum Modell gelangen nur die Frage, das Gespräch und die markierten Notizen, und nur in eine Umgebung, deren Nachweis das Gateway selbst geprüft hat.

Vertrauen muss man heute: der Stiftung, dass sie gespeicherte Gespräche nicht liest; dem Anbieter, dass er keine Inhalte speichert; dem Prozessorhersteller. Die Test-Suveria schützt vor niemandem, der den Agentenrechner, Administratorrechte oder eine Kopie des Containers übernimmt, und verbirgt nicht, wann und wie viel kommuniziert wird. Den Code hat noch niemand Unabhängiges geprüft. Deshalb wird sie ausschließlich für Inhalte ohne personenbezogene Daten und ohne vertrauliche Angelegenheiten genutzt.

Den Stand eines Punktes ändern wir erst nach einer Prüfung, und die Ergebnisse der Versuche, auch der gescheiterten, halten wir in den [Akten der Stiftung](acta.html) fest. Wenn du auf dieser Karte eine Lücke siehst, die wir nicht aufgeführt haben, markiere die Stelle und nutze die Schaltfläche „Ich habe eine Anmerkung“ oder schreib an salve@novusignis.org.
