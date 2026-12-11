---
tytul: O percurso de uma mensagem
opis: Mapa do percurso de uma mensagem na Suveria de teste, do seu dispositivo até a resposta salva: onde a conversa pode deixar de ser privada, o que verificamos, o que é preciso aceitar na base da confiança e o que ainda não resolvemos
grupa: suveria
kolejnosc: 2.5
menu: Percurso de uma mensagem
---
# O percurso de uma mensagem

Este mapa mostra por quais lugares passa hoje uma mensagem na Suveria de teste: do dispositivo em que você a escreve, passando pelo modelo que responde, até a resposta ser salva. Em cada lugar, indicamos o que pode fazer a conversa deixar de ser privada e em que situação está cada uma dessas questões.

A Suveria de teste é um protótipo: uma página de conversa local com memória criptografada. Desde 10 de novembro de 2026, ela funciona no computador dos agentes da fundação e só pode ser acessada pela rede doméstica. Apenas uma pessoa a usa, o fundador, e somente para conteúdos sem dados pessoais e sem assuntos confidenciais. É um teste de usabilidade, e não um serviço nem uma versão confidencial; hoje ninguém além do fundador pode usá-la. O percurso pretendido é descrito na página [Privacidade e segurança](suveria-prywatnosc.md) e no [whitepaper da Suveria, capítulo 3](../whitepaper-suveria.md#s3). O registro de resultados do whitepaper está atualizado até 29 de outubro; os testes posteriores são descritos nos [registros da fundação](acta.html).

Cada questão do mapa está em uma de três situações:

- {sprawdzone} Verificamos isso nós mesmos, da forma que indicamos. O resultado vale para o dia e a versão que mencionamos, não para qualquer versão futura, e não substitui uma auditoria independente.
- {na-slowo} Sabemos disso apenas por uma declaração: do provedor, do fabricante ou nossa. É confiança, e não prova; hoje não sabemos verificar isso de fora.
- {otwarte} Neste ponto, a conversa pode deixar de ser privada, e ainda não o protegemos.

No mapa há dois tipos de lugar. Onde o conteúdo é visível, alguém ou algo pode lê-lo. Onde é criptografado, ele circula de uma forma que não pode ser lida sem a chave.

Situação em 12 de novembro de 2026.

{{droga}}

## 1. Seu dispositivo

{jawna} Aqui você escreve a mensagem e lê a resposta, por isso o conteúdo é totalmente visível aqui.

Hoje, é o computador do fundador na rede doméstica. Ele abre a página de conversa no navegador por um túnel, ou seja, uma conexão criptografada com o computador dos agentes.

- {otwarte} Um software malicioso no dispositivo vê o mesmo que você: o texto antes do envio e a resposta na tela. O mesmo vale para extensões do navegador que receberam permissão para ler todas as páginas. Nenhuma proteção mais adiante no percurso resolve isso, e a segurança do dispositivo fica fora do alcance da Suveria.
- {sprawdzone} A página de conversa só mostra os dados depois que se digita o segredo de acesso, ou seja, uma senha longa própria dessa página. O segredo fica na memória da aba aberta e não vai para o endereço, para o histórico nem para os arquivos do navegador. Verificado em 9 de novembro no navegador Firefox, antes do primeiro uso.

## 2. Rede doméstica

{szyfrowana} A mensagem segue até o computador dos agentes por um túnel criptografado; na rede, é possível ver quando e quantos dados circulam, mas não o conteúdo.

- {sprawdzone} O computador dos agentes aceita conexões criptografadas de trabalho remoto (SSH) apenas da rede doméstica e somente com uma chave, ou seja, um arquivo que substitui a senha. Verificado na instalação, em 7 de novembro.
- {otwarte} Para trabalhar diante da tela do computador dos agentes, o fundador ativa por algumas horas uma área de trabalho remota, acessada pela rede doméstica com uma senha. Enquanto ela está ativada, essa senha se torna um segundo caminho até o computador.
- {otwarte} O computador dos agentes divide a rede doméstica com outros dispositivos. Se alguém assumisse o controle de um deles, a única coisa a separá-lo do computador dos agentes seria o firewall, ou seja, um programa nesse computador que rejeita conexões indesejadas.

## 3. Computador dos agentes: página de conversa e memória

{jawna} Aqui funciona a página de conversa. O conteúdo é visível na memória do programa, e a conversa salva fica em um contêiner criptografado.

O computador dos agentes é um notebook da fundação. Nele também trabalham os agentes, ou seja, programas com inteligência digital que executam tarefas da fundação, cada um em uma conta separada. O contêiner é um conjunto criptografado no qual a Suveria de teste guarda notas e conversas. A cada pergunta, o programa acrescenta a data e a hora, então o provedor do modelo conhece o horário desse computador.

- {sprawdzone} Ao modelo chega apenas o que deve chegar: a pergunta com a linha de data e hora, as mensagens anteriores da mesma conversa e as notas que você marcar. Verificamos isso nos [testes de aceitação](acta.html#z-2026-11-09-proby-odbiorowe-suverii) de 9 e 10 de novembro, com dados fictícios e na versão anterior às correções de 11 de novembro: a nota não marcada não estava em nenhuma solicitação preparada para o provedor. A versão com a linha de horário foi verificada por testes na instalação, em 11 de novembro.
- {sprawdzone} O disco do computador é criptografado. Sem senha, só o módulo de segurança embutido no notebook (TPM) o abre, e apenas se as configurações da inicialização segura não tiverem mudado. Verificado em 7 de novembro: após a atualização das chaves da inicialização segura, o módulo se recusou, como deveria, e o disco só foi aberto com a senha.
- {otwarte} Parte dos arquivos com os quais começa a inicialização do sistema não é criptografada nem verificada, e as configurações do hardware (BIOS) não têm senha. Quem tiver o notebook nas mãos pode alterá-los.
- {sprawdzone} As contas dos agentes são separadas umas das outras: não têm privilégios de administrador, e suas pastas só podem ser acessadas pelo proprietário. Verificado em 7 de novembro, antes mesmo da criação das contas da Suveria de teste: em cada conta, a tentativa de usar privilégios de administrador e de gravar na pasta comum foi rejeitada.
- {otwarte} Cada conta nesse computador vê quais programas estão em execução nas outras contas e pode se conectar à página de conversa. Sem o segredo de acesso, não verá os dados, então aqui só ele protege.
- {otwarte} As chaves do contêiner ficam em um arquivo nesse mesmo computador, e ao lado ficam também partes da chave de recuperação de acesso. Quem assumir o controle da conta em que a Suveria de teste funciona, ou dos privilégios de administrador, lerá todas as conversas salvas. O objetivo é que as chaves fiquem exclusivamente nos seus dispositivos ([whitepaper, seção 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} O administrador do computador, ou seja, a fundação, incluindo o fundador, pode tecnicamente ler as conversas salvas. Hoje é preciso confiar na nossa palavra de que não fazemos isso. Os agentes trabalham em contas sem privilégios de administrador. Após a primeira conversa, em 10 de novembro, adotamos a regra de que os agentes não abrem o contêiner nem leem conversas, inclusive ao corrigir falhas.
- {otwarte} Quando o computador está ligado, o disco já está aberto. Quem levar o notebook em funcionamento estará separado das conversas apenas pela tela de login e pelas proteções das conexões remotas.

## 4. Porta de entrada

{jawna} A porta de entrada é um programa nosso nesse mesmo computador. Ela fica entre a página de conversa e o provedor do modelo: verifica o provedor, criptografa a mensagem para ele e calcula o custo. Por isso, vê o conteúdo.

- {sprawdzone} Antes de cada pergunta, a porta de entrada pede ao servidor do provedor um comprovante novo (atestação): uma declaração assinada pelo processador do servidor sobre qual programa exatamente está em execução ali. Ela o compara com valores que nós mesmos fixamos e, se alguma verificação não confere, a pergunta não é enviada. A ordem “primeiro o comprovante, depois a pergunta” foi verificada ao vivo no [primeiro teste do percurso](acta.html#z-2026-11-02-pierwszy-test-drogi), em 2 de novembro, com o programa que depois deu origem à porta de entrada. A recusa da porta de entrada foi verificada nos testes de aceitação: um comprovante gravado, adulterado de seis maneiras, levou à recusa todas as vezes, e a pergunta não foi enviada.
- {otwarte} A cada pergunta, a porta de entrada não verifica se o processador do servidor ainda tem todas as correções de segurança nem se o fabricante revogou certificados. Isso verificamos separadamente, de tempos em tempos (etapa 6).
- {sprawdzone} No comprovante ficam registrados esta conexão específica e um código de uso único que informamos a cada verificação. Por isso, não é possível usar no lugar dele um comprovante antigo ou alheio. Verificado em 2 de novembro com um programa próprio, sem ferramentas do provedor.
- {sprawdzone} Nos registros de eventos dos nossos programas não há conteúdo das conversas. Verificado no teste de aceitação de 10 de novembro, com dados fictícios.
- {otwarte} Não verificamos as gravações automáticas do estado da memória após uma falha, o registro de eventos do sistema nem os relatórios que o sistema envia sobre seu funcionamento. Eles podem conter, por acaso, trechos da conversa.
- {otwarte} Hoje, quem verifica o provedor é a nossa porta de entrada, e não um aplicativo no dispositivo da pessoa que conversa. Essa pessoa teria de acreditar que a porta de entrada faz isso com rigor. O objetivo é que isso seja feito por um aplicativo no seu dispositivo ([whitepaper, capítulo 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Entre a porta de entrada e o provedor, o conteúdo é criptografado até o interior do ambiente confidencial. Mas é possível ver quando e quanto conversamos.

- {sprawdzone} A criptografia só termina dentro do ambiente confidencial do provedor, e não antes, nos servidores dele: a conexão está registrada no comprovante verificado.
- {otwarte} O provedor de internet, o provedor do modelo e qualquer pessoa que observe a rede veem dados sobre a conversa, embora não seu conteúdo: o endereço de rede, o horário, o número e o tamanho das perguntas. O provedor do modelo pode guardá-los. O objetivo é que um intermediário oculte o endereço ([whitepaper, capítulo 3](../whitepaper-suveria.md#s3)); hoje ele não existe.
- {otwarte} A criptografia não oculta o tamanho da pergunta e da resposta, e a partir dele às vezes é possível adivinhar o tema. A resposta chega inteira, e não palavra por palavra, então de fora não se vê como o modelo “escreve”. Igualar os tamanhos é um plano, não a situação atual.

## 6. Provedor do modelo: ambiente confidencial

{jawna} Aqui, dentro de uma parte do servidor isolada por hardware, o conteúdo é descriptografado e o modelo o lê.

Hoje, trata-se de um provedor externo com servidores nos Estados Unidos e em El Salvador, para o qual nosso programa envia as perguntas, e do modelo DeepSeek-V4.1-Flash. O ambiente confidencial é uma parte isolada do servidor que deverá ficar fechada até para o administrador dele.

- {sprawdzone} O processador do servidor trabalha em um modo que isola a memória em relação ao administrador do servidor (Intel TDX) e, no dia da verificação, tinha todas as correções de segurança reconhecidas pelo fabricante. Verificado em 2 e 9 de novembro com um programa próprio, com dados obtidos do fabricante do processador.
- {sprawdzone} O servidor ao qual a porta de entrada se conecta funciona com uma imagem de uma versão publicada pelo provedor e só admite programas de uma lista publicada, na qual o modelo está fixado. Verificado em 2 de novembro e novamente após a troca de versão, em 9 de novembro; a imagem também em 10 de novembro. Se o provedor mudasse a imagem ou a lista, a porta de entrada se recusaria a enviar: foi o que ela fez nos testes de aceitação, quando as alteramos no comprovante gravado.
- {otwarte} O comprovante se refere ao servidor ao qual a porta de entrada se conecta, e não a cada pergunta. Portanto, não vincula uma pergunta específica à máquina e às placas de vídeo que a processam.
- {na-slowo} O modelo faz os cálculos em placas de vídeo. O provedor as verifica na inicialização do servidor com um programa que faz parte da versão que verificamos, mas não vemos o resultado desse controle.
- {na-slowo} O provedor declara que não armazena o conteúdo das perguntas e respostas. Ele próprio ressalta que o comprovante não prova que o programa nunca gravará conteúdo em um registro de eventos.
- {otwarte} Não sabemos se os dados que circulam entre as placas de vídeo são criptografados ([whitepaper, capítulo 5](../whitepaper-suveria.md#s5)).
- {otwarte} Segundo a descrição do provedor, o servidor guarda os inícios das perguntas para responder mais rápido, de forma compartilhada entre todos os clientes. Outro cliente não receberá o conteúdo alheio diretamente, mas, pela velocidade da resposta, pode testar suposições sobre como começa a pergunta de outra pessoa.
- {otwarte} O modo confidencial não protege contra alguém que tenha acesso físico ao servidor. Em 2025, pesquisadores mostraram como, com esse acesso, falsificar um comprovante com um dispositivo barato: a porta de entrada o consideraria verdadeiro, embora o conteúdo não estivesse protegido.
- {otwarte} Os servidores ficam nos Estados Unidos e em El Salvador, e o serviço ainda não tem uma região na União Europeia. Este percurso não protege contra a lei do lugar onde os servidores estão e onde o provedor atua.

## 7. Resposta e armazenamento

{szyfrowana} A resposta volta pelo mesmo caminho. Quando salva, vai para o contêiner criptografado, e a sincronização transfere apenas dados criptografados.

- {sprawdzone} Uma conversa salva não pode ser lida sem a chave: uma cópia se abre em um segundo dispositivo autorizado e, sem a chave, a leitura é recusada. Verificado nos testes de aceitação de 9 e 10 de novembro.
- {otwarte} Uma entrada excluída some da tela imediatamente, mas suas cópias criptografadas no operador do armazenamento e em backups antigos podem permanecer. Sem a chave, são ilegíveis; com a chave, podem ser lidas.
- {otwarte} As cópias do contêiner contêm a chave do dispositivo, então quem tiver uma cópia lê as conversas. As cópias no computador dos agentes são protegidas apenas por um bloqueio e pelo acesso de administrador, e a cópia fora dele apenas por uma senha que o fundador conhece. Nas cópias também ficam entradas excluídas depois.
- {na-slowo} As cópias são feitas por programas que apenas transferem arquivos e calculam somas de verificação. É preciso confiar na nossa palavra de que ninguém abre as cópias.

## 8. Em que tudo isso se apoia

{podstawa} Todo percurso se apoia em coisas que não podem ser totalmente verificadas e em um trabalho que ainda não terminamos.

- {na-slowo} O comprovante do servidor vale tanto quanto a honestidade do fabricante do processador e a segurança das chaves dele.
- {na-slowo} No computador dos agentes, aceitamos na base da confiança o software do fabricante do notebook e do processador que funciona abaixo do sistema operacional, além do sistema Fedora e de suas atualizações.
- {otwarte} O código da Suveria de teste foi escrito por dois modelos de inteligência digital, que também leram o trabalho um do outro. Ainda não foi revisado por nenhuma pessoa nem por uma auditoria.
- {otwarte} O repositório da Suveria ainda não é público, então ninguém de fora da fundação pode verificar qual código está em execução no computador dos agentes. O objetivo é que qualquer pessoa possa compilar o programa por conta própria e comparar o resultado com o que está em execução ([whitepaper, capítulo 3](../whitepaper-suveria.md#s3)).
- {otwarte} Ainda não foi realizado o teste mais importante: pessoas com permissões de operador procuram no sistema sequências secretas de caracteres escondidas em conversas de teste. Se qualquer pessoa as encontrar, inclusive nós, a proteção não funciona ([whitepaper, capítulo 9](../whitepaper-suveria.md#s9)).

## O que isso significa

Hoje, o conteúdo da conversa pode ser lido em quatro lugares: no seu dispositivo, no computador dos agentes, na porta de entrada e dentro do ambiente confidencial do provedor. No caminho entre eles, é criptografado. Ao modelo chegam apenas a pergunta, a conversa e as notas marcadas, e só para um ambiente cujo comprovante a própria porta de entrada verificou.

Hoje é preciso confiar que a fundação não lê as conversas salvas, que o provedor não guarda o conteúdo, e confiar no fabricante do processador. A Suveria de teste não protege contra quem assumir o controle do computador dos agentes, dos privilégios de administrador ou de uma cópia do contêiner, e não oculta quando e quanto se conversa. Ninguém independente verificou o código ainda. Por isso, ela serve exclusivamente para conteúdos sem dados pessoais e sem assuntos confidenciais.

Só mudamos a situação de uma questão depois de verificá-la, e registramos os resultados dos testes, inclusive dos que falharam, nos [registros da fundação](acta.html). Se você vir neste mapa uma brecha que não listamos, selecione o trecho e use o botão “Tenho uma observação” ou escreva para salve@novusignis.org.
