<?php
/**
 * VISTA: CUANTO TARDA UNA INDEMNIZACION POR ACCIDENTE LABORAL (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 24.557, LEY 27.348, DECRETO 717/96, RESOLUCION SRT N° 5/2026.
 */

$FuentesNormativasBlog = 'Ley 24.557, Ley 27.348, Decreto 717/96, Resolución SRT N° 5/2026.';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <!-- CABECERA DEL ARTICULO -->
        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>accidentes-de-trabajo">Accidentes laborales</a> &gt; <span class="txt-amarillo">Cuánto tarda una indemnización por accidente laboral</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">ACCIDENTES LABORALES</span>
                <h1 class="articulo-titulo">Cuánto tarda una indemnización por accidente laboral: etapas y plazos</h1>

                <p class="articulo-lead">No hay un plazo único, pero cada etapa del trámite con la ART y la Comisión Médica tiene sus propios tiempos. Acá los ordenamos para que sepas en qué punto estás.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Diciembre 2026</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 5 min</span>
                    <span class="pointer" data-print-page><?= render_icon('bookmark-solid', 'mr-5') ?> Guardá esta guía</span>
                </section>
            </header>

            <?php
                $TldrTexto = '<strong>Datos clave:</strong> 10 días hábiles para que la ART acepte o rechace el accidente · 60 días hábiles de plazo legal de la Comisión Médica para resolver · 2 años para reclamar antes de que prescriba · el tratamiento hasta el alta es variable.<br><br><strong>Respuesta corta:</strong> ¿Cuánto tarda una indemnización por accidente laboral? Depende de cuánto dure tu tratamiento y de si estás de acuerdo con el porcentaje de incapacidad. La ART tiene 10 días hábiles para aceptar o rechazar el accidente (con una prórroga posible de 10 más) y la Comisión Médica tiene un plazo legal de 60 días hábiles para resolver. En la práctica, el tratamiento y las impugnaciones pueden sumar varios meses.';
                $TldrFuente = 'Ley 24.557, Ley 27.348, Decreto 717/96 y Resolución SRT N° 5/2026';
                $TldrFuenteUrl = 'https://www.argentina.gob.ar/srt';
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
                                <li id="preg-1"><a href="#etapas-tramite" class="active"><span class="nav-num">1</span> Las etapas del trámite y cuánto puede llevar cada una</a></li>
                                <li id="preg-2"><a href="#demoras-tramite"><span class="nav-num">2</span> Qué hace que el trámite se demore</a></li>
                                <li id="preg-3"><a href="#como-no-perder-tiempo"><span class="nav-num">3</span> Qué podés hacer para no perder tiempo</a></li>
                                <li id="preg-4"><a href="#plazos-en-contra"><span class="nav-num">4</span> Los plazos que corren en tu contra</a></li>
                                <li id="preg-5"><a href="#preguntas-frecuentes"><span class="nav-num">5</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿Querés saber en qué etapa estás?';
                    $descripcion = 'No tenés que resolver esto solo/a. Escribinos por WhatsApp al 11-2478-6144 y te explicamos tu caso sin compromiso.';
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
                <section id="etapas-tramite" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-1"><span class="num-sec">1</span> Las etapas del trámite y cuánto puede llevar cada una</a></h2>
                    <p>Pensalo como un camino con cinco paradas. Cada una tiene su propio reloj:</p>

                    <div class="custom-table-blog mt-30">
                        <div class="tr-blog-3cols header">
                            <div>Etapa</div>
                            <div>Plazo de referencia</div>
                            <div>Qué pasa</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Denuncia y atención médica</strong></div>
                            <div>Desde el primer día</div>
                            <div>La ART tiene que darte atención médica y cubrir estudios y tratamiento.</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Aceptación o rechazo</strong></div>
                            <div>10 días hábiles (prórroga posible de 10 más)</div>
                            <div>Si la ART no te notifica un rechazo en ese plazo, queda obligada a darte todas las prestaciones.</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Tratamiento</strong></div>
                            <div>Depende de la lesión</div>
                            <div>Seguís en tratamiento y con tu <a href="<?= BASE_URL ?>blog/incapacidad-laboral-temporaria-ilt">prestación por incapacidad temporaria</a> hasta el alta.</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Alta médica</strong></div>
                            <div>Plazo corto para discutirla (5 días hábiles)</div>
                            <div>Si no estás de acuerdo con el alta, el plazo para cuestionarla corre desde que te notifican.</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Determinación del porcentaje</strong></div>
                            <div>Hasta 60 días hábiles en la Comisión Médica</div>
                            <div>Te evalúan y fijan tu porcentaje de incapacidad.</div>
                        </div>
                    </div>

                    <aside class="alerta-importante mt-30 p-25 bg-amarillo-opaco border-radius-15 flex-start gap-20">
                        <div class="alerta-icon fs-18">💰</div>
                        <p class="m-0 fs-09"><span class="subrayado-amarillo">Cobro:</span> el pago llega después de que el porcentaje queda firme o de que hay acuerdo. Ese momento depende de si vos o la ART impugnan el dictamen.</p>
                    </aside>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 2 -->
                <section id="demoras-tramite" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-2"><span class="num-sec">2</span> Qué hace que el trámite se demore</a></h2>

                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>Un tratamiento largo: cirugías, rehabilitación o estudios que se repiten.</li>
                        <li>Que la ART no te llame después del alta para iniciar la evaluación.</li>
                        <li>Una divergencia por el alta o por el porcentaje que hay que resolver antes de seguir.</li>
                        <li>Documentación incompleta: estudios, informes o la denuncia que faltan.</li>
                        <li>Impugnaciones del dictamen, que abren una instancia más.</li>
                    </ul>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 3 -->
                <section id="como-no-perder-tiempo" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-3"><span class="num-sec">3</span> Qué podés hacer para no perder tiempo</a></h2>

                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li><strong>Denunciá enseguida.</strong> Si tu empleador no lo hace, podés hacerlo vos.</li>
                        <li>Guardá todo desde el primer día: estudios, recetas, certificados y mensajes con la ART.</li>
                        <li>No dejes pasar los plazos del alta: si no estás recuperado, actuá apenas te notifiquen.</li>
                        <li>Revisá el porcentaje antes de aceptarlo. Si no refleja lo que te pasó, hay formas de cuestionarlo. Para ir a la Comisión Médica el patrocinio letrado es obligatorio.</li>
                        <li>Hacé seguimiento: si la ART no avanza, existen herramientas para impulsar el trámite.</li>
                    </ul>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <!-- SECCION 4 -->
                <section id="plazos-en-contra" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-4"><span class="num-sec">4</span> Los plazos que corren en tu contra</a></h2>

                    <aside class="alerta-importante mt-30 p-25 bg-amarillo-opaco border-radius-15 flex-start gap-20">
                        <div class="alerta-icon fs-18">⚠️</div>
                        <p class="m-0 fs-09"><strong>Ojo con estos dos:</strong> el plazo para discutir el alta médica es corto. Y el reclamo en sí prescribe a los 2 años (art. 44 de la Ley 24.557). Esperar "a ver qué pasa" puede costarte el derecho.</p>
                    </aside>

                    <p class="mt-30">Si querés entender cada paso, leé nuestra <a href="<?= BASE_URL ?>blog/accidente-laboral-guia-2026">guía completa de accidente laboral</a> y, si ya tenés el alta, <a href="<?= BASE_URL ?>blog/me-dieron-el-alta-de-la-art-pero-sigo-con-dolor-que-hacer">qué hacer si seguís con dolor</a>. También podés usar la <a href="<?= BASE_URL ?>calculadora-accidentes">calculadora de indemnización</a> como referencia.</p>

                    <section class="mt-40" aria-label="Video relacionado">
                        <h3 class="mb-20"><?= render_icon('play', 'icono-chico mr-10') ?> Video</h3>
                        <div class="embed-video-blog">
                            <div class="instagram-wrapper">
                                <blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/p/DbUQKXADesM/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14">
                                    <a href="https://www.instagram.com/p/DbUQKXADesM/?utm_source=ig_embed&amp;utm_campaign=loading" target="_blank" rel="noopener noreferrer">Una publicación compartida de Derechos Art | Abogados accidentes laborales y despidos (@derechosart)</a>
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
                            <summary class="fw-700 pointer">¿Cuánto tarda en general una indemnización por accidente laboral?</summary>
                            <p class="mt-15 fs-09">No hay un plazo fijo. Depende de cuánto dure el tratamiento, de cuándo te dan el alta y de si el porcentaje de incapacidad queda firme o se discute. En general puede llevar varios meses.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Cuánto tiene la ART para aceptar o rechazar un accidente laboral?</summary>
                            <p class="mt-15 fs-09">La ART tiene 10 días hábiles para aceptar o rechazar el accidente, con una prórroga posible de 10 días más. Si en ese tiempo no te notifica el rechazo, queda obligada a darte todas las prestaciones de la Ley de Riesgos del Trabajo.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Cuánto tarda la Comisión Médica en resolver?</summary>
                            <p class="mt-15 fs-09">La ley fija un plazo de 60 días hábiles para que la Comisión Médica resuelva. Puede demorarse si hacen falta estudios complementarios.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Qué pasa si la ART no me llama después del alta?</summary>
                            <p class="mt-15 fs-09">No te quedes esperando: los plazos de prescripción corren igual. Podés iniciar el trámite ante la Comisión Médica con patrocinio letrado para que evalúen tus secuelas.</p>
                        </details>

                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Cuánto tiempo tengo para reclamar a la ART?</summary>
                            <p class="mt-15 fs-09">El reclamo prescribe a los 2 años (art. 44, Ley 24.557). Conviene revisar tu fecha exacta con un abogado, porque el momento desde el que se cuenta puede variar según tu caso.</p>
                        </details>
                    </section>

                    <div class="mt-40">
                        <?php
                            $titulo = '¿Tu trámite con la ART está demorado?';
                            $descripcion = 'No tenés que resolver esto solo/a. Escribinos por WhatsApp al 11-2478-6144 y te explicamos tu caso sin compromiso.';
                            $ancho = '100%';
                            $margen_top = '1.5';
                            include __DIR__ . '/../componentes/cta-whatsapp.php';
                        ?>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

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
