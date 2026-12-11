<?php
/**
 * VISTA: INGRESO BASE, QUE SUELDO TOMA LA ART (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 24.557 (ART. 12, TEXTO LEY 27.348), CONVENIO 95 OIT (ART. 1),
 * CODIGO CIVIL Y COMERCIAL (ART. 770).
 */

$FuentesNormativasBlog = 'Ley 24.557 (art. 12, texto según Ley 27.348), Convenio 95 OIT (art. 1), Código Civil y Comercial (art. 770).';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <!-- CABECERA DEL ARTICULO -->
        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>accidentes-de-trabajo">Accidentes laborales</a> &gt; <span class="txt-amarillo">Ingreso base: qué sueldo toma la ART</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">ACCIDENTES LABORALES</span>
                <h1 class="articulo-titulo">Ingreso base: qué sueldo toma la ART para calcular tu indemnización</h1>

                <p class="articulo-lead">Dos personas con la misma lesión pueden cobrar montos distintos. Una de las razones es el ingreso base: el sueldo que la ART toma como punto de partida. Te explicamos cómo se define y cómo revisarlo.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Diciembre 2026</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 6 min</span>
                    <span class="pointer" data-print-page><?= render_icon('bookmark-solid', 'mr-5') ?> Guardá esta guía</span>
                </section>
            </header>

            <?php
                $TldrTexto = '<strong>Datos clave:</strong> el ingreso base es el sueldo de referencia de tu cálculo · se actualiza con el RIPTE · el cálculo combina ingreso base, edad y porcentaje de incapacidad · conviene revisarlo con tus recibos de sueldo.<br><br><strong>Respuesta corta:</strong> ¿Qué es el ingreso base? Es el salario de referencia que se usa para calcular las prestaciones en dinero de la Ley de Riesgos del Trabajo. Según el art. 12 de la Ley 24.557 (texto de la Ley 27.348), se toma el promedio mensual de todos los salarios devengados (los últimos 12 meses), y ese valor se actualiza por la variación del RIPTE desde la primera manifestación invalidante hasta la liquidación.';
                $TldrFuente = 'Ley 24.557 (art. 12, texto Ley 27.348) y Convenio 95 OIT (art. 1)';
                $TldrFuenteUrl = 'https://servicios.infoleg.gob.ar/infolegInternet/anexos/25000-29999/27971/norma.htm';
                $TldrCalcUrl = 'calculadora-accidentes';
                include __DIR__ . '/../componentes/bloque-tldr.php';
            ?>
        </section>

        <!-- SIDEBAR DE NAVEGACION -->
        <aside class="blog-sidebar">
            <section class="sidebar-sticky">
                <div class="sidebar-nav-scroll">
                    <details class="sidebar-acordeon-movil" open>
                        <summary class="sidebar-titulo" id="que-es-guia">En esta guía</summary>
                        <nav class="sidebar-nav">
                            <ul>
                                <li id="preg-1"><a href="#que-es-ingreso-base" class="active"><span class="nav-num">1</span> Qué es el ingreso base y para qué sirve</a></li>
                                <li id="preg-2"><a href="#que-salarios"><span class="nav-num">2</span> Qué salarios se toman</a></li>
                                <li id="preg-3"><a href="#ripte"><span class="nav-num">3</span> Cómo se actualiza: el RIPTE</a></li>
                                <li id="preg-4"><a href="#revisar-sueldo"><span class="nav-num">4</span> Cómo saber si la ART tomó bien tu sueldo</a></li>
                                <li id="preg-5"><a href="#preguntas-frecuentes"><span class="nav-num">5</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿La ART tomó tu sueldo real?';
                    $descripcion = 'Revisamos tu liquidación sin cargo. Solo cobramos si vos cobrás.';
                    $ancho = '22';
                    $margen_top = '1.2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <p class="mt-20 fs-07 txt-gris-medio centro parpadeo-sidebar">
                    <span class="fs-18">✅</span> Solo cobramos si vos cobrás.
                </p>
            </section>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <article class="articulo-cuerpo">
            <section class="articulo-contenido-texto mt-50">

                <!-- SECCION 1 -->
                <section id="que-es-ingreso-base" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-1"><span class="num-sec">1</span> Qué es el ingreso base y para qué sirve</a></h2>
                    <p>Es el sueldo que la ART toma como punto de partida para calcular tu indemnización. No es lo único que cuenta, pero una diferencia en este número se traslada a todo el cálculo.</p>

                    <div class="custom-table-blog mt-30">
                        <div class="tr-blog header">
                            <div>Factor</div>
                            <div>Por qué importa</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>Ingreso base</strong></div>
                            <div>Es el sueldo de referencia: arranca el cálculo.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>Tu edad</strong></div>
                            <div>Interviene en el cálculo de la indemnización.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>Porcentaje de incapacidad</strong></div>
                            <div>Es el número principal que fija la Comisión Médica.</div>
                        </div>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 2 -->
                <section id="que-salarios" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-2"><span class="num-sec">2</span> Qué salarios se toman</a></h2>
                    <p>El art. 12 de la ley habla de "todos los salarios devengados", conforme al art. 1 del Convenio 95 de la OIT, y promedia el sueldo mensual. No se trata de un único recibo: se toma un promedio.</p>

                    <aside class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <div class="alerta-icon fs-18">🧾</div>
                        <p class="m-0 fs-09"><span class="subrayado-amarillo">Revisá tus recibos:</span> juntá los recibos de sueldo del período previo al accidente y compará con el valor que figura en la liquidación de la ART.</p>
                    </aside>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 3 -->
                <section id="ripte" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-3"><span class="num-sec">3</span> Cómo se actualiza: el RIPTE</a></h2>
                    <p>El ingreso base no queda congelado en la fecha del accidente. Se actualiza por la variación del RIPTE (Remuneración Imponible Promedio de los Trabajadores Estables) desde la primera manifestación invalidante hasta el momento de la liquidación.</p>
                    <p>Si la ART se atrasa en pagar, la ley prevé además intereses desde la mora, según el art. 770 del Código Civil y Comercial.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 4 -->
                <section id="revisar-sueldo" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-4"><span class="num-sec">4</span> Cómo saber si la ART tomó bien tu sueldo</a></h2>

                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>Pedí la liquidación y mirá qué ingreso base figura.</li>
                        <li>Compará con tus recibos: sueldo básico y demás conceptos.</li>
                        <li>Fijate si falta algún concepto que cobrabas habitualmente.</li>
                        <li>Si hay diferencia, consultá antes de aceptar cualquier número.</li>
                    </ul>

                    <p class="mt-30">No aceptes sin revisar: una diferencia en el ingreso base se arrastra a todo el cálculo. Probá con la <a href="<?= BASE_URL ?>calculadora-accidentes">calculadora de indemnización</a> y mirá también cómo funcionan los <a href="<?= BASE_URL ?>blog/nuevos-pisos-minimos-indemnizacion-2026">pisos mínimos</a>.</p>

                    <section class="mt-40" aria-label="Video relacionado">
                        <h3 class="mb-20"><?= render_icon('play', 'icono-chico mr-10') ?> Video</h3>
                        <div class="embed-video-blog">
                            <div class="instagram-wrapper">
                                <blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/reel/DdZ0CkdxVgL/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14">
                                    <a href="https://www.instagram.com/reel/DdZ0CkdxVgL/" target="_blank" rel="noopener noreferrer">Ver este reel de DerechosART en Instagram</a>
                                </blockquote>
                            </div>
                        </div>
                        <script async src="https://www.instagram.com/embed.js"></script>
                    </section>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 5 -->
                <section id="preguntas-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-5"><span class="num-sec">5</span> Preguntas frecuentes</a></h2>

                    <section class="lista-faq-blog">
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿El aguinaldo, las horas extra y los bonos cuentan para el ingreso base?</summary>
                            <p class="mt-15 fs-09">Los conceptos remunerativos que cobrabas habitualmente deben quedar reflejados en el promedio; no todos los rubros no remunerativos entran. Si la ART tomó solo el sueldo básico y vos cobrabas horas extra, adicionales o bonos de forma habitual, revisalo con un abogado: una diferencia en el promedio se multiplica en todo el cálculo.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Qué pasa si cobraba una parte del sueldo en negro?</summary>
                            <p class="mt-15 fs-09">El ingreso base debería reflejar tu salario real, no solo la parte registrada. Si cobrabas una porción sin registrar, esa diferencia se puede discutir con pruebas: recibos, transferencias, mensajes o testigos. Es un punto para trabajar con un abogado antes de aceptar la liquidación de la ART.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿El ingreso base se toma sobre el sueldo bruto o sobre lo que cobro en mano?</summary>
                            <p class="mt-15 fs-09">Se toma sobre la remuneración, no sobre el neto que te queda después de los descuentos. Por eso no sirve comparar con lo que efectivamente cobrabas en mano: hay que mirar los conceptos brutos de los recibos de sueldo.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Desde qué momento y hasta cuándo se actualiza el ingreso base por RIPTE?</summary>
                            <p class="mt-15 fs-09">Se actualiza por la variación del RIPTE desde la primera manifestación invalidante hasta la liquidación. Por eso, si la ART demora en pagar, el ingreso base se sigue actualizando; y si además hay mora, corresponden intereses (art. 770 del Código Civil y Comercial).</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Puedo reclamar si ya me pagaron con un ingreso base menor?</summary>
                            <p class="mt-15 fs-09">Sí, si la diferencia se puede probar. Cobrar no siempre cierra el reclamo, pero si firmaste un finiquito o un acuerdo hay que revisar qué aceptaste. Lo mejor es consultar cuanto antes con los recibos y la liquidación en mano.</p>
                        </details>
                    </section>

                    <div class="mt-40">
                        <?php
                            $titulo = 'No tenés que resolver esto solo/a';
                            $descripcion = 'Escribinos por WhatsApp al 11-2478-6144 y te explicamos tu caso sin compromiso.';
                            $ancho = '100%';
                            $margen_top = '1.5';
                            include __DIR__ . '/../componentes/cta-whatsapp.php';
                        ?>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- ENLACES INTERNOS DEL ARTICULO -->
                <?php
                    $guias = [
                        [
                            'titulo' => 'Calculadora de indemnización por accidente laboral',
                            'url' => 'calculadora-accidentes',
                            'descripcion' => 'Estimá tu indemnización con tu sueldo, tu edad y tu porcentaje de incapacidad.',
                        ],
                        [
                            'titulo' => 'Pisos mínimos de indemnización 2026',
                            'url' => 'blog/nuevos-pisos-minimos-indemnizacion-2026',
                            'descripcion' => 'Los montos mínimos vigentes que la ART nunca puede pagar por debajo.',
                        ],
                        [
                            'titulo' => 'Baremo 2026 completo explicado',
                            'url' => 'blog/baremo-2026-completo-explicado',
                            'descripcion' => 'Cómo se valúa cada secuela y de dónde sale tu porcentaje de incapacidad.',
                        ],
                    ];
                    $tituloBloque = 'Seguí leyendo';
                    $introBloque = 'Si querés entender el cálculo completo, estas guías te ayudan a revisar tu caso:';
                    include __DIR__ . '/../componentes/bloque-guias-relacionadas.php';
                ?>

                <footer class="articulo-footer-meta mt-50 flex-between fs-08 txt-gris-medio">
                    <span><span class="fs-18">✅</span> Solo cobramos si vos cobrás.</span>
                    <span class="italic"><span class="fs-18">⚖️</span> DerechosART · Estudio Jurídico Laboral · derechosart.com.ar · Guía 2026</span>
                </footer>

            </section>
        </article>

        <!-- AUTORIA Y FUENTES (E-E-A-T) -->
        <?php
            $AutorBlogSlug = 'romina-koniuch';
            include __DIR__ . '/../componentes/bloque-autor.php';
        ?>

    </section>
</main>
