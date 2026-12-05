<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

### Fichas de entrenadores

Los administradores activos del club pueden gestionar fichas desde **Entrenadores**.
Cada ficha permite guardar datos personales, un usuario opcional del mismo club,
equipos por temporada, fotografía, firma y documentos. Al crearla se asigna
automáticamente la temporada en curso del club; si hay varias se utiliza la creada
más recientemente. Si no hay ninguna, la ficha queda sin temporada ni equipos
y se le asignará la temporada en curso al guardarla posteriormente. Solo se pueden
asignar equipos de la temporada de la ficha. Las asignaciones anteriores de otras
temporadas se conservan y se muestran por separado. Los equipos de las fichas
son independientes de las asignaciones de usuarios existentes en los equipos:
no conceden acceso ni modifican dichas asignaciones. Los administradores master
necesitan tener un club asignado o suplantar a un administrador del club.

Aplicar las migraciones `2026_12_03_000001_create_coach_profiles_tables`,
`2026_12_03_000002_add_season_id_to_coach_profiles_table` y
`2026_12_03_000003_add_type_and_label_to_coach_documents_table`, en ese orden. La segunda
asigna a las fichas existentes la temporada en curso de su club, o las deja sin
temporada cuando no existe ninguna. La tercera permite identificar los nuevos
documentos sin modificar los ya guardados. En el alta se ocultan los apartados de
foto, firma y documentos; aparecen al editar la ficha una vez guardada.
Tras guardar una ficha se pueden subir
por separado el DNI frontal y trasero (con cámara o recorte), la ficha médica,
una autorización u otros documentos; la foto selfie también permite recortarse.
El editor de recorte utiliza Cropper.js desde el mismo CDN que la ficha del jugador;
la cámara requiere HTTPS o localhost y permiso del navegador.
La firma se muestra en la ficha y puede descargarse o sustituirse. Los archivos
se guardan en `storage/app/private/coach-files` y solo se sirven a administradores
autorizados del mismo club; incluir el directorio en las copias de seguridad y no
exponerlo en la web. Las imágenes y firmas admiten hasta 2 MB; los documentos,
individuales hasta 5 MB (DNI en JPG/PNG, los demás también en PDF). La subida
múltiple existente admite PDF/JPG/PNG de hasta 10 MB y 10 archivos por envío.
Ajustar los límites de
PHP y del servidor a esos tamaños. Al eliminar una ficha se conserva mediante
borrado lógico junto con sus archivos y asignaciones.

El rol de entrenador no da acceso al panel administrativo. La gestión de jugadores
queda reservada a administradores de escuela y usuarios master; un usuario que
tenga además uno de esos roles conserva sus permisos administrativos.

### Alta pública de entrenadores

La tarjeta **Alta entrenador** de `/panel-player-school` abre
`/inscripcion-entrenador`. Utiliza el diseño y los cuatro pasos de `/inscripcion`:
datos personales y DNI, contacto, foto/observaciones, y confirmación con firma.
El anverso y reverso del DNI/NIE son obligatorios (JPG/PNG/PDF, hasta 5 MB por
archivo); la foto selfie es opcional (JPG/PNG, hasta 2 MB). La firma es obligatoria.

El club se obtiene del dominio y la ficha se vincula a su temporada con
inscripciones abiertas más reciente. No se admiten altas fuera de ese periodo ni
duplicados del mismo DNI en el mismo club y temporada. La asignación de equipos
la realiza el administrador; el alta no crea usuarios ni acceso al back.
Los archivos se guardan en el disco privado `coach-files` y quedan disponibles
en la ficha del entrenador, junto a los documentos añadidos desde el back.
Se envía un correo con la configuración del club; si falla el envío, se informa
de que el alta está guardada y no debe repetirse.

Esta funcionalidad no añade migraciones: requiere las tres migraciones de
entrenadores indicadas arriba y los periodos de inscripción de las temporadas.
Tras desplegar las vistas nuevas, recompilar los estilos con `npm run build`.

### Traslado de jugadores desde equipos

La previsualización de cartas de pago al mover un jugador desde un equipo solo
incluye pendientes y abonadas de la temporada activa y de la sección del equipo
de origen. Los pagos de otras secciones no se eliminan ni se usan para excluir
cuotas de las cartas nuevas del equipo de destino. Se mantiene la exclusión de
cuotas ya abonadas en la sección de origen, también en traslados entre secciones.
El importe pendiente se calcula restando al precio del equipo de destino, con
los descuentos del jugador, los importes realmente abonados en la sección de
origen. Ese saldo se reparte entre las cuotas no abonadas, ajustando los céntimos
para conservar el total. Por ejemplo, para un total de 140 € y 90 € ya pagados,
la única cuota restante será de 50 €. Si lo abonado cubre el total, no se generan
cartas nuevas ni importes negativos; no se tramitan devoluciones automáticas.

