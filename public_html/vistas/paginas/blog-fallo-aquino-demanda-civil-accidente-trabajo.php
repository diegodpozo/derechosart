<?php
/**
 * VISTA: FALLO AQUINO Y RECLAMOS POR ACCIDENTES DE TRABAJO.
 * ESTRUCTURA FIJA DE ARTICULO DE BLOG DE DERECHOSART.COM.AR.
 * TEXTO BASADO EN EL DOCUMENTO COMPARATIVO ENTREGADO POR EL USUARIO.
 * FUENTES: CSJN, LEYES 24.557, 26.773, 27.348, 27.802 Y DECRETO 549/2025.
 */

$FuentesNormativasBlog = 'CSJN, "Aquino, Isacio c/ Cargo Servicios Industriales S.A. s/ accidentes ley 9688" (21/09/2004), Fallos 327:3753; leyes 24.557, 26.773, 27.348 y 27.802; Decreto 549/2025; Resolucion SRT 298/2017; Ley 14.967 de la Provincia de Buenos Aires; SCBA, causa L. 124.807, "Vera" (11/05/2021).';
?>

<main class="blog-container fade-in">
    <section class="contenedor grid-blog">

        <section class="articulo-header-wrapper">
            <header class="articulo-header">
                <nav class="breadcrumb-blog mb-20">
                    <a href="<?= BASE_URL ?>blog">Blog</a> &gt;
                    <a href="<?= BASE_URL ?>accidentes-de-trabajo">Accidentes laborales</a> &gt;
                    <span class="txt-amarillo">Fallo Aquino</span>
                </nav>

                <span class="tag-categoria bg-amarillo mb-15">⚖️ ACCIDENTES LABORALES</span>
                <h1 class="articulo-titulo">Fallo Aquino: ¿se puede reclamar al empleador por un accidente de trabajo?</h1>

                <section class="articulo-meta mt-20 py-15 border-top border-bottom flex-start gap-30 fs-08 txt-gris-medio">
                    <span>📅 Actualizado: noviembre de 2026</span>
                    <span>⏱️ Lectura: 8 min</span>
                    <span>⚖️ Jurisdicción: precedente de la Corte Suprema</span>
                </section>
            </header>
        </section>

        <?php
            $TldrTexto = 'Si tuviste un accidente de trabajo, es normal que te preguntes si, además de la ART, se le puede reclamar algo a tu empleador. El fallo Aquino (2004) es el antecedente más conocido sobre esto: la Corte Suprema declaró inconstitucional, en las circunstancias de ese caso, la regla del artículo 39, inciso 1, de la Ley de Riesgos del Trabajo, que impedía reclamarle al empleador una reparación civil. Ese inciso fue derogado en 2012.<br><br>Hoy, la Ley 26.773 establece una opción excluyente: o seguís por el sistema de la ART, o por otros sistemas de responsabilidad (la vía civil). Los dos no se pueden acumular. Cuál corresponde en tu situación depende de cada caso. Aquino no te habilita a cobrar ambos sistemas.';
            $TldrFuente = 'CSJN, Fallos 327:3753; leyes 24.557, 26.773, 27.348 y 27.802.';
            $TldrFuenteUrl = 'https://sj.csjn.gov.ar/homeSJ/suplementos/suplemento/64/documento';
            $TldrCalcUrl = 'calculadora-accidentes';
            include __DIR__ . '/../componentes/bloque-tldr.php';
        ?>

        <aside class="blog-sidebar">
            <section class="sidebar-sticky">
                <div class="sidebar-nav-scroll">
                    <details class="sidebar-acordeon-movil" open>
                        <summary class="sidebar-titulo" id="que-es-guia">En esta guía</summary>
                        <nav class="sidebar-nav">
                            <ul>
                                <li id="preg-1"><a href="#caso-aquino" class="active"><span class="nav-num">1</span> El caso Aquino</a></li>
                                <li id="preg-2"><a href="#que-resolvio"><span class="nav-num">2</span> Qué resolvió la Corte</a></li>
                                <li id="preg-3"><a href="#que-cambio"><span class="nav-num">3</span> Qué cambió después</a></li>
                                <li id="preg-4"><a href="#regimen-actual"><span class="nav-num">4</span> El régimen actual</a></li>
                                <li id="preg-5"><a href="#como-se-analiza"><span class="nav-num">5</span> Qué revisar en cada caso</a></li>
                                <li id="preg-6"><a href="#preguntas-frecuentes"><span class="nav-num">6</span> Preguntas frecuentes</a></li>
                            </ul>
                        </nav>
                    </details>
                </div>

                <?php
                    $titulo = '💬 ¿Tuviste un accidente laboral?';
                    $descripcion = 'No estás solo/a. La vía y los plazos dependen de la fecha del accidente, la prueba y la jurisdicción, y tenés derechos aunque no lo sepas. Contanos qué pasó y te orientamos sin costo.';
                    $ancho = '22';
                    $margen_top = '1.2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <p class="mt-20 fs-07 txt-gris-medio centro parpadeo-sidebar">
                    <span class="fs-18">✅</span> Solo cobramos si vos cobrás. Para reclamar ante la Comisión Médica el patrocinio letrado es obligatorio (art. 1, Ley 27.348) y los honorarios profesionales están a cargo del trabajador: en general, alrededor del 20% de lo que se obtenga.
                </p>
            </section>
        </aside>

        <article class="articulo-cuerpo">
            <section class="articulo-contenido-texto">
                <section id="caso-aquino" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-1"><span class="num-sec">1</span> ⚖️ Qué pasó en el caso Aquino</a>
                    </h2>
                    <p>El 21 de septiembre de 2004, la Corte Suprema resolvió “Aquino, Isacio c/ Cargo Servicios Industriales S.A. s/ accidentes ley 9688” (<a href="https://sj.csjn.gov.ar/homeSJ/suplementos/suplemento/64/documento" target="_blank" rel="noopener">Fallos: 327:3753</a>). Isacio Aquino era un trabajador que sufrió un accidente y le reclamó a su empleadora una reparación por el daño, aplicando las reglas del derecho común.</p>
                    <p>El caso llegó a la Corte porque la empleadora cuestionó que se hubiera declarado inconstitucional el artículo 39, inciso 1, de la <a href="https://www.argentina.gob.ar/normativa/nacional/27971/actualizacion" target="_blank" rel="noopener">Ley 24.557</a>, que entonces impedía atribuirle responsabilidad civil al empleador en los términos discutidos.</p>
                    <aside class="bg-gris p-15 border-radius-15 fs-09 mb-20">
                        <p class="m-0"><strong>Alcance del precedente:</strong> el fallo examinó una norma y un caso concretos. No significa que todo accidente genere automáticamente una acción civil, ni que puedas acumular las prestaciones de la ART con una indemnización civil.</p>
                    </aside>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">↑ Volver al índice</a>
                </section>

                <section id="que-resolvio" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-2"><span class="num-sec">2</span> 🏛️ Qué resolvió la Corte Suprema</a>
                    </h2>
                    <p>La Corte confirmó la invalidez constitucional de la exención de responsabilidad civil que establecía el artículo 39, inciso 1, de la Ley de Riesgos del Trabajo, en las circunstancias analizadas. Entendió que ese diseño podía dejar desprotegida a la persona trabajadora, al impedirle obtener una reparación adecuada por daños atribuibles al empleador.</p>
                    <p>El razonamiento se apoya en la protección constitucional del trabajo y en el principio de no dañar a otro. Para aplicarlo a otro expediente hay que comparar los hechos, la prueba sobre las condiciones de seguridad, los daños y la legislación vigente a la fecha del accidente.</p>
                    <p>La sentencia no fijó una indemnización automática ni eliminó la necesidad de probar los presupuestos de la responsabilidad civil. Tampoco resolvió cómo funciona la opción que incorporó una ley posterior.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">↑ Volver al índice</a>
                </section>

                <section id="que-cambio" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-3"><span class="num-sec">3</span> 📜 Qué cambió después de Aquino</a>
                    </h2>
                    <p><a href="https://www.argentina.gob.ar/normativa/nacional/ley-26773-203798/actualizacion" target="_blank" rel="noopener">Ley 26.773 (2012)</a>. Derogó los incisos 1, 2 y 3 del artículo 39 de la Ley 24.557. Por eso hoy no corresponde describir ese inciso 1 como una prohibición vigente. Además, en su artículo 4 incorporó la opción excluyente: las indemnizaciones del sistema de riesgos del trabajo y las que pudieran corresponder por otros sistemas de responsabilidad no son acumulables. Ese mismo artículo obliga a la ART a notificar de forma fehaciente los importes que corresponden a la persona damnificada.</p>
                    <p><a href="https://www.argentina.gob.ar/normativa/nacional/ley-27348-272119/actualizacion" target="_blank" rel="noopener">Ley 27.348 (2017)</a>. Estableció que la actuación de la Comisión Médica Jurisdiccional es una instancia administrativa previa, obligatoria y con patrocinio letrado, antes de acudir a la justicia. Ojo: es una ley de adhesión. Sus reglas rigen en las jurisdicciones que adhirieron, por lo que el trámite concreto depende de dónde te corresponda reclamar.</p>
                    <p><a href="https://www.argentina.gob.ar/normativa/nacional/ley-27802-423680/texto" target="_blank" rel="noopener">Ley 27.802 (2026) y nuevo baremo</a>. La reforma laboral no modificó la Ley 24.557, pero sí tocó la Ley 27.348: exige a las jurisdicciones adheridas aplicar estrictamente la Tabla de Evaluación de Incapacidades Laborales. Además, desde febrero de 2026 rige un nuevo baremo (<a href="https://www.argentina.gob.ar/normativa/nacional/decreto-549-2025-415990/texto" target="_blank" rel="noopener">Decreto 549/2025</a>) para medir el porcentaje de incapacidad. En la práctica, apunta a que se use la misma tabla en la Comisión Médica y en el juicio.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">↑ Volver al índice</a>
                </section>

                <section id="regimen-actual" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-4"><span class="num-sec">4</span> 🧭 Cómo entender el régimen actual</a>
                    </h2>
                    <aside class="bg-gris p-15 border-radius-15 fs-09 mb-20">
                        <p class="m-0"><strong>Importante:</strong> recibir atención médica o pagos que reemplazan tu salario durante la etapa de curación no significa, por sí solo, que ya elegiste una vía. El artículo 5 de la Ley 26.773 prevé expresamente ese supuesto.</p>
                    </aside>
                    <p><strong>Un tema discutido:</strong> la validez de la opción excluyente fue cuestionada en tribunales. Hubo planteos y fallos que la declararon inconstitucional en casos concretos (por ejemplo, “<a href="https://scba.gov.ar/paginas.asp?id=47612" target="_blank" rel="noopener">Vera</a>”, de la Suprema Corte de la provincia de Buenos Aires, 2021). Por eso conviene no tomarla como un tema cerrado y revisar cómo se aplica en tu jurisdicción.</p>
                    <table class="custom-table-blog">
                        <thead>
                            <tr class="tr-blog-3cols tr-blog-header">
                                <th class="p-15">Pregunta</th>
                                <th class="p-15">Qué establece la norma</th>
                                <th class="p-15">Qué hay que revisar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="tr-blog-3cols">
                                <td class="p-15"><strong>¿Puedo reclamar por el sistema de la ART?</strong></td>
                                <td class="p-15">La Ley 24.557 prevé prestaciones en especie y en dinero si se acreditan sus requisitos.</td>
                                <td class="p-15">Contingencia, incapacidad, ingreso base, fecha y trámite aplicable.</td>
                            </tr>
                            <tr class="tr-blog-3cols">
                                <td class="p-15"><strong>¿Puedo reclamar por responsabilidad civil?</strong></td>
                                <td class="p-15">La Ley 26.773 contempla la opción por otros sistemas de responsabilidad, bajo sus condiciones.</td>
                                <td class="p-15">Hechos, factor de atribución, daño, prueba y legislación aplicable en el tiempo.</td>
                            </tr>
                            <tr class="tr-blog-3cols">
                                <td class="p-15"><strong>¿Se acumulan ambos sistemas?</strong></td>
                                <td class="p-15">El artículo 4 de la Ley 26.773 dice que la opción es excluyente y que los sistemas no son acumulables.</td>
                                <td class="p-15">Actos ya realizados, notificaciones, cobros y estado del trámite.</td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">↑ Volver al índice</a>
                </section>

                <section id="como-se-analiza" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-5"><span class="num-sec">5</span> 📁 Qué datos se analizan en cada caso</a>
                    </h2>
                    <ul class="lista-con-check">
                        <li>La fecha del accidente o de la primera manifestación invalidante, para saber qué régimen aplica en el tiempo.</li>
                        <li>La jurisdicción y el procedimiento vigente, incluida la intervención de la Comisión Médica cuando corresponda.</li>
                        <li>La documentación médica, las comunicaciones con la ART y las constancias del trámite.</li>
                        <li>La prueba sobre cómo ocurrió el accidente, las tareas que hacías y las medidas de seguridad disponibles.</li>
                        <li>Si ya recibiste una oferta, iniciaste una acción o ejerciste alguna opción prevista en la ley.</li>
                    </ul>
                    <p>Evaluar la responsabilidad civil y las prestaciones del sistema exige ver el expediente completo. Aquino sirve como antecedente constitucional, pero no reemplaza ese análisis.</p>
                    <p><strong>Calculadora de accidentes:</strong> el monto final depende de tu edad, tu porcentaje de incapacidad y tu salario. Probala en <a href="<?= BASE_URL ?>calculadora-accidentes">derechosart.com.ar</a>.</p>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">↑ Volver al índice</a>
                </section>

                <section id="preguntas-frecuentes" class="seccion-bloque">
                    <h2 class="titulo-seccion-blog">
                        <a href="#preg-6"><span class="num-sec">6</span> ❓ Preguntas frecuentes</a>
                    </h2>
                    <section class="lista-faq-blog">
                        <details class="faq-item">
                            <summary class="faq-pregunta">¿Aquino permite cobrar la ART y además demandar civilmente al empleador?</summary>
                            <p class="faq-respuesta">No. El fallo declaró inconstitucional una norma en un caso concreto, pero no habilitó acumular sistemas. Hoy el artículo 4 de la Ley 26.773 establece una opción excluyente: elegir un sistema implica no poder cobrar el otro.</p>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-pregunta">¿El artículo 39, inciso 1, de la Ley 24.557 sigue vigente?</summary>
                            <p class="faq-respuesta">No. Fue derogado por la Ley 26.773 en 2012. Aquino es importante como antecedente, pero hoy el análisis se hace con las reglas actuales.</p>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-pregunta">¿Tengo que ir primero a una Comisión Médica?</summary>
                            <p class="faq-respuesta">En las jurisdicciones adheridas a la Ley 27.348, la Comisión Médica es una instancia previa y obligatoria, y con patrocinio letrado. Cómo se aplica en tu caso depende de dónde te corresponda reclamar y de la vía que se elija, por eso conviene revisarlo con un abogado antes de dar cualquier paso.</p>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-pregunta">¿Qué pasa si ya recibí atención médica o pagos de la ART?</summary>
                            <p class="faq-respuesta">No necesariamente perdés opciones. Las prestaciones en especie y los pagos durante la curación no implican por sí solos haber ejercido la opción excluyente (art. 5, Ley 26.773). Lo importante es no firmar ni cobrar nada sin entender qué estás aceptando.</p>
                        </details>
                        <details class="faq-item">
                            <summary class="faq-pregunta">¿Cuánto me corresponde?</summary>
                            <p class="faq-respuesta">No podemos darte un número sin conocer tu caso: depende de tu edad, tu porcentaje de incapacidad y tu salario. Usá la calculadora del sitio o escribinos y lo vemos juntos.</p>
                        </details>
                    </section>

                    <footer class="articulo-footer-meta mt-50 flex-between fs-08 txt-gris-medio">
                        <span>✅ Solo cobramos si vos cobrás.</span>
                        <span class="italic">⚖️ DerechosART · Estudio Jurídico Laboral · derechosart.com.ar · Guía 2026</span>
                    </footer>
                    <a href="#que-es-guia" class="link-volver-indice mt-30">↑ Volver al índice</a>
                </section>

                <?php
                    $titulo = '💬 ¿Necesitás revisar tu caso?';
                    $descripcion = 'Un análisis legal requiere ver la fecha del accidente, el trámite y la documentación. Escribinos y te acompañamos desde el primer paso. La primera consulta es gratuita.';
                    $ancho = '100%';
                    $margen_top = '1.2';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>

                <section class="bloque-autor mt-20">
                    <h2 class="bloque-autor-titulo">📚 Autoría y fuentes para revisión</h2>
                    <ul class="bloque-autor-lista">
                        <li>Fallo: CSJN, “<a href="https://sj.csjn.gov.ar/homeSJ/suplementos/suplemento/64/documento" target="_blank" rel="noopener">Aquino, Isacio c/ Cargo Servicios Industriales S.A. s/ accidentes ley 9688</a>”, 21/09/2004, Fallos: 327:3753. Secretaría de Jurisprudencia de la CSJN.</li>
                        <li>Normativa: <a href="https://www.argentina.gob.ar/normativa/nacional/27971/actualizacion" target="_blank" rel="noopener">Ley 24.557</a>; <a href="https://www.argentina.gob.ar/normativa/nacional/ley-26773-203798/actualizacion" target="_blank" rel="noopener">Ley 26.773</a> (arts. 4, 5 y 17); <a href="https://www.argentina.gob.ar/normativa/nacional/ley-27348-272119/actualizacion" target="_blank" rel="noopener">Ley 27.348</a> (arts. 1 y 4); <a href="https://www.argentina.gob.ar/normativa/nacional/ley-27802-423680/texto" target="_blank" rel="noopener">Ley 27.802</a>; <a href="https://www.argentina.gob.ar/normativa/nacional/decreto-549-2025-415990/texto" target="_blank" rel="noopener">Decreto 549/2025</a> (textos actualizados).</li>
                        <li><strong>Fecha de verificación jurídica:</strong> 27/11/2026.</li>
                    </ul>
                    <p class="mt-15 fs-08 italic txt-gris-medio">Este contenido es informativo y no reemplaza el asesoramiento legal sobre tu caso.</p>
                </section>
            </section>
        </article>
    </section>
</main>



