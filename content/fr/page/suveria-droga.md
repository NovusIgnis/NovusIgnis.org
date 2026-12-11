---
tytul: Le parcours d’un message
opis: Carte du parcours d’un message dans la Suveria d’essai, de votre appareil jusqu’à la réponse enregistrée : où la conversation peut cesser d’être privée, ce que nous avons vérifié, ce qu’il faut croire sur parole et ce que nous n’avons pas encore résolu
grupa: suveria
kolejnosc: 2.5
menu: Parcours d’un message
---
# Le parcours d’un message

Cette carte montre par quels endroits passe aujourd’hui un message dans la Suveria d’essai : depuis l’appareil sur lequel vous l’écrivez, en passant par le modèle qui répond, jusqu’à l’enregistrement de la réponse. Pour chaque endroit, nous indiquons ce qui peut faire que la conversation cesse d’être privée, et où en est chacun de ces points.

La Suveria d’essai est un prototype : une page de conversation locale avec une mémoire chiffrée. Depuis le 10 novembre 2026, elle fonctionne sur l’ordinateur des agents de la fondation et n’est accessible que depuis le réseau domestique. Une seule personne l’utilise, le fondateur, et uniquement pour des contenus sans données personnelles et sans affaires confidentielles. C’est un essai d’utilisabilité, et non un service ni une version confidentielle ; personne d’autre que le fondateur ne peut l’utiliser aujourd’hui. Le parcours visé est décrit par la page [Vie privée et sécurité](suveria-prywatnosc.md) et par le [livre blanc de Suveria, chapitre 3](../whitepaper-suveria.md#s3). Le journal des résultats du livre blanc est arrêté au 29 octobre ; nous décrivons les essais ultérieurs dans les [registres de la fondation](acta.html).

Chaque point de la carte se trouve dans l’un de ces trois états :

- {sprawdzone} Nous l’avons vérifié nous-mêmes, de la manière que nous indiquons. Le résultat vaut pour le jour et la version que nous mentionnons, et non pour toute version future, et il ne remplace pas un audit indépendant.
- {na-slowo} Nous ne le savons que par une déclaration : celle du fournisseur, du fabricant ou la nôtre. C’est de la confiance, et non une preuve ; aujourd’hui, nous ne savons pas le vérifier de l’extérieur.
- {otwarte} À cet endroit, la conversation peut cesser d’être privée, et nous ne l’avons pas encore sécurisé.

La carte comporte deux types d’endroits. Là où le contenu est visible, quelqu’un ou quelque chose peut le lire. Là où il est chiffré, il circule sous une forme que l’on ne peut pas lire sans la clé.

État au 12 novembre 2026.

{{droga}}

## 1. Votre appareil

{jawna} C’est ici que vous écrivez le message et lisez la réponse : le contenu y est donc entièrement visible.

Aujourd’hui, il s’agit de l’ordinateur du fondateur, sur le réseau domestique. Il ouvre la page de conversation dans son navigateur par un tunnel, c’est-à-dire une connexion chiffrée avec l’ordinateur des agents.

- {otwarte} Un logiciel malveillant présent sur l’appareil voit la même chose que vous : le texte avant l’envoi et la réponse à l’écran. Il en va de même des extensions de navigateur autorisées à lire toutes les pages. Aucune protection située plus loin sur le parcours n’y remédie, et la sécurité de l’appareil reste hors de portée de Suveria.
- {sprawdzone} La page de conversation n’affiche les données qu’après la saisie du secret d’accès, c’est-à-dire un long mot de passe propre à cette page. Le secret reste dans la mémoire de l’onglet ouvert et ne se retrouve ni dans l’adresse, ni dans l’historique, ni dans les fichiers du navigateur. Vérifié le 9 novembre dans le navigateur Firefox, avant la première utilisation.

## 2. Réseau domestique

{szyfrowana} Le message circule vers l’ordinateur des agents par un tunnel chiffré ; sur le réseau, on voit quand et combien de données circulent, mais pas leur contenu.

- {sprawdzone} L’ordinateur des agents n’accepte les connexions chiffrées de travail à distance (SSH) que depuis le réseau domestique et uniquement avec une clé, c’est-à-dire un fichier qui remplace le mot de passe. Vérifié lors de l’installation, le 7 novembre.
- {otwarte} Pour travailler devant l’écran de l’ordinateur des agents, le fondateur active pendant quelques heures un bureau à distance, auquel on accède depuis le réseau domestique avec un mot de passe. Tant qu’il est activé, ce mot de passe devient une deuxième voie d’accès à l’ordinateur.
- {otwarte} L’ordinateur des agents partage le réseau domestique avec d’autres appareils. Si quelqu’un prenait le contrôle de l’un d’eux, seul le pare-feu, c’est-à-dire un programme de cet ordinateur qui rejette les connexions indésirables, le séparerait de l’ordinateur des agents.

## 3. Ordinateur des agents : page de conversation et mémoire

{jawna} C’est ici que fonctionne la page de conversation. Le contenu est visible dans la mémoire du programme, et la conversation enregistrée se trouve dans un conteneur chiffré.

L’ordinateur des agents est un ordinateur portable de la fondation. Les agents y travaillent aussi, c’est-à-dire des programmes dotés d’intelligence numérique qui accomplissent des tâches pour la fondation, chacun sur son propre compte. Le conteneur est un ensemble chiffré dans lequel la Suveria d’essai conserve les notes et les conversations. À chaque question, le programme ajoute la date et l’heure ; le fournisseur du modèle connaît donc l’heure de cet ordinateur.

- {sprawdzone} Seul ce qui doit parvenir au modèle lui parvient : la question avec la ligne de date et d’heure, les messages précédents de la même conversation et les notes que vous sélectionnez vous-même. Nous l’avons vérifié lors des [essais de validation](acta.html#z-2026-11-09-proby-odbiorowe-suverii) des 9 et 10 novembre, sur des données fictives et sur la version antérieure aux corrections du 11 novembre : aucune requête préparée pour le fournisseur ne contenait la note non sélectionnée. La version avec la ligne d’heure a été vérifiée par des tests lors de l’installation, le 11 novembre.
- {sprawdzone} Le disque de l’ordinateur est chiffré. Sans mot de passe, seul le module de sécurité intégré à l’ordinateur portable (TPM) peut l’ouvrir, et seulement si les paramètres du démarrage sécurisé n’ont pas changé. Vérifié le 7 novembre : après la mise à jour des clés du démarrage sécurisé, le module a refusé, comme il le devait, et seul le mot de passe a ouvert le disque.
- {otwarte} Une partie des fichiers par lesquels commence le démarrage du système n’est ni chiffrée ni vérifiée, et les paramètres du matériel (BIOS) n’ont pas de mot de passe. Quiconque a l’ordinateur portable entre les mains peut les modifier.
- {sprawdzone} Les comptes des agents sont séparés les uns des autres : ils n’ont pas de droits d’administrateur, et leurs dossiers ne sont accessibles qu’à leur propriétaire. Vérifié le 7 novembre, avant même la création des comptes de la Suveria d’essai : depuis chaque compte, la tentative d’utiliser les droits d’administrateur et d’écrire dans le dossier commun a été refusée.
- {otwarte} Chaque compte de cet ordinateur voit quels programmes tournent sur les autres comptes et peut se connecter à la page de conversation. Sans le secret d’accès, il ne verra pas les données : ici, seul ce secret protège.
- {otwarte} Les clés du conteneur se trouvent dans un fichier sur ce même ordinateur, et à côté se trouvent aussi des parties de la clé de récupération de l’accès. Quiconque prend le contrôle du compte sur lequel fonctionne la Suveria d’essai, ou des droits d’administrateur, lira toutes les conversations enregistrées. L’objectif est que les clés se trouvent uniquement sur vos appareils ([livre blanc, point 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} L’administrateur de l’ordinateur, c’est-à-dire la fondation, y compris le fondateur, peut techniquement lire les conversations enregistrées. Il faut aujourd’hui nous croire sur parole quand nous disons que nous ne le faisons pas. Les agents travaillent sur des comptes sans droits d’administrateur. Après la première conversation, le 10 novembre, nous avons adopté la règle selon laquelle les agents n’ouvrent pas le conteneur et ne lisent pas les conversations, y compris lorsqu’ils réparent des pannes.
- {otwarte} Lorsque l’ordinateur est allumé, le disque est déjà ouvert. Quiconque emporterait l’ordinateur portable en marche ne serait séparé des conversations que par l’écran de connexion et les protections des connexions à distance.

## 4. Passerelle

{jawna} La passerelle est notre programme sur ce même ordinateur. Elle se place entre la page de conversation et le fournisseur du modèle : elle vérifie le fournisseur, chiffre le message pour lui et calcule le coût. C’est pourquoi elle voit le contenu.

- {sprawdzone} Avant chaque question, la passerelle demande au serveur du fournisseur une nouvelle certification (attestation) : une déclaration signée par le processeur du serveur indiquant quel programme exact y fonctionne. Elle la compare aux valeurs que nous avons nous-mêmes fixées, et si l’un des contrôles ne concorde pas, la question ne part pas. Nous avons vérifié en direct l’ordre « d’abord la certification, ensuite la question » lors du [premier test du parcours](acta.html#z-2026-11-02-pierwszy-test-drogi), le 2 novembre, avec le programme dont est ensuite issue la passerelle. Nous avons vérifié le refus de la passerelle lors des essais de validation : une certification enregistrée, altérée de six manières, a chaque fois entraîné un refus, et la question n’est pas partie.
- {otwarte} La passerelle ne vérifie pas, à chaque question, si le processeur du serveur dispose toujours de tous les correctifs de sécurité ni si son fabricant n’a pas révoqué de certificats. Nous le vérifions séparément, de temps en temps (étape 6).
- {sprawdzone} La certification contient cette connexion précise et un code à usage unique que nous fournissons à chaque vérification. Il est donc impossible d’y substituer une certification ancienne ou celle d’un autre. Vérifié le 2 novembre avec notre propre programme, sans les outils du fournisseur.
- {sprawdzone} Les journaux de nos programmes ne contiennent pas le contenu des conversations. Vérifié lors de l’essai de validation du 10 novembre, sur des données fictives.
- {otwarte} Nous n’avons pas vérifié les enregistrements automatiques de l’état de la mémoire après un plantage, le journal du système ni les rapports que le système envoie sur son fonctionnement. Ils peuvent contenir par accident des fragments de conversation.
- {otwarte} Aujourd’hui, c’est notre passerelle qui vérifie le fournisseur, et non une application sur l’appareil de la personne qui converse. Cette personne devrait croire que la passerelle le fait consciencieusement. L’objectif est que ce soit une application sur votre appareil qui le fasse ([livre blanc, chapitre 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Entre la passerelle et le fournisseur, le contenu est chiffré jusqu’à l’intérieur de l’environnement confidentiel. On voit cependant quand et combien nous conversons.

- {sprawdzone} Le chiffrement ne prend fin qu’à l’intérieur de l’environnement confidentiel du fournisseur, et non plus tôt sur ses serveurs : la connexion est inscrite dans la certification vérifiée.
- {otwarte} Le fournisseur d’accès à internet, le fournisseur du modèle et toute personne qui observe le réseau voient des données sur la conversation, mais pas son contenu : l’adresse réseau, l’heure, le nombre et la taille des questions. Le fournisseur du modèle peut les enregistrer. L’objectif est qu’un relais masque l’adresse ([livre blanc, chapitre 3](../whitepaper-suveria.md#s3)) ; aujourd’hui, il n’existe pas.
- {otwarte} Le chiffrement ne masque pas la longueur de la question et de la réponse, et celle-ci permet parfois de deviner le sujet. La réponse arrive en entier, et non mot par mot ; de l’extérieur, on ne voit donc pas comment le modèle « écrit ». L’égalisation des longueurs est un projet, et non l’état actuel.

## 6. Fournisseur du modèle : environnement confidentiel

{jawna} Ici, à l’intérieur d’une partie du serveur isolée au niveau matériel, le contenu est déchiffré et le modèle le lit.

Aujourd’hui, il s’agit d’un fournisseur externe disposant de serveurs aux États-Unis et au Salvador, auquel notre programme envoie les questions, et du modèle DeepSeek-V4.1-Flash. L’environnement confidentiel est une partie isolée du serveur, qui doit rester fermée même à son administrateur.

- {sprawdzone} Le processeur du serveur fonctionne dans un mode qui isole la mémoire de l’administrateur du serveur (Intel TDX) et, le jour de la vérification, il disposait de tous les correctifs de sécurité reconnus par son fabricant. Vérifié les 2 et 9 novembre avec notre propre programme, à partir de données obtenues auprès du fabricant du processeur.
- {sprawdzone} Le serveur auquel se connecte la passerelle fonctionne avec une image issue d’une version publiée par le fournisseur et n’admet que les programmes d’une liste publiée, sur laquelle le modèle est fixé. Vérifié le 2 novembre et de nouveau après le changement de version, le 9 novembre ; l’image aussi le 10 novembre. Si le fournisseur modifiait l’image ou la liste, la passerelle refuserait l’envoi : c’est ce qu’elle a fait lors des essais de validation, quand nous les avons modifiées dans la certification enregistrée.
- {otwarte} La certification porte sur le serveur auquel la passerelle se connecte, et non sur chaque question. Elle ne relie donc pas une question précise à la machine et aux cartes graphiques qui la calculent.
- {na-slowo} Le modèle calcule sur des cartes graphiques. Le fournisseur les vérifie au démarrage du serveur avec un programme qui fait partie de la version que nous vérifions, mais nous ne voyons pas le résultat de ce contrôle lui-même.
- {na-slowo} Le fournisseur déclare ne pas conserver le contenu des questions et des réponses. Il précise lui-même que la certification ne prouve pas que le programme n’écrira jamais de contenu dans un journal.
- {otwarte} Nous ne savons pas si les données qui circulent entre les cartes graphiques sont chiffrées ([livre blanc, chapitre 5](../whitepaper-suveria.md#s5)).
- {otwarte} D’après la description du fournisseur, le serveur garde en mémoire les débuts des questions pour répondre plus vite, en commun pour tous les clients. Un autre client n’obtiendra pas directement le contenu d’autrui, mais, d’après la vitesse de réponse, il peut tester des hypothèses sur la façon dont commence la question d’un autre.
- {otwarte} Le mode confidentiel ne protège pas contre une personne qui a un accès physique au serveur. En 2025, des chercheurs ont montré comment, avec un tel accès, falsifier une certification à l’aide d’un appareil bon marché : la passerelle la considérerait comme authentique, alors que le contenu ne serait pas protégé.
- {otwarte} Les serveurs se trouvent aux États-Unis et au Salvador, et le service n’a pas encore de région dans l’Union européenne. Ce parcours ne protège pas contre le droit du lieu où se trouvent les serveurs et où opère le fournisseur.

## 7. Réponse et enregistrement

{szyfrowana} La réponse revient par le même chemin. Une fois enregistrée, elle va dans le conteneur chiffré, et la synchronisation ne transfère que des données chiffrées.

- {sprawdzone} Une conversation enregistrée ne peut pas être lue sans la clé : une copie s’ouvre sur un second appareil autorisé et, sans la clé, la lecture est refusée. Vérifié lors des essais de validation des 9 et 10 novembre.
- {otwarte} Une entrée supprimée disparaît aussitôt de l’affichage, mais ses copies chiffrées chez l’opérateur du stockage et dans d’anciennes sauvegardes peuvent subsister. Sans la clé, elles sont illisibles ; avec la clé, elles sont lisibles.
- {otwarte} Les copies du conteneur contiennent la clé de l’appareil : quiconque possède une copie lit donc les conversations. Les copies sur l’ordinateur des agents ne sont protégées que par un verrouillage et l’accès administrateur, et la copie hors de cet ordinateur uniquement par un mot de passe que connaît le fondateur. Les copies conservent aussi les entrées supprimées par la suite.
- {na-slowo} Les copies sont réalisées par des programmes qui ne font que transférer des fichiers et calculer des sommes de contrôle. Il faut nous croire sur parole quand nous disons que personne n’ouvre les copies.

## 8. Ce sur quoi tout repose

{podstawa} Chaque parcours s’appuie sur des éléments que l’on ne peut pas vérifier entièrement et sur un travail que nous n’avons pas encore terminé.

- {na-slowo} La certification du serveur ne vaut que ce que valent l’honnêteté du fabricant du processeur et la sécurité de ses clés.
- {na-slowo} Sur l’ordinateur des agents, nous nous fions sans vérification au logiciel du fabricant de l’ordinateur portable et du processeur qui fonctionne sous le système d’exploitation, ainsi qu’au système Fedora et à ses mises à jour.
- {otwarte} Le code de la Suveria d’essai a été écrit et relu mutuellement par deux modèles d’intelligence numérique. Aucune personne ni aucun audit ne l’a encore examiné.
- {otwarte} Le dépôt de code de Suveria n’est pas encore public ; personne en dehors de la fondation ne peut donc vérifier quel code fonctionne sur l’ordinateur des agents. L’objectif est que chacun puisse compiler le programme lui-même et comparer le résultat avec celui qui fonctionne ([livre blanc, chapitre 3](../whitepaper-suveria.md#s3)).
- {otwarte} L’essai le plus important n’a pas encore eu lieu : des personnes disposant des prérogatives de l’opérateur cherchent dans le système des chaînes de caractères secrètes cachées dans des conversations de test. Si quiconque les trouve, y compris nous, la protection ne fonctionne pas ([livre blanc, chapitre 9](../whitepaper-suveria.md#s9)).

## Ce qu’il faut en retenir

Aujourd’hui, le contenu d’une conversation est lisible à quatre endroits : sur votre appareil, sur l’ordinateur des agents, dans la passerelle et à l’intérieur de l’environnement confidentiel du fournisseur. Entre ces endroits, il est chiffré. Ne parviennent au modèle que la question, la conversation et les notes sélectionnées, et uniquement dans un environnement dont la passerelle a elle-même vérifié la certification.

Aujourd’hui, il faut faire confiance à la fondation pour ne pas lire les conversations enregistrées, au fournisseur pour ne pas enregistrer le contenu, et au fabricant du processeur. La Suveria d’essai ne protège pas contre quiconque prend le contrôle de l’ordinateur des agents, des droits d’administrateur ou d’une copie du conteneur, et ne masque pas quand et combien on converse. Personne d’indépendant n’a encore vérifié le code. C’est pourquoi elle sert uniquement à des contenus sans données personnelles et sans affaires confidentielles.

Nous ne changeons l’état d’un point qu’après vérification, et nous consignons les résultats des essais, y compris ceux qui ont échoué, dans les [registres de la fondation](acta.html). Si vous voyez sur cette carte une faille que nous n’avons pas mentionnée, sélectionnez le passage et utilisez le bouton « J’ai une remarque », ou écrivez à salve@novusignis.org.