### Historias de aficionados

La web de cada club ofrece **Cuéntanos tu historia** en `/historias`: listado
paginado, filtro por categoría, tarjetas y visor vertical de fotos/vídeos con
filtrado automático al seleccionar una categoría directamente desde el desplegable,
sin depender de la inicialización del bundle (sin JavaScript se ofrece un
botón). Todos los accesos al detalle conservan categoría y página del listado en
la URL; el enlace de vuelta, los comentarios y los Me gusta mantienen ese contexto.
Los vídeos del listado se reproducen silenciados cuando al menos la mitad de la
tarjeta está visible y se pausan al salir de pantalla o cambiar de pestaña.
En el detalle, cada vídeo comienza silenciado al seleccionarlo y estar visible,
pausándose también al salir de pantalla, sin necesidad de
activar el avance automático entre archivos. Los controles permiten activar el
sonido o iniciar manualmente la reproducción si el navegador bloquea autoplay.
El visor ofrece
avance manual, gestos, teclado y reproducción automática opcional. Las historias
permiten pulsar las fotos para abrirlas en un visor ampliado adaptable a la
pantalla, con cierre por botón o Escape y pausa de la reproducción automática.
Sin soporte de diálogo nativo, la foto se abre en otra pestaña. Las historias
son permanentes, no caducan a las 24 horas. Se permite participar sin registro:
nombre y correo opcionales para historias/comentarios (el correo nunca se publica).
Si no se indica nombre, se guarda y muestra **Anónimo**; el correo ausente se
guarda como `NULL`. Si se facilita un correo, debe tener formato válido. Aplicar
la migración `2026_10_15_193000_make_story_author_emails_optional.php` antes de
desplegar este cambio; no modifica los nombres ni correos ya guardados. Se admite un
Me gusta por navegador mediante una cookie cifrada HttpOnly de un año. Borrar
cookies o cambiar de navegador permite otro voto; no representa una identidad
verificada. No se envían correos de confirmación ni notificaciones automáticas.

Los Me gusta se contabilizan inmediatamente desde el listado y el detalle, sin
moderación. El listado conserva categoría y página tras votar y marca las historias
que ya gustan al visitante. Los votos antiguos también cuentan, independientemente
de su anterior estado de moderación; no es necesaria una migración de datos.

Cada vídeo muestra sus reproducciones en el listado, en el detalle y en la
moderación. Cuenta una reproducción cuando el visitante acumula 3 segundos de
reproducción continua (los saltos y reinicios del bucle no suman), como máximo una
vez al día por vídeo y navegador, usando la misma cookie anónima de los Me gusta.
Requiere la migración `2026_10_16_100000_create_story_media_views_table`.
Las historias y los comentarios empiezan pendientes. Los administradores
activos del club acceden desde **Gestión Web → Historias de aficionados**
(`/gestion-historias`) para aprobar, rechazar o retirar contenido y registrar una
nota interna. Un master necesita un club asignado o suplantar a su administrador.
Las categorías se reutilizan por club, normalizando mayúsculas, acentos y espacios;
una categoría nueva solo se muestra públicamente cuando contiene una historia
aprobada. Retirar una historia oculta también sus archivos e interacciones.

