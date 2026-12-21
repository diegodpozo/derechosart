<?php
/**
 * VISTA: CUANTO PAGA LA ART POR ROTURA DE MANGUITO ROTADOR (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 24.557 (ART. 14), LEY 26.773 (ART. 3), DECRETO 549/2025, RES. SRT 39/2026.
 */

$FuentesNormativasBlog = 'Ley 24.557 (art. 14), Ley 26.773 (art. 3), Decreto 549/2025, Res. SRT 39/2026.';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>tabla-incapacidad">Cuánto paga la ART</a> &gt; <span class="txt-amarillo">Rotura de manguito rotador</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">CUÁNTO PAGA LA ART</span>
                <h1 class="articulo-titulo">Cuánto paga la ART por rotura de manguito rotador: porcentajes e indemnización 2027</h1>

                <p class="articulo-lead">La rotura del manguito rotador es una de las lesiones de hombro más frecuentes en el trabajo. Te explicamos cómo la evalúa la Comisión Médica según el Baremo 2027, cómo se calcula el monto y qué hacer si la ART te da el alta con 0%.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Enero 2027</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 6 min</span>
                    <span class="pointer" data-print-page><?= render_icon('bookmark-solid', 'mr-5') ?> Guardá esta guía</span>
                </section>
            </header>
        </section>

        <aside class="blog-sidebar">
            <section class="sidebar-sticky">
                <div class="sidebar-nav-scroll">
                    <details class="sidebar-acordeon-movil" open>
                        <summary class="sidebar-titulo" id="que-es-guia">En esta guía</summary>
                        <nav class="sidebar-nav">
                            <ul>
                                <li id="preg-1"><a href="#s1" class="active"><span class="nav-num">1</span> Cómo se evalúa la lesión</a></li>
                                <li id="preg-2"><a href="#s2"><span class="nav-num">2</span> Porcentajes orientativos</a></li>
                                <li id="preg-3"><a href="#s3"><span class="nav-num">3</span> Cómo se calcula el pago</a></li>
                                <li id="preg-4"><a href="#s4"><span class="nav-num">4</span> Si te dan el alta con 0%</a></li>
                                <li id="preg-5"><a href="#s5"><span class="nav-num">5</span> Qué hacer paso a paso</a></li>
                                <li id="preg-faq"><a href="#faq"><span class="nav-num">?</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿Te lesionaste el manguito rotador?';
                    $descripcion = 'Revisamos tu resonancia, el alta y el porcentaje de incapacidad para defender tu indemnización.';
                    $ancho = '22';
                    $margen_top = '1.2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <p class="mt-20 fs-07 txt-gris-medio centro parpadeo-sidebar">
                    <span class="fs-18">✅</span> Solo cobramos si vos cobrás.
                </p>
            </section>
        </aside>

        <article class="articulo-cuerpo">
            <section class="articulo-contenido-texto mt-50">

                <section class="seccion-bloque border-bottom pb-30 mb-40">
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> la indemnización por rotura de manguito rotador depende de la <strong>limitación funcional del hombro</strong> que quede después del tratamiento (elevación, abducción y rotaciones), no solo del diagnóstico en la resonancia. Ese porcentaje se multiplica por la fórmula legal (edad, ingreso base y 65/edad) y se compara contra el piso mínimo vigente de la SRT.</p>
                </section>

                <section id="s1" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-1"><span class="num-sec">1</span> 🩺 Cómo evalúa la Comisión Médica el manguito rotador</a>
                    </h2>
                    <p>En el Baremo vigente (Decreto 549/2025), la incapacidad del hombro se mide principalmente por la <strong>pérdida de movilidad articular</strong> (goniometría) y las secuelas postquirúrgicas o dolorosas persistentes. Además, si el miembro afectado es el hábil (derecho en diestros, izquierdo en zurdos), corresponde sumar el factor de miembro hábil.</p>
                    <p class="mt-15">Podés comparar esta lesión con nuestra guía de <a href="<?= BASE_URL ?>blog/cuanto-paga-la-art-por-tendinitis-de-hombro" class="link-underline">cuánto paga la ART por tendinitis de hombro</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s2" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-2"><span class="num-sec">2</span> 📊 Porcentajes orientativos según secuela</a>
                    </h2>
                    <div class="custom-table-blog mt-20">
                        <div class="tr-blog-3cols header">
                            <div>Cuadro clínico / secuela</div>
                            <div>Impacto en el hombro</div>
                            <div>Referencia Baremo</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Tendinopatía / rotura parcial leve</strong></div>
                            <div>Limitación leve de elevación o abducción</div>
                            <div>4% a 10% aprox.</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Rotura operada con secuela moderada</strong></div>
                            <div>Restricción marcada de movilidad y fuerza</div>
                            <div>10% a 20% aprox.</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Limitación severa / anquilosis</strong></div>
                            <div>Pérdida grave de rango articular del hombro</div>
                            <div>20% a 35% aprox.</div>
                        </div>
                    </div>

                    <section class="flex-between flex-wrap gap-15 bg-gris p-15 border-radius-15 fs-08">
                        <p class="m-0">*porcentajes a nivel explicativo. Para hacer tu cálculo personalizado, andá a</p>
                        <a href="<?= BASE_URL ?>calculadora-accidentes" class="btn-capsula">Calculadora de accidentes</a>
                    </section>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s3" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-3"><span class="num-sec">3</span> 💰 Cómo se calcula la indemnización</a>
                    </h2>
                    <p>Con el porcentaje fijado se aplica la fórmula del art. 14 inc. 2 de la Ley 24.557: <strong>53 × Ingreso Base Mensual (IBM) × % de incapacidad × (65 / edad)</strong>, más el adicional del 20% de la Ley 26.773 si fue accidente de trabajo o in itinere (en los términos legales vigentes). El resultado nunca puede ser inferior al piso mínimo de la Res. SRT 39/2026 proporcional a tu porcentaje.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s4" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-4"><span class="num-sec">4</span> ⚠️ Si la ART te da el alta con 0% o dice que es inculpable</a>
                    </h2>
                    <p>Es muy común que la ART rechace la rotura del manguito rotador alegando que es "degenerativa" o "preexistente", o que otorgue el alta sin incapacidad pese a que seguís con dolor y sin poder levantar el brazo. En ambos casos podés iniciar el trámite ante la Comisión Médica con patrocinio letrado obligatorio.</p>

                    <div class="mt-40">
                        <h3 class="mb-20"><?= render_icon('play', 'icono-chico mr-10') ?> Video: rotura de manguito rotador y reclamo a la ART</h3>
                        <div class="embed-video-blog">
                            <div class="instagram-wrapper">
                                <blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/reel/DZTSHWSIQ0a/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14">
                                    <a href="https://www.instagram.com/reel/DZTSHWSIQ0a/?utm_source=ig_embed&amp;utm_campaign=loading" target="_blank" rel="noopener noreferrer">Ver esta publicación de DerechosART en Instagram</a>
                                </blockquote>
                            </div>
                        </div>
                        <script async src="https://www.instagram.com/embed.js"></script>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s5" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-5"><span class="num-sec">5</span> 📝 Qué hacer paso a paso</a>
                    </h2>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>🩻 Guardá la resonancia magnética, ecografía, protocolo quirúrgico y kinesiología.</li>
                        <li>📄 Pedí copia del alta médica y de la historia clínica de la ART.</li>
                        <li>⚖️ Consultá con un abogado antes de firmar un acuerdo o dejar vencer los plazos.</li>
                    </ul>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="faq" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-faq"><span class="num-sec">?</span> ❓ Preguntas frecuentes</a>
                    </h2>
                    <section class="lista-faq-blog">
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿La rotura de manguito rotador siempre da incapacidad?</summary>
                            <p class="mt-15 fs-09">Da incapacidad cuando deja limitación funcional medible en la movilidad del hombro o secuelas dolorosas objetivables tras el alta.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Qué pasa si me operaron y quedé con dolor?</summary>
                            <p class="mt-15 fs-09">La cirugía no elimina el derecho a indemnización: la Comisión Médica debe medir el rango de movilidad residual después de la rehabilitación.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Suma porcentaje si es mi brazo hábil?</summary>
                            <p class="mt-15 fs-09">Sí, cuando la lesión afecta el miembro superior hábil corresponde aplicar el factor de miembro hábil previsto en el baremo.</p>
                        </details>
                    </section>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <div class="mt-40">
                    <?php
                        $titulo = '¿Querés calcular cuánto te corresponde por tu lesión de hombro?';
                        $descripcion = 'Revisamos tu resonancia, el alta de la ART y el porcentaje real según el Baremo.';
                        $ancho = '100%';
                        $margen_top = '1.5';
                        include __DIR__ . '/../componentes/cta-whatsapp.php';
                    ?>
                </div>

                <footer class="articulo-footer-meta mt-50 flex-between fs-08 txt-gris-medio">
                    <span>✅ Solo cobramos si vos cobrás.</span>
                    <span class="italic">⚖️ DerechosART · Estudio Jurídico Laboral · derechosart.com.ar · Guía 2027</span>
                </footer>

            </section>
        </article>

        <?php
            include __DIR__ . '/../componentes/bloque-autor.php';
        ?>

    </section>
</main>
