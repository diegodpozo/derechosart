<?php
// VISTA: TABLA DE INCAPACIDAD (NUEVO BAREMO DECRETO 549/2025)
?>

<main class="fade-in">
    <!-- HERO SECCION -->
    <section class="hero-interna">
        <section class="contenedor">
            <?= renderBadgeResenas(null, 'mb-15') ?>
            <h1>Nuevo Baremo ART 2026: <span class="subrayado-amarillo"><strong>Tabla de Incapacidades Laborales</strong></span></h1>
            <p class="subtitulo-hero">Conocé los porcentajes del nuevo Decreto 549/2025 vigente desde febrero de 2026</p>
        </section>
    </section>

    <!-- INTRO -->
    <section class="seccion-texto">
        <section class="contenedor">
            <p>Si sufriste un <strong>accidente de trabajo</strong> o una <strong>enfermedad profesional</strong>, hay un dato que puede marcar una gran diferencia en el monto de tu indemnización: <strong>el porcentaje de incapacidad</strong>.</p>
            <p>Ese porcentaje es el que determina cuánto daño te dejó el accidente y es uno de los factores principales para calcular la <strong>indemnización que debe pagarte la ART</strong>.</p>

            <section class="info-bloque mt-30" style="border-left: 0.5rem solid var(--amarillo);">
                <p style="font-weight: 700; font-size: 1.1rem;">Importante:</p>
                <p>Desde el <strong>1° de febrero de 2026</strong> está vigente el nuevo <strong>Baremo de Incapacidades</strong> aprobado por el <strong>Decreto 549/2025</strong>, que reemplazó al Decreto 659/96. Esto significa que cambiaron los porcentajes de muchas lesiones y, en consecuencia, también puede cambiar el monto de la indemnización.</p>
                <p>Si tu incapacidad fue dictaminada a partir de febrero de 2026, o tu expediente todavía no tiene un dictamen definitivo, se aplican las reglas del <strong>nuevo baremo</strong>.</p>
            </section>

            <div class="centro mt-30">
                <a href="<?= BASE_URL ?>calculadora-accidentes" class="btn btn-amarillo">CALCULÁ TU INDEMNIZACIÓN</a>
            </div>
        </section>
    </section>

    <!-- QUE ES EL BAREMO -->
    <section class="seccion-texto bg-gris">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">¿Qué es el Baremo de Incapacidades Laborales?</h2>
            <p>El <strong>Baremo</strong> es la tabla que utilizan los médicos de las Comisiones Médicas de la Superintendencia de Riesgos del Trabajo (SRT) y los peritos judiciales para determinar el <strong>porcentaje de incapacidad</strong> que dejó un accidente laboral o una enfermedad profesional.</p>
            <p>En otras palabras, es la herramienta que permite establecer, desde el punto de vista médico-legal, cuánto afectó esa lesión tu capacidad para trabajar. Ese porcentaje será uno de los elementos fundamentales para <strong>calcular la indemnización</strong> que debe abonarte la ART.</p>
            <p>El <strong>Decreto 549/2025</strong>, publicado en el Boletín Oficial el 6 de agosto de 2025, entró en vigencia el <strong>1° de febrero de 2026</strong> y se aplica a todos los expedientes en los que la incapacidad todavía no haya sido dictaminada, tanto en sede administrativa como judicial.</p>
        </section>
    </section>

    <!-- PERJUDICA AL TRABAJADOR -->
    <section class="seccion-texto">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">¿El nuevo baremo perjudica al trabajador?</h2>
            <p><strong>Sí, a la gran mayoría de los trabajadores los perjudica.</strong> El Decreto 549/2025 reduce los porcentajes de incapacidad en muchas de las lesiones laborales más comunes, lo que perjudica directamente a las indemnizaciones de los trabajadores.</p>
            <p>Los principales cambios son:</p>
            <ul style="margin-top: 1rem; padding-left: 1.5rem; list-style: disc;">
                <li><strong>Porcentajes fijos:</strong> desaparecen los rangos del Decreto 659/96 y cada lesión tiene un porcentaje único, lo que reduce el margen para obtener una valoración más alta en sede administrativa.</li>
                <li><strong>Menores porcentajes:</strong> lesiones habituales, como las hernias de disco o algunas lesiones de rodilla, reciben porcentajes inferiores a los previstos en el baremo anterior.</li>
                <li><strong>Daño psicológico más restringido:</strong> solo se reconoce en casos de "extrema gravedad", limitando su aplicación en la mayoría de los accidentes laborales.</li>
                <li><strong>Examen físico no siempre obligatorio:</strong> en determinados casos, la incapacidad podrá evaluarse únicamente con la documentación médica disponible.</li>
                <li><strong>Cambios en los factores de ponderación:</strong> se modifican los adicionales por edad y tipo de actividad, reduciendo su impacto en el cálculo final de la incapacidad.</li>
            </ul>
        </section>
    </section>

    <!-- ASPECTOS POSITIVOS -->
    <section class="seccion-texto bg-gris">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">¿Hay aspectos positivos?</h2>
            <p>Sí. El nuevo baremo incorpora capítulos específicos para <strong>Oncología, Toxicología e Infectología</strong>, unifica criterios de evaluación entre jurisdicciones y aclara la metodología para calcular incapacidades cuando existen patologías preexistentes.</p>
        </section>
    </section>

    <!-- COMO SE CALCULA -->
    <section class="seccion-texto">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">¿Cómo se calcula la indemnización con el nuevo baremo?</h2>
            <p>La <strong>fórmula de ley</strong> sigue siendo la misma:</p>
            <div class="info-bloque centro" style="padding: 1.5rem; margin: 1.5rem 0;">
                <p style="font-size: 1.3rem; font-weight: 700;">Indemnización = 53 × Sueldo base (RIPTE) × % Incapacidad × (65 / Edad)</p>
            </div>
            <p>Lo que se ve afectado es el <strong>porcentaje de incapacidad</strong>, que en la mayoría de los casos será más bajo en comparación con el baremo anterior.</p>
        </section>
    </section>

    <!-- TABLA DE PORCENTAJES -->
    <section class="seccion-texto bg-gris">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">Tabla de porcentajes — Nuevo Baremo Decreto 549/25</h2>

            <!-- RODILLA -->
            <article class="info-bloque mb-30">
                <h3>🦵 Rodilla — Lesiones capsulo-ligamentarias y meniscales</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Decreto 549/25</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Luxación de rótula</td><td>1 %</td></tr>
                            <tr><td>Ruptura completa del ligamento cruzado anterior (1)</td><td>7 %</td></tr>
                            <tr><td>Ruptura completa del ligamento cruzado posterior (1)</td><td>4 %</td></tr>
                            <tr><td>Ruptura completa del ligamento lateral interno (1)</td><td>3 %</td></tr>
                            <tr><td>Ruptura completa del ligamento lateral externo (1)</td><td>3 %</td></tr>
                            <tr><td>Lesión meniscal interna y/o externa operada (meniscectomía y/o meniscoplastia y/o sutura meniscal) (2)</td><td>4 %</td></tr>
                            <tr><td>Lesión meniscal no operada con hipotrofia muscular (3) y/o hidrartrosis y/o bloqueo</td><td>8 %</td></tr>
                            <tr><td>Artroscopía diagnóstico-terapéutica de rodilla (incluye: lavado artroscópico, drenaje, exploración diagnóstica)</td><td>1 %</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="fs-09 txt-gris mt-10"><strong>Referencias:</strong><br>
                (1) Se ponderará el porcentaje de incapacidad laboral establecido en la tabla, independientemente de que haya sido operada o no la ruptura ligamentaria. En dicho porcentaje se encuentra incluido el eventual procedimiento quirúrgico realizado.<br>
                (2) En el porcentaje de incapacidad laboral se encuentra incluido el procedimiento quirúrgico.<br>
                (3) Se considera hipotrofia muscular cuando la diferencia de medición de la perimetría cuadricipital, tomada a 7 cm. por encima de la rótula, sea mayor o igual a 2 cm. en comparación con el lado contralateral.</p>
            </article>

            <!-- COLUMNA -->
            <article class="info-bloque mb-30">
                <h3>🦴 Columna vertebral</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Mínimo</th>
                                <th>% Medio</th>
                                <th>% Máximo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Fractura de apófisis odontoides</td><td>5 %</td><td>10 %</td><td>15 %</td></tr>
                            <tr><td>Fractura o Luxofractura de C1 – C2</td><td>6 %</td><td>12 %</td><td>18 %</td></tr>
                            <tr><td>Fractura o Luxofractura C3 – C7</td><td>4 %</td><td>8 %</td><td>12 %</td></tr>
                            <tr><td>Fractura o Luxofractura Dorsal D1 – D10</td><td>5 %</td><td>10 %</td><td>15 %</td></tr>
                            <tr><td>Fractura o Luxofractura Dorsal D11 – D12</td><td>8 %</td><td>16 %</td><td>24 %</td></tr>
                            <tr><td>Fractura o Luxofractura Lumbar L1</td><td>8 %</td><td>16 %</td><td>24 %</td></tr>
                            <tr><td>Fractura o Luxofractura Lumbar L2 – L5</td><td>5 %</td><td>10 %</td><td>15 %</td></tr>
                            <tr><td>Fractura de Apófisis Transversa y/o Espinosa</td><td>1 %</td><td>2 %</td><td>3 %</td></tr>
                            <tr><td>Fractura del Sacro</td><td>3 %</td><td>6 %</td><td>9 %</td></tr>
                            <tr><td>Fractura y/o Luxación del Coxis</td><td>2 %</td><td>4 %</td><td>6 %</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="fs-09 txt-gris mt-10"><strong>Otras lesiones de columna:</strong></p>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <tbody>
                            <tr><td>Hernia de disco operada</td><td>5 %</td></tr>
                            <tr><td>Luxación pura vertebral con espondilolistesis residual &lt; 50% (única o múltiple)</td><td>15 %</td></tr>
                            <tr><td>Luxación pura vertebral con espondilolistesis residual ≥ 50% (única o múltiple)</td><td>20 %</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- MANO Y DEDOS -->
            <article class="info-bloque mb-30">
                <h3>🖐️ Mano y dedos</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Decreto 549/25 (vigente)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Amputación dedo mayor (pulgar) a nivel interfalángica distal</td><td>6%</td></tr>
                            <tr><td>Amputación dedo mayor (pulgar) a nivel interfalángica proximal</td><td>9%</td></tr>
                            <tr><td>Amputación dedo mayor (pulgar) completo</td><td>12%</td></tr>
                            <tr><td>Amputación dedo índice completo</td><td>7%</td></tr>
                            <tr><td>Amputación dedo medio completo</td><td>5%</td></tr>
                            <tr><td>Amputación dedo anular completo</td><td>4%</td></tr>
                            <tr><td>Amputación dedo meñique completo</td><td>3%</td></tr>
                            <tr><td>Fractura de falange con limitación funcional</td><td>Según tabla específica</td></tr>
                            <tr><td>Síndrome del túnel carpiano operado</td><td>Según tabla específica</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- HOMBRO Y BRAZO -->
            <article class="info-bloque mb-30">
                <h3>💪 Hombro y brazo</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Decreto 549/25 (vigente)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Fractura de húmero sin secuelas</td><td>8%</td></tr>
                            <tr><td>Fractura de húmero con callo deforme y/o acortamiento</td><td>Según tabla (mayor)</td></tr>
                            <tr><td>Lesión manguito rotador</td><td>Según tabla específica</td></tr>
                            <tr><td>Omalgia con limitación funcional</td><td>Según tabla específica</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- PIERNA, PELVIS Y PIE -->
            <article class="info-bloque mb-30">
                <h3>🦵 Pierna, pelvis y pie</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Decreto 549/25 (vigente)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Fractura de fémur sin secuelas</td><td>10-30%</td></tr>
                            <tr><td>Fractura de rótula</td><td>3-6%</td></tr>
                            <tr><td>Fractura de calcáneo</td><td>6-18%</td></tr>
                            <tr><td>Pelvis inestable</td><td>20%</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- VISTA Y OIDO -->
            <article class="info-bloque mb-30">
                <h3>👁️ Vista y oído</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Decreto 549/25 (vigente)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Pérdida total de visión en un ojo</td><td>Según tabla oftalmología</td></tr>
                            <tr><td>Hipoacusia bilateral severa</td><td>Según tabla ORL</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- PIEL -->
            <article class="info-bloque mb-30">
                <h3>🔥 Piel: quemaduras y cicatrices</h3>
                <div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                        <thead>
                            <tr>
                                <th>Lesión</th>
                                <th>% Decreto 549/25 (vigente)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Cicatrices y compromiso de piel</td><td>Según extensión y localización</td></tr>
                            <tr><td>Quemaduras con secuelas</td><td>Según regla de Wallace y tabla específica</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </section>

    <!-- PAGINAS DETALLADAS POR ZONA -->
    <section class="seccion-texto">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">Consultá los porcentajes por <span class="subrayado-amarillo">zona del cuerpo</span></h2>
            <p class="txt-gris mb-30">Cada lesión tiene sus propios porcentajes y consideraciones. Elegí la zona que necesitás para ver los detalles completos del baremo 2026.</p>
            <section class="grid-info-doble">
                <a href="<?= BASE_URL ?>baremo/fracturas-vertebrales" class="info-bloque" style="text-decoration:none;">
                    <h3>🦴 Columna vertebral</h3>
                    <p>Fracturas cervicales, dorsales, lumbares, hernia de disco y más.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-rodilla" class="info-bloque" style="text-decoration:none;">
                    <h3>🦵 Rodilla</h3>
                    <p>Ligamentos, meniscos, rótula y artroscopía.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-hombro" class="info-bloque" style="text-decoration:none;">
                    <h3>💪 Hombro y cintura escapular</h3>
                    <p>Manguito rotador, omalgia, luxación.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-mano-dedo" class="info-bloque" style="text-decoration:none;">
                    <h3>🖐️ Mano, muñeca y dedos</h3>
                    <p>Amputaciones, fracturas, túnel carpiano.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-femur" class="info-bloque" style="text-decoration:none;">
                    <h3>🦴 Fémur</h3>
                    <p>Fracturas de cuello, diáfisis y extremidades.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-tibia-perone" class="info-bloque" style="text-decoration:none;">
                    <h3>🦯 Tibia y peroné</h3>
                    <p>Fracturas de la pierna.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-tobillo" class="info-bloque" style="text-decoration:none;">
                    <h3>🦶 Tobillo</h3>
                    <p>Fracturas maleolares y esguinces.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesion-cadera" class="info-bloque" style="text-decoration:none;">
                    <h3>🦴 Cadera</h3>
                    <p>Fracturas y prótesis de cadera.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/amputaciones-miembro-superior" class="info-bloque" style="text-decoration:none;">
                    <h3>💪 Amputaciones miembro superior</h3>
                    <p>Brazo, antebrazo y mano.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/lesiones-oculares" class="info-bloque" style="text-decoration:none;">
                    <h3>👁️ Lesiones oculares</h3>
                    <p>Pérdida visual y traumatismos oculares.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/cicatrices-rostro" class="info-bloque" style="text-decoration:none;">
                    <h3>😶 Cicatrices en rostro</h3>
                    <p>Cicatrices visibles y compromiso estético.</p>
                </a>
                <a href="<?= BASE_URL ?>baremo/enfermedades-profesionales" class="info-bloque" style="text-decoration:none;">
                    <h3>🦠 Enfermedades profesionales</h3>
                    <p>Hernias, túnel carpiano, varices y más.</p>
                </a>
            </section>
        </section>
    </section>

    <!-- PISO MINIMO -->
    <section class="seccion-texto">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">💰 Piso mínimo de indemnización ART vigente</h2>
            <p class="txt-gris mb-20" style="font-size: 0.85rem;">Período septiembre de 2026 – febrero de 2027 (Resolución SRT 39/2026)</p>
            <p>Aunque la indemnización por un accidente de trabajo se calcula mediante una fórmula legal, la ART nunca puede pagarte menos que el <strong>piso mínimo</strong> establecido por la normativa vigente.</p>
            <p>La fórmula es la siguiente:</p>
            <div class="info-bloque centro" style="padding: 1.5rem; margin: 1.5rem 0;">
                <p style="font-size: 1.1rem; font-weight: 700;">53 × Ingreso Base Mensual × % de incapacidad × (65 / edad)</p>
            </div>
            <p>Sin embargo, si el resultado de ese cálculo es inferior al piso mínimo, la ART está obligada a abonarte el monto mínimo que corresponda según tu porcentaje de incapacidad.</p>

            <h3 class="mt-30 mb-20">Pisos mínimos vigentes</h3>