Despliegue: ejecutar `php artisan migrate` y `npm run build`. Los archivos
compilados de `public/build` (incluido `manifest.json`) deben desplegarse juntos;
subir solo las vistas no actualiza los comportamientos JavaScript de la web.
Los archivos se
guardan en el disco privado `story-media`, bajo `storage/app/private/story-media`,
y se sirven con comprobación de publicación o permiso de moderación. No requieren
`storage:link`. Incluir ese directorio en las copias de seguridad; no exponerlo
desde el servidor web. Los límites son 10 archivos por historia, 10 MB por imagen
(JPG, PNG, WebP) y 50 MB por vídeo (MP4, WebM, MOV). El formulario acumula
selecciones sucesivas sin sustituir las anteriores, muestra miniaturas y permite
quitar archivos antes del envío. Con JavaScript, el botón **Grabar vídeo con el
móvil** solicita la cámara trasera en dispositivos compatibles; también se pueden
elegir vídeos de la galería. Sin JavaScript se mantiene la selección múltiple nativa.
Los vídeos no se transcodifican: la reproducción de MOV/HEVC depende del navegador
y sus códecs; para mayor compatibilidad se recomienda MP4/H.264.
Configurar `upload_max_filesize`
al menos a `50M`, `post_max_size` por encima de `500M` (por ejemplo `520M`),
`max_file_uploads` al menos a `10` y el límite del servidor/proxy acorde. Los
límites de tamaño se incluyen en `public/.user.ini` para PHP-FPM/CGI: subir también este
archivo oculto al directorio público que contiene `index.php`. PHP puede tardar
hasta cinco minutos en releerlo. `max_file_uploads` se configura en `php.ini` o
en el panel del hosting, no mediante `.user.ini`. Si el hosting ignora `.user.ini` o impone límites
superiores de administración, aplicar los mismos valores en el panel de PHP del
dominio (no en el PHP de consola). Con Apache/mod_php se configuran en `php.ini`
o en el panel; no añadir directivas `php_value` a ciegas a `.htaccess`, pues bajo
PHP-FPM pueden provocar errores 500. Revisar también `client_max_body_size 520m`
si hay Nginx, o el límite equivalente del proxy/hosting.
El error `PostTooLargeException` ocurre antes de la sesión y de la detección del
club: se muestra una página 413 independiente con un enlace al formulario, y se
registra el límite efectivo sin datos personales. PHP descarta el cuerpo del
envío, por lo que no se pueden recuperar sus textos ni archivos desde Laravel.
Este manejo no aumenta el límite: hay que desplegar y comprobar la configuración
del servidor subiendo un vídeo real de más de 12 MB y menos de 50 MB.
Los
envíos usan formularios multipart normales, no los uploads temporales de Livewire.
La validación de tipos/tamaños se hace también en el servidor; los errores de
almacenamiento no producen mensajes de éxito. Las pruebas aisladas se ejecutan
con `php artisan test --filter=ClubStoriesTest`.
El visor se comprueba sin dependencias adicionales con
`node --test tests/Frontend/club-stories.test.cjs`: navegación manual, avance a
los siete segundos, pausa en segundo plano, vídeos, bloqueo de autoplay,
selecciones acumuladas, captura móvil, eliminación de archivos y límites de subida.

### Mobile authentication API

Registration and login for Android are available under `/api/v1/auth`.
New accounts have the `web` role, no associated school and a revocable
30-day Sanctum token. See [API_MOBILE_AUTH.md](API_MOBILE_AUTH.md) for
deployment, request/response contracts, security controls and tests.
Give [GEMINI_ANDROID_AUTH.md](GEMINI_ANDROID_AUTH.md) to Gemini in Android
Studio to implement the client. Google sign-in and favourite schools are
not included in this version.

### Public knockout brackets

When a tournament has a knockout phase, its public tournament page displays
the bracket in the **Clasificación** tab, alongside any league standings,
not in the match list. On mobile, the Live page offers **Cuadro de cruces**
beside **Clasificación**, defaulting to the bracket when standings are empty.
On desktop (above 960 px), there are no panel buttons: standings remain visible
until every match in a knockout phase's first round has both teams assigned.
The ready brackets then replace standings automatically, using the existing
five-second refresh. Later rounds may still have unassigned teams; empty or
partially assigned phases stay hidden on desktop.
An existing third-place match appears in its own **Tercer puesto** section,
even while its teams are still pending. It is not part of the first-round
readiness check and its teams and scores update with the same polling.
Live brackets use the page's dark translucent cards, high-contrast scores,
green winner accents and team logos (with the linked club image as fallback).
Round headings, cards and connectors scale together with desktop typography;
the regular public tournament page retains its light bracket theme.
Both pages share the same read-only bracket: rounds, connecting lines, team
names, dates, scores including extra time, penalty winners and a separate
third-place match. Unassigned teams display **Por definir** and empty phases
show that pairings have not yet been generated. On mobile the rounds scroll
horizontally; the Live bracket refreshes with the existing five-second polling.

### Pending league classifications

Both public tournament pages list every league/group phase in phase order,
even when no standings rows exist yet. A league with a configured participant
count displays its remaining places as **Equipo N · por definir**, alongside
any assigned teams. A phase without a participant count shows **Sin equipos
asignados aún** until its standings exist. Pending places have no fabricated
points or results. Phases with identical names remain separate.

### Live tournament desktop dashboard

