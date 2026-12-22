<?php
/**
 * VISTA: INDICE DE BLOG
 */
require_once __DIR__ . '/../../helpers/blog_tags.php';
?>

<?php if (!empty($itemsBlog)): ?>
<script type="application/ld+json"><?= generateBlogItemListSchema($itemsBlog) ?></script>
<?php endif; ?>

<main class="blog-index-container fade-in">
    <div class="contenedor">

        <!-- HERO DEL BLOG -->
        <section class="blog-index-hero">
            <h1 class="blog-index-titulo">Blog de DerechosART</h1>
            <p class="blog-index-descripcion">Todo lo que necesitás saber sobre accidentes laborales, ART, despidos y tus derechos como trabajador en Argentina. <span class="subrayado-amarillo">Guías claras, sin palabras difíciles.</span></p>
        </section>

        <!-- GRILLETA DE ARTICULOS -->
        <div class="blog-index-grid">
            <!-- ARTICULO - PUNTOS DE SUTURA Y CICATRICES -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#129657;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-art-puntos-sutura-cicatrices">Cuánto paga la ART por puntos de sutura y cicatrices (2027)</a>
                    </h2>
                    <p class="blog-card-excerpt">La ART no paga por punto de sutura, sino por secuelas estéticas en rostro/cuello o funcionales según el Baremo del Decreto 549/2025.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Enero 2027</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 5 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - ROTURA DE MANGUITO ROTADOR -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#129657;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-art-rotura-manguito-rotador">Cuánto paga la ART por rotura de manguito rotador: porcentajes 2027</a>
                    </h2>
                    <p class="blog-card-excerpt">Cómo evalúa la Comisión Médica el hombro según el Baremo vigente, porcentajes orientativos y qué hacer si la ART te da el alta con 0%.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Enero 2027</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 6 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - DESPIDO ESTANDO ENFERMO (ENFERMEDAD INCULPABLE) -->
            <article class="blog-card blog-card-despidos">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#129658;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/me-despidieron-estando-enfermo-enfermedad-inculpable-derechos">Me despidieron estando enfermo: qué derechos tenés (enfermedad inculpable)</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te despidieron con licencia por enfermedad inculpable, la LCT prevé indemnizaciones y salarios. Qué hacer y cuándo puede haber discriminación.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 6 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - DESPIDO EN PERIODO DE PRUEBA -->
            <article class="blog-card blog-card-despidos">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#128188;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/me-despidieron-en-periodo-de-prueba-puedo-reclamar">Me despidieron en período de prueba: ¿puedo reclamar?</a>
                    </h2>
                    <p class="blog-card-excerpt">Qué te tienen que pagar, cuánto dura el período de prueba y en qué casos podés reclamar aunque no corresponda indemnización por antigüedad.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 6 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - COMISION MEDICA CORDOBA -->
            <article class="blog-card blog-card-cm">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#127973;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/comision-medica-cordoba-guia">Comisión Médica de Córdoba (CM 5): qué zonas cubre y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">Qué comisiones médicas atienden en Córdoba, qué sede te corresponde, qué llevar al turno y cómo impugnar el dictamen en la Justicia laboral provincial.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - ME OBLIGAN A RENUNCIAR / DESPIDO INDIRECTO -->
            <article class="blog-card blog-card-despidos">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon"><?= render_icon('file-lines') ?></span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/me-obligan-a-renunciar-despido-indirecto">Me obligan a renunciar: qué es el despido indirecto y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te presionan para renunciar, no firmes. Te explicamos qué es el despido indirecto, cuándo corresponde intimar y cómo reclamar sin perder la indemnización.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - INCAPACIDAD PARCIAL, TOTAL Y GRAN INVALIDEZ -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#9878;&#65039;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Baremo laboral') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/incapacidad-parcial-total-gran-invalidez-art">Incapacidad parcial, total y gran invalidez: diferencias y c&oacute;mo se paga cada una</a>
                    </h2>
                    <p class="blog-card-excerpt">Qu&eacute; significa cada tipo de incapacidad, qu&eacute; porcentaje corresponde y c&oacute;mo se cobra en 2026: pago &uacute;nico, adicional mensual y excepciones.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 6 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>
            <!-- ARTICULO - LA ART NO ME AUTORIZA EL TRATAMIENTO NI LOS ESTUDIOS -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">&#129658;</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/la-art-no-autoriza-tratamiento-ni-estudios-que-hacer">La ART no me autoriza el tratamiento ni los estudios: qu&eacute; hacer paso a paso</a>
                    </h2>
                    <p class="blog-card-excerpt">Si la ART demora turnos, no autoriza estudios o no responde, te explicamos c&oacute;mo reclamar por escrito, ante la SRT y en la Comisi&oacute;n M&eacute;dica.</p>
                    <section class="blog-card-meta" aria-label="Datos del art&iacute;culo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 7 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer art&iacute;culo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - CUANTO TARDA UNA INDEMNIZACION POR ACCIDENTE LABORAL -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">⏱️</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-tarda-indemnizacion-accidente-laboral">Cuánto tarda una indemnización por accidente laboral: etapas y plazos</a>
                    </h2>
                    <p class="blog-card-excerpt">No hay un plazo único, pero cada etapa del trámite con la ART y la Comisión Médica tiene sus propios tiempos. Acá los ordenamos para que sepas en qué punto estás.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 5 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - INGRESO BASE, QUE SUELDO TOMA LA ART -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">🧾</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/ingreso-base-art-que-sueldo-toma-indemnizacion">Ingreso base: qué sueldo toma la ART para calcular tu indemnización</a>
                    </h2>
                    <p class="blog-card-excerpt">El ingreso base es el sueldo que la ART toma como punto de partida. Cómo se define, qué salarios cuentan, cómo se actualiza por RIPTE y cómo revisar si tomaron bien tu sueldo.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Diciembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 6 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - FALLO AQUINO Y ACCIDENTE DE TRABAJO -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">⚖️</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/fallo-aquino-demanda-civil-accidente-trabajo">Fallo Aquino: ¿se puede reclamar al empleador por un accidente de trabajo?</a>
                    </h2>
                    <p class="blog-card-excerpt">Qué resolvió la Corte Suprema y cómo se relaciona el precedente Aquino con la opción entre el sistema de ART y un reclamo civil.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Noviembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - FALLO OLIVA E INTERESES INDEMNIZACION LABORAL -->
            <article class="blog-card blog-card-despidos">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">⚖️</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/fallo-oliva-intereses-indemnizacion-laboral">Fallo Oliva y la Ley 27.802: cómo se actualizan hoy los intereses de una indemnización laboral</a>
                    </h2>
                    <p class="blog-card-excerpt">Qué resolvió la Corte Suprema en Oliva y Lacuadra, cómo rigen los arts. 54 y 55 de la Ley 27.802 y qué pautas se aplican hoy a tu juicio o indemnización.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Noviembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 7 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - FRACTURA DE CLAVICULA -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">🦴</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-fractura-de-clavicula">Cuánto paga la ART por fractura de clavícula: porcentajes y valores 2026</a>
                    </h2>
                    <p class="blog-card-excerpt">La fractura de clavícula no tiene monto fijo: se indemniza por secuelas y limitación de hombro. Conocé cuánto cobrás con los pisos de la Res. SRT 39/2026 y cómo calcular tu caso.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Noviembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>


            <!-- ARTICULO - DESPIDO SIN CAUSA 2026 -->
            <article class="blog-card blog-card-despidos">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">💼</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/despido-sin-causa-indemnizacion-2026-reforma-laboral">Despido sin causa 2026: qué te corresponde cobrar y qué cambió con la reforma laboral</a>
                    </h2>
                    <p class="blog-card-excerpt">Qué rubros revisar en la liquidación, cómo funciona la indemnización por antigüedad tras la Ley 27.802 y qué pasos considerar al recibir el despido.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Noviembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - 8 MITOS SOBRE LA ART -->
            <article class="blog-card blog-card-accidentes">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">⚖️</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/8-mitos-sobre-la-art-que-te-hacen-perder-derechos">8 mitos sobre la ART que te hacen perder derechos</a>
                    </h2>
                    <p class="blog-card-excerpt">Descubri los 8 mitos mas comunes sobre la ART, que dice la Ley 24.557 y que podes hacer para no perder tus derechos tras un accidente laboral.</p>
                    <section class="blog-card-meta" aria-label="Datos del articulo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Noviembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer articulo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - COMO APELAR UN DICTAMEN DE COMISION MEDICA -->
            <article class="blog-card blog-card-comision-medica">
                <figure class="blog-card-img" aria-hidden="true">
                    <span class="blog-card-icon">⚖️</span>
                </figure>
                <section class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/como-apelar-dictamen-comision-medica">Cómo apelar el dictamen de la Comisión Médica</a>
                    </h2>
                    <p class="blog-card-excerpt">Qué vías prevé la Ley 27.348 para cuestionar una resolución, qué documentación reunir y por qué revisar pronto la notificación y el plazo de tu caso.</p>
                    <section class="blog-card-meta" aria-label="Datos del artículo">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Noviembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </section>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </section>
            </article>

            <!-- ARTICULO - EXAMEN EN LA COMISION MEDICA -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🩺</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/examen-comision-medica-preguntas-preparacion">Examen en la Comisión Médica: qué te preguntan y cómo prepararte</a>
                    </h2>
                    <p class="blog-card-excerpt">Guía completa sobre la audiencia médica en la SRT: qué preguntas te hace el dictaminador, cómo es la revisión física, papeles obligatorios y cómo cuidar tu porcentaje.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - TELEGRAMA LABORAL MODELOS -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">✉️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/telegrama-laboral-modelos-accidente-despido">Telegrama laboral: cuándo mandarlo y modelos para accidente y despido</a>
                    </h2>
                    <p class="blog-card-excerpt">El telegrama obrero es 100% gratuito (Ley 23.789). Cuándo enviarlo ante despido o accidente de trabajo, modelos prácticos y cómo tramitarlo en Correo Argentino.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - GUIA COMISION MEDICA ROSARIO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🏛️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/comision-medica-rosario-guia">Comisión Médica de Rosario (CM 7): qué circunscripción cubre y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">La CM 7 concentra casi tres cuartos de los trámites de Santa Fe. Qué zonas atiende, cómo llegar a Salta 2602, qué llevar y qué fuero revisa el dictamen.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - GUIA COMISION MEDICA CABA -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🏛️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/comision-medica-caba-guia">Comisión Médica de CABA (CM 10): sede central, Villa Urquiza y cómo iniciar el trámite</a>
                    </h2>
                    <p class="blog-card-excerpt">Una sola comisión para toda la Ciudad: sede de Moreno 401, delegación de Villa Urquiza, cómo se elige la jurisdicción y qué hacer si el dictamen no te conforma.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🏛️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/comision-medica-la-plata-guia">Comisión Médica de La Plata (CM 11): qué partidos cubre y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">La CM 11 cubre Berisso, Ensenada, Magdalena y más: cómo saber si te corresponde, cómo llegar desde cada partido y qué hacer si no estás de acuerdo con el alta.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🏥</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/alta-medica-vuelta-al-trabajo-empleador-no-reincorpora">Alta médica y vuelta al trabajo: qué pasa si tu empleador no te reincorpora</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te dieron el alta médica tras an accident laboraly tu empleador no te reincorpora, podés tener derecho a indemnización. Te explicamos qué hacer, plazos y tus derechos.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - CUANTO COBRA UN ABOGADO POR ACCIDENTE LABORAL -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">⚖️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-cobra-abogado-accidente-laboral">Cuánto cobra un abogado por un accidente laboral</a>
                    </h2>
                    <p class="blog-card-excerpt">En la mayoría de los reclamos a la ART se trabaja con "solo cobramos si vos cobrás". Te explicamos cuota litis, gastos, cuándo conviene contratar un abogado y qué preguntar antes de firmar.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 7 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - ENFERMEDAD PROFESIONAL -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🩺</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Enfermedades profesionales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/enfermedad-profesional-como-se-reconoce-si-art-dice-que-no-figura-en-el-listado">Enfermedad profesional: cómo se reconoce y qué hacer si la ART dice que no figura en el listado</a>
                    </h2>
                    <p class="blog-card-excerpt">No toda enfermedad laboral tiene que figurar en el listado para que corresponda cobertura. Te explicamos el nexo causal, cómo acreditar el caso y qué hacer ante un rechazo.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - CUANTO PAGA LA ART POR TENDINITIS DE HOMBRO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🏋️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-tendinitis-de-hombro">Cuánto paga la ART por tendinitis de hombro: porcentajes y valores 2026</a>
                    </h2>
                    <p class="blog-card-excerpt">La tendinitis de hombro no tiene porcentaje fijo: se indemniza por la limitación funcional que te deja, de 0% a 35%. Cuánto te puede tocar, qué lesiones del manguito rotador suman más y qué hacer si la ART te da de menos.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - ACCIDENTE IN ITINERE -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🚌</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/accidente-in-itinere-como-denunciar">Accidente in itinere: cómo denunciarlo paso a paso y qué cubre la ART</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te accidentaste yendo o volviendo del trabajo, se considera accidente laboral. Qué cubre la ART, cómo denunciarlo paso a paso, los plazos y cómo probar que ocurrió en el trayecto.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - INCAPACIDAD LABORAL TEMPORARIA (ILT) -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🩹</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/incapacidad-laboral-temporaria-ilt">Incapacidad laboral temporaria (ILT): cuánto dura y cuánto cobrás</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te accidentaste o enfermaste por trabajo y quedaste de baja, estás en situación de Incapacidad Laboral Temporaria (ILT). Cuánto puede durar esa baja, cuánto tenés que cobrar y quién te paga mientras te recuperás.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - DESPIDO CON LICENCIA POR ACCIDENTE -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">💼</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/despido-con-licencia-por-accidente-de-trabajo">Me despidieron con licencia por accidente de trabajo: qué hacer</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te despidieron mientras estabas de licencia por un accidente de trabajo, esa decisión tiene consecuencias. Qué rubros podés reclamar, cuándo corresponde la indemnización agravada por despido discriminatorio y los pasos para reclamar.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - EXAMEN PREOCUPACIONAL Y LESION PREEXISTENTE -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🩺</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/examen-preocupacional">Examen preocupacional: qué es y qué pasa si detectan una lesión preexistente</a>
                    </h2>
                    <p class="blog-card-excerpt">El preocupacional puede jugar a favor o en contra tuyo. Conocé qué detecta, qué derechos tenés (copia, información, no discriminación) y cómo se pelea un rechazo de la ART por lesión preexistente.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - CUANTO PAGA LA ART POR LUMBALGIA -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">💪</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-lumbalgia">Cuánto paga la ART por lumbalgia: porcentajes y valores 2026</a>
                    </h2>
                    <p class="blog-card-excerpt">La lumbalgia por sobreesfuerzo laboral es una enfermedad profesional. Conocé cuánto paga la ART según el baremo vigente, el piso de la Res. SRT 39/2026 y cómo se calcula tu caso.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - CUANTO PAGA LA ART POR MENISCOS -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🦵</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-meniscos">Cuánto paga la ART por una lesión de menisco: porcentajes y valores 2026</a>
                    </h2>
                    <p class="blog-card-excerpt">La meniscectomía vale 4% y el menisco sin operar con secuelas 8%. Conocé cuánto cobrás de la ART por lesión de menisco con los pisos de la Res. SRT 39/2026.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - CUANTO PAGA LA ART POR HERNIA DE DISCO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🦴</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-hernia-de-disco">Cuánto paga la ART por hernia de disco: porcentajes y valores 2026</a>
                    </h2>
                    <p class="blog-card-excerpt">La hernia de disco operada vale 5% en el baremo vigente. Conocé cuánto te corresponde cobrar, cómo se suman las secuelas de columna y cómo defenderte del rechazo por "degenerativa".</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO - CUANTO PAGA LA ART POR TUNEL CARPIANO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🖐️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Cuánto paga la ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-tunel-carpiano">Cuánto paga la ART por síndrome del túnel carpiano: valores 2026</a>
                    </h2>
                    <p class="blog-card-excerpt">El túnel carpiano se mide por el compromiso del nervio mediano, habitualmente entre 2% y 10%. Conocé cuánto cobrás y cómo reclamarlo ante la ART.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 1 - NUEVOS PISOS MINIMOS -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">📈</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/nuevos-pisos-minimos-indemnizacion-2026">Nuevos pisos mínimos en indemnización por accidentes: cuánto te corresponde cobrar</a>
                    </h2>
                    <p class="blog-card-excerpt">La SRT actualizó los pisos mínimos (Res. 39/2026): te explicamos la fórmula oficial, los valores vigentes hasta febrero de 2027 y ejemplos reales de cálculo para que sepas cuánto te corresponde antes de que la ART te haga una oferta.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 2 - DESPIDO EN NEGRO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🕵️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Despidos') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/despido-en-negro">Despido en negro: qué indemnización te corresponde y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te despidieron sin estar registrado, seguís teniendo derechos. Qué rubros podés reclamar, cómo se calculan sobre tu salario real y el telegrama laboral gratuito paso a paso.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 2 - QUE CUBRE LA ART Y QUE NO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">✅</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/que-cubre-la-art-y-que-no">¿Qué cubre la ART y qué no? Prestaciones, indemnización y exclusiones</a>
                    </h2>
                    <p class="blog-card-excerpt">La ART está obligada a cubrir la atención médica, la rehabilitación, las prótesis, los medicamentos y una indemnización. Conocé qué sí cubre, qué no y cómo reclamar lo que te corresponde.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Septiembre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 2 - AMPUTACION DE DEDO -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">✋</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/amputacion-dedo-accidente-laboral">Amputación de dedo: porcentajes, cuánto paga la ART y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">Si sufriste la amputación de un dedo trabajando, la ART debe cubrir tu tratamiento e indemnizarte. Conocé los porcentajes reales del Baremo 2026 y cómo se calcula tu caso.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Agosto 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 10 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 2 - COMISION MEDICA NEUQUEN -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">📍</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/comision-medica-neuquen-guia">Comisión Médica de Neuquén (CM N° 9): a quién atiende y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">La CM 9 cubre la capital y deriva el interior a otras sedes. Qué documentación llevar, cuánto tenés para impugnar el dictamen y qué fuero revisa el caso.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 7 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 3 - COMISION MEDICA CIPOLLETTI -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🗺️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Comisión médica') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/comision-medica-cipolletti-guia">Comisión Médica de Cipolletti (CM 35.3): qué zonas cubre y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">La CM 35.3 depende de General Roca y cubre el Alto Valle. Cómo llegar, qué llevar al turno, plazos para impugnar y por qué el fuero de Río Negro cambia el caso.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Octubre 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 7 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 4 - BAREMO 2026 -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">📊</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Baremo laboral') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/baremo-2026-completo-explicado">Baremo 2026 completo explicado con ejemplos reales</a>
                    </h2>
                    <p class="blog-card-excerpt">Conocé el Baremo Laboral 2026 con porcentajes de incapacidad, cómo se calcula tu indemnización y ejemplos de lesiones reales.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Julio 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 12 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 5 - ALTA MEDICA CON DOLOR -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🩹</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Divergencia de alta') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/me-dieron-el-alta-de-la-art-pero-sigo-con-dolor-que-hacer">Me dieron el alta de la ART pero sigo con dolor: qué hacer paso a paso</a>
                    </h2>
                    <p class="blog-card-excerpt">Si te dieron el alta pero no estás recuperado, conocé cómo interponer la divergencia ante la SRT, los plazos perentorios y cómo reclamar tu indemnización.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Julio 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 8 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 6 - RECHAZO ART -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">⚖️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Rechazo de ART') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/art-rechazo-accidente-laboral">La ART rechazó mi accidente laboral: qué hacer paso a paso</a>
                    </h2>
                    <p class="blog-card-excerpt">Si la ART rechazó tu accidente, el caso no está perdido. Conocé los pasos para impugnar el rechazo, los plazos que tenés y cómo reclamar tu indemnización.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Junio 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 9 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

            <!-- ARTICULO 7 - GUIA ACCIDENTES -->
            <article class="blog-card">
                <div class="blog-card-img">
                    <div class="blog-card-icon">🛡️</div>
                </div>
                <div class="blog-card-body">
                    <?= renderTagBlog('Accidentes laborales') ?>
                    <h2 class="blog-card-titulo">
                        <a href="<?= BASE_URL ?>blog/accidente-laboral-guia-2026">Accidente laboral: qué hacer, tus derechos y cómo reclamar</a>
                    </h2>
                    <p class="blog-card-excerpt">Guía completa 2026 con todo lo que necesitás saber: cómo denunciar, qué cubre la ART, cómo funciona la indemnización y qué hacer si te rechazan.</p>
                    <div class="blog-card-meta">
                        <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Mayo 2026</span>
                        <span><?= render_icon('clock-solid', 'mr-5') ?> 12 min</span>
                    </div>
                    <span class="blog-card-link" aria-hidden="true">Leer artículo <?= render_icon('chevron-right', 'ml-5') ?></span>
                </div>
            </article>

        </div>

        <!-- FOOTER DEL INDICE -->
        <div class="blog-index-footer">
            <p class="txt-gris-medio centro fs-09">Más artículos en camino. <span class="subrayado-amarillo">Solo cobramos si vos cobrás.</span></p>
        </div>

    </div>
</main>

<!-- SCRIPT PARA TARJETAS CLICKEABLES -->
<script>
document.querySelectorAll('.blog-card').forEach(function(card) {
    card.addEventListener('click', function(e) {
        if (e.target.closest('a')) return;
        var link = this.querySelector('.blog-card-link');
        if (link) window.location.href = link.getAttribute('href');
    });
});
</script>
