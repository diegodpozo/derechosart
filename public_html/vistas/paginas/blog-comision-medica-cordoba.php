<?php
/**
 * VISTA: COMISION MEDICA CORDOBA (ARTICULO DE BLOG)
 * PORTADO DESDE MAQUETA comision-medica-cordoba.html (SIN CSS EMBEBIDO).
 * USA SOLO CLASES DEL CSS DEL SITIO, render_icon(), CTA Y BLOQUE AUTOR.
 */
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>comisiones-medicas">Comisiones Médicas</a> &gt; <span class="txt-amarillo">Córdoba</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">COMISIÓN MÉDICA</span>
                <h1 class="articulo-titulo">Comisión Médica de Córdoba (CM 5): qué zonas cubre y cómo reclamar</h1>

                <p class="articulo-lead">Si te accidentaste trabajando en Córdoba y la ART te dio el alta o fijó un porcentaje de incapacidad que no te convence, el reclamo pasa por la Comisión Médica. Te explicamos qué sede te corresponde, qué llevar y qué hacer si no estás de acuerdo con el dictamen.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Diciembre 2026</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 8 min</span>
                    <span class="pointer" data-print-page><?= render_icon('bookmark-solid', 'mr-5') ?> Guardá esta guía</span>
                </section>
            </header>
        </section>

        <aside class="blog-sidebar">
            <section class="sidebar-sticky">
                <section class="sidebar-nav-scroll">
                    <details class="sidebar-acordeon-movil" open>
                        <summary class="sidebar-titulo" id="que-es-guia">En esta guía</summary>
                        <nav class="sidebar-nav">
                            <ul>
                                <li id="preg-1"><a href="#que-es" class="active"><span class="nav-num">1</span> Por qué existe</a></li>
                                <li id="preg-2"><a href="#cual-corresponde"><span class="nav-num">2</span> Cuál te corresponde</a></li>
                                <li id="preg-3"><a href="#que-llevar"><span class="nav-num">3</span> Qué llevar</a></li>
                                <li id="preg-4"><a href="#como-es-tramite"><span class="nav-num">4</span> Cómo es el trámite</a></li>
                                <li id="preg-5"><a href="#si-no-estas-de-acuerdo"><span class="nav-num">5</span> Si no estás de acuerdo</a></li>
                                <li id="preg-6"><a href="#ayuda-cordoba"><span class="nav-num">6</span> Ayuda en Córdoba</a></li>
                                <li id="preg-7"><a href="#preguntas-frecuentes"><span class="nav-num">7</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </section>

                <?php
                    $titulo = "¿Tenés turno en la Comisión Médica de Córdoba?";
                    $descripcion = "Revisamos tu caso antes del examen y te decimos qué conviene llevar. Respondemos en el día.";
                    $ancho = "22";
                    $margen_top = "1.2";
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <p class="mt-20 fs-07 txt-gris-medio centro parpadeo-sidebar">Solo cobramos si vos cobrás.</p>
            </section>
        </aside>

        <article class="articulo-cuerpo">
            <section class="articulo-contenido-texto mt-50">

                <section class="seccion-bloque border-bottom pb-30 mb-40">
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> en la provincia de Córdoba funcionan las Comisiones Médicas <strong>N° 5</strong> (Ciudad de Córdoba, con delegaciones en San Francisco y Villa Dolores), <strong>N° 6</strong> (Villa María, con delegaciones en Bell Ville y Río Tercero) y <strong>N° 33</strong> (segunda circunscripción judicial, con delegación en Laboulaye). Si no estás de acuerdo con el dictamen, en Córdoba la revisión se hace ante la <strong>Justicia laboral provincial</strong> dentro de los plazos que fija la normativa local. Conviene consultar apenas te notifican.</p>
                </section>

                <section id="que-es" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-1"><span class="num-sec">1</span> Por qué existe la Comisión Médica</a></h2>
                    <p>La Comisión Médica es un organismo de la SRT donde se resuelven los reclamos del trabajador accidentado antes de ir a juicio. Ahí se define, por ejemplo, el porcentaje de incapacidad, si el alta fue correcta o si hay secuelas vinculadas al accidente.</p>
                    <p class="mt-20">En Córdoba interviene porque la provincia adhirió al sistema mediante la Ley provincial 10.456. Por eso, el trámite médico-administrativo pasa primero por la Comisión Médica que te corresponde.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="cual-corresponde" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-2"><span class="num-sec">2</span> Qué Comisión Médica te corresponde</a></h2>
                    <p>La competencia sigue el mapa judicial de la provincia. Si tenés dudas sobre cuál te toca, conviene verificarlo antes de iniciar el trámite.</p>

                    <table class="custom-table-blog mt-20" aria-label="Comisiones médicas de Córdoba por sede y delegaciones">
                        <thead>
                            <tr>
                                <th scope="col">Comisión</th>
                                <th scope="col">Sede</th>
                                <th scope="col">Delegaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">CM N° 5 (5 A, 5 B y 5 C)</th>
                                <td>Ciudad de Córdoba</td>
                                <td>San Francisco y Villa Dolores</td>
                            </tr>
                            <tr>
                                <th scope="row">CM N° 6</th>
                                <td>Villa María</td>
                                <td>Bell Ville y Río Tercero</td>
                            </tr>
                            <tr>
                                <th scope="row">CM N° 33</th>
                                <td>Segunda circunscripción judicial</td>
                                <td>Laboulaye</td>
                            </tr>
                        </tbody>
                    </table>

                    <p class="mt-20">La sede de la CM 5 en Córdoba capital atiende en Rivadavia 765/767. Podés ver la dirección y cómo llegar en la página de <a href="<?= BASE_URL ?>comisiones-medicas#cordoba">Comisiones Médicas de Córdoba</a>.</p>
                    <section class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <p class="m-0 fs-09"><strong>Antes de iniciar:</strong> confirmá la sede según tu domicilio o lugar de trabajo. Presentarte en la comisión equivocada puede hacerte perder tiempo.</p>
                    </section>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="que-llevar" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-3"><span class="num-sec">3</span> Qué llevar al turno</a></h2>
                    <p>No vayas “de memoria”: llevar la documentación ordenada ayuda a que el caso quede bien planteado.</p>
                    <ul class="lista-check mt-20">
                        <li><strong>DNI.</strong></li>
                        <li><strong>Denuncia del accidente</strong> o constancia de atención de la ART.</li>
                        <li><strong>Estudios médicos:</strong> radiografías, resonancias, informes y certificados.</li>
                        <li><strong>Constancia del alta médica</strong> y notificaciones de la ART.</li>
                        <li><strong>Telegramas o mails</strong> intercambiados con la ART y el empleador.</li>
                        <li><strong>Recibos de sueldo.</strong></li>
                    </ul>
                    <p class="mt-20">En la Comisión Médica el patrocinio letrado es obligatorio (art. 1, Ley 27.348). Los honorarios se cobran sobre el resultado obtenido, no por adelantado en la consulta inicial.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="como-es-tramite" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-4"><span class="num-sec">4</span> Cómo es el trámite, en pocas palabras</a></h2>
                    <ol class="lista-numerada mt-20">
                        <li class="mb-20"><strong>Se inicia el trámite.</strong> Puede ser por divergencia en el alta, determinación de incapacidad u otra diferencia con la ART.</li>
                        <li class="mb-20"><strong>Te citan a examen y audiencia médica.</strong> Podés aportar tus propios estudios y antecedentes.</li>
                        <li class="mb-20"><strong>La Comisión Médica emite un dictamen.</strong> Ahí se fija el porcentaje y los fundamentos.</li>
                        <li class="mb-20"><strong>Si no estás de acuerdo, hay que actuar rápido.</strong> Los plazos son acotados y dependen del tipo de caso.</li>
                    </ol>
                    <p class="mt-20">Para prepararte mejor, mirá <a href="<?= BASE_URL ?>blog/examen-comision-medica-preguntas-preparacion">cómo es el examen en la Comisión Médica</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="si-no-estas-de-acuerdo" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-5"><span class="num-sec">5</span> Si no estás de acuerdo con el dictamen</a></h2>
                    <p>En Córdoba, la revisión judicial del dictamen se presenta ante la <strong>Justicia laboral de la Provincia de Córdoba</strong>, no ante la Justicia federal. La Ley provincial 10.456 y el Código Procesal del Trabajo (Ley 7987) fijan las reglas y plazos procesales aplicables.</p>
                    <p class="mt-20">Como los plazos son acotados y pueden variar según la actuación, revisá el dictamen con un abogado apenas te lo notifiquen. Si dejás pasar el tiempo, podés perder la vía de reclamo.</p>
                    <p class="mt-20">También podés ver <a href="<?= BASE_URL ?>blog/como-apelar-dictamen-comision-medica">cómo apelar el dictamen de la Comisión Médica</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="ayuda-cordoba" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-6"><span class="num-sec">6</span> ¿Podemos ayudarte en Córdoba?</a></h2>
                    <p>Tenemos oficina en Córdoba: 27 de Abril 276. También podemos asesorarte de forma virtual. Si necesitás revisar un alta, un porcentaje o un dictamen, <a href="<?= BASE_URL ?>contacto">escribinos</a> y vemos tu caso.</p>
                    <p class="mt-20">También podés consultar la guía general de <a href="<?= BASE_URL ?>abogados-art-cordoba">abogados ART en Córdoba</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="preguntas-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-7"><span class="num-sec">7</span> Preguntas frecuentes</a></h2>

                    <div class="lista-faq-blog">
                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Cuántas Comisiones Médicas hay en Córdoba?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Funcionan la CM N° 5 (Ciudad de Córdoba, con delegaciones en San Francisco y Villa Dolores), la CM N° 6 (Villa María, con delegaciones en Bell Ville y Río Tercero) y la CM N° 33 (segunda circunscripción judicial, con delegación en Laboulaye).</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Cuál es la Comisión Médica de Córdoba capital?</strong></summary>
                            <div class="faq-respuesta">
                                <p>La Comisión Médica N° 5, con asiento en la ciudad de Córdoba. Atiende en Rivadavia 765/767, de lunes a viernes de 8 a 15 h.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Qué fuero revisa el dictamen en Córdoba?</strong></summary>
                            <div class="faq-respuesta">
                                <p>La Justicia laboral de la Provincia de Córdoba, no la Justicia federal. Por eso conviene actuar con asesoramiento apenas te notifican la resolución.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Es obligatorio ir con abogado a la Comisión Médica?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Sí. El patrocinio letrado es obligatorio (art. 1, Ley 27.348). Los honorarios se cobran sobre el resultado obtenido.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Qué hago si no estoy de acuerdo con el porcentaje de incapacidad?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Podés cuestionar el dictamen dentro de los plazos legales. Revisá el porcentaje y las secuelas con un abogado antes de firmar o dejar vencer el plazo. Mirá también <a href="<?= BASE_URL ?>blog/como-apelar-dictamen-comision-medica">cómo apelar el dictamen de la Comisión Médica</a>.</p>
                            </div>
                        </details>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <footer class="articulo-footer-meta mt-50 flex-between fs-08">
                    <p>Solo cobramos si vos cobrás.</p>
                    <p>DerechosART · Estudio Jurídico Laboral · derechosart.com.ar · Guía 2026</p>
                </footer>

                <?php
                    $titulo = "¿Te notificaron un dictamen de la Comisión Médica?";
                    $descripcion = "Te revisamos el dictamen y los plazos para actuar en Córdoba. Sin compromiso.";
                    $ancho = "100%";
                    $margen_top = "1.5";
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>
                        <footer class="cta-whatsapp-boton-contenedor">
                            <a href="https://wa.me/5491124786144" target="_blank" rel="noopener" class="cta-whatsapp-boton-link">ESCRIBINOS <svg class="svg-inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 89.4c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg></a>
                        </footer>
                    </section>
                </section>

                <?php
                    $FuentesNormativasBlog = 'Ley 24.557 (LRT), Ley 27.348, Ley provincial 10.456 (Córdoba), Código Procesal del Trabajo de Córdoba (Ley 7987) y normativa SRT aplicable.';
                    include __DIR__ . '/../componentes/bloque-autor.php';
                ?>

            </section>
        </article>

    </section>
</main>