On desktop (above 960 px), the Live page places compact classifications
in a two-table-per-row grid on the left, showing position, team, points and
goal difference. The right column shows the top three scorers only when
tournament teams have registered players; own goals and goals without a
player are excluded. Teams with players but no goals show an empty scorer state.
The match summary always remains visible: all matches in progress, the last
two completed matches and the next two scheduled/postponed matches.
Recent results use the playing date when available. Upcoming matches are
ordered by scheduled date, with undated fixtures filling remaining slots.
Empty sections show an explicit message. The knockout bracket, event
notifications and five-second refresh are preserved. On desktop/TV screens
(wider than 960 px) the dashboard always fills exactly the viewport height,
including the sponsor footer, without page scroll; if a column has more
content than fits, it scrolls inside that column. Mobile screens keep normal
page scrolling.
The dashboard uses the full screen width without a 1920 px container limit.
Desktop text and spacing scale with viewport width for projection, with
higher-contrast secondary labels. From 1280 px, the right-hand summary uses
two columns to make better use of TV/ultrawide screens while standings
remain two tables per row. Smaller desktops keep the summary stacked.

### Live sponsor footer

On desktop and mobile, the Live page has a fixed white sponsor strip at the
bottom when the club's current season has published **Muy Grande** (type 1)
or **Grande** (type 2) sponsors with logos. Logos retain their proportions and
follow sponsor display order. A repeated track moves continuously from left
to right, including when only one sponsor is available. The page reserves
space for the strip so it does not cover match content. The animation survives
five-second refreshes; changes to sponsors replace the track. Reduced-motion
users get a static, horizontally scrollable logo list instead.

### Printable live tournament QR

**Descargar QR**, beside the tournament PDF download on desktop and mobile,
downloads an A4 portrait poster with the school and tournament names, a large
locally generated QR and its readable, clickable URL. The poster includes the
club logo (when configured), school primary-color accents, a high-contrast
headline and three scanning instructions. Logos retain their proportions and
the 19 cm square QR stays black on white with its clear scanning margin.
Compact headers and 8 mm page margins keep the poster on one A4 page. A configured logo
that is missing or invalid produces an explicit error.
The QR targets
`https://{school-domain}/live/{tournament}`, falling back to the school's
`{slug}.vaed.es` subdomain, never the admin panel host.
The poster can be prepared before Live is enabled. Downloading does not change
the tournament: a warning explains when Live is disabled, the tournament is
cancelled or the school is inactive, as the public link is not yet accessible.
Missing or invalid school domains produce an explicit error instead of a QR.

### Automatic tournament match times

The Matches tab offers **Asignar hora automática** on desktop and mobile.
Choose the first match's date and time, one or two parts, duration of each part
and rest in minutes. The same rest applies between parts and between matches:
the interval between starts is `(part duration + rest) * number of parts`.
**Campos de juego** sets how many matches start simultaneously: with 2 fields,
matches 1–2 share the first time, matches 3–4 the next slot, and so on.
With more than one field, each match location is set to `Campo 1`, `Campo 2`…
by its position in the slot; with one field the existing location is kept.
Locations are shown in the Matches list on desktop and mobile.
All listed matches are scheduled sequentially across every phase and round,
using exactly the displayed order. Category-based tournaments affect the
selected category; open tournaments affect all their listed matches.
Existing dates and times are replaced atomically, without changing results or
statuses. Times continue into the next day when they pass midnight.
For example, 09:00 with one 20-minute part and 5-minute rests produces
09:00, 09:25, 09:50, and so on. With two 20-minute parts and the same rests,
the starts are 09:00, 09:50, 10:40, and so on.

### Reusing recent tournament teams

In tournament management, **Add team** offers **Create from scratch** and
**Recent teams**, on desktop and mobile. Recent teams belong to the same club
and to non-cancelled tournaments created between the start of the day one
calendar month ago and now. Their event dates do not affect eligibility:
upcoming tournaments and tournaments without event dates are included.
Teams already registered in the destination category are excluded; repeated
entries use the most recently updated record.

Select multiple recent teams with the checkboxes and use the single
**Add selected** button in the fixed modal footer, outside the scrolling list.
The batch is atomic: if an entry cannot be imported, no selected team is added.
After success, the modal stays open, the selection clears and imported teams
disappear from the available list.

Adding a recent team copies its name, school-team reference where applicable,
contact details, email, existing password hash, seed, notes and an independent
copy of its logo. The group is empty, the status becomes registered and the
registration token is not reused. Players, matches, standings and sanctions
are not copied. School teams become external teams when added to an open
tournament.

Focused regression tests: `php vendor/phpunit/phpunit/phpunit tests/Feature/RecentTournamentTeamsTest.php`.

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
