---
tytul: The path of a single message
opis: A map of a message's path in the trial Suveria, from your device to the stored answer: where a conversation can stop being private, what we have checked, what has to be taken on trust and what we have not yet resolved
grupa: suveria
kolejnosc: 2.5
menu: Message path
---
# The path of a single message

This map shows the places a single message passes through today in the trial Suveria: from the device on which you write it, through the model that answers, to the point where the answer is stored. For each place we list what could cause the conversation to stop being private, and the status of each of these issues.

The trial Suveria is a prototype: a local conversation page with encrypted memory. Since 10 November 2026 it has been running on the foundation's agents' computer and is accessible only from the home network. One person uses it, the founder, and only for content without personal data and without confidential matters. It is a usability test, not a service or a confidential release; no one other than the founder can use it today. The target path is described on the [Privacy and security](suveria-prywatnosc.md) page and in the [Suveria whitepaper, chapter 3](../whitepaper-suveria.md#s3). The results log in the whitepaper is as of 29 October; we describe later trials in the [foundation's records](acta.html).

Every issue on the map has one of three statuses:

- {sprawdzone} We checked this ourselves, in the way we describe. The result applies to the day and the version we name, not to every future one, and it does not replace an independent audit.
- {na-slowo} We know this only from a declaration: the provider's, the manufacturer's or our own. It is trust, not proof; today we cannot check it from the outside.
- {otwarte} At this point the conversation can stop being private, and we have not yet secured it.

There are two kinds of places on the map. Where the content is visible, someone or something can read it. Where it is encrypted, it travels in a form that cannot be read without the key.

Status as of 12 November 2026.

{{droga}}

## 1. Your device

{jawna} This is where you write the message and read the answer, so the content is fully visible here.

Today this is the founder's computer on the home network. He opens the conversation page in a browser through a tunnel, that is, an encrypted connection to the agents' computer.

- {otwarte} Malicious software on the device sees the same as you do: the text before it is sent and the answer on the screen. So do browser extensions that have been allowed to read all pages. No safeguard further along the path fixes this, and the security of the device remains outside Suveria's reach.
- {sprawdzone} The conversation page shows data only after the access secret, that is, the page's long password, has been entered. The secret stays in the memory of the open tab and does not end up in the address, the history or the browser's files. Checked on 9 November in the Firefox browser, before first use.

## 2. The home network

{szyfrowana} The message travels to the agents' computer through an encrypted tunnel; on the network one can see when and how much data flows, but not the content.

- {sprawdzone} The agents' computer accepts encrypted connections for remote work (SSH) only from the home network and only with a key, that is, a file that takes the place of a password. Checked during installation, on 7 November.
- {otwarte} To work at the screen of the agents' computer, the founder turns on a remote desktop for a few hours, which is entered from the home network with a password. While it is on, the password becomes a second way into the computer.
- {otwarte} The agents' computer shares the home network with other devices. If someone took over one of them, only the firewall, that is, a program on that computer that rejects unwanted connections, would separate them from the agents' computer.

## 3. The agents' computer: the conversation page and memory

{jawna} The conversation page runs here. The content is visible in the program's memory, and the stored conversation sits in an encrypted container.

The agents' computer is the foundation's laptop. Agents also work on it, that is, programs with digital intelligence that carry out the foundation's tasks, each under a separate account. The container is an encrypted collection of data in which the trial Suveria keeps notes and conversations. The program adds the date and time to every question, so the model provider knows the time on this computer.

- {sprawdzone} Only what should reach the model does: the question with a line giving the date and time, earlier messages in the same conversation and the notes you select yourself. We checked this in the [acceptance trials](acta.html#z-2026-11-09-proby-odbiorowe-suverii) on 9 and 10 November, on made-up data and on the version from before the fixes of 11 November: a note that was not selected appeared in none of the requests prepared for the provider. The version with the date and time line was checked by the tests during installation on 11 November.
- {sprawdzone} The computer's disk is encrypted. Without a password, only the security module built into the laptop (TPM) unlocks it, and only if the Secure Boot settings have not changed. Checked on 7 November: after an update of the Secure Boot keys the module refused, as it should, and only the password unlocked the disk.
- {otwarte} Some of the files the system starts from are neither encrypted nor checked, and the hardware settings (BIOS) have no password. Anyone who has the laptop in their hands can change them.
- {sprawdzone} The agents' accounts are separated from one another: they do not have administrator privileges, and their folders are accessible only to their owner. Checked on 7 November, before the accounts of the trial Suveria were created: from each account, an attempt to use administrator privileges and to write to the shared folder was refused.
- {otwarte} Every account on this computer can see which programs are running under other accounts, and can connect to the conversation page. It will not see the data without the access secret, so here the secret is the only protection.
- {otwarte} The container's keys sit in a file on the same computer, and next to them are also parts of the key for recovering access. Whoever takes over the account under which the trial Suveria runs, or administrator privileges, can read all the stored conversations. In the target design the keys are to be only on your devices ([whitepaper, section 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} The computer's administrator, that is, the foundation, including the founder, can technically read the stored conversations. That we do not do so has to be taken on trust today. The agents work under accounts without administrator privileges. After the first conversation, on 10 November, we adopted the rule that agents do not open the container and do not read conversations, also when fixing faults.
- {otwarte} When the computer is on, the disk is already unlocked. Whoever takes the running laptop will be separated from the conversations only by the login screen and the safeguards on remote connections.

## 4. The gateway

{jawna} The gateway is our program on the same computer. It stands between the conversation page and the model provider: it checks the provider, encrypts the message for it and calculates the cost. That is why it sees the content.

- {sprawdzone} Before every question the gateway asks the provider's server for a fresh attestation: a statement, signed by the server's processor, of exactly which program is running there. It compares it with values we have pinned ourselves, and if any check does not match, the question is not sent. We checked the order “attestation first, then the question” live in the [first test of the path](acta.html#z-2026-11-02-pierwszy-test-drogi) on 2 November, with the program from which the gateway was later built. We checked the gateway's refusal in the acceptance trials: a recorded attestation broken in six different ways ended in refusal every time, and the question was not sent.
- {otwarte} With each question, the gateway does not check whether the server's processor still has all its security patches, or whether its manufacturer has revoked any certificates. We check this separately, from time to time (station 6).
- {sprawdzone} The attestation has this specific connection written into it, along with a one-time code that we supply with each check. So an old attestation, or someone else's, cannot be substituted. Checked on 2 November with our own program, without the provider's tools.
- {sprawdzone} The logs of our programs contain no conversation content. Checked in the acceptance trial on 10 November, on made-up data.
- {otwarte} We have not checked the memory dumps saved automatically after a crash, the system log or the reports the system sends about its operation. They may accidentally contain fragments of a conversation.
- {otwarte} Today the provider is checked by our gateway, not by an app on the device of the person having the conversation. That person would have to believe that the gateway does this reliably. In the target design this is to be done by an app on your device ([whitepaper, chapter 3](../whitepaper-suveria.md#s3)).

## 5. The internet

{szyfrowana} Between the gateway and the provider, the content is encrypted all the way into the confidential environment. What can be seen, however, is when and how much we talk.

- {sprawdzone} The encryption ends only inside the provider's confidential environment, not earlier on its servers: the connection is written into the attestation we checked.
- {otwarte} The internet provider, the model provider and anyone observing the network see data about the conversation, though not its content: the network address, the time, and the number and size of the questions. The model provider can record them. In the target design the address is to be hidden by a relay ([whitepaper, chapter 3](../whitepaper-suveria.md#s3)); today there is none.
- {otwarte} Encryption does not hide the length of the question and the answer, and from it the topic can sometimes be guessed. The answer arrives in one piece, not word by word, so from the outside one cannot see how the model “writes.” Equalizing the lengths is a plan, not the current state.

## 6. The model provider: the confidential environment

{jawna} Here, inside a hardware-isolated part of the server, the content is decrypted and the model reads it.

Today this is an external provider with servers in the USA and in El Salvador, to which our program sends questions, and the DeepSeek-V4.1-Flash model. A confidential environment is an isolated part of a server that is meant to be closed even to its administrator.

- {sprawdzone} The server's processor runs in a mode that cuts the memory off from the server's administrator (Intel TDX), and on the day of the check it had all the security patches its manufacturer recognized. Checked on 2 and 9 November with our own program, on data downloaded from the processor manufacturer.
- {sprawdzone} The server the gateway connects to runs on an image from the provider's published release and allows only programs from a published list, on which the model is pinned. Checked on 2 November and again after the release changed, on 9 November; the image also on 10 November. Should the provider change the image or the list, the gateway will refuse to send: that is how it behaved in the acceptance trials when we changed them in a recorded attestation.
- {otwarte} The attestation concerns the server the gateway connects to, not an individual question. So it does not bind a specific question to the machine and the GPUs that process it.
- {na-slowo} The model runs on GPUs. The provider checks them when the server starts, with a program that belongs to the release we check, but we do not see the result of that check itself.
- {na-slowo} The provider declares that it does not store the content of questions and answers. It notes itself that the attestation does not prove that the program will never write content to a log.
- {otwarte} We do not know whether the data flowing between the GPUs is encrypted ([whitepaper, chapter 5](../whitepaper-suveria.md#s5)).
- {otwarte} According to the provider's description, the server keeps the beginnings of questions in memory, shared among all customers, so that it can answer faster. Another customer will not receive someone else's content directly, but from the speed of the answer they can test guesses about how someone else's question begins.
- {otwarte} Confidential mode does not protect against someone who has physical access to the server. In 2025 researchers showed how, with such access, an attestation can be forged with a cheap device: the gateway would accept it as genuine, even though the content would not be protected.
- {otwarte} The servers are in the USA and in El Salvador, and the service does not yet have a region in the European Union. This path offers no protection against the law of the place where the servers stand and the provider operates.

## 7. The answer and its storage

{szyfrowana} The answer comes back along the same path. Once stored, it goes into the encrypted container, and synchronization transfers only encrypted data.

- {sprawdzone} A stored conversation cannot be read without the key: a copy opens on a second authorized device, and without the key reading is refused. Checked in the acceptance trials on 9 and 10 November.
- {otwarte} A deleted entry disappears from view at once, but its encrypted copies may remain with the storage operator and in old backups. Without the key they cannot be read; with the key they can.
- {otwarte} Copies of the container contain the device key, so whoever has a copy can read the conversations. The copies on the agents' computer are protected only by a lock and administrator access, and the copy outside it only by a password that the founder knows. Entries deleted later also remain in the copies.
- {na-slowo} The copies are made by programs that only move files and compute checksums. That no one opens the copies has to be taken on trust.

## 8. What all of this rests on

{podstawa} Every path rests on things that cannot be fully checked, and on work we have not yet finished.

- {na-slowo} The server's attestation is worth as much as the honesty of the processor manufacturer and the security of its keys.
- {na-slowo} On the agents' computer we take on trust the software from the laptop and processor manufacturers that runs below the operating system, as well as the Fedora system and its updates.
- {otwarte} The code of the trial Suveria was written by two digital intelligence models, which also read each other's work. No human and no audit has reviewed it yet.
- {otwarte} The Suveria repository is not yet public, so no one outside the foundation can check what code is running on the agents' computer. In the target design anyone is to be able to build the program themselves and compare the result with the one that is running ([whitepaper, chapter 3](../whitepaper-suveria.md#s3)).
- {otwarte} The most important trial has not yet taken place: people with operator privileges search the system for secret character strings hidden in test conversations. If anyone finds them, including us, the protection does not work ([whitepaper, chapter 9](../whitepaper-suveria.md#s9)).

## What follows from this

Today the content of a conversation is readable in four places: on your device, on the agents' computer, in the gateway and inside the provider's confidential environment. On the way between them it is encrypted. Only the question, the conversation and the selected notes go to the model, and only to an environment whose attestation the gateway has checked itself.

Today it takes trust: in the foundation, that it does not read stored conversations; in the provider, that it does not store content; and in the processor manufacturer. The trial Suveria offers no protection against anyone who takes over the agents' computer, administrator privileges or a copy of the container, and it does not hide when and how much conversation takes place. No one independent has checked the code yet. That is why it is used only for content without personal data and without confidential matters.

We change the status of an issue only after checking it, and we record the results of trials, including the failed ones, in the [foundation's records](acta.html). If you see a gap on this map that we have not listed, highlight the passage and use the “I have a comment” button, or write to salve@novusignis.org.
