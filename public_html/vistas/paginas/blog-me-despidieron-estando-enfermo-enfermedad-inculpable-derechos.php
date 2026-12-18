<?php
/**
 * VISTA: ME DESPIDIERON ESTANDO ENFERMO - ENFERMEDAD INCULPABLE (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 20.744 (LCT), ARTS. 208, 211 Y 213; LEY 23.592.
 */

$FuentesNormativasBlog = 'Ley 20.744 (LCT), arts. 208, 211 y 213; Ley 23.592. Contenido informativo, no reemplaza asesoramiento legal individual.';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <!-- CABECERA DEL ARTICULO -->
        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>despidos">Despidos</a> &gt; <span class="txt-amarillo">Despido estando enfermo</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">DESPIDOS</span>
                <h1 class="articulo-titulo">Me despidieron estando enfermo: qué derechos tenés (enfermedad inculpable)</h1>

                <p class="articulo-lead">Estabas con licencia médica y te llegó el telegrama de despido. Te explicamos qué dice la LCT, qué salarios te deben pagar y cuándo puede haber discriminación.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Diciembre 2026</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 6 min</span>
                    <span class="pointer" data-print-page><?= render_icon('bookmark-solid', 'mr-5') ?> Guardá esta guía</span>
                </section>
            </header>
        </section>

        <!-- SIDEBAR DE NAVEGACION -->
        <aside class="blog-sidebar">
            <section class="sidebar-sticky">
                <div class="sidebar-nav-scroll">
                    <details class="sidebar-acordeon-movil" open>
                        <summary class="sidebar-titulo" id="que-es-guia">En esta guía</summary>
                        <nav class="sidebar-nav">
                            <ul>
                                <li id="preg-1"><a href="#s1" class="active"><span class="nav-num">1</span> Enfermedad inculpable</a></li>
                                <li id="preg-2"><a href="#s2"><span class="nav-num">2</span> Cuánto tiempo te pagan</a></li>
                                <li id="preg-3"><a href="#s3"><span class="nav-num">3</span> Reserva del puesto</a></li>
                                <li id="preg-4"><a href="#s4"><span class="nav-num">4</span> Despido en licencia</a></li>
                                <li id="preg-5"><a href="#s5"><span class="nav-num">5</span> Despido discriminatorio</a></li>
                                <li id="preg-6"><a href="#s6"><span class="nav-num">6</span> Qué hacer</a></li>
                                <li id="preg-faq"><a href="#faq"><span class="nav-num">?</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿Te despidieron con licencia médica?';
                    $descripcion = 'Revisamos tu caso, las fechas y la liquidación para ver qué te corresponde reclamar. Respondemos en el día.';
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

                <section class="seccion-bloque border-bottom pb-30 mb-40">
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> si te despiden durante el plazo de licencia paga por enfermedad inculpable (art. 208, LCT), te corresponden las indemnizaciones por despido sin causa más los salarios que faltaban hasta el vencimiento de la licencia paga o tu alta médica, lo que ocurra primero (art. 213, LCT). Si el motivo real fue tu enfermedad, también puede analizarse un reclamo por despido discriminatorio.</p>
                </section>

                <section id="s1" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-1"><span class="num-sec">1</span> 🩺 Qué es una enfermedad inculpable</a>
                    </h2>

                    <p>Es una enfermedad o un accidente que <strong>no se originó en el trabajo</strong> (por ejemplo, una operación, una enfermedad crónica o una lesión fuera del trabajo).</p>
                    <p>Si lo que te pasó se originó trabajando o en el trayecto cubierto, no se trata por este régimen sino por el de la ART. En ese caso mirá <a href="<?= BASE_URL ?>blog/despido-con-licencia-por-accidente-de-trabajo">qué hacer si te despidieron con licencia por accidente de trabajo</a>.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s2" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-2"><span class="num-sec">2</span> ⏱️ Cuánto tiempo te pagan estando enfermo</a>
                    </h2>

                    <p>El art. 208 de la LCT establece que seguís cobrando tu remuneración durante un plazo que depende de tu antigüedad y de tus cargas de familia:</p>
                    <div class="custom-table-blog mt-30">
                        <div class="tr-blog-3cols header">
                            <div>Situación</div>
                            <div>Antigüedad menor a 5 años</div>
                            <div>Antigüedad mayor a 5 años</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>👤 Sin cargas de familia</strong></div>
                            <div>3 meses</div>
                            <div>6 meses</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>👨‍👩‍👧‍👦 Con cargas de familia</strong></div>
                            <div>6 meses</div>
                            <div>12 meses</div>
                        </div>
                    </div>
                    <p class="mt-20">La remuneración es la que cobrabas al momento de la interrupción, con los aumentos que se acuerden durante ese período. Si tu antigüedad es justo de 5 años, conviene revisar el cómputo con un abogado porque la letra del art. 208 distingue entre antigüedad menor y mayor a 5 años.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s3" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-3"><span class="num-sec">3</span> 📅 Después de ese plazo: la reserva del puesto</a>
                    </h2>

                    <p>Vencido el plazo pago, el empleador debe conservarte el puesto durante <strong>un año</strong>, sin pagarte sueldo (art. 211, LCT).</p>
                    <p>Vencido ese año, la relación subsiste hasta que alguna de las partes decida y notifique la rescisión. Si la extinción se produce en esa forma, el art. 211 LCT prevé que exime a las partes de responsabilidad indemnizatoria.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s4" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-4"><span class="num-sec">4</span> 💰 Si te despiden durante la licencia paga</a>
                    </h2>

                    <p>Según el art. 213 de la LCT, si te despiden durante el plazo de licencia paga por enfermedad inculpable te corresponde:</p>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>💼 Las indemnizaciones por <a href="<?= BASE_URL ?>blog/despido-sin-causa-indemnizacion-2026-reforma-laboral">despido sin causa</a> (preaviso, integración e indemnización por antigüedad, según corresponda).</li>
                        <li>💵 Los salarios que faltaban hasta el vencimiento del plazo de licencia paga o hasta tu alta médica, lo que ocurra primero.</li>
                    </ul>
                    <p class="mt-20">Usá la <a href="<?= BASE_URL ?>calculadora-despidos">calculadora de despidos</a> como referencia orientativa: el monto final depende de tu sueldo y tu antigüedad.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s5" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-5"><span class="num-sec">5</span> ⚖️ Cuando el despido puede ser discriminatorio</a>
                    </h2>

                    <p>Si el motivo real del despido fue tu enfermedad o una condición de salud vinculada a un motivo protegido, además se puede analizar un reclamo por despido discriminatorio (Ley 23.592). La LCT también prevé un agravamiento indemnizatorio en despidos discriminatorios por motivos taxados (art. 245 bis, LCT), según el motivo y la prueba del caso.</p>
                    <p>Un despido durante una enfermedad no es automáticamente nulo, pero se puede cuestionar cuando hay indicios de discriminación. Por eso es clave guardar pruebas.</p>
                    <aside class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <span class="fs-18" aria-hidden="true">⚠️</span>
                        <p class="m-0 fs-09"><strong>Importante:</strong> la calificación como discriminatorio depende de la causa real del despido y de las pruebas. No hay un resultado automático ni un agravamiento garantizado en todos los casos.</p>
                    </aside>

                    <div class="mt-40">
                        <h3 class="mb-20"><?= render_icon('play', 'icono-chico mr-10') ?> Video: despido estando enfermo (enfermedad inculpable)</h3>
                        <div class="embed-video-blog">
                            <div class="instagram-wrapper">
                                <blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/reel/DXXu1MPjbsJ/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14">
                                    <a href="https://www.instagram.com/reel/DXXu1MPjbsJ/?utm_source=ig_embed&amp;utm_campaign=loading" target="_blank" rel="noopener noreferrer">Ver video en Instagram: despido estando enfermo (enfermedad inculpable)</a>
                                </blockquote>
                            </div>
                        </div>
                        <script async src="https://www.instagram.com/embed.js"></script>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s6" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-6"><span class="num-sec">6</span> 📝 Qué hacer si te pasó</a>
                    </h2>

                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>📝 Guardá certificados médicos, estudios, telegrama de despido, mensajes y mails.</li>
                        <li>📅 Revisá las fechas: inicio de la licencia, duración y fecha de despido.</li>
                        <li>🚫 No firmes acuerdos ni renuncias sin asesorarte.</li>
                        <li>✉️ Respondé por escrito si te imputan abandono de trabajo u otras acusaciones falsas.</li>
                        <li>⚖️ Consultá cuanto antes para revisar indemnizaciones, salarios del art. 213 LCT y un eventual reclamo por discriminación.</li>
                    </ul>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="faq" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-faq"><span class="num-sec">?</span> ❓ Preguntas frecuentes</a>
                    </h2>
                    <section class="lista-faq-blog">
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Pueden despedirme mientras estoy de licencia por enfermedad?</summary>
                            <p class="mt-15 fs-09">Pueden hacerlo, pero tiene consecuencias. Si te despiden durante el plazo de licencia paga por enfermedad inculpable, el empleador debe pagar las indemnizaciones por despido sin causa y además los salarios que faltaban hasta el vencimiento de ese plazo o hasta tu alta médica, lo que ocurra primero (art. 213, LCT).</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Cuánto tiempo me tienen que pagar si estoy enfermo?</summary>
                            <p class="mt-15 fs-09">Depende de tu antigüedad y de tus cargas de familia: 3 meses si tenés menos de 5 años de antigüedad y 6 meses si tenés más de 5 años; con cargas de familia, 6 y 12 meses respectivamente (art. 208, LCT). Si tu antigüedad es justo de 5 años, conviene revisar el cómputo concreto.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Qué es la reserva del puesto?</summary>
                            <p class="mt-15 fs-09">Es la obligación del empleador de conservarte el puesto durante un año después de vencido el plazo de licencia paga, sin pagarte sueldo (art. 211, LCT).</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Mi despido por enfermedad puede ser discriminatorio?</summary>
                            <p class="mt-15 fs-09">Puede serlo si el motivo real fue tu enfermedad o una condición vinculada a ella. En ese caso se puede reclamar por discriminación (Ley 23.592 y, según el caso, art. 245 bis LCT). Hay que reunir pruebas.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Y si mi enfermedad se originó en el trabajo?</summary>
                            <p class="mt-15 fs-09">Entonces aplica el régimen de riesgos del trabajo (ART), no el de enfermedad inculpable. Tenés derecho a cobertura médica y prestaciones según corresponda. Consultá para revisar tu caso.</p>
                        </details>
                    </section>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#que-es-guia"><span class="num-sec">+</span> Enlaces relacionados</a>
                    </h2>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li><a href="<?= BASE_URL ?>despidos">Despidos: cómo reclamar</a></li>
                        <li><a href="<?= BASE_URL ?>calculadora-despidos">Calculadora de despidos</a></li>
                        <li><a href="<?= BASE_URL ?>blog/despido-con-licencia-por-accidente-de-trabajo">Despido con licencia por accidente de trabajo</a></li>
                        <li><a href="<?= BASE_URL ?>blog/despido-sin-causa-indemnizacion-2026-reforma-laboral">Despido sin causa: indemnización 2026</a></li>
                    </ul>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <div class="mt-40">
                    <?php
                        $titulo = '¿Te despidieron estando con licencia médica?';
                        $descripcion = 'Revisamos tu caso, las fechas y la liquidación para ver qué te corresponde reclamar.';
                        $ancho = '100%';
                        $margen_top = '1.5';
                        include __DIR__ . '/../componentes/cta-whatsapp.php';
                    ?>
                </div>

                <footer class="articulo-footer-meta mt-50 flex-between fs-08 txt-gris-medio">
                    <span>✅ Solo cobramos si vos cobrás.</span>
                    <span class="italic">⚖️ DerechosART · Estudio Jurídico Laboral · derechosart.com.ar · Guía 2026</span>
                </footer>

            </section>
        </article>

        <!-- AUTORIA Y FUENTES (E-E-A-T) -->
        <?php
            include __DIR__ . '/../componentes/bloque-autor.php';
        ?>

    </section>
</main>