<div style="overflow-x: auto;">
                    <table class="tabla-plazos">
                    <thead>
                        <tr>
                            <th>Situación</th>
                            <th>Piso mínimo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Incapacidad permanente parcial</td><td>$114.354.110 × el porcentaje de incapacidad</td></tr>
                        <tr><td>Incapacidad igual o superior al 50%</td><td>+ $50.824.055 (compensación adicional)</td></tr>
                        <tr><td>Incapacidad total igual o superior al 66%</td><td>+ $63.530.069 (compensación adicional)</td></tr>
                    </tbody>
                </table>
            </div>

            <p class="mt-20">En otras palabras, si la fórmula da un importe mayor, cobrarás ese monto. Si da un importe menor, la ART deberá pagar el piso mínimo. Siempre corresponde el <strong>valor más favorable para el trabajador</strong>.</p>
            <p class="fs-09 txt-gris mt-10">Importante: Estos valores se actualizan por RIPTE cada seis meses. Los montos indicados corresponden a accidentes ocurridos o incapacidades dictaminadas entre el 1° de septiembre de 2026 y el 28 de febrero de 2027. El próximo ajuste será en marzo de 2027.</p>

            <!-- EJEMPLO -->
            <article class="info-bloque mt-30" style="border-left: 0.5rem solid var(--amarillo);">
                <h3>Ejemplo práctico</h3>
                <p>Supongamos que la incapacidad determinada es del <strong>15%</strong>.</p>
                <p>El piso mínimo proporcional se calcula de la siguiente manera:</p>
                <p style="font-weight: 700; font-size: 1.1rem;">$114.354.110 × 10% = $11.435.411</p>
                <p>Si al aplicar la fórmula legal el resultado fuera inferior a $11.435.411 —por ejemplo, porque el trabajador tiene un sueldo bajo o una edad mayor—, la ART deberá pagar igualmente ese <strong>piso mínimo</strong>.</p>
            </article>
        </section>
    </section>

    <!-- PREGUNTAS FRECUENTES SOBRE INCAPACIDAD -->
    <section class="seccion-texto">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">Preguntas frecuentes sobre incapacidad</h2>
            <section class="grid-info-doble">
                <a href="<?= BASE_URL ?>preguntas-frecuentes/lesiones" class="info-bloque" style="text-decoration:none;">
                    <h3>Lesiones y su porcentaje</h3>
                    <p>Cobertura y reclamo por lesiones de trabajo: fracturas, secuelas y porcentajes.</p>
                </a>
                <a href="<?= BASE_URL ?>preguntas-frecuentes/tipos-de-incapacidad" class="info-bloque" style="text-decoration:none;">
                    <h3>Tipos de incapacidad</h3>
                    <p>Temporaria, permanente, parcial y total: qué significa cada una en tu cobro.</p>
                </a>
                <a href="<?= BASE_URL ?>preguntas-frecuentes/indemnizacion" class="info-bloque" style="text-decoration:none;">
                    <h3>Cálculo de la indemnización</h3>
                    <p>Cómo se calcula, el piso mínimo y cuánto cobrarías según tu caso.</p>
                </a>
                <a href="<?= BASE_URL ?>preguntas-frecuentes" class="info-bloque" style="text-decoration:none;">
                    <h3>Todas las preguntas frecuentes</h3>
                    <p>Navegá por todas las respuestas rápidas ordenadas por tema.</p>
                </a>
                <a href="<?= BASE_URL ?>cual-es-mi-art" class="info-bloque" style="text-decoration:none;">
                    <h3>¿Cuál es tu ART?</h3>
                    <p>Consultá con tu CUIL qué aseguradora te corresponde y sus teléfonos de denuncia.</p>
                </a>
            </section>
        </section>
    </section>

    <!-- CTA CALCULADORA + WHATSAPP -->
    <section class="seccion-texto bg-gris">
        <section class="contenedor">
            <article class="info-bloque b-none bl-8-amarillo py-40 centro" style="background-color: var(--gris-claro); padding-left: 3.125rem; padding-right: 3.125rem;">
                <h2 class="fs-25 mb-10">Calculá tu <span class="subrayado-amarillo">indemnización</span></h2>
                <p class="txt-gris fs-12 mb-20">Usá nuestra calculadora para saber cuánto te corresponde según el nuevo baremo.</p>
                <a href="<?= BASE_URL ?>calculadora-accidentes" class="btn btn-amarillo">CALCULAR AHORA</a>
            </article>

            <?php
                $titulo = '¿Tenés dudas sobre tu porcentaje de incapacidad?';
                $descripcion = 'Consultá gratis con nuestras abogadas especialistas. Te explicamos qué porcentaje te corresponde y cuánto debería pagarte la ART.';
                require __DIR__ . '/../componentes/cta-whatsapp.php';
            ?>
            <p class="mt-20 centro fs-09 txt-gris">También podés escribirnos desde el <a href="<?= BASE_URL ?>contacto" class="link-underline">formulario de contacto</a> o consultar con <a href="<?= BASE_URL ?>abogados-art-caba-y-gba" class="link-underline">abogados de ART en CABA y Capital Federal</a>.</p>
        </section>
    </section>
</main>
