<?php
/**
 * VISTA: CUANTO PAGA LA ART POR PUNTOS DE SUTURA Y CICATRICES (ARTICULO DE BLOG)
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR
 * FUENTES NORMATIVAS: LEY 24.557 (ART. 14), LEY 26.773 (ART. 3), LEY 27.348 (ART. 1), DECRETO 549/2025, RES. SRT 39/2026.
 */

$FuentesNormativasBlog = 'Ley 24.557 (art. 14), Ley 26.773 (art. 3), Ley 27.348 (art. 1), Decreto 549/2025, Res. SRT 39/2026.';
?>

<main class="blog-container fade-in" data-scrollspy-blog>
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt; <a href="<?= BASE_URL ?>tabla-incapacidad">Cuánto paga la ART</a> &gt; <span class="txt-amarillo">Puntos de sutura y cicatrices</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">CUÁNTO PAGA LA ART</span>
                <h1 class="articulo-titulo">Cuánto paga la ART por puntos de sutura y cicatrices: cuándo hay indemnización (2027)</h1>

                <p class="articulo-lead">Un corte con puntos de sutura no siempre da incapacidad por sí solo, pero sí puede generar indemnización cuando deja daño estético visible o compromete tendones, nervios o movilidad.</p>

                <section class="articulo-meta mt-30 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span><?= render_icon('calendar-day-solid', 'mr-5') ?> Actualizado: Enero 2027</span>
                    <span><?= render_icon('clock-solid', 'mr-5') ?> Lectura: 5 min</span>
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
                                <li id="preg-1"><a href="#s1" class="active"><span class="nav-num">1</span> Cuándo corresponde pago</a></li>
                                <li id="preg-2"><a href="#s2"><span class="nav-num">2</span> Qué evalúa el Baremo</a></li>
                                <li id="preg-3"><a href="#s3"><span class="nav-num">3</span> Fórmula y cálculo</a></li>
                                <li id="preg-4"><a href="#s4"><span class="nav-num">4</span> Qué hacer si te dan 0%</a></li>
                                <li id="preg-faq"><a href="#faq"><span class="nav-num">?</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '¿Te quedaron cicatrices o secuelas tras un corte?';
                    $descripcion = 'Revisamos tu alta médica y las secuelas reales según el Baremo para ver si corresponde indemnización.';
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
                    <p class="fs-11 lh-16"><strong>Respuesta corta:</strong> la ART no paga por la cantidad de puntos de sutura, sino por las <strong>secuelas permanentes</strong> que deja la herida según el Baremo vigente (<strong>Decreto 549/2025</strong>): cicatriz en rostro, cuero cabelludo o cuello con alteración estética mensurable, cicatriz retráctil que limita el movimiento o lesión asociada de tendones, nervios o sensibilidad.</p>
                </section>

                <section id="s1" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-1"><span class="num-sec">1</span> 🩹 Qué evalúa el Baremo en heridas y cicatrices</a>
                    </h2>
                    <p>El Baremo de la SRT (<strong>Decreto 549/2025</strong>, que sustituyó al Decreto 659/96 y fija porcentajes concretos por secuela) no asigna dinero por punto de sutura. Una cicatriz simple en brazo o pierna que cerró bien y sin retracción suele evaluarse en <strong>0%</strong>.</p>
                    <p class="mt-15">En cambio, corresponde evaluar incapacidad cuando existe:</p>
                    <ul class="lista-items-blog flex-column gap-15 mt-20">
                        <li>😐 <strong>Cicatriz en rostro, cuero cabelludo o cuello:</strong> se pondera según ubicación, longitud o superficie (si hay varias cicatrices longitudinales, se suman sus longitudes). Por regla de evolución normal de cicatrización, la valoración definitiva en cabeza y cuello requiere esperar el tiempo de maduración médica (4 meses sin complicaciones).</li>
                        <li>✋ <strong>Compromiso funcional o sensitivo:</strong> cicatriz retráctil en mano, dedos o articulaciones, o corte que afectó tendones o ramas nerviosas (se evalúa la limitación funcional y/o déficit sensitivo).</li>
                        <li>🧠 <strong>Impacto psicológico:</strong> ante afectaciones estéticas relevantes del rostro previstas en el capítulo de piel, corresponde evaluar también la esfera psíquica.</li>
                    </ul>
                    <p class="mt-15">Si querés consultar los valores por ubicación en rostro y cuero cabelludo, mirá nuestra ficha del <a href="<?= BASE_URL ?>baremo/cicatrices-rostro" class="link-underline">Baremo de cicatrices en rostro</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s2" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-2"><span class="num-sec">2</span> 📊 Criterios orientativos según tipo de secuela</a>
                    </h2>
                    <div class="custom-table-blog mt-20">
                        <div class="tr-blog-3cols header">
                            <div>Tipo de cicatriz / secuela</div>
                            <div>Criterio médico (Decreto 549/2025)</div>
                            <div>Evaluación orientativa</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Cicatriz simple fuera de rostro/cuello</strong></div>
                            <div>Sin retracción, adherencia ni déficit sensitivo o motor</div>
                            <div>0%</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Cicatriz visible en rostro o cuello</strong></div>
                            <div>Según longitud (o sumatoria), ubicación, superficie y deformidad</div>
                            <div>Porcentaje fijo según tabla oficial</div>
                        </div>
                        <div class="tr-blog-3cols">
                            <div><strong>Cicatriz con daño tendinoso o nervioso</strong></div>
                            <div>Se evalúa la limitación funcional del dedo o miembro afectado</div>
                            <div>Según movilidad / sensibilidad residual</div>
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
                    <p>Si la Comisión Médica determina un porcentaje de incapacidad permanente (al que se suman los factores de ponderación, y aplicando el método de capacidad restante si concurren varias lesiones), se calcula con la fórmula del art. 14 inc. 2 de la <strong>Ley 24.557</strong>: <strong>53 × Ingreso Base Mensual (IBM) × % de incapacidad × (65 / edad)</strong>, más el adicional del 20% de la <strong>Ley 26.773</strong> cuando corresponda (accidentes de trabajo o enfermedades profesionales; se excluye en accidentes in itinere). El monto nunca puede ser inferior al piso mínimo vigente de la SRT (<strong>Res. SRT 39/2026</strong>) proporcional a tu incapacidad.</p>

                    <div class="mt-40">
                        <h3 class="mb-20"><?= render_icon('play', 'icono-chico mr-10') ?> Video: puntos de sutura, cicatrices y reclamo a la ART</h3>
                        <div class="embed-video-blog">
                            <div class="instagram-wrapper">
                                <blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="https://www.instagram.com/reel/DbT19TLowRB/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14">
                                    <a href="https://www.instagram.com/reel/DbT19TLowRB/?utm_source=ig_embed&amp;utm_campaign=loading" target="_blank" rel="noopener noreferrer">Ver esta publicación de DerechosART en Instagram</a>
                                </blockquote>
                            </div>
                        </div>
                        <script async src="https://www.instagram.com/embed.js"></script>
                    </div>

                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="s4" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-4"><span class="num-sec">4</span> 📝 Qué hacer si te dieron el alta con 0%</a>
                    </h2>
                    <p>Si el corte te dejó cicatriz visible en rostro/cuello, hormigueo, pérdida de sensibilidad, dolor al apoyar o dificultad para mover un dedo, no aceptes un 0% sin revisión médica y legal. Ante la Comisión Médica de la SRT el patrocinio letrado es obligatorio (art. 1, <strong>Ley 27.348</strong>) y los plazos para impugnar son acotados.</p>
                    <p class="mt-15">Si tramitás en Ciudad de Buenos Aires o Conurbano, podés consultar con nuestros <a href="<?= BASE_URL ?>abogados-art-caba-y-gba" class="link-underline">abogados de ART en CABA y Capital Federal</a>, o conocer el procedimiento general en <a href="<?= BASE_URL ?>accidentes-de-trabajo" class="link-underline">reclamos por accidentes de trabajo</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <section id="faq" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-faq"><span class="num-sec">?</span> ❓ Preguntas frecuentes</a>
                    </h2>
                    <section class="lista-faq-blog">
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Se paga por cada punto de sutura?</summary>
                            <p class="mt-15 fs-09">No. El Baremo del Decreto 549/2025 no fija un valor por cantidad de puntos, sino por la secuela estética o funcional permanente que quede tras la cicatrización.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Cuándo se evalúa una cicatriz en la cara?</summary>
                            <p class="mt-15 fs-09">Por regla general de cicatrización normal sin complicaciones, la incapacidad permanente por cicatrices en cabeza y cuello se evalúa una vez transcurrido el plazo de evolución de 4 meses desde la lesión.</p>
                        </details>
                        <details class="mb-20 bg-gris p-25 border-radius-15">
                            <summary class="fw-700 pointer">¿Qué pasa si la herida fue en la mano y me quedó hormigueo o rigidez?</summary>
                            <p class="mt-15 fs-09">Aunque la cicatriz en sí esté fuera del rostro, si comprometió tendones, nervios o la movilidad de un dedo, corresponde reclamar la incapacidad por esa secuela funcional o sensitiva.</p>
                        </details>
                    </section>
                    <a href="#que-es-guia" class="link-volver-indice mt-30"><?= render_icon('arrow-up') ?> Volver al índice</a>
                </section>

                <div class="mt-40">
                    <?php
                        $titulo = '¿Querés revisar si tu cicatriz o corte tiene indemnización?';
                        $descripcion = 'Analizamos tu alta médica, fotos y estudios sin costo inicial. Respondemos en el día.';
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
