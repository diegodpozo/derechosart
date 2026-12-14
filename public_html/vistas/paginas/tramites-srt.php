<?php
// VISTA: TRAMITES SRT
?>
<main class="fade-in">
<style>
    .tramites-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1.5rem;
    }
    .tramite-item {
        background: var(--blanco);
        border: 0.0625rem solid var(--gris-medio);
        border-radius: 0.75rem;
        padding: 1.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .tramite-item:hover {
        border-color: var(--amarillo);
        box-shadow: 0 0.25rem 0.9375rem rgba(255, 204, 0, 0.15);
        transform: translateY(-0.125rem);
    }
    .tramite-item h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--negro);
    }
    .tramite-item p {
        font-size: 0.9rem;
        color: var(--gris-texto);
        margin: 0;
        line-height: 1.5;
    }
    /* MODO OSCURO: .tramite-item usa background: var(--blanco) para la
       superficie. --blanco es token de MARCA (#FFFFFF) y por definicion no
       se redefine en oscuro, asi que las tarjetas quedaban blancas con el
       texto claro encima. Se pisan SOLO en oscuro; el modo claro no se toca. */
    [data-tema="oscuro"] .tramite-item {
        background: var(--surface-2);
        border-color: var(--border);
    }
    [data-tema="oscuro"] .tramite-item h4 {
        color: var(--text);
    }
    [data-tema="oscuro"] .tramite-item p {
        color: var(--text-3);
    }
    @media (max-width: 62rem) {
        .tramites-grid {
            grid-template-columns: 1fr 1fr;
        }
        .hero-tramite {
            min-height: auto;
            padding: 4rem 0;
        }
    }
    @media (max-width: 48rem) {
        .tramites-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
    <section class="hero-interna">
        <section class="contenedor">
            <h1>Trámites <span class="subrayado-amarillo"><strong>SRT</strong></span></h1>
            <p class="subtitulo-hero">Todos los trámites que podés iniciar ante las Comisiones Médicas de la SRT</p>
        </section>
    </section>

    <section class="seccion-texto">
        <section class="contenedor">
            <section class="tramites-grid">
                <a href="<?= BASE_URL ?>rechazo-del-siniestro" class="tramite-item">
                    <h4>RECHAZO DEL SINIESTRO</h4>
                    <p>Cuando la ART no reconoce el accidente o la enfermedad.</p>
                </a>
                <a href="<?= BASE_URL ?>rechazo-de-enfermedad-no-listada" class="tramite-item">
                    <h4>RECHAZO DE ENFERMEDAD NO LISTADA</h4>
                    <p>Para enfermedades no incluidas en el Decreto 658/96 pero causadas por el trabajo.</p>
                </a>
                <a href="<?= BASE_URL ?>divergencia-en-el-alta-medica" class="tramite-item">
                    <h4>DIVERGENCIA EN EL ALTA MÉDICA</h4>
                    <p>Cuando no estás de acuerdo con el alta que te dieron.</p>
                </a>
                <a href="<?= BASE_URL ?>divergencia-en-las-prestaciones" class="tramite-item">
                    <h4>DIVERGENCIA EN LAS PRESTACIONES</h4>
                    <p>Cuando la ART no te brinda el tratamiento adecuado.</p>
                </a>
                <a href="<?= BASE_URL ?>reingreso-al-tratamiento" class="tramite-item">
                    <h4>REINGRESO AL TRATAMIENTO</h4>
                    <p>Para volver a la cobertura médica de la ART.</p>
                </a>
                <a href="<?= BASE_URL ?>divergencia-en-la-incapacidad" class="tramite-item">
                    <h4>DIVERGENCIA EN LA INCAPACIDAD</h4>
                    <p>Cuando el porcentaje fijado es injusto.</p>
                </a>
                <a href="<?= BASE_URL ?>determinacion-de-incapacidad" class="tramite-item">
                    <h4>DETERMINACIÓN DE INCAPACIDAD</h4>
                    <p>Para que la SRT fije tu grado de incapacidad permanente.</p>
                </a>
                <a href="<?= BASE_URL ?>valoracion-de-dano" class="tramite-item">
                    <h4>VALORACIÓN DE DAÑO</h4>
                    <p>Homologación previa al cobro de la indemnización.</p>
                </a>
                <a href="<?= BASE_URL ?>fallecimiento-del-trabajador" class="tramite-item">
                    <h4>FALLECIMIENTO DEL TRABAJADOR</h4>
                    <p>Para que los derechohabientes cobren la indemnización.</p>
                </a>
            </section>
            <p class="txt-gris mt-30">👉 <a href="<?= BASE_URL ?>contacto" style="color: var(--amarillo); font-weight: 600;">Consultá con nuestro equipo</a> para saber qué trámite corresponde en tu caso.</p>
        </section>
    </section>

    <section class="seccion-texto bg-blanco">
        <section class="contenedor">
            <h2 class="titulo-seccion al-izq">Cómo funciona el <span class="subrayado-amarillo">procedimiento en Comisiones Médicas</span></h2>
            <p class="txt-gris">Ante un accidente de trabajo o enfermedad profesional, las Comisiones Médicas Jurisdiccionales de la Superintendencia de Riesgos del Trabajo (Ley 27.348 y Resolución SRT N° 298/2017) funcionan como instancia administrativa previa en las jurisdicciones adheridas.</p>
            <section class="grid-info-doble mt-30">
                <article class="info-bloque">
                    <h3>Inicio digital o presencial</h3>
                    <p>La mayoría de los expedientes (rechazo de contingencia, enfermedad no listada, determinación o divergencia en la incapacidad) se inician mediante la plataforma <strong>e-Servicios SRT</strong> con CUIL y Clave Fiscal nivel 3, con <strong>patrocinio letrado obligatorio</strong> desde la primera presentación. En cambio, la divergencia en el alta o en las prestaciones y el reingreso admiten inicio presencial por tutela médica.</p>
                </article>
                <article class="info-bloque">
                    <h3>Prueba desde el inicio (Res. SRT 5/2026)</h3>
                    <p>Desde febrero de 2026 rigen los formularios de datos mínimos obligatorios (Anexos I a IV) y la concentración probatoria: debés acompañar la historia clínica completa, estudios previos, constancias de la ART y toda la documentación respaldatoria en la primera presentación.</p>
                </article>
            </section>
            <p class="txt-gris mt-20">Si necesitás descargar los formularios editables actualizados o confirmar en qué sede territorial te corresponde presentar el reclamo, podés consultar nuestra guía de <a href="<?= BASE_URL ?>formularios-srt">formularios SRT</a> o el <a href="<?= BASE_URL ?>buscador-comisiones">buscador de comisiones médicas</a>.</p>
        </section>
    </section>

    <section class="seccion-texto bg-gris">
        <section class="contenedor centro">
            <aside class="info-bloque">
                <h3 class="txt-dorado">¿NO SABÉS QUÉ TRÁMITE INICIAR?</h3>
                <p>Contanos tu caso y te orientamos sin costo. Definimos juntos el mejor camino para tu reclamo.</p>
                <br>
                <a href="<?= BASE_URL ?>contacto" class="btn btn-amarillo">DEJANOS TU CONSULTA</a>
            </aside>
        </section>
    </section>
</main>
