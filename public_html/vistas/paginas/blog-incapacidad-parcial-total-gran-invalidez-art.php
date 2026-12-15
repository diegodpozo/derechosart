<?php
$FuentesNormativasBlog = 'Ley 24.557 (arts. 8, 14, 15 y 17), Ley 26.773 (arts. 2 y 17.1), Decreto 472/2014 (art. 2), Decreto 549/2025, Res. SRT 39/2026.';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>tabla-incapacidad">Baremo Laboral</a> &gt; <span class="txt-amarillo">Incapacidad parcial, total y gran invalidez</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">BAREMO LABORAL</span>
                <h1 class="articulo-titulo">Incapacidad parcial, total y gran invalidez: diferencias y c&oacute;mo se paga cada una</h1>

                <p class="articulo-lead">Cuando la ART habla de &ldquo;incapacidad&rdquo; no habla de una sola cosa. Seg&uacute;n el porcentaje que te fijen, cambia el tipo de incapacidad y tambi&eacute;n lo que cobr&aacute;s. En esta gu&iacute;a te explicamos qu&eacute; significa cada nivel y c&oacute;mo se paga en 2026.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Diciembre 2026</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 6 min</span>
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
                                <li id="preg-1"><a href="#temporaria-permanente" class="active"><span class="nav-num">1</span> Temporaria y permanente</a></li>
                                <li id="preg-2"><a href="#tres-tipos"><span class="nav-num">2</span> Los tres tipos de incapacidad</a></li>
                                <li id="preg-3"><a href="#como-se-paga"><span class="nav-num">3</span> C&oacute;mo se paga cada una</a></li>
                                <li id="preg-4"><a href="#quien-fija"><span class="nav-num">4</span> Qui&eacute;n fija el porcentaje</a></li>
                                <li id="preg-5"><a href="#que-hacer"><span class="nav-num">5</span> Qu&eacute; pod&eacute;s hacer</a></li>
                                <li id="preg-6"><a href="#preguntas-frecuentes"><span class="nav-num">6</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿Tenés dudas sobre tu incapacidad?';
                    $descripcion = 'Revisamos tu dictamen y te explicamos cuánto te corresponde. Respondemos en el día.';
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
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> la incapacidad permanente es parcial cuando el porcentaje es menor al 66% y total cuando llega al 66% o m&aacute;s. La gran invalidez es una incapacidad total en la que, adem&aacute;s, necesit&aacute;s asistencia continua de otra persona para los actos elementales de la vida. En los casos nuevos, la indemnizaci&oacute;n por incapacidad parcial o total se cobra en un solo pago; la gran invalidez suma, adem&aacute;s, una prestaci&oacute;n adicional mensual por la asistencia.</p>
                    <p class="mt-20"><strong>Datos clave:</strong></p>
                    <ul class="lista-check mt-10">
                        <li>Menos de 66%: incapacidad permanente parcial.</li>
                        <li>66% o m&aacute;s: incapacidad permanente total.</li>
                        <li>Incapacidad total + necesidad de asistencia continua: gran invalidez.</li>
                        <li>ILT: se paga mes a mes mientras dura el tratamiento.</li>
                        <li>Incapacidad permanente parcial o total (casos nuevos): pago &uacute;nico.</li>
                        <li>Gran invalidez: pago &uacute;nico de la total + adicional mensual por asistencia.</li>
                    </ul>
                </section>

                <section id="temporaria-permanente" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-1"><span class="num-sec">1</span> Primero: temporaria y permanente</a></h2>
                    <p>Mientras est&aacute;s en tratamiento y no pod&eacute;s trabajar, pero se espera que te recuperes, est&aacute;s en <strong>incapacidad laboral temporaria</strong> (ILT). Si despu&eacute;s del alta quedan secuelas, se eval&uacute;a la <strong>incapacidad permanente</strong>. Si quer&eacute;s ver la primera etapa, mir&aacute; <a href="<?= BASE_URL ?>blog/incapacidad-laboral-temporaria-ilt" class="link-underline">qu&eacute; es la ILT, cu&aacute;nto dura y c&oacute;mo se cobra</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="tres-tipos" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-2"><span class="num-sec">2</span> Los tres tipos de incapacidad permanente</a></h2>

                    <table class="custom-table-blog mt-20">
                        <thead>
                            <tr class="tr-blog-3cols">
                                <th>Tipo</th>
                                <th>Cu&aacute;ndo es</th>
                                <th>C&oacute;mo se cobra</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="tr-blog-3cols">
                                <td><strong>Parcial</strong></td>
                                <td>El porcentaje de incapacidad es menor al 66%.</td>
                                <td>Pago &uacute;nico. Si supera el 50% y es menor al 66%, se suma una compensaci&oacute;n adicional de pago &uacute;nico.</td>
                            </tr>
                            <tr class="tr-blog-3cols">
                                <td><strong>Total</strong></td>
                                <td>El porcentaje es del 66% o m&aacute;s.</td>
                                <td>Pago &uacute;nico, m&aacute;s una compensaci&oacute;n adicional de pago &uacute;nico.</td>
                            </tr>
                            <tr class="tr-blog-3cols">
                                <td><strong>Gran invalidez</strong></td>
                                <td>Incapacidad total y necesidad de asistencia continua de otra persona.</td>
                                <td>Pago &uacute;nico de la incapacidad total, m&aacute;s un adicional mensual por la asistencia.</td>
                            </tr>
                        </tbody>
                    </table>

                    <section class="flex-between flex-wrap gap-15 bg-gris p-15 border-radius-15 fs-08">
                        <p class="m-0">*porcentajes a nivel explicativo. Para hacer tu c&aacute;lculo personalizado, and&aacute; a</p>
                        <a href="<?= BASE_URL ?>calculadora-accidentes" class="btn-capsula">Calculadora de accidentes</a>
                    </section>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="como-se-paga" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-3"><span class="num-sec">3</span> C&oacute;mo se paga cada una</a></h2>
                    <p>Desde la <a href="https://www.argentina.gob.ar/normativa/nacional/ley-26773-2012-203798/actualizacion" target="_blank" rel="noopener">Ley 26.773</a>, las antiguas rentas peri&oacute;dicas pasaron a pagos &uacute;nicos en las contingencias nuevas. Por eso, confundir incapacidad total con &ldquo;una pensi&oacute;n mensual&rdquo; es un error frecuente. La excepci&oacute;n son las <strong>prestaciones en ejecuci&oacute;n</strong>: las rentas que ya se estaban pagando antes de esa ley siguen su curso.</p>

                    <ul class="lista-check mt-20">
                        <li><strong>ILT:</strong> prestaci&oacute;n mensual mientras dura el tratamiento.</li>
                        <li><strong>ILP parcial o total:</strong> indemnizaci&oacute;n de pago &uacute;nico en los casos nuevos.</li>
                        <li><strong>Gran invalidez:</strong> misma indemnizaci&oacute;n de pago &uacute;nico, m&aacute;s un adicional mensual por asistencia.</li>
                    </ul>

                    <section class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <p class="m-0 fs-09"><strong>No confundas conceptos:</strong> los valores adicionales que publica la SRT por semestre son <strong>pagos &uacute;nicos</strong>. El adicional por gran invalidez es otra prestaci&oacute;n, de car&aacute;cter mensual, y su valor se consulta por separado en la <a href="https://www.argentina.gob.ar/srt/art/pagos-art/gran-invalidez" target="_blank" rel="noopener">ficha oficial de la SRT</a>.</p>
                    </section>

                    <h3 class="mt-40 mb-0">Montos de referencia vigentes</h3>
                    <p class="mt-15">Seg&uacute;n la <a href="https://www.argentina.gob.ar/normativa/nacional/resoluci%C3%B3n-39-2026-429582/texto" target="_blank" rel="noopener">Resoluci&oacute;n SRT 39/2026</a>, para contingencias con fecha de primera manifestaci&oacute;n entre el 1&deg; de septiembre de 2026 y el 28 de febrero de 2027, las compensaciones adicionales de pago &uacute;nico son:</p>
                    <ul class="lista-check mt-20">
                        <li><strong>$50.824.055</strong> para incapacidad parcial superior al 50% e inferior al 66%.</li>
                        <li><strong>$63.530.069</strong> para incapacidad total definitiva y gran invalidez.</li>
                    </ul>
                    <p class="mt-20">Son valores de referencia, no el monto final de tu indemnizaci&oacute;n: ese n&uacute;mero depende de tu edad, tu ingreso base y el porcentaje que te fijen. Pod&eacute;s ver la <a href="https://www.argentina.gob.ar/srt/art/pagos-art/incapacidad-laboral-permanente" target="_blank" rel="noopener">explicaci&oacute;n oficial de la SRT sobre la incapacidad permanente</a> y la <a href="https://www.argentina.gob.ar/srt/art/pagos-art/gran-invalidez" target="_blank" rel="noopener">ficha de gran invalidez</a>.</p>
                    <p class="mt-15"><a href="<?= BASE_URL ?>calculadora-accidentes" class="link-underline">Probar la calculadora de accidentes</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="quien-fija" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-4"><span class="num-sec">4</span> Qui&eacute;n fija el porcentaje</a></h2>
                    <p>El porcentaje lo determina la ART y, si se discute, la <strong>Comisi&oacute;n M&eacute;dica</strong>, aplicando el baremo vigente. Desde febrero de 2026 rige la nueva tabla del <a href="https://www.argentina.gob.ar/normativa/nacional/decreto-549-2025-415990/texto" target="_blank" rel="noopener">Decreto 549/2025</a>, que entr&oacute; en vigor a los 180 d&iacute;as corridos de su publicaci&oacute;n y se aplica a las determinaciones que todav&iacute;a no se hayan dictado.</p>
                    <p class="mt-20">Ese baremo asigna un valor concreto a cada secuela, sin rangos. Unos pocos puntos pueden cambiar el tipo de incapacidad y, por lo tanto, el monto. Si el n&uacute;mero no refleja lo que te pas&oacute;, pod&eacute;s cuestionarlo ante la <strong>Comisi&oacute;n M&eacute;dica</strong>: mir&aacute; <a href="<?= BASE_URL ?>blog/examen-comision-medica-preguntas-preparacion" class="link-underline">c&oacute;mo prepararte para el examen m&eacute;dico</a> y <a href="<?= BASE_URL ?>blog/como-apelar-dictamen-comision-medica" class="link-underline">c&oacute;mo apelar el dictamen</a>.</p>
                    <p class="mt-20">Antes de firmar un acuerdo, ped&iacute; el dictamen y revis&aacute; <a href="<?= BASE_URL ?>tabla-incapacidad" class="link-underline">la tabla de incapacidades</a> con tu diagn&oacute;stico puntual.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="que-hacer" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-5"><span class="num-sec">5</span> Qu&eacute; pod&eacute;s hacer</a></h2>
                    <ul class="lista-check mt-20">
                        <li>Ped&iacute; tu dictamen y fijate qu&eacute; porcentaje y qu&eacute; tipo de incapacidad figura.</li>
                        <li>Revis&aacute; si te evaluaron todas las secuelas y no solo la lesi&oacute;n principal.</li>
                        <li>Si necesit&aacute;s asistencia continua de otra persona, verific&aacute; que se haya evaluado la gran invalidez.</li>
                        <li>Consult&aacute; antes de aceptar el porcentaje: cambiarlo despu&eacute;s es m&aacute;s dif&iacute;cil.</li>
                        <li>Us&aacute; la calculadora solo como referencia: el monto final depende de tu edad, tu sueldo y tu porcentaje.</li>
                    </ul>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al &iacute;ndice</a>
                </section>

                <section id="preguntas-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-6"><span class="num-sec">6</span> Preguntas frecuentes</a></h2>

                    <div class="lista-faq-blog">
                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>&iquest;Cu&aacute;ndo una incapacidad es parcial y cu&aacute;ndo es total?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Es parcial cuando el porcentaje es menor al 66% y total cuando llega al 66% o m&aacute;s. El porcentaje lo determina la Comisi&oacute;n M&eacute;dica seg&uacute;n el baremo vigente, hoy el del Decreto 549/2025.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>&iquest;La incapacidad total se cobra de una sola vez?</strong></summary>
                            <div class="faq-respuesta">
                                <p>En los casos nuevos, s&iacute;: se cobra como indemnizaci&oacute;n de pago &uacute;nico, con las compensaciones adicionales que correspondan. La excepci&oacute;n son las prestaciones en ejecuci&oacute;n, es decir, rentas que ya estaban en curso antes de la Ley 26.773.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>&iquest;Qu&eacute; es la gran invalidez?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Es una incapacidad total en la que adem&aacute;s necesit&aacute;s la asistencia continua de otra persona para los actos elementales de la vida. Cobr&aacute;s la indemnizaci&oacute;n de la incapacidad total en pago &uacute;nico y, adem&aacute;s, una prestaci&oacute;n adicional que se abona todos los meses. El valor se consulta en la <a href="https://www.argentina.gob.ar/srt/art/pagos-art/gran-invalidez" target="_blank" rel="noopener">ficha de gran invalidez de la SRT</a>.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>&iquest;Qu&eacute; se cobra todos los meses y qu&eacute; se cobra una sola vez?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Se paga mes a mes la ILT mientras est&aacute;s en tratamiento y el adicional por gran invalidez. Se paga una sola vez la indemnizaci&oacute;n por incapacidad permanente parcial o total en los casos nuevos, junto con las compensaciones adicionales que correspondan. Siguen cobrando mes a mes, como excepci&oacute;n, las rentas antiguas ya en ejecuci&oacute;n.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>&iquest;Los valores de la Resoluci&oacute;n SRT 39/2026 son pagos mensuales?</strong></summary>
                            <div class="faq-respuesta">
                                <p>No. Son compensaciones adicionales de pago &uacute;nico. Para el per&iacute;odo 1&deg;/09/2026 al 28/02/2027, la Res. SRT 39/2026 fija $50.824.055 para la incapacidad parcial mayor al 50% y menor al 66%, y $63.530.069 para la total y la gran invalidez. El adicional mensual por gran invalidez se consulta por separado en la <a href="https://www.argentina.gob.ar/srt/art/pagos-art/gran-invalidez" target="_blank" rel="noopener">ficha oficial de la SRT</a>.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>&iquest;Se puede discutir el porcentaje que fija la Comisi&oacute;n M&eacute;dica?</strong></summary>
                            <div class="faq-respuesta">
                                <p>S&iacute;. Si el porcentaje no refleja tus secuelas, se puede cuestionar el dictamen dentro de los plazos legales. Conviene asesorarte apenas te notifican.</p>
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
                    $titulo = '¿Tu dictamen no refleja tus secuelas?';
                    $descripcion = 'Revisamos tu porcentaje y te explicamos qué podés reclamar. Respondemos en el día.';
                    $ancho = '100%';
                    $margen_top = '2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <?php include __DIR__ . '/../componentes/bloque-autor.php'; ?>

            </section>
        </article>

    </section>
</main>
