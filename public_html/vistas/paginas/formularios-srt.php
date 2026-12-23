<?php
// VISTA: FORMULARIOS SRT
?>
<main class="fade-in">
<style>
    .hero-tramite {
        text-align: left;
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 6rem 0;
    }
    .hero-tramite .contenedor {
        width: 100%;
    }
    .hero-tramite h1 {
        max-width: 56.25rem;
        text-align: center;
        margin-left: auto;
        margin-right: auto;
    }
    .hero-tramite h1 .h1-titulo {
        font-weight: 400;
    }
    .hero-tramite h1 .h1-sub {
        display: block;
        font-size: 0.5em;
        font-weight: 400;
        margin-top: 0.5rem;
    }
    .hero-tramite .subtitulo-hero {
        max-width: 56.25rem;
        margin: 0 0 0.5rem 0;
        line-height: 1.7;
    }
    .hero-tramite .subtitulo-hero.centrado {
        text-align: center;
        margin-left: auto;
        margin-right: auto;
    }
    @media (max-width: 48rem) {
        .hero-tramite {
            min-height: auto;
            padding: 4rem 0;
        }
    }
</style>
    <section class="hero-interna hero-tramite">
        <section class="contenedor">
            <h1><span class="h1-titulo"><strong class="subrayado-amarillo size-xl">Formularios</strong> SRT 2026: </span><span class="h1-sub">descargá Carta Poder, Patrocinio Letrado, Opción de Jurisdicción y Anexos</span></h1>
            <p class="subtitulo-hero centrado fw-700 fs-115">¿Conocés cuáles son los formularios oficiales que necesitás para tu reclamo? 📋</p>
            <p class="subtitulo-hero">Cada trámite ante las Comisiones Médicas de la SRT requiere documentos específicos. Tener los PDF correctos listos desde el inicio ahorra tiempo y evita demoras en tu expediente.</p>
            <p class="subtitulo-hero fs-09">✅ Carta Poder SRT (gratuita, sin escribano)</p>
            <p class="subtitulo-hero fs-09">✅ Opción de Jurisdicción (domicilio real o laboral)</p>
            <p class="subtitulo-hero fs-09">✅ Designación y Revocación de Patrocinio Letrado</p>
            <p class="subtitulo-hero fs-09">✅ Anexo I SRT para inicio de expediente</p>
            <p class="subtitulo-hero">No arranques ni cambies de representación en tu reclamo sin la documentación correcta. Una presentación incompleta puede retrasar todo el proceso.</p>
        </section>
    </section>

    <!-- FORMULARIOS SRT (MOVIDO DESDE COMISIONES-MEDICAS) -->
    <section class="seccion-texto">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">Descargá los <span class="subrayado-amarillo">Formularios SRT</span></h2>
            <p class="txt-gris">Los formularios oficiales más utilizados para tus trámites ante las Comisiones Médicas son:</p>
            <section class="grid-info-doble mt-30">
                <article class="info-bloque">
                    <h3>📄 CARTA PODER SRT</h3>
                    <p>Autoriza a tu abogado a actuar y gestionar en tu nombre ante la Comisión Médica. Es gratuita para el trabajador y no necesita certificación notarial ni escribano.</p>
                    <a href="https://www.srt.gob.ar/wp-content/uploads/2017/04/Carta_Poder.pdf" target="_blank" rel="noopener" class="txt-amarillo fw-700">Descargar PDF oficial →</a>
                </article>
                <article class="info-bloque">
                    <h3>📄 OPCIÓN DE JURISDICCIÓN</h3>
                    <p>Permite elegir la Comisión Médica según tu domicilio real (el de tu DNI) o tu lugar habitual de trabajo. Una vez ejercida la opción en el expediente, no se puede modificar.</p>
                    <a href="https://www.srt.gob.ar/wp-content/uploads/2018/06/Formulario-Opci%C3%B3n-Jurisdicci%C3%B3n-RES-298-17.pdf" target="_blank" rel="noopener" class="txt-amarillo fw-700">Descargar PDF oficial →</a>
                </article>
                <article class="info-bloque">
                    <h3>📄 DESIGNACIÓN DE PATROCINIO LETRADO</h3>
                    <p>Formaliza ante la SRT quién es tu abogado patrocinante obligatorio conforme a la Ley 27.348. Sin este documento presentado, el profesional no puede actuar en el expediente.</p>
                    <a href="<?= BASE_URL ?>publico/pdf/Designacion_de_patrocinio_letrado.pdf" target="_blank" rel="noopener" class="txt-amarillo fw-700">Descargar PDF →</a>
                </article>
                <article class="info-bloque">
                    <h3>📄 ANEXO I SRT</h3>
                    <p>El Anexo I es el formulario oficial obligatorio de la Superintendencia de Riesgos del Trabajo (SRT) utilizado para el inicio de expedientes por determinación o divergencia de incapacidad.</p>
                    <a href="<?= BASE_URL ?>publico/pdf/anexo_incapacidad.pdf" target="_blank" rel="noopener" class="txt-amarillo fw-700">Descargar PDF →</a>
                </article>
            </section>

            <div class="mt-40">
                <?php
                    $titulo = '¿Necesitás presentar estos formularios en la SRT?';
                    $descripcion = 'Preparamos tu Carta Poder, Designación de Patrocinio y el inicio ante Comisión Médica sin costo inicial. Consultanos ahora por WhatsApp.';
                    $ancho = '100%';
                    $margen_top = '1.5';
                    include __DIR__ . '/../componentes/cta-whatsapp.php';
                ?>
            </div>
        </section>
    </section>

    <!-- COMO REVOCAR PATROCINIO Y DOCUMENTACION OBLIGATORIA -->
    <section class="seccion-texto bg-gris">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">¿Cómo <span class="subrayado-amarillo">revocar patrocinio</span> o cambiar de abogado en la SRT?</h2>
            <p class="txt-gris">Si ya iniciaste un trámite ante Comisión Médica y necesitás cambiar de representante legal, tenés derecho a hacerlo en cualquier momento sin que se pierda lo actuado:</p>
            <section class="grid-info-doble mt-30">
                <article class="info-bloque b-none bl-8-amarillo">
                    <h3>⚖️ Revocación y sustitución de patrocinio SRT</h3>
                    <p class="txt-gris fs-09">A diferencia de la Carta Poder, <strong>no existe un formulario PDF preimpreso único</strong> de revocación en la SRT. La revocación se realiza mediante un <strong>escrito presentado en el expediente</strong> (Mesa de Entradas Virtual o presencial) donde indicás:</p>
                    <ul class="flex-column gap-10 txt-gris fs-09 mt-15">
                        <li><?= render_icon('check', 'mr-10') ?> Tus datos personales completos (nombre, apellido y DNI).</li>
                        <li><?= render_icon('check', 'mr-10') ?> La revocación expresa del patrocinio y Carta Poder anterior.</li>
                        <li><?= render_icon('check', 'mr-10') ?> La nueva <strong>Designación de Patrocinio Letrado</strong> y nueva <strong>Carta Poder SRT</strong> firmadas con tu nuevo abogado.</li>
                    </ul>
                </article>
                <article class="info-bloque b-none bl-8-amarillo">
                    <h3>📋 Documentación clave para acompañar tus formularios</h3>
                    <p class="txt-gris fs-09">Para que la SRT dé curso rápido al trámite sin observaciones, reuní junto con los formularios:</p>
                    <ul class="flex-column gap-10 txt-gris fs-09 mt-15">
                        <li><?= render_icon('check', 'mr-10') ?> Copia frente y dorso del DNI vigente.</li>
                        <li><?= render_icon('check', 'mr-10') ?> Constancia de denuncia a la ART, alta médica o rechazo notificado.</li>
                        <li><?= render_icon('check', 'mr-10') ?> Estudios médicos, historia clínica y últimos recibos de sueldo.</li>
                    </ul>
                    <p class="txt-gris fs-09 mt-15">Consultá también <a href="<?= BASE_URL ?>comisiones-medicas">qué Comisión Médica te corresponde</a> y el paso a paso de los <a href="<?= BASE_URL ?>tramites-srt">trámites SRT</a>.</p>
                </article>
            </section>
        </section>
    </section>

    <section class="seccion-texto bg-gris">
        <section class="contenedor centro">
            <aside class="info-bloque">
                <h3 class="txt-dorado">¿NECESITÁS AYUDA PARA COMPLETARLOS O CAMBIAR DE PATROCINIO?</h3>
                <p>Completar mal un formulario puede demorar tu reclamo meses. Nosotros nos encargamos de toda la gestión documental sin costo inicial para vos: en los trámites ante Comisión Médica con empleador asegurado (Ley 27.348, art. 1), los honorarios están a cargo de la ART.</p>
                <br>
                <a href="<?= BASE_URL ?>contacto" class="btn btn-amarillo">DEJANOS TU CONSULTA</a>
                <p class="mt-20 fs-09 txt-gris">Si tramitás ante CM 10 o delegaciones del Conurbano, conocé nuestro equipo de <a href="<?= BASE_URL ?>abogados-art-caba-y-gba" class="link-underline">abogados de ART en CABA y GBA</a>.</p>
            </aside>
        </section>
    </section>
</main>
