<?php
/**
 * VISTA: ME DESPIDIERON EN PERIODO DE PRUEBA (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 20.744 (LCT), ART. 92 BIS.
 */

$FuentesNormativasBlog = 'Ley 20.744 (LCT), art. 92 bis. Contenido informativo, no reemplaza asesoramiento legal individual.';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <!-- CABECERA DEL ARTICULO -->
        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>despidos">Despidos</a> &gt; <span class="txt-amarillo">Período de prueba</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">DESPIDOS</span>
                <h1 class="articulo-titulo">Me despidieron en período de prueba: ¿puedo reclamar?</h1>

                <p class="articulo-lead">Empezaste un trabajo nuevo, te dijeron que estabas a prueba y te despidieron. Te explicamos qué dura el período de prueba, qué te tienen que pagar y cuándo sí podés reclamar.</p>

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
                                <li id="preg-1"><a href="#s1" class="active"><span class="nav-num">1</span> Cuánto dura la prueba</a></li>
                                <li id="preg-2"><a href="#s2"><span class="nav-num">2</span> Si te despiden</a></li>
                                <li id="preg-3"><a href="#s3"><span class="nav-num">3</span> Qué te tienen que pagar</a></li>
                                <li id="preg-4"><a href="#s4"><span class="nav-num">4</span> Cuándo no vale</a></li>
                                <li id="preg-5"><a href="#s5"><span class="nav-num">5</span> Otros reclamos</a></li>
                                <li id="preg-6"><a href="#s6"><span class="nav-num">6</span> Qué hacer ahora</a></li>
                                <li id="preg-faq"><a href="#faq"><span class="nav-num">?</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿Te despidieron en período de prueba?';
                    $descripcion = 'Revisamos tu liquidación y te decimos si hay rubros o indemnización para reclamar. Respondemos en el día.';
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
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> si te despiden durante el período de prueba (art. 92 bis, LCT), no corresponde indemnización por antigüedad, pero sí deben pagarte días trabajados, SAC y vacaciones proporcionales, además del preaviso (15 días) o su indemnización sustitutiva si no te lo dieron. Podés reclamar si el período de prueba no era válido (por ejemplo, falta de registración) o si hubo un despido discriminatorio.</p>
                </section>

                <section id="s1" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-1"><span class="num-sec">1</span> ⏱️ Cuánto dura el período de prueba</a>
                    </h2>

                    <p>El contrato por tiempo indeterminado se entiende celebrado a prueba durante los primeros 6 meses (art. 92 bis, Ley de Contrato de Trabajo). Los convenios colectivos pueden ampliarlo:</p>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>🏢 Hasta <strong>8 meses</strong> en empresas de 6 a 100 trabajadores.</li>
                        <li>🏪 Hasta <strong>1 año</strong> en empresas de hasta 5 trabajadores.</li>
                    </ul>
                    <aside class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <span class="fs-18" aria-hidden="true">💡</span>
                        <p class="m-0 fs-09"><strong>Ojo:</strong> el plazo depende de tu convenio y del tamaño de la empresa. Si te dicen que el período es más largo, conviene revisarlo antes de aceptar. El empleador tiene que registrarte desde el inicio de la relación.</p>
                    </aside>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s2" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-2"><span class="num-sec">2</span> 💼 Qué pasa si te despiden en ese período</a>
                    </h2>

                    <p>Durante el período de prueba cualquiera de las partes puede extinguir la relación sin expresión de causa y sin derecho a indemnización con motivo de la extinción (art. 92 bis, LCT).</p>
                    <p>Eso significa, en general:</p>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>📄 El empleador puede darte de baja sin explicar el motivo.</li>
                        <li>💼 No corresponde la indemnización por antigüedad del despido sin causa.</li>
                    </ul>
                    <aside class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <span class="fs-18" aria-hidden="true">📌</span>
                        <p class="m-0 fs-09">Igual hay obligaciones que no desaparecen: te tienen que registrar desde el primer día, pagar lo trabajado, hacer los aportes y entregarte la documentación laboral. Durante la prueba también tenés cobertura por accidente o enfermedad del trabajo.</p>
                    </aside>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s3" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-3"><span class="num-sec">3</span> 💰 Lo que sí te corresponde cobrar</a>
                    </h2>

                    <p>Revisá siempre la liquidación final. 📋 Aunque estés a prueba, pueden corresponderte estos rubros:</p>
                    <div class="custom-table-blog mt-30">
                        <div class="tr-blog header">
                            <div>Rubro</div>
                            <div>Qué revisar</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>📅 Días trabajados</strong></div>
                            <div>Los días del mes que trabajaste hasta la fecha de baja.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>💰 SAC proporcional</strong></div>
                            <div>La parte del aguinaldo según los días trabajados en el semestre.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>🏖️ Vacaciones no gozadas</strong></div>
                            <div>Proporcionales al tiempo trabajado, si corresponde.</div>
                        </div>
                        <div class="tr-blog">
                            <div><strong>💵 Horas extras / comisiones</strong></div>
                            <div>Cualquier concepto que hayas generado y no te hayan pagado.</div>
                        </div>
                    </div>
                    <p class="mt-20">Podés usar la <a href="<?= BASE_URL ?>calculadora-despidos">calculadora de despidos</a> como referencia orientativa. El monto final depende de tu sueldo y del tiempo trabajado.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s4" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-4"><span class="num-sec">4</span> 🚫 Cuándo el período de prueba NO vale</a>
                    </h2>

                    <p>Hay casos en los que el empleador pierde la posibilidad de usar el período de prueba:</p>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>❌ <strong>No te registraron desde el primer día:</strong> se considera que el empleador renunció al período de prueba (art. 92 bis, LCT).</li>
                        <li>🔁 <strong>Ya trabajaste antes para ese empleador:</strong> no puede contratarte más de una vez usando el período de prueba con la misma persona.</li>
                        <li>⚠️ <strong>Uso abusivo:</strong> contratar sucesivamente a distintos trabajadores para un mismo puesto permanente puede ser considerado abusivo.</li>
                    </ul>
                    <p class="mt-20">En esos casos, el despido se analiza como un <a href="<?= BASE_URL ?>blog/despido-sin-causa-indemnizacion-2026-reforma-laboral">despido sin causa</a> y pueden corresponder las indemnizaciones comunes.</p>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s5" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-5"><span class="num-sec">5</span> ⚖️ Otros casos en los que se puede reclamar</a>
                    </h2>

                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>🛡️ <strong>Despido discriminatorio:</strong> si el motivo real fue tu salud, embarazo, género u otra razón discriminatoria, se puede reclamar aunque estés a prueba. Hay que reunir pruebas.</li>
                        <li>💵 <strong>Sueldo mal pagado o en negro:</strong> podés reclamar diferencias y falta de registración. Mirá también <a href="<?= BASE_URL ?>blog/despido-en-negro">despido en negro</a>.</li>
                        <li>🏥 <strong>Accidente de trabajo:</strong> la ART tiene que cubrirte desde el primer día de trabajo, estés o no en período de prueba. Si te despidieron mientras estabas de baja, consultá antes de firmar: mirá <a href="<?= BASE_URL ?>blog/despido-con-licencia-por-accidente-de-trabajo">despido con licencia por accidente</a>.</li>
                    </ul>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s6" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-6"><span class="num-sec">6</span> 📝 Qué hacer ahora</a>
                    </h2>

                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>📂 Guardá recibos de sueldo, mensajes, mails y el telegrama de despido si te lo enviaron.</li>
                        <li>📅 Anotá la fecha exacta en que empezaste y la fecha en que te registraron.</li>
                        <li>📋 Revisá la liquidación final antes de firmar nada.</li>
                        <li>⚖️ Consultá con un abogado laboralista: no firmes acuerdos sin saber qué estás aceptando.</li>
                    </ul>
                    <aside class="tip-blog mt-30 p-20 bg-gris border-radius-15 flex-start gap-20">
                        <span class="fs-18" aria-hidden="true">⚠️</span>
                        <p class="m-0 fs-09"><strong>No firmes a ciegas.</strong> Una liquidación o un acuerdo mal firmado puede cerrarte reclamos que sí te correspondían.</p>
                    </aside>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="faq" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-faq"><span class="num-sec">?</span> ❓ Preguntas frecuentes</a>
                    </h2>
                    <section class="lista-faq-blog">
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Puedo reclamar si me despidieron en período de prueba?</summary>
                            <p class="mt-15 fs-09">Sí. Aunque no corresponda la indemnización por antigüedad, podés reclamar días trabajados, SAC y vacaciones proporcionales. Si no estabas registrado desde el primer día, el período de prueba no vale y el despido se puede reclamar como despido sin causa (art. 92 bis, LCT).</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Cuánto dura el período de prueba en Argentina?</summary>
                            <p class="mt-15 fs-09">Seis meses en el contrato por tiempo indeterminado. Los convenios colectivos pueden ampliarlo hasta 8 meses en empresas de 6 a 100 trabajadores y hasta 1 año en empresas de hasta 5 trabajadores (art. 92 bis, LCT).</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Me tienen que dar preaviso si me despiden en período de prueba?</summary>
                            <p class="mt-15 fs-09">El art. 92 bis de la LCT permite extinguir la relación durante la prueba sin expresión de causa y sin indemnización con motivo de la extinción. Cómo se aplica en tu caso concreto también depende de tu convenio y de la documentación laboral, así que conviene revisar la liquidación y las condiciones de la baja antes de firmar.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Pueden usarme el período de prueba más de una vez?</summary>
                            <p class="mt-15 fs-09">No. El empleador no puede contratar a la misma persona más de una vez usando el período de prueba. Si lo hace, se considera que renunció a él (art. 92 bis, LCT).</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Qué pasa si me despiden estando de baja por un accidente en período de prueba?</summary>
                            <p class="mt-15 fs-09">La ART debe cubrirte igual desde el primer día. Un despido durante una licencia por accidente tiene consecuencias particulares: consultá antes de firmar o aceptar nada.</p>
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
                        <li><a href="<?= BASE_URL ?>blog/despido-sin-causa-indemnizacion-2026-reforma-laboral">Despido sin causa: indemnización 2026</a></li>
                        <li><a href="<?= BASE_URL ?>blog/despido-en-negro">Despido en negro: qué podés reclamar</a></li>
                        <li><a href="<?= BASE_URL ?>blog/despido-con-licencia-por-accidente-de-trabajo">Despido con licencia por accidente de trabajo</a></li>
                    </ul>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <div class="mt-40">
                    <?php
                        $titulo = '¿Te despidieron en período de prueba?';
                        $descripcion = 'Revisamos tu liquidación y te decimos si hay rubros o indemnización para reclamar. Sin compromiso.';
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
