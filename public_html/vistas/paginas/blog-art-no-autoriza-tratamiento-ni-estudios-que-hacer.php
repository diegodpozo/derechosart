<?php
/**
 * VISTA: LA ART NO ME AUTORIZA EL TRATAMIENTO NI LOS ESTUDIOS (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 24.557 (ART. 20), LEY 27.348 (ART. 1), RES. SRT 179/2015 (ART. 2).
 */

$FuentesNormativasBlog = 'Ley 24.557 (art. 20), Ley 27.348 (art. 1), Res. SRT 179/2015 (art. 2).';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>accidentes-de-trabajo">Accidentes laborales</a> &gt; <span class="txt-amarillo">ART no autoriza tratamiento</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">ACCIDENTES LABORALES</span>
                <h1 class="articulo-titulo">La ART no me autoriza el tratamiento ni los estudios: qu&eacute; hacer paso a paso</h1>

                <p class="articulo-lead">Te lastimaste trabajando, la ART te deber&iacute;a estar cuidando y, en cambio, te dan turnos que nunca llegan, te dicen que "todav&iacute;a no est&aacute; autorizado" o directamente no te contestan. Si te est&aacute; pasando, no est&aacute;s solo/a y no ten&eacute;s que resignarte: la ley obliga a la ART a darte el tratamiento.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Diciembre 2026</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 7 min</span>
                    <span class="pointer" data-print-page><?= render_icon('bookmark-solid', 'mr-5') ?> Guard&aacute; esta gu&iacute;a</span>
                </section>
            </header>
        </section>

        <aside class="blog-sidebar">
            <section class="sidebar-sticky">
                <div class="sidebar-nav-scroll">
                    <details class="sidebar-acordeon-movil" open>
                        <summary class="sidebar-titulo" id="que-es-guia">En esta gu&iacute;a</summary>
                        <nav class="sidebar-nav">
                            <ul>
                                <li id="preg-1"><a href="#que-tiene-que-dar" class="active"><span class="nav-num">1</span> Qu&eacute; tiene que darte la ART</a></li>
                                <li id="preg-2"><a href="#situaciones"><span class="nav-num">2</span> Situaciones frecuentes</a></li>
                                <li id="preg-3"><a href="#que-hacer"><span class="nav-num">3</span> Qu&eacute; hacer, paso a paso</a></li>
                                <li id="preg-4"><a href="#por-mi-cuenta"><span class="nav-num">4</span> Si te hac&eacute;s el estudio por tu cuenta</a></li>
                                <li id="preg-5"><a href="#indemnizacion"><span class="nav-num">5</span> C&oacute;mo afecta tu indemnizaci&oacute;n</a></li>
                                <li id="preg-6"><a href="#preguntas-frecuentes"><span class="nav-num">6</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿La ART no te da tratamiento?';
                    $descripcion = 'Te ayudamos a reclamar estudios, cirugías y rehabilitación. Respondemos en el día.';
                    $ancho = '22';
                    $margen_top = '1.2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <p class="mt-20 fs-07 txt-gris-medio centro parpadeo-sidebar">
                    <span class="fs-18">&#9989;</span> Solo cobramos si vos cobr&aacute;s.
                </p>
            </section>
        </aside>

        <article class="articulo-cuerpo">
            <section class="articulo-contenido-texto mt-50">

                <section class="seccion-bloque border-bottom pb-30 mb-40">
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> si la ART no autoriza tu tratamiento o tus estudios, reclam&aacute; por escrito, guard&aacute; la constancia y present&aacute; el reclamo ante la <strong>Superintendencia de Riesgos del Trabajo (SRT)</strong>. La ley obliga a la ART a darte asistencia m&eacute;dica y farmac&eacute;utica, pr&oacute;tesis y ortopedia, rehabilitaci&oacute;n y recalificaci&oacute;n profesional (art. 20 de la <a href="https://www.argentina.gob.ar/normativa/nacional/ley-24557-27971/actualizacion" target="_blank" rel="noopener">Ley 24.557</a>). Si no est&aacute;s de acuerdo con el tratamiento que te ofrecen, existe un tr&aacute;mite de <strong>divergencia en las prestaciones</strong> ante la Comisi&oacute;n M&eacute;dica.</p>
                </section>

                <section id="que-tiene-que-dar" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-1"><span class="num-sec">1</span> Qu&eacute; tiene que darte la ART</a></h2>
                    <p>El art. 20 de la <a href="https://www.argentina.gob.ar/normativa/nacional/ley-24557-27971/actualizacion" target="_blank" rel="noopener">Ley de Riesgos del Trabajo</a> establece las prestaciones "en especie" que la ART debe otorgar:</p>
                    <ul class="lista-check mt-20">
                        <li><strong>Asistencia m&eacute;dica y farmac&eacute;utica:</strong> consultas, estudios, medicamentos y cirug&iacute;as.</li>
                        <li><strong>Pr&oacute;tesis y ortopedia.</strong></li>
                        <li><strong>Rehabilitaci&oacute;n:</strong> kinesiolog&iacute;a y dem&aacute;s terapias.</li>
                        <li><strong>Recalificaci&oacute;n profesional.</strong></li>
                        <li><strong>Servicio funerario.</strong></li>
                    </ul>
                    <p class="mt-20">Es una obligaci&oacute;n legal: no depende de un favor ni de que tengas suerte con el prestador. La cobertura incluye lo que tu lesi&oacute;n necesite para el diagn&oacute;stico, el tratamiento y la rehabilitaci&oacute;n.</p>
                    <p class="mt-15"><a href="<?= BASE_URL ?>blog/que-cubre-la-art-y-que-no" class="link-underline">Ver qu&eacute; cubre la ART y qu&eacute; no cubre</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="situaciones" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-2"><span class="num-sec">2</span> Situaciones que vemos todos los d&iacute;as</a></h2>
                    <div class="custom-table-blog mt-20">
                        <div class="tr-blog header">
                            <div>Lo que pasa</div>
                            <div>Lo que ten&eacute;s que saber</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>Te dan turno para dentro de semanas</strong></div>
                            <div>Una demora irrazonable en estudios o tratamiento es un incumplimiento. Pedilo por escrito y dej&aacute; constancia.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>Te dicen "no est&aacute; autorizado"</strong></div>
                            <div>La autorizaci&oacute;n administrativa no puede dejarte sin atenci&oacute;n. Si el m&eacute;dico lo indic&oacute;, reclam&aacute; por escrito y ante la SRT.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>No te cubren la kinesiolog&iacute;a o los medicamentos</strong></div>
                            <div>La rehabilitaci&oacute;n y la farmacia son prestaciones en especie obligatorias (art. 20, Ley 24.557).</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>Te ofrecen un tratamiento con el que no est&aacute;s de acuerdo</strong></div>
                            <div>Pod&eacute;s iniciar el tr&aacute;mite de divergencia en las prestaciones ante la Comisi&oacute;n M&eacute;dica.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>La ART no contesta</strong></div>
                            <div>El silencio tambi&eacute;n es una respuesta: reclam&aacute; ante la SRT y guard&aacute; cada comprobante.</div>
                        </div>
                    </div>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="que-hacer" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-3"><span class="num-sec">3</span> Qu&eacute; hacer, paso a paso</a></h2>
                    <ol class="lista-numerada mt-20">
                        <li class="mb-20"><strong>Pedilo por escrito.</strong> Mand&aacute; un mail con constancia de env&iacute;o o un telegrama laboral gratuito (el telegrama obrero es gratuito desde cualquier sucursal del Correo Argentino). Llamar por tel&eacute;fono no deja prueba.</li>
                        <li class="mb-20"><strong>S&eacute; espec&iacute;fico/a.</strong> Escrib&iacute; qu&eacute; estudio, tratamiento o medicamento necesit&aacute;s, la fecha y el m&eacute;dico que lo indic&oacute;.</li>
                        <li class="mb-20"><strong>Guard&aacute; todo.</strong> &Oacute;rdenes m&eacute;dicas, mensajes, capturas, respuestas de la ART y comprobantes de cada turno.</li>
                        <li class="mb-20"><strong>Reclam&aacute; ante la SRT.</strong> Pod&eacute;s presentar la denuncia llamando al <strong>0800-666-6778</strong> o desde el sitio de la <a href="https://www.argentina.gob.ar/srt/comisionesmedicas/consultas" target="_blank" rel="noopener">SRT</a>. Cuando la SRT le requiere a la ART que te contacte, la ART tiene que hacerlo dentro de las 48 horas (Res. SRT 179/2015). Dejalo asentado y guard&aacute; el n&uacute;mero de reclamo.</li>
                        <li class="mb-20"><strong>Si no est&aacute;s de acuerdo con el tratamiento:</strong> pod&eacute;s iniciar el tr&aacute;mite de <a href="https://www.argentina.gob.ar/srt/trabajadores/cuando-solicitar-intervenci%C3%B3n-de-las-comisiones-medicas" target="_blank" rel="noopener">divergencia en las prestaciones en especie</a> ante la Comisi&oacute;n M&eacute;dica. Se inicia de forma personal y presencial, y para actuar ante la Comisi&oacute;n M&eacute;dica el patrocinio letrado es obligatorio (art. 1, Ley 27.348).</li>
                        <li class="mb-20"><strong>Consult&aacute; a un abogado antes de que pasen semanas.</strong> Cada d&iacute;a sin tratamiento puede dejar peores secuelas.</li>
                    </ol>

                    <aside class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <div class="fs-18" aria-hidden="true">&#9888;&#65039;</div>
                        <p class="m-0 fs-09"><strong>Cuidado:</strong> no dejes de ir a los turnos que s&iacute; te dan. La ART puede alegar "abandono de tratamiento", pero para suspenderte la prestaci&oacute;n en dinero por ese motivo no puede decidirlo sola: lo tiene que determinar la Comisi&oacute;n M&eacute;dica (art. 20, Ley 24.557).</p>
                    </aside>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="por-mi-cuenta" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-4"><span class="num-sec">4</span> &iquest;Y si me hago el estudio por mi cuenta?</a></h2>
                    <p>Si es una urgencia y no pod&eacute;s esperar, guard&aacute; la orden m&eacute;dica, la factura y todo lo que acredite que lo pediste antes a la ART. Eso puede servir despu&eacute;s para reclamar el reintegro.</p>
                    <p class="mt-20">Antes de gastar, consultanos. La mejor prueba es la que demuestra que la ART sab&iacute;a lo que necesitabas y no lo autoriz&oacute;.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="indemnizacion" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-5"><span class="num-sec">5</span> &iquest;Esto afecta mi indemnizaci&oacute;n?</a></h2>
                    <p>Indirectamente, s&iacute;. Un tratamiento que se demora o se corta puede dejar secuelas m&aacute;s graves o peor documentadas. El porcentaje de incapacidad se define despu&eacute;s del alta, y conviene llegar con tu historia cl&iacute;nica completa.</p>
                    <p class="mt-20">Para tener una referencia, prob&aacute; la <a href="<?= BASE_URL ?>calculadora-accidentes" class="link-underline">calculadora de indemnizaci&oacute;n</a>: el monto final depende de tu edad, tu sueldo y tu porcentaje de incapacidad. El c&aacute;lculo es orientativo y no reemplaza una revisi&oacute;n profesional de tu caso.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="preguntas-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-6"><span class="num-sec">6</span> Preguntas frecuentes</a></h2>

                    <div class="lista-faq-blog">
                    <details class="faq-item mb-15">
                        <summary class="faq-pregunta"><strong>&iquest;Qu&eacute; hago si la ART no me autoriza un estudio que me indic&oacute; el m&eacute;dico?</strong></summary>
                        <div class="faq-respuesta">
                            <p>Pedilo por escrito indicando qu&eacute; estudio es y qui&eacute;n lo indic&oacute;, guard&aacute; la respuesta y, si no lo autorizan o no contestan, present&aacute; el reclamo ante la SRT. La ART tiene la obligaci&oacute;n legal de darte la asistencia m&eacute;dica y los estudios que tu lesi&oacute;n requiere (art. 20, Ley 24.557).</p>
                        </div>
                    </details>

                    <details class="faq-item mb-15">
                        <summary class="faq-pregunta"><strong>&iquest;La ART puede dejar de pagarme porque falt&eacute; a un turno?</strong></summary>
                        <div class="faq-respuesta">
                            <p>No por decisi&oacute;n propia. La ley prev&eacute; que la ART puede suspender las prestaciones en dinero solo si la Comisi&oacute;n M&eacute;dica determina que te negaste de forma injustificada a recibir las prestaciones m&eacute;dicas. Igual, conviene no faltar y avisar por escrito cualquier imposibilidad.</p>
                        </div>
                    </details>

                    <details class="faq-item mb-15">
                        <summary class="faq-pregunta"><strong>&iquest;D&oacute;nde reclamo si la ART no me responde?</strong></summary>
                        <div class="faq-respuesta">
                            <p>Ante la SRT, por tel&eacute;fono al <strong>0800-666-6778</strong> o desde su sitio web. Tambi&eacute;n pod&eacute;s mandar un telegrama laboral gratuito a la ART para dejar constancia.</p>
                        </div>
                    </details>

                    <details class="faq-item mb-15">
                        <summary class="faq-pregunta"><strong>&iquest;Puedo cambiar de tratamiento si no estoy conforme?</strong></summary>
                        <div class="faq-respuesta">
                            <p>Si no est&aacute;s de acuerdo con el contenido o el alcance del tratamiento, existe el tr&aacute;mite de divergencia en las prestaciones en especie ante la Comisi&oacute;n M&eacute;dica, que se inicia de manera personal y presencial y con patrocinio letrado obligatorio (art. 1, Ley 27.348).</p>
                        </div>
                    </details>

                    <details class="faq-item mb-15">
                        <summary class="faq-pregunta"><strong>&iquest;Necesito abogado para reclamar el tratamiento?</strong></summary>
                        <div class="faq-respuesta">
                            <p>Para el reclamo ante la SRT no siempre, pero para los tr&aacute;mites ante la Comisi&oacute;n M&eacute;dica el patrocinio letrado es obligatorio (art. 1, Ley 27.348). En DerechosART solo cobramos si vos cobr&aacute;s.</p>
                        </div>
                    </details>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <footer class="articulo-footer-meta mt-50 flex-between fs-08">
                    <p>&#9989; Solo cobramos si vos cobr&aacute;s.</p>
                    <p>DerechosART &middot; Estudio Jur&iacute;dico Laboral &middot; derechosart.com.ar &middot; Gu&iacute;a 2026</p>
                </footer>

                <?php
                    $titulo = '¿La ART te niega estudios o tratamiento?';
                    $descripcion = 'Revisamos tu caso y te decimos cómo reclamar. Respondemos en el día.';
                    $ancho = '100%';
                    $margen_top = '2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <?php include __DIR__ . '/../componentes/bloque-autor.php'; ?>

            </section>
        </article>

    </section>
</main>
