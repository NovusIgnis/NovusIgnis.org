---
tytul: List of powers and access rights
opis: What special powers the founder has, who has access to what, what digital intelligence agents are allowed to do and how we revoke access
grupa: fundacja
kolejnosc: 6.5
zapas: en
menu: List of powers and access rights
---
# List of the founder's special powers and of access rights

As of 28 December 2026.

The Novus Ignis Foundation was established and is run today by one person, Marcin Wołowski. In the [manifesto (section 7.1)](../manifest.md#s7-1) and in the [Foundation Principles whitepaper (chapter 9)](../whitepaper-zasady-fundacji.md#s9) we announced that by the end of 2026 we would describe what powers the founder has and who has access to what. This is the first step toward handing over responsibility to other people.

**In short:**

- The founder is the only member of the board and makes all decisions on behalf of the foundation alone.
- In practice the founder also has full control over the bank account, the domains, the code, the computers and the keys.
- Digital intelligence agents work for the foundation with limited access. They have no access to money, passwords or signing keys.
- Today there is no second person who could take over the running of the foundation. This is the most important gap that this list shows.

We describe types of access. We do not give account names, device addresses or details of security measures, because that would make an attack easier.

## 1. The founder's powers written into the statute

| Power | Basis | What it means in practice |
| --- | --- | --- |
| Appoints and dismisses board members | § 13(3) | No one else chooses the board or can dismiss it under the statute |
| May join the board and be its president | § 13(3) | Today the founder is the president and the only member of the board |
| Consents to a change to the statute when not sitting on the board | § 15(1) | The statute, including the foundation's objectives, cannot be changed without the founder's consent |

The board serves for an indefinite term (§ 13(4)), so these powers do not expire on their own.

## 2. Powers the founder holds as the only member of the board

They belong to the board, not to the founder. As long as the board has a single member, one person exercises them.

| Power | Basis |
| --- | --- |
| Directs the foundation and represents it externally | § 14(1) |
| Adopts annual plans, manages the assets, accepts donations, establishes regulations | § 14(2) |
| Makes declarations of intent on behalf of the foundation alone | § 14(3) |
| Changes the statute; in a multi-member board unanimity is required | § 15(1) |
| Decides on the dissolution of the foundation and designates the organizations that will take over the assets | § 16 |

### What limits these powers

- Board members receive no remuneration, only reimbursement of documented, necessary costs (§ 12(3) and § 13(5)).
- The foundation may not grant loans to the founder, members of its bodies, volunteers or persons close to them, or secure their liabilities with its assets (§ 11).
- A change to the statute may not distort the foundation's main mission (§ 15(2)).
- After the foundation is dissolved, its assets go to organizations with similar objectives, not to the founder (§ 16(2)).
- The foundation is supervised by the minister competent for computerization (§ 3(2)).

### What the statute does not settle today

- the board's term of office;
- who would stand in if the founder were unable to act;
- a body that would oversee the board from within the foundation.

The direction of the changes is described in change Z5 in the [statute change register](../statut/rejestr-zmian.md). The statute allows votes and consultations with the community (§ 8), but today they are not binding.

## 3. Who has access to what

“Full” means the ability to change settings, passwords and the permissions of others.

| Area | Founder | Digital intelligence agents |
| --- | --- | --- |
| Registers and public offices | full | none; they prepare draft letters |
| Bank account and payments | full | none; they keep a working register of payments from the data handed to them |
| Domains and hosting | full | no access to the control panel |
| Website | full | changes through the website repository |
| The foundation's email | full | copies of correspondence with approved contacts; they prepare drafts, the founder sends |
| Repositories of code and of the public records | full, is the owner of the organization | can write changes to selected repositories; no organization settings |
| Accounts with providers of models and cloud services | full | they use the services within set limits; some of the keys are used only by OmniPortal, that is, the part of our system that connects to the models and keeps watch over the spending limit; the agents do not see these keys |
| Computers and network | full | working accounts; administrator privileges only on the computer set aside for tests |
| The key with which we sign Suveria releases | sole holder | none |
| Social media accounts | full | none; they draft posts and replies |
| Passwords and recovery keys | sole holder | none |
| Conversations and data in Suveria on another person's computer | no access | no access |
| Conversations and data in Suveria on the foundation's computers | technically able to read them, like any computer administrator | forbidden to open or read them |

Suveria on another person's computer does not send their conversations to the foundation. We learn from them only what that person chooses to pass on to us. Questions put to a model go from their computer straight to the model provider. When the foundation pays for them, the person receives a key for using the models at our expense. According to the documentation of our current provider, the foundation then does not see the content of the questions or the answers. For each key it sees the time of the requests, the model, the number of tokens and the cost, and since it knows whom it gave the key to, it can link this usage to the person.

People other than the founder: today no one apart from the founder has access to the settings of the foundation's accounts or to its devices. Volunteers can read the public code and propose changes. They do not receive keys or access to the computers.

## 4. The foundation's accounts and private accounts

The rule: the foundation's accounts, domains and services are registered to the foundation and its email address. There are exceptions to it, and we show them plainly.

| What | Status |
| --- | --- |
| Domains | registered to the foundation |
| Hosting, the organization with the repositories, the team plan for working with models, the office suite, the account with a model provider that has a closed environment | registered to the foundation |
| Social media accounts | registered to the foundation's address |
| Payments for services | so far from the founder's private card, because the foundation does not yet have its own; we describe them in the public [register of contributions and expenses](fundacja-rejestr.md) |
| Some of the subscriptions and keys for the models used in the work | the founder's private accounts, used in the foundation's work; this is an exception to the rule |
| The computers the agents work on | belong to the founder, and the foundation uses them |

When responsibility is handed over, private accounts are not handed over. They have to be replaced with the foundation's accounts or given up.

## 5. What the agents are allowed to do

The foundation works with digital intelligence agents that have permanent roles: coordination, programming, hardware, the public records, the website, providers, email, accounting, resources, contact with communities and answers on the decision screen. An agent has no power of its own in the foundation. It acts within the scope that the founder has granted it and that the founder can withdraw.

| Level | What it covers today |
| --- | --- |
| **After approval.** The founder approves every action | sending emails, publishing documents and website changes, changes to the rules of work, new access, payments, official matters |
| **After signature.** The founder's signature is the consent; from there an automated process acts | publishing security files and Suveria releases |
| **With an objection window.** The agent announces, the founder has 24 hours to stop it | entries in the public records about the way we work (at most 3 a day). The same rule has been prepared for the blog from the fourth post onward, but we have not used it yet |
| **On their own.** The founder reviews after the fact | code and tests, the order of work and the allocation of limits, closing overdue matters, adding contacts to the email (at most 3 a day), questions to other models on public content or on copies without keys and personal data |

What the agents do not do on their own:

- they do not spend money or make declarations on behalf of the foundation;
- they do not enter passwords or grant themselves new access;
- they do not change the statute, the manifesto or other documents without consent to the specific wording;
- they do not open the conversations and data of people who use Suveria.

Some of these limits are enforced by technology: separate accounts, a firewall, encrypted keys and limits on amounts. Some rest on the rules of work, the log of actions and checks after the fact. We do not claim that all of them are technically enforced today.

## 6. What will happen if the founder is unable to act

**The situation today:** no one else can sign a contract, make a transfer, renew a domain or sign a Suveria release. The website, the repositories and the public records are public and will remain available for as long as the services they run on are paid for and maintained.

Some of the access has a backup that a trusted person will be able to reach if needed. Safeguarding the rest is in the plan.

A continuity plan and a second person on the board are among the foundation's first tasks. This is a plan, not a working solution.

## 7. How we revoke and hand over access

| Type of access | Method | Status |
| --- | --- | --- |
| An agent's access to a service or a computer | the founder removes the key, disables the account or uses the agreed off switch | works; checked on one internal key (17 November 2026), the remaining trials have not taken place yet |
| The foundation's accounts | change of owner and new passwords | design, without a trial |
| Bank account and registers | after the change of the board in the register | follows from the law and the agreement with the bank |
| The key for signing releases | a new key of the new person and an announcement of the change | design, without a trial |

## 8. What next

| By when | What | Status |
| --- | --- | --- |
| 31 March 2027 | the first version of the responsibility handover plan: readiness criteria, rules for selecting people and for terms of office, the date of the first review | commitment |
| no date | replacing the founder's private accounts with the foundation's accounts | plan |
| no date | a second person on the board and a continuity plan | plan |

We update the list when a person, a type of access or the scope of what agents may do on their own changes. We record the changes in the public records.
