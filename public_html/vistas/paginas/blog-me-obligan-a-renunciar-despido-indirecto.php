<?php
/**
 * VISTA: ME OBLIGAN A RENUNCIAR / DESPIDO INDIRECTO (ARTICULO DE BLOG)
 * PORTADO DESDE MAQUETA me-obligan-a-renunciar-despido-indirecto.html (SIN CSS EMBEBIDO).
 * USA SOLO CLASES DEL CSS DEL SITIO, render_icon(), CTA Y BLOQUE AUTOR.
 */
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>despidos">Despidos</a> &gt; <span class="txt-amarillo">Me obligan a renunciar</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">DESPIDOS</span>
                <h1 class="articulo-titulo">Me obligan a renunciar: qué es el despido indirecto y cómo reclamar sin perder tu indemnización</h1>

                <p class="articulo-lead">Si te presionan para renunciar, no firmes: la renuncia puede hacerte perder la indemnización. Cuando el empleador incumple gravemente el contrato, podés intimarlo por escrito y, si no corrige, darte por despedido con derecho a cobrar.</p>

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
                                <li id="preg-1"><a href="#por-que-no-renunciar" class="active"><span class="nav-num">1</span> No renuncies</a></li>
                                <li id="preg-2"><a href="#que-es-despido-indirecto"><span class="nav-num">2</span> Despido indirecto</a></li>
                                <li id="preg-3"><a href="#situaciones-frecuentes"><span class="nav-num">3</span> Situaciones frecuentes</a></li>
                                <li id="preg-4"><a href="#como-reclamar"><span class="nav-num">4</span> Cómo reclamar</a></li>
                                <li id="preg-5"><a href="#accidente-o-enfermedad"><span class="nav-num">5</span> Accidente o enfermedad</a></li>
                                <li id="preg-6"><a href="#preguntas-frecuentes"><span class="nav-num">6</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </section>

                <?php
                    $titulo = "¿Te están presionando para que renuncies?";
                    $descripcion = "Revisamos la situación antes de que firmes. Respondemos en el día.";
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
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> si tu empleador te presiona para renunciar o incumple gravemente sus obligaciones —por ejemplo, no te paga, no te registra, te cambia condiciones esenciales o te maltrata— podés intimarlo por escrito y, si no corrige, darte por despedido. Eso se llama despido indirecto y da derecho a las indemnizaciones de un despido sin causa. Si firmás o enviás una renuncia, en principio perdés ese derecho.</p>
                </section>

                <section id="por-que-no-renunciar" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-1"><span class="num-sec">1</span> Por qué no conviene renunciar</a></h2>
                    <p>La renuncia es un acto voluntario del trabajador: por eso, en principio, el empleador no debe indemnizarte. La Ley de Contrato de Trabajo exige que se formalice por despacho telegráfico cursado personalmente por vos al empleador o ante la autoridad administrativa del trabajo (<a href="https://www.argentina.gob.ar/normativa/nacional/ley-20744-25552/actualizacion" target="_blank" rel="noopener">art. 261 de la LCT</a>).</p>
                    <p class="mt-20">Si te la hacen firmar “ahí nomás”, después es mucho más difícil demostrar que te presionaron. Antes de firmar cualquier papel, guardá una copia y consultá con un abogado laboral.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="que-es-despido-indirecto" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-2"><span class="num-sec">2</span> Qué es el despido indirecto</a></h2>
                    <p>Es cuando vos ponés fin a la relación laboral porque el empleador incumplió gravemente sus obligaciones. Tiene que haber una <strong>injuria</strong>: un incumplimiento de tal gravedad que no permita continuar la relación. La LCT permite denunciar el contrato por justa causa cuando la obligación incumplida configura una injuria que, por su gravedad, no consiente la prosecución del vínculo ni aun de forma provisoria (<a href="https://www.argentina.gob.ar/normativa/nacional/ley-20744-25552/actualizacion" target="_blank" rel="noopener">arts. 242 y 263 de la LCT</a>).</p>
                    <p class="mt-20">Si lo hacés bien y se acredita la injuria, tenés derecho a las indemnizaciones previstas para el despido sin causa, además de los rubros que correspondan por el incumplimiento (<a href="https://www.argentina.gob.ar/normativa/nacional/ley-20744-25552/actualizacion" target="_blank" rel="noopener">art. 246 de la LCT</a>).</p>
                    <section class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <p class="m-0 fs-09"><strong>No es automático:</strong> el despido indirecto depende de la gravedad del incumplimiento, de las pruebas y de cómo actues. No alcanza con cualquier malestar laboral. Por eso conviene que un abogado revise el caso antes de enviar el telegrama.</p>
                    </section>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="situaciones-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-3"><span class="num-sec">3</span> Situaciones frecuentes</a></h2>
                    <p>Estas son algunas situaciones que pueden configurar una injuria suficiente, según las pruebas y el caso:</p>

                    <table class="custom-table-blog mt-20" aria-label="Situaciones que pueden configurar despido indirecto">
                        <thead>
                            <tr>
                                <th scope="col">Situación</th>
                                <th scope="col">¿Puede ser una injuria?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">No te pagan el sueldo o lo pagan fuera de fecha</th>
                                <td>Puede serlo, según la gravedad y la reiteración.</td>
                            </tr>
                            <tr>
                                <th scope="row">Te pagan una parte “en negro” o no te registran bien</th>
                                <td>Puede serlo, sobre todo si hay discrepancia salarial o registral.</td>
                            </tr>
                            <tr>
                                <th scope="row">Te cambian de manera abusiva el horario, el lugar o las tareas</th>
                                <td>Puede serlo, según el caso y el perjuicio.</td>
                            </tr>
                            <tr>
                                <th scope="row">Maltrato, hostigamiento o presiones para que renuncies</th>
                                <td>Puede serlo, y hay que probarlo.</td>
                            </tr>
                            <tr>
                                <th scope="row">No te dan las tareas livianas que corresponden tras un alta</th>
                                <td>Puede serlo, según el caso.</td>
                            </tr>
                        </tbody>
                    </table>

                    <p class="mt-20">Cada caso se analiza con las pruebas que tengas. No todo malestar laboral alcanza para darse por despedido.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="como-reclamar" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-4"><span class="num-sec">4</span> Cómo reclamar, paso a paso</a></h2>
                    <ol class="lista-numerada mt-20">
                        <li class="mb-20"><strong>No firmes ni renuncies.</strong> Tampoco aceptes “acuerdos de desvinculación” sin consultar.</li>
                        <li class="mb-20"><strong>Juntá pruebas.</strong> Recibos de sueldo, mensajes, mails, audios, capturas y nombres de testigos.</li>
                        <li class="mb-20"><strong>Intimá por escrito.</strong> Con un telegrama laboral gratuito le exigís que cumpla, por ejemplo, que te pague o te registre. Conviene indicar un plazo razonable y que el texto lo redacte un abogado.</li>
                        <li class="mb-20"><strong>Esperá la respuesta.</strong> Si regulariza, la relación continúa. Si no responde o lo niega todo, podés darte por despedido.</li>
                        <li class="mb-20"><strong>Comunicá el despido indirecto por telegrama.</strong> Explicá los motivos con claridad y actuá en un plazo razonable desde el incumplimiento.</li>
                        <li class="mb-20"><strong>Reclamá tus rubros.</strong> Indemnización, salarios adeudados, SAC y vacaciones proporcionales, según corresponda.</li>
                        <li class="mb-20"><strong>Usá la calculadora como referencia.</strong> El monto final depende de tu sueldo, tu antigüedad y las particularidades del caso.</li>
                    </ol>
                    <p class="mt-20">Los telegramas laborales cursados por el Correo Oficial son gratuitos para el trabajador conforme la <a href="https://www.argentina.gob.ar/normativa/nacional/ley-23789-2109/texto" target="_blank" rel="noopener">Ley 23.789</a>. Si querés ver modelos, mirá <a href="<?= BASE_URL ?>blog/telegrama-laboral-modelos-accidente-despido">modelos de telegrama laboral</a>.</p>
                    <p class="mt-20">Ojo: si te das por despedido sin una injuria suficiente, podés perder la indemnización. Antes de mandar el telegrama, que un abogado revise tu caso.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="accidente-o-enfermedad" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-5"><span class="num-sec">5</span> Si el problema empezó con un accidente o una enfermedad</a></h2>
                    <p>Si te presionan para renunciar mientras estás de licencia por un accidente de trabajo o después del alta, el caso tiene particularidades. Mirá nuestro artículo sobre <a href="<?= BASE_URL ?>blog/despido-con-licencia-por-accidente-de-trabajo">qué hacer si te despidieron con licencia por accidente de trabajo</a> y <a href="<?= BASE_URL ?>contacto">consultanos</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">Volver al índice ↑</a>
                </section>

                <section id="preguntas-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog"><a href="#preg-6"><span class="num-sec">6</span> Preguntas frecuentes</a></h2>

                    <div class="lista-faq-blog">
                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Qué hago si me piden que renuncie?</strong></summary>
                            <div class="faq-respuesta">
                                <p>No firmes ni mandes ninguna renuncia. Guardá las pruebas de las presiones y <a href="<?= BASE_URL ?>contacto">consultá con un abogado laboral</a> antes de decidir. La renuncia es un acto voluntario y puede hacerte perder la indemnización por despido.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Qué es el despido indirecto?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Es cuando el trabajador se considera despedido porque el empleador incumplió gravemente sus obligaciones, por ejemplo, no pagarle el sueldo o no registrarlo. Se funda en la justa causa del <a href="https://www.argentina.gob.ar/normativa/nacional/ley-20744-25552/actualizacion" target="_blank" rel="noopener">art. 263 de la LCT</a> y da acceso a las indemnizaciones del despido sin causa si se acredita la injuria.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Tengo que intimar antes de darme por despedido?</strong></summary>
                            <div class="faq-respuesta">
                                <p>En general conviene intimar por escrito al empleador para que cumpla, dejando constancia, antes de darte por despedido. Los plazos y la forma dependen del incumplimiento, por eso es mejor que un abogado revise tu caso antes de enviar el telegrama.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Cuánto tiempo tengo para darme por despedido?</strong></summary>
                            <div class="faq-respuesta">
                                <p>No conviene esperar meses: hacelo en un plazo razonable desde que se produjo la injuria. Consultá apenas empiece el problema.</p>
                            </div>
                        </details>

                        <details class="faq-item mb-15">
                            <summary class="faq-pregunta"><strong>¿Puedo reclamar si ya firmé la renuncia?</strong></summary>
                            <div class="faq-respuesta">
                                <p>Depende de cómo se firmó y de las pruebas de la presión sufrida. Es más difícil, pero no siempre imposible. <a href="<?= BASE_URL ?>contacto">Consultá cuanto antes</a> y llevá todo lo que firmaste.</p>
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
                    $titulo = "¿Querés que revisemos tu caso antes de firmar?";
                    $descripcion = "Contanos qué pasó y te decimos qué conviene hacer antes de firmar o enviar un telegrama.";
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
                    $FuentesNormativasBlog = 'Ley 20.744 (LCT, arts. 242, 246, 261 y 263), Ley 23.789 (telegrama laboral gratuito).';
                    include __DIR__ . '/../componentes/bloque-autor.php';
                ?>

            </section>
        </article>

    </section>
</main>
