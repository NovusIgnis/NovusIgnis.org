---
tytul: El recorrido de un mensaje
opis: Mapa del recorrido de un mensaje en la Suveria de prueba, desde tu dispositivo hasta la respuesta guardada: dónde puede dejar de ser privada la conversación, qué hemos comprobado, qué hay que aceptar bajo palabra y qué aún no hemos resuelto
grupa: suveria
kolejnosc: 2.5
menu: Recorrido de un mensaje
---
# El recorrido de un mensaje

Este mapa muestra por qué lugares pasa hoy un mensaje en la Suveria de prueba: desde el dispositivo en el que lo escribes, pasando por el modelo que responde, hasta que se guarda la respuesta. En cada lugar indicamos qué puede hacer que la conversación deje de ser privada y en qué estado está cada una de esas cuestiones.

La Suveria de prueba es un prototipo: una página de conversación local con memoria cifrada. Desde el 10 de noviembre de 2026 funciona en la computadora de los agentes de la fundación y solo es accesible desde la red doméstica. La usa una sola persona, el fundador, y solo para contenidos sin datos personales y sin asuntos confidenciales. Es una prueba de usabilidad, no un servicio ni una versión confidencial; hoy nadie más que el fundador puede usarla. El recorrido previsto lo describen la página [Privacidad y seguridad](suveria-prywatnosc.md) y el [whitepaper de Suveria, capítulo 3](../whitepaper-suveria.md#s3). El registro de resultados del whitepaper refleja el estado al 29 de octubre; las pruebas posteriores las describimos en el [archivo de la fundación](acta.html).

Cada cuestión del mapa tiene uno de estos tres estados:

- {sprawdzone} Lo hemos comprobado nosotros mismos, de la forma que indicamos. El resultado se refiere al día y a la versión que mencionamos, no a cualquier versión futura, y no sustituye una auditoría independiente.
- {na-slowo} Solo lo sabemos por una declaración: del proveedor, del fabricante o nuestra. Es confianza, no una prueba; hoy no sabemos cómo comprobarlo desde fuera.
- {otwarte} En este punto la conversación puede dejar de ser privada, y aún no lo hemos protegido.

En el mapa hay dos tipos de lugares. Donde el contenido es visible, alguien o algo puede leerlo. Donde está cifrado, viaja en una forma que no se puede leer sin la clave.

Estado al 12 de noviembre de 2026.

{{droga}}

## 1. Tu dispositivo

{jawna} Aquí escribes el mensaje y lees la respuesta, así que aquí el contenido es completamente visible.

Hoy es la computadora del fundador, en la red doméstica. Él abre la página de conversación en el navegador a través de un túnel, es decir, una conexión cifrada con la computadora de los agentes.

- {otwarte} Un programa malicioso en el dispositivo ve lo mismo que tú: el texto antes de enviarlo y la respuesta en la pantalla. Lo mismo ocurre con las extensiones del navegador a las que se ha permitido leer todas las páginas. Ninguna protección más adelante en el recorrido lo remedia, y la seguridad del dispositivo queda fuera del alcance de Suveria.
- {sprawdzone} La página de conversación muestra los datos solo después de introducir el secreto de acceso, es decir, una contraseña larga propia de esta página. El secreto se queda en la memoria de la pestaña abierta y no llega a la dirección, al historial ni a los archivos del navegador. Comprobado el 9 de noviembre en el navegador Firefox, antes del primer uso.

## 2. Red doméstica

{szyfrowana} El mensaje viaja a la computadora de los agentes por un túnel cifrado; en la red se ve cuándo y cuántos datos circulan, pero no el contenido.

- {sprawdzone} La computadora de los agentes acepta conexiones cifradas para el trabajo remoto (SSH) solo desde la red doméstica y solo con una clave, es decir, un archivo que sustituye a la contraseña. Comprobado durante la instalación, el 7 de noviembre.
- {otwarte} Para trabajar ante la pantalla de la computadora de los agentes, el fundador activa durante unas horas un escritorio remoto, al que se accede desde la red doméstica con una contraseña. Mientras está activado, esa contraseña se convierte en una segunda vía de acceso a la computadora.
- {otwarte} La computadora de los agentes comparte la red doméstica con otros dispositivos. Si alguien se hiciera con uno de ellos, de la computadora de los agentes solo lo separaría el cortafuegos, es decir, un programa de esa computadora que rechaza las conexiones no deseadas.

## 3. Computadora de los agentes: página de conversación y memoria

{jawna} Aquí funciona la página de conversación. El contenido es visible en la memoria del programa, y la conversación guardada está en un contenedor cifrado.

La computadora de los agentes es una computadora portátil de la fundación. En ella trabajan también los agentes, es decir, programas con inteligencia digital que realizan tareas de la fundación, cada uno en una cuenta propia. El contenedor es un conjunto cifrado en el que la Suveria de prueba guarda notas y conversaciones. A cada pregunta el programa le añade la fecha y la hora, así que el proveedor del modelo conoce la hora de esta computadora.

- {sprawdzone} Al modelo solo llega lo que debe llegar: la pregunta con la línea de fecha y hora, los mensajes anteriores de la misma conversación y las notas que marques tú. Lo comprobamos en las [pruebas de aceptación](acta.html#z-2026-11-09-proby-odbiorowe-suverii) del 9 y el 10 de noviembre, con datos inventados y en la versión anterior a las correcciones del 11 de noviembre: la nota no marcada no aparecía en ninguna solicitud preparada para el proveedor. La versión con la línea de hora se comprobó con pruebas durante la instalación, el 11 de noviembre.
- {sprawdzone} El disco de la computadora está cifrado. Sin contraseña solo lo abre el módulo de seguridad integrado en la computadora portátil (TPM), y solo si la configuración del arranque seguro no ha cambiado. Comprobado el 7 de noviembre: tras actualizar las claves del arranque seguro, el módulo se negó, como debía, y el disco solo se abrió con la contraseña.
- {otwarte} Una parte de los archivos con los que empieza el arranque del sistema no está cifrada ni se verifica, y la configuración del hardware (BIOS) no tiene contraseña. Quien tenga la computadora portátil en sus manos puede cambiarlos.
- {sprawdzone} Las cuentas de los agentes están separadas entre sí: no tienen privilegios de administrador y sus carpetas solo son accesibles para su propietario. Comprobado el 7 de noviembre, antes incluso de crear las cuentas de la Suveria de prueba: desde cada cuenta se rechazó el intento de usar privilegios de administrador y de escribir en la carpeta común.
- {otwarte} Cada cuenta de esta computadora ve qué programas funcionan en otras cuentas y puede conectarse a la página de conversación. Sin el secreto de acceso no verá los datos, así que aquí solo protege él.
- {otwarte} Las claves del contenedor están en un archivo en esta misma computadora, y al lado están también partes de la clave para recuperar el acceso. Quien se haga con la cuenta en la que funciona la Suveria de prueba, o con los privilegios de administrador, leerá todas las conversaciones guardadas. El objetivo es que las claves estén solo en tus dispositivos ([whitepaper, apartado 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} El administrador de la computadora, es decir, la fundación, incluido el fundador, puede técnicamente leer las conversaciones guardadas. Que no lo hacemos hay que aceptarlo hoy bajo palabra. Los agentes trabajan en cuentas sin privilegios de administrador. Tras la primera conversación, el 10 de noviembre, adoptamos la regla de que los agentes no abren el contenedor ni leen las conversaciones, tampoco al reparar averías.
- {otwarte} Cuando la computadora está encendida, el disco ya está abierto. Quien se lleve la computadora portátil en funcionamiento estará separado de las conversaciones solo por la pantalla de inicio de sesión y las protecciones de las conexiones remotas.

## 4. Pasarela

{jawna} La pasarela es nuestro programa en esa misma computadora. Está entre la página de conversación y el proveedor del modelo: comprueba al proveedor, cifra el mensaje para él y calcula el costo. Por eso ve el contenido.

- {sprawdzone} Antes de cada pregunta, la pasarela pide al servidor del proveedor una confirmación reciente (atestación): una constancia firmada por el procesador del servidor de qué programa exactamente funciona allí. La compara con valores que hemos fijado nosotros mismos y, si alguna comprobación no coincide, la pregunta no sale. El orden «primero la confirmación, luego la pregunta» lo comprobamos en directo en la [primera prueba del recorrido](acta.html#z-2026-11-02-pierwszy-test-drogi), el 2 de noviembre, con el programa del que después surgió la pasarela. La negativa de la pasarela la comprobamos en las pruebas de aceptación: una confirmación grabada, alterada de seis maneras, terminó cada vez en una negativa, y la pregunta no salió.
- {otwarte} En cada pregunta, la pasarela no comprueba si el procesador del servidor sigue teniendo todos los parches de seguridad ni si su fabricante ha revocado certificados. Eso lo comprobamos aparte, de vez en cuando (etapa 6).
- {sprawdzone} En la confirmación quedan inscritos esta conexión concreta y un código de un solo uso que damos en cada comprobación. Por eso no se puede colar una confirmación antigua ni ajena. Comprobado el 2 de noviembre con un programa propio, sin herramientas del proveedor.
- {sprawdzone} En los registros de nuestros programas no hay contenido de las conversaciones. Comprobado en la prueba de aceptación del 10 de noviembre, con datos inventados.
- {otwarte} No hemos revisado las copias automáticas del estado de la memoria tras un fallo, el registro del sistema ni los informes que el sistema envía sobre su funcionamiento. Pueden contener por accidente fragmentos de la conversación.
- {otwarte} Hoy al proveedor lo comprueba nuestra pasarela, no una aplicación en el dispositivo de la persona que conversa. Esa persona tendría que creer que la pasarela lo hace con rigor. El objetivo es que lo haga una aplicación en tu dispositivo ([whitepaper, capítulo 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Entre la pasarela y el proveedor, el contenido está cifrado hasta el interior del entorno confidencial. Sin embargo, se ve cuándo y cuánto conversamos.

- {sprawdzone} El cifrado termina solo dentro del entorno confidencial del proveedor, y no antes en sus servidores: la conexión está inscrita en la confirmación comprobada.
- {otwarte} El proveedor de internet, el proveedor del modelo y cualquiera que observe la red ven datos sobre la conversación, aunque no su contenido: la dirección de red, la hora, el número y el tamaño de las preguntas. El proveedor del modelo puede guardarlos. El objetivo es que un intermediario oculte la dirección ([whitepaper, capítulo 3](../whitepaper-suveria.md#s3)); hoy no lo hay.
- {otwarte} El cifrado no oculta la longitud de la pregunta y de la respuesta, y a partir de ella a veces se puede adivinar el tema. La respuesta llega completa, no palabra por palabra, así que desde fuera no se ve cómo «escribe» el modelo. Igualar las longitudes es un plan, no el estado actual.

## 6. Proveedor del modelo: entorno confidencial

{jawna} Aquí, dentro de una parte del servidor aislada por hardware, el contenido se descifra y lo lee el modelo.

Hoy se trata de un proveedor externo con servidores en Estados Unidos y El Salvador, al que nuestro programa envía las preguntas, y del modelo DeepSeek-V4.1-Flash. El entorno confidencial es una parte aislada del servidor que ha de estar cerrada incluso para quien lo administra.

- {sprawdzone} El procesador del servidor trabaja en un modo que aísla la memoria de quien administra el servidor (Intel TDX), y el día de la comprobación tenía todos los parches de seguridad que su fabricante reconocía. Comprobado el 2 y el 9 de noviembre con un programa propio, con datos obtenidos del fabricante del procesador.
- {sprawdzone} El servidor con el que se conecta la pasarela funciona con una imagen de una versión publicada del proveedor y solo admite programas de una lista publicada, en la que el modelo está fijado. Comprobado el 2 de noviembre y de nuevo tras el cambio de versión, el 9 de noviembre; la imagen, también el 10 de noviembre. Si el proveedor cambiara la imagen o la lista, la pasarela se negaría a enviar: así se comportó en las pruebas de aceptación, cuando las cambiamos en la confirmación grabada.
- {otwarte} La confirmación se refiere al servidor con el que se conecta la pasarela, no a cada pregunta. Por tanto, no vincula una pregunta concreta con la máquina y las tarjetas gráficas que la calculan.
- {na-slowo} El modelo calcula en tarjetas gráficas. El proveedor las comprueba al arrancar el servidor con un programa que forma parte de la versión que comprobamos, pero el resultado de esa comprobación no lo vemos.
- {na-slowo} El proveedor declara que no guarda el contenido de las preguntas y las respuestas. Él mismo advierte que la confirmación no demuestra que el programa nunca vaya a escribir contenido en un registro.
- {otwarte} No sabemos si los datos que circulan entre las tarjetas gráficas están cifrados ([whitepaper, capítulo 5](../whitepaper-suveria.md#s5)).
- {otwarte} Según la descripción del proveedor, el servidor recuerda los comienzos de las preguntas para responder más rápido, de forma compartida para todos los clientes. Otro cliente no recibirá directamente contenido ajeno, pero por la velocidad de respuesta puede poner a prueba suposiciones sobre cómo empieza la pregunta de otra persona.
- {otwarte} El modo confidencial no protege frente a alguien con acceso físico al servidor. En 2025, un equipo de investigación mostró cómo, con ese acceso, falsificar una confirmación con un dispositivo barato: la pasarela la daría por auténtica, aunque el contenido no estaría protegido.
- {otwarte} Los servidores están en Estados Unidos y El Salvador, y el servicio aún no tiene una región en la Unión Europea. Frente a la ley del lugar donde están los servidores y donde opera el proveedor, este recorrido no protege.

## 7. Respuesta y almacenamiento

{szyfrowana} La respuesta vuelve por el mismo camino. Si se guarda, queda en el contenedor cifrado, y la sincronización solo transfiere datos cifrados.

- {sprawdzone} Una conversación guardada no se puede leer sin la clave: una copia se abre en un segundo dispositivo autorizado y, sin la clave, la lectura se rechaza. Comprobado en las pruebas de aceptación del 9 y el 10 de noviembre.
- {otwarte} Una entrada eliminada desaparece de la vista de inmediato, pero sus copias cifradas en el operador del almacenamiento y en copias de seguridad antiguas pueden quedar. Sin la clave son ilegibles; con la clave, se pueden leer.
- {otwarte} Las copias del contenedor incluyen la clave del dispositivo, así que quien tenga una copia lee las conversaciones. Las copias en la computadora de los agentes solo las protegen un bloqueo y el acceso de administrador, y la copia fuera de ella, solo una contraseña que conoce el fundador. En las copias quedan también las entradas eliminadas después.
- {na-slowo} Las copias las hacen programas que solo trasladan archivos y calculan sumas de comprobación. Que nadie abre las copias hay que aceptarlo bajo palabra.

## 8. En qué se apoya todo esto

{podstawa} Todo recorrido se apoya en cosas que no se pueden comprobar del todo y en un trabajo que aún no hemos terminado.

- {na-slowo} La confirmación del servidor vale lo que valgan la honradez del fabricante del procesador y la seguridad de sus claves.
- {na-slowo} En la computadora de los agentes confiamos, sin poder comprobarlo, en el software del fabricante de la computadora portátil y del procesador que funciona por debajo del sistema operativo, así como en el sistema Fedora y sus actualizaciones.
- {otwarte} El código de la Suveria de prueba lo escribieron dos modelos de inteligencia digital, que también leyeron cada uno el trabajo del otro. Todavía no lo ha revisado ninguna persona ni ninguna auditoría.
- {otwarte} El repositorio de Suveria aún no es público, así que nadie de fuera de la fundación puede comprobar qué código funciona en la computadora de los agentes. El objetivo es que cualquiera pueda compilar el programa por su cuenta y comparar el resultado con el que está en funcionamiento ([whitepaper, capítulo 3](../whitepaper-suveria.md#s3)).
- {otwarte} Aún no se ha realizado la prueba más importante: personas con facultades de operador buscan en el sistema cadenas secretas de caracteres ocultas en conversaciones de prueba. Si alguien las encuentra, incluso nosotros, la protección no funciona ([whitepaper, capítulo 9](../whitepaper-suveria.md#s9)).

## Qué se desprende de todo esto

Hoy el contenido de la conversación es legible en cuatro lugares: en tu dispositivo, en la computadora de los agentes, en la pasarela y dentro del entorno confidencial del proveedor. En el camino entre ellos está cifrado. Al modelo solo llegan la pregunta, la conversación y las notas marcadas, y solo a un entorno cuya confirmación ha comprobado la propia pasarela.

Hoy hay que confiar en la fundación, en que no lee las conversaciones guardadas; en el proveedor, en que no guarda el contenido; y en el fabricante del procesador. La Suveria de prueba no protege frente a nadie que se haga con la computadora de los agentes, con los privilegios de administrador o con una copia del contenedor, y no oculta cuándo ni cuánto se conversa. Nadie independiente ha comprobado aún el código. Por eso sirve únicamente para contenidos sin datos personales y sin asuntos confidenciales.

Solo cambiamos el estado de una cuestión después de comprobarla, y anotamos los resultados de las pruebas, también de las fallidas, en el [archivo de la fundación](acta.html). Si ves en este mapa una brecha que no hayamos mencionado, selecciona el fragmento y usa el botón «Tengo un comentario» o escribe a salve@novusignis.org.
