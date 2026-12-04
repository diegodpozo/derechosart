<?php
/**
 * VISTA: CALCULADORA DE DESPIDOS COMPLETA
 * LOGICA PIXEL-PERFECT BASADA EN DERECHOSART.COM.AR Y LEY 20.744
 */

// 1. INICIALIZACION DE VARIABLES
$ResultadoTotal = 0;
$DetalleRubros = [];
$Sueldo = "";
$FechaIngreso = "";
$FechaDespido = "";
$Preaviso = "si"; // POR DEFECTO SI (COMO EN LA CAPTURA DONDE PREAVISO ES 0)
$Errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $SueldoRaw = str_replace("'", "", $_POST["sueldo"] ?? '');
    $Sueldo = filter_var($SueldoRaw, FILTER_VALIDATE_INT);
    $FechaIngreso = $_POST["fecha_ingreso"] ?? '';
    $FechaDespido = $_POST["fecha_despido"] ?? '';
    $Preaviso = $_POST["preaviso"] ?? 'si';

    if ($Sueldo === false || $Sueldo < 0) {
        $Errores[] = "EL SUELDO DEBE SER UN NÚMERO ENTERO POSITIVO.";
    }
    if (empty($FechaIngreso) || empty($FechaDespido)) {
        $Errores[] = "LAS FECHAS SON OBLIGATORIAS.";
    }

    if (empty($Errores)) {
        $Inicio = new DateTime($FechaIngreso);
        $Fin = new DateTime($FechaDespido);
        
        if ($Fin < $Inicio) {
            $Errores[] = "LA FECHA DE DESPIDO NO PUEDE SER ANTERIOR A LA DE INGRESO.";
        } else {
            // A. ANTIGÜEDAD (ART. 245)
            $IntervaloTotal = $Inicio->diff($Fin);
            $AniosAntig = $IntervaloTotal->y;
            $MesesAntig = $IntervaloTotal->m;
            $DiasAntig = $IntervaloTotal->d;

            $Periodos = $AniosAntig;
            if ($MesesAntig > 3 || ($MesesAntig == 3 && $DiasAntig > 0)) {
                $Periodos++;
            }
            if ($Periodos == 0) $Periodos = 1;

            $IndemAntig = $Sueldo * $Periodos;
            $DetalleRubros['Indemnización por antigüedad'] = $IndemAntig;
            $DetalleRubros['SAC sobre indemnización'] = $IndemAntig / 12;

            // B. PREAVISO (SI NO SE OTORGO)
            if ($Preaviso === "no") {
                $MesesPre = ($AniosAntig < 5) ? 1 : 2;
                $MontoPre = $Sueldo * $MesesPre;
                $DetalleRubros['Preaviso'] = $MontoPre;
                $DetalleRubros['SAC sobre preaviso'] = $MontoPre / 12;
            } else {
                $DetalleRubros['Preaviso'] = 0;
                $DetalleRubros['SAC sobre preaviso'] = 0;
            }

            // C. INTEGRACION MES DE DESPIDO
            $UltimoDiaMes = (int)$Fin->format('t');
            $DiaDespido = (int)$Fin->format('d');
            $DiasIntegracion = $UltimoDiaMes - $DiaDespido;

            if ($DiasIntegracion > 0) {
                // LA WEB USA BASE 25 PARA EL CALCULO DIARIO
                $MontoIntegracion = ($Sueldo / 25) * $DiasIntegracion;
                $DetalleRubros['Integración mes de despido'] = $MontoIntegracion;
                $DetalleRubros['SAC sobre integración'] = $MontoIntegracion / 12;
            }

            // D. SUELDO POR DIAS TRABAJADOS (MES ACTUAL)
            $MontoDiasTrabajados = ($Sueldo / 25) * $DiaDespido;
            $DetalleRubros['Sueldo por días trabajados'] = $MontoDiasTrabajados;

            // E. SAC PROPORCIONAL (SEMESTRE ACTUAL)
            // CALCULAMOS DIAS DESDE EL 1 DE ENERO O FECHA DE INGRESO SI ES ESTE AÑO
            $InicioSemestre = new DateTime($Fin->format('Y') . '-01-01');
            if ($Inicio > $InicioSemestre) $InicioSemestre = $Inicio;
            
            $IntervaloSemestre = $InicioSemestre->diff($Fin);
            $DiasSemestre = $IntervaloSemestre->days + 1; // INCLUYE EL DIA DE DESPIDO

            // FORMULA DE LA WEB: (SUELDO / 12 / 30) * DIAS
            $SacProporcional = ($Sueldo / 360) * $DiasSemestre;
            $DetalleRubros['SAC proporcional'] = $SacProporcional;

            // F. VACACIONES PROPORCIONALES
            // DIAS TRABAJADOS EN EL AÑO + DIAS DE INTEGRACION
            $InicioAnio = new DateTime($Fin->format('Y') . '-01-01');
            if ($Inicio > $InicioAnio) $InicioAnio = $Inicio;
            $DiasTrabajadosAnio = ($InicioAnio->diff($Fin)->days + 1) + $DiasIntegracion;

            // DETERMINAR DIAS DE VACACIONES SEGUN ANTIGÜEDAD AL 31/12
            $FinAnio = new DateTime($Fin->format('Y') . '-12-31');
            $AntigAlCierre = $Inicio->diff($FinAnio)->y;
            
            $DiasDerecho = 14;
            if ($AntigAlCierre >= 5) $DiasDerecho = 21;
            if ($AntigAlCierre >= 10) $DiasDerecho = 28;
            if ($AntigAlCierre >= 20) $DiasDerecho = 35;

            $DiasVacProporcionales = ($DiasTrabajadosAnio / 365) * $DiasDerecho;
            $MontoVacaciones = ($Sueldo / 25) * $DiasVacProporcionales;
            $DetalleRubros['Vacaciones proporcionales'] = $MontoVacaciones;

            $ResultadoTotal = array_sum($DetalleRubros);
        }
    }
}
?>

<main class="fade-in">
    <section class="hero-interna">
        <section class="contenedor">
            <?= renderBadgeResenas(null, 'mb-15') ?>
            <h1>Calculadora de <span class="subrayado-amarillo"><strong>Indemnización por Despido</strong></span></h1>
            <p class="subtitulo-hero">Liquidación final detallada según la Ley de Contrato de Trabajo y criterios de DerechosART.</p>
        </section>
    </section>

    <section class="seccion-texto bg-gris">
        <section class="contenedor">
            <section class="grid-info-doble mt-0 al-inicio">
                
                <article class="info-bloque b-none bl-8-amarillo">
                    <h2 class="mb-30">Datos de tu <span class="subrayado-amarillo">empleo</span></h2>
                    
                    <?php if (!empty($Errores)): ?>
                        <article class="p-20 mb-20 border-radius-20" style="background-color: #fee2e2; color: #b91c1c; border: 0.0625rem solid #f87171;">
                            <ul class="m-0">
                                <?php foreach ($Errores as $e): ?>
                                    <li class="fs-09"><b><?php echo $e; ?></b></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endif; ?>

                    <form id="formCalculadoraDespidos" method="POST" class="flex-column gap-20">
                        <article class="form-group" style="padding: 0.5rem 0;">
                            <label class="fw-700 fs-09 mb-10 display-block">MEJOR SUELDO BRUTO MENSUAL:</label>
                            <input type="text" id="sueldo" name="sueldo" class="input-fiel" 
                                   value="<?php echo htmlspecialchars($Sueldo ? number_format((int)$Sueldo, 0, ",", "'") : ''); ?>" 
                                   placeholder="Ej: 30'000" required>
                        </article>

                        <section class="flex-between gap-20">
                            <article class="form-group flex-1" style="padding: 0.5rem 0;">
                                <label class="fw-700 fs-09 mb-10 display-block">FECHA DE INGRESO:</label>
                                <input type="date" name="fecha_ingreso" class="input-fiel" 
                                       value="<?php echo htmlspecialchars($FechaIngreso); ?>" required>
                            </article>
                            <article class="form-group flex-1" style="padding: 0.5rem 0;">
                                <label class="fw-700 fs-09 mb-10 display-block">FECHA DE DESPIDO:</label>
                                <input type="date" name="fecha_despido" class="input-fiel" 
                                       value="<?php echo htmlspecialchars($FechaDespido); ?>" required>
                            </article>
                        </section>

                        <article class="form-group" style="padding: 0.5rem 0;">
                            <label class="fw-700 fs-09 mb-10 display-block">¿TE DIERON PREAVISO?:</label>
                            <select name="preaviso" class="input-fiel" required style="cursor: pointer;">
                                <option value="si" <?php if ($Preaviso==="si") echo "selected"; ?>>SÍ (ESTABA PREAVISADO)</option>
                                <option value="no" <?php if ($Preaviso==="no") echo "selected"; ?>>NO (DESPIDO SORPRESIVO)</option>
                            </select>
                        </article>

                        <button type="submit" class="btn btn-amarillo" style="margin-top: 1.875rem !important;">
                            CALCULAR MI LIQUIDACIÓN
                        </button>
                    </form>
                </article>

                <article>
                    <?php if ($ResultadoTotal > 0): ?>
                        <article class="info-bloque b-none bl-8-amarillo" id="resultado-final">
                            <h3 class="txt-amarillo mb-10">TOTAL A COBRAR:</h3>
                            <p class="fs-30 fw-800 txt-negro">$<?php echo number_format($ResultadoTotal, 0, ",", "'"); ?> *</p>
                            
                            <section class="mt-30 border-top pt-20">
                                <h4 class="mb-15 fs-09">DETALLE DE LA LIQUIDACIÓN:</h4>
                                <ul class="flex-column gap-10">
                                    <?php foreach ($DetalleRubros as $nombre => $monto): ?>
                                        <?php if ($monto > 0): ?>
                                        <li class="flex-between fs-09">
                                            <span><?= render_icon('thumbtack', 'mr-10') ?> <?php echo $nombre; ?>:</span>
                                            <span class="fw-700">$<?php echo number_format($monto, 0, ",", "'"); ?></span>
                                        </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </section>

                            <p class="mt-30 fs-09 txt-gris"><i>* El cálculo es una estimación orientativa según la Ley 20.744. Los valores finales pueden variar según topes de convenio (doctrina fallo Vizzoti CSJN) o multas por empleo deficientemente registrado.</i></p>
                            <div class="mt-15 p-15 border-radius-15 bg-blanco fs-085 txt-gris">
                                <strong>⚖️ Plazo legal de cobro:</strong> El empleador tiene <strong>4 días hábiles</strong> posteriores al despido para pagar la liquidación final (Arts. 128 y 255 bis LCT). El plazo para reclamar diferencias prescribe a los <strong>2 años</strong> (Art. 256 LCT).
                            </div>
                            
                            <article class="mt-40 p-30 border-radius-20 bg-gris">
                                <h4 class="mb-15">¿Querés reclamar este monto?</h4>
                                <p class="fs-09 mb-20">Somos expertos en despidos. Revisamos tu caso gratis y te ayudamos a cobrar lo que te corresponde.</p>
                                <a href="https://wa.me/5491124786144" target="_blank" class="btn btn-outline w-100">
                                   <?= render_icon('whatsapp', '', 'transform: scale(2.0);') ?> CONSULTANOS AHORA
                                </a>
                            </article>
                        </article>
                    <?php else: ?>
                        <article class="info-bloque b-none">
                            <h3 class="mb-20">¿Qué conceptos integran tu liquidación por despido?</h3>
                            <p class="txt-gris mb-15">Nuestra calculadora desglosa todos los rubros exigidos por la <b>Ley de Contrato de Trabajo (LCT)</b> para un despido sin justa causa en Argentina:</p>
                            <ul class="flex-column gap-15 txt-gris fs-09">
                                <li><?= render_icon('check', 'mr-10') ?> <b>Indemnización por Antigüedad (Art. 245):</b> Te corresponde un mes de sueldo por cada año de servicio o fracción mayor a tres meses.</li>
                                <li><?= render_icon('check', 'mr-10') ?> <b>Falta de Preaviso:</b> Si no te avisaron con un mes de antelación (o dos si tenés más de 5 años), deben abonarte esos salarios.</li>
                                <li><?= render_icon('check', 'mr-10') ?> <b>Integración del Mes:</b> Te deben pagar los días restantes hasta completar el mes calendario en que ocurrió el despido.</li>
                                <li><?= render_icon('check', 'mr-10') ?> <b>Vacaciones y SAC Proporcional:</b> El pago de los días de descanso no gozados y el aguinaldo acumulado hasta la fecha.</li>
                            </ul>

                        </article>
                    <?php endif; ?>
                </article>

            </section>
        </section>
    </section>
</main>

<!-- SECCION EDUCATIVA: TIPOS DE DESPIDO -->
<section class="seccion-texto">
    <section class="contenedor">
        <h2 class="titulo-seccion">Tipos de <span class="subrayado-amarillo">Despido</span></h2>
        <p class="txt-gris mb-40" style="max-width: 62.5rem; margin-left: auto; margin-right: auto; font-size: 1.1rem;">Existen dos formas de finalizar una relación laboral. Conocé las diferencias y cómo actuar en cada caso.</p>

        <!-- GRID DOS COLUMNAS -->
        <div class="grid-info-doble mt-40">
            
            <!-- DESPIDO DIRECTO -->
            <article class="info-bloque b-none bl-8-amarillo">
                <div style="display: flex; align-items: center; gap: 0.9375rem; margin-bottom: 1.5625rem;">
                    <div style="width: 2.5rem; height: 2.5rem; background: var(--amarillo); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <?= render_icon('envelope', '', 'width: 1.3rem; height: 1.3rem;', '#000000') ?>
                    </div>
                    <h3 class="m-0" style="font-size: 1.4rem; font-weight: 800;">Despido Directo</h3>
                </div>
                
                <p class="txt-gris mb-20">El empleador te envía una <strong>carta documento</strong> al domicilio real notificando que prescinde de tus tareas laborales. En el telegrama debe especificar la fecha a partir de la cual quedás despedido.</p>
                
                <div class="p-20 bg-gris border-radius-15 mb-20">
                    <p class="m-0 fs-09"><strong>⚠️ Importante:</strong> Si hay irregularidades (trabajo en negro, horas extras no pagadas, vacaciones no gozadas), es crucial que consultes con un abogado. Debés contestar en tiempo y forma.</p>
                </div>

                <h4 class="mb-15" style="font-size: 1.1rem; font-weight: 800;">Modalidades:</h4>
                
                <div class="lista-faq" style="max-width: 100%; margin-bottom: 1.5625rem;">
                    
                    <!-- DESPIDO CON CAUSA -->
                    <details class="mb-15 bg-gris p-20 border-radius-15">
                        <summary class="fw-700 pointer" style="font-size: 0.95rem; cursor: pointer;">✅ Despido con causa</summary>
                        <div class="respuesta mt-15">
                            <p class="txt-gris fs-09">El despido con causa es cuando el empleador notifica la rescisión del contrato alegando justa causa.</p>
                            <p class="txt-gris fs-09 mt-10">Esto genera que perdás el derecho de obtener una indemnización laboral.</p>
                            <!-- MODIFICACION DE ESTILOS DE FUENTE PARA UNIFICACION DE TAMANOS -->
                            <p class="txt-gris fs-09 mt-15"><strong>⚠️ Es importante saber que:</strong> Esta misiva debe contestarse negando la causa, a fin de tener alguna posibilidad de revertir dicho despido.</p>
                        </div>
                    </details>

                    <!-- DESPIDO SIN CAUSA -->
                    <details class="mb-15 bg-gris p-20 border-radius-15">
                        <summary class="fw-700 pointer" style="font-size: 0.95rem; cursor: pointer;">💰 Despido sin causa</summary>
                        <div class="respuesta mt-15">
                            <p class="txt-gris fs-09">El despido sin causa queda configurado cuando no se alega justa causa en la misiva enviada por el empleador.</p>
                            <p class="txt-gris fs-09 mt-10">En este caso, te convertís en acreedor de una indemnización laboral, la cual se calculará teniendo en consideración:</p>
                            <ul class="flex-column gap-10 mt-15 fs-09">
                                <li><span style="display: inline-block; background: var(--amarillo); color: var(--negro); padding: 0.25rem 0.5rem; border-radius: 0.3125rem; font-weight: 700; margin-right: 0.5rem; font-size: 0.8rem;">📌</span> Los años de antigüedad</li>
                                <li><span style="display: inline-block; background: var(--amarillo); color: var(--negro); padding: 0.25rem 0.5rem; border-radius: 0.3125rem; font-weight: 700; margin-right: 0.5rem; font-size: 0.8rem;">📌</span> El salario mensual</li>
                                <li><span style="display: inline-block; background: var(--amarillo); color: var(--negro); padding: 0.25rem 0.5rem; border-radius: 0.3125rem; font-weight: 700; margin-right: 0.5rem; font-size: 0.8rem;">📌</span> Los rubros indemnizatorios adeudados por el empleador</li>
                            </ul>
                        </div>
                    </details>

                </div>

                <div class="caja-aviso-ambar mt-20 p-20 border-radius-15">
                    <p class="m-0 fs-09"><strong>💡 Consejo:</strong> Si recibís un despido por causa, es fundamental que lo niegues en la contestación del telegrama para tener posibilidades de revertirlo.</p>
                </div>
            </article>

            <!-- DESPIDO INDIRECTO -->
            <article class="info-bloque b-none bl-8-amarillo">
                <div style="display: flex; align-items: center; gap: 0.9375rem; margin-bottom: 1.5625rem;">
                    <div style="width: 2.5rem; height: 2.5rem; background: var(--amarillo); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <?= render_icon('scale-balanced', '', 'width: 1.3rem; height: 1.3rem;', '#000000') ?>
                    </div>
                    <h3 class="m-0" style="font-size: 1.4rem; font-weight: 800;">Despido Indirecto</h3>
                </div>
                
                <p class="txt-gris mb-20">Sucede cuando vos realizas una <strong>intimación</strong> al empleador para regularizar una situación laboral y, vencido el plazo sin cambios, podés considerarte despedido con causa.</p>
                
                <div class="p-20 bg-gris border-radius-15 mb-20">
                    <p class="m-0 fs-09"><strong>✅ Beneficio:</strong> Esto te permite obtener la <strong>indemnización por antigüedad (Art. 245)</strong> de la Ley de Contrato de Trabajo.</p>
                </div>

                <h4 class="mb-15" style="font-size: 1.1rem; font-weight: 800;">Variables principales:</h4>
                
                <div class="lista-faq" style="max-width: 100%;">
                    
                    <!-- NEGATIVA DE TAREAS -->
                    <details class="mb-15 bg-gris p-20 border-radius-15">
                        <summary class="fw-700 pointer" style="font-size: 0.95rem; cursor: pointer;">🚫 Negativa de Tareas</summary>
                        <div class="respuesta mt-15">
                            <p class="txt-gris fs-09">Si acudís a tu lugar habitual de trabajo y el empleador te niega el ingreso, impidiéndote cumplir tu horario y tareas, debés:</p>
                            <ul class="flex-column gap-10 mt-15 fs-09">
                                <li><strong>Contactar a un abogado</strong> para redactar un telegrama laboral notificando la negativa de tareas.</li>
                                <li><strong>Esto te permite considerarte despedido</strong> y acceder a indemnizaciones.</li>
                            </ul>
                        </div>
                    </details>

                    <!-- CAMBIO EN CONDICIONES -->
                    <details class="mb-15 bg-gris p-20 border-radius-15">
                        <summary class="fw-700 pointer" style="font-size: 0.95rem; cursor: pointer;">🔄 Cambio en las Condiciones de Trabajo</summary>
                        <div class="respuesta mt-15">
                            <p class="txt-gris fs-09">El empleador puede introducir cambios en la forma y modalidad de prestación, siempre que:</p>
                            <ul class="flex-column gap-10 mt-15 mb-15 fs-09">
                                <li><span style="display: inline-block; background: var(--amarillo); color: var(--negro); padding: 0.25rem 0.5rem; border-radius: 0.3125rem; font-weight: 700; margin-right: 0.5rem; font-size: 0.8rem;">✓</span> No importe un ejercicio irrazonable de esa facultad</li>
                                <li><span style="display: inline-block; background: var(--amarillo); color: var(--negro); padding: 0.25rem 0.5rem; border-radius: 0.3125rem; font-weight: 700; margin-right: 0.5rem; font-size: 0.8rem;">✓</span> No alteren modalidades esenciales del contrato</li>
                                <li><span style="display: inline-block; background: var(--amarillo); color: var(--negro); padding: 0.25rem 0.5rem; border-radius: 0.3125rem; font-weight: 700; margin-right: 0.5rem; font-size: 0.8rem;">✓</span> No causen perjuicio a tu persona</li>
                            </ul>
                            <!-- MODIFICACION DE ESTILOS DE FUENTE PARA UNIFICACION DE TAMANOS -->
                            <p class="txt-gris fs-09" style="margin: 0.75rem 0 0 0;"><strong>⚠️ Si el ejercicio es abusivo:</strong> Podés considerarte despedido o reclamar el restablecimiento de las condiciones originales.</p>
                        </div>
                    </details>

                    <!-- INCUMPLIMIENTO SALARIAL -->
                    <details class="mb-15 bg-gris p-20 border-radius-15">
                        <summary class="fw-700 pointer" style="font-size: 0.95rem; cursor: pointer;">💵 Incumplimiento en el Pago del Salario</summary>
                        <div class="respuesta mt-15">
                            <p class="txt-gris fs-09">La obligación principal del empleador es pagarte el salario en tiempo y forma según lo estipulado en el contrato.</p>
                            <p class="txt-gris fs-09 mt-15"><strong>¿Qué hacer?</strong> Debés <strong>intimar a regularizar</strong> la situación bajo apercibimiento de considerarte despedido con causa.</p>
                            <!-- MODIFICACION DE ESTILOS DE FUENTE PARA UNIFICACION DE TAMANOS -->
                            <p class="txt-gris fs-09 mt-15"><strong>⚠️ Nota importante:</strong> Esta intimación debe realizarse mediante telegrama laboral para que quede registro de la notificación.</p>
                        </div>
                    </details>

                    <!-- DIFERENCIAS SALARIALES -->
                    <details class="mb-15 bg-gris p-20 border-radius-15">
                        <summary class="fw-700 pointer" style="font-size: 0.95rem; cursor: pointer;">📉 Diferencias Salariales</summary>
                        <div class="respuesta mt-15">
                            <p class="txt-gris fs-09">Si percibís un sueldo inferior al establecido en el Convenio Colectivo de Trabajo según tu rubro, podés intimar para cobrar diferencias salariales.</p>
                            <ul class="flex-column gap-10 mt-15 fs-09">
                                <li><strong>Si no te lo abonen correctamente:</strong> Podés considerarte despedido con causa.</li>
                                <li><strong>Plazo de reclamo:</strong> Las diferencias solo pueden reclamarse respecto de los <strong>últimos 2 años</strong> de relación laboral.</li>
                            </ul>
                        </div>
                    </details>

                </div>
            </article>

        </div>

        <!-- CTA FINAL -->
        <?php 
            $titulo = "¿No sabés si tu despido fue legal?";
            $descripcion = "Consultá con nosotros. Analizamos tu caso sin costo.";
            $numero = "5491124786144";
            $texto_boton = "ESCRIBINOS";
            $ancho = "25";
            include __DIR__ . '/../componentes/cta-whatsapp.php';
        ?>
    </section>
</section>

<!-- SECCION CASOS Y CONSULTAS REALES DE DESPIDOS (E-E-A-T + LONG TAIL) -->
<section class="py-60 bg-blanco">
    <section class="contenedor">
        <h2 class="titulo-seccion">Casos y consultas reales sobre <span class="subrayado-amarillo"><strong>despidos e indemnizaciones</strong></span></h2>
        <p class="txt-gris mb-40 max-w-800 mx-auto centro fs-11">Liquidaciones finales, diferencias salariales y rubros indemnizatorios resueltos conforme a la Ley de Contrato de Trabajo 20.744.</p>

        <div class="grid-info-doble mt-40">
            <!-- CASO 1: FRACCION MAYOR A 3 MESES -->
            <article class="info-bloque b-none bl-8-amarillo">
                <h3 class="mb-15 fs-12">Despido con 4 años y 4 meses: cálculo de la fracción mayor a 3 meses</h3>
                <p class="txt-gris fs-09 mb-15"><strong>Consulta del trabajador:</strong> Empleado administrativo despedido de forma intempestiva con una antigüedad de 4 años y 4 meses. La empresa pretendía liquidarle únicamente 4 períodos de antigüedad.</p>
                <div class="p-15 bg-gris border-radius-15 fs-085 txt-gris">
                    <strong>Resolución legal:</strong> Conforme al artículo 245 de la LCT, la fracción superior a tres (3) meses computa como un año entero. Se reclamaron <strong>5 sueldos de antigüedad</strong>, más un mes de indemnización sustitutiva de preaviso con SAC (artículos 231 y 232), días trabajados y aguinaldo proporcional.
                </div>
            </article>

            <!-- CASO 2: TRABAJADOR NO REGISTRADO / EN NEGRO -->
            <article class="info-bloque b-none bl-8-amarillo">
                <h3 class="mb-15 fs-12">Negativa de tareas y despido verbal en trabajador no registrado ("en negro")</h3>
                <p class="txt-gris fs-09 mb-15"><strong>Consulta del trabajador:</strong> Mozo gastronómico que trabajaba sin registración formal a quien el empleador le impidió ingresar diciendo verbalmente <em>"no vengas más, estás despedido"</em>.</p>
                <div class="p-15 bg-gris border-radius-15 fs-085 txt-gris">
                    <strong>Resolución legal:</strong> Se redactó e ingresó de inmediato un <strong>telegrama laboral gratuito</strong> intimando la aclaración de situación laboral y la correcta registración bajo apercibimiento de despido indirecto. Ante el silencio patronal, se consolidó el despido y se cobró la liquidación completa calculada sobre el sueldo de convenio real.
                </div>
            </article>

            <!-- CASO 3: TOPE VIZZOTI -->
            <article class="info-bloque b-none bl-8-amarillo">
                <h3 class="mb-15 fs-12">Tope de convenio colectivo confiscatorio (Doctrina Fallo Vizzoti CSJN)</h3>
                <p class="txt-gris fs-09 mb-15"><strong>Consulta del trabajador:</strong> Responsable de operaciones con un salario de $1.800.000, cuyo convenio tenía un tope salarial fijado en $650.000, reduciendo su indemnización a menos de la mitad.</p>
                <div class="p-15 bg-gris border-radius-15 fs-085 txt-gris">
                    <strong>Resolución legal:</strong> Se aplicó el criterio de la Corte Suprema en el fallo <strong>"Vizzoti"</strong>, que declara inconstitucional la quita que supere el 33% de la mejor remuneración normal y habitual. La indemnización por antigüedad se liquidó sobre el <strong>67% del sueldo real</strong>, incrementando sustancialmente el cobro final.
                </div>
            </article>

            <!-- CASO 4: INTEGRACION MES DE DESPIDO -->
            <article class="info-bloque b-none bl-8-amarillo">
                <h3 class="mb-15 fs-12">Despido notificado a mitad de mes sin preaviso (Integración del mes)</h3>
                <p class="txt-gris fs-09 mb-15"><strong>Consulta del trabajador:</strong> Trabajador despedido sorpresivamente mediante carta documento recepcionada el día 10 del mes, sin preaviso previo.</p>
                <div class="p-15 bg-gris border-radius-15 fs-085 txt-gris">
                    <strong>Resolución legal:</strong> Según el artículo 233 de la LCT, cuando la extinción no coincide con el último día del mes y no hubo preaviso, corresponde abonar la <strong>integración del mes de despido</strong>: los 20 días restantes hasta fin de mes como si se hubiesen trabajado, más su incidencia en el aguinaldo.
                </div>
            </article>

            <!-- CASO 5: PERIODO DE PRUEBA -->
            <article class="info-bloque b-none bl-8-amarillo">
                <h3 class="mb-15 fs-12">Desvinculación en período de prueba y rubros proporcionales</h3>
                <p class="txt-gris fs-09 mb-15"><strong>Consulta del trabajador:</strong> Empleada de atención al cliente desvinculada a los dos meses y medio de su ingreso, sin notificación previa.</p>
                <div class="p-15 bg-gris border-radius-15 fs-085 txt-gris">
                    <strong>Resolución legal:</strong> Conforme los artículos 92 bis (6 meses de período de prueba, ampliable por CCT hasta 8 meses o 1 año según dotación) y 231 de la LCT (sustituido por art. 48 de la Ley 27.802), en el período de prueba no corresponde indemnización por antigüedad ni se exige preaviso del empleador. Sí deben liquidarse los días trabajados, vacaciones no gozadas y aguinaldo proporcional (y verificar que la relación haya estado debidamente registrada desde el inicio).
                </div>
            </article>

            <!-- CASO 6: DESPIDO EN LICENCIA MEDICA -->
            <article class="info-bloque b-none bl-8-amarillo">
                <h3 class="mb-15 fs-12">Despido durante licencia por enfermedad inculpable o reposo médico</h3>
                <p class="txt-gris fs-09 mb-15"><strong>Consulta del trabajador:</strong> Empleado con reposo médico certificado por neumonía que recibió la carta documento de despido sin causa en pleno reposo.</p>
                <div class="p-15 bg-gris border-radius-15 fs-085 txt-gris">
                    <strong>Resolución legal:</strong> Conforme al artículo 213 de la LCT, si el empleador despide durante la licencia médica paga, debe abonar además de todas las indemnizaciones comunes los <strong>salarios que hubiese percibido hasta el alta médica</strong> o hasta el vencimiento del plazo legal de licencia por enfermedad.
                </div>
            </article>
        </div>
    </section>
</section>

<!-- SECCION PREGUNTAS FRECUENTES -->
<section class="py-60 bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion">Preguntas frecuentes sobre la <span class="subrayado-amarillo"><strong>liquidación por despido</strong></span></h2>
        <section class="max-w-900 mx-auto mt-40">
            <section class="lista-faq mt-0">
                <details>
                    <summary><h3>Mi jefe me mandó un WhatsApp diciendo 'no vengas más, estás despedido'. ¿Eso es legal o sigo yendo a trabajar?</h3></summary>
                    <article class="respuesta">
                        <p>El despido comunicado por WhatsApp, llamada o de forma verbal carece de validez legal según la <strong>Ley de Contrato de Trabajo 20.744</strong>. Para que un despido surta efectos debe notificarse por escrito mediante telegrama o carta documento. Si dejás de concurrir sin hacer nada, el empleador puede alegar abandono de trabajo para no pagar indemnización. Lo que corresponde es enviar de inmediato un <strong>telegrama laboral gratuito</strong> intimando a que aclaren tu situación laboral y te otorguen tareas bajo apercibimiento de considerarte despedido.</p>
                    </article>
                </details>
                <details>
                    <summary><h3>¿Qué me tienen que pagar exactamente si me despidieron sin causa y cuánto tiempo tienen para depositarme?</h3></summary>
                    <article class="respuesta">
                        <p>En un despido sin justa causa te corresponde: indemnización por antigüedad (1 sueldo por año o fracción mayor a 3 meses, Art. 245 LCT), indemnización sustitutiva de preaviso de 1 o 2 meses según tu antigüedad si no fue otorgado con su SAC (Arts. 231 y 232), días trabajados del mes, integración del mes de despido (Art. 233), vacaciones proporcionales no gozadas (Art. 156) y aguinaldo (SAC) proporcional. Conforme a los Arts. 128 y 255 bis de la LCT, el empleador tiene exactamente <strong>4 días hábiles</strong> desde la notificación para liquidar y abonar la totalidad.</p>
                    </article>
                </details>
                <details>
                    <summary><h3>Trabajaba 'en negro' o con parte del sueldo sin registrar y me echaron. ¿Puedo cobrar indemnización igual?</h3></summary>
                    <article class="respuesta">
                        <p>Sí, plenamente. El trabajo no registrado o falsamente registrado no priva al trabajador de su derecho a percibir la liquidación completa. La indemnización por antigüedad, preaviso y rubros salariales debe calcularse sobre la <strong>remuneración real de bolsillo total</strong> y no sobre el recibo parcial. Mediante telegramas laborales gratuitos con patrocinio letrado se intima la regularización registral, el pago de diferencias salariales y la liquidación de ley.</p>
                    </article>
                </details>
                <details>
                    <summary><h3>¿Qué pasa si tengo un sueldo alto y el convenio colectivo me quiere topear la indemnización a la mitad?</h3></summary>
                    <article class="respuesta">
                        <p>La Corte Suprema de Justicia de la Nación estableció en el célebre fallo <strong>'Vizzoti'</strong> que el tope indemnizatorio del artículo 245 de la LCT es inconstitucional cuando reduce en más de un 33% la mejor remuneración mensual normal y habitual. De esta forma, tenés garantizado por doctrina judicial que la base salarial de cálculo no puede ser inferior al <strong>67% de tu sueldo real devengado</strong>, protegiendo tu indemnización.</p>
                    </article>
                </details>
                <details>
                    <summary><h3>Me despidieron mientras estaba con licencia médica por reposo o enfermedad. ¿Me corresponde más dinero?</h3></summary>
                    <article class="respuesta">
                        <p>Sí. El artículo 213 de la Ley de Contrato de Trabajo tutela especialmente al trabajador en período de convalecencia. Si la empresa te despide sin causa durante una licencia médica paga por enfermedad inculpable o reposo médico, además de todas las indemnizaciones comunes por despido debe abonarte íntegramente los <strong>salarios que hubieses percibido hasta recibir el alta médica</strong> o hasta el vencimiento del plazo máximo legal de licencia paga.</p>
                    </article>
                </details>
            </section>
        </section>
    </section>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sueldoInput = document.getElementById("sueldo");
    if (sueldoInput) {
        sueldoInput.addEventListener("input", function(e) {
            let valor = sueldoInput.value.replace(/'/g, "").replace(/[^0-9]/g, "");
            if (valor) {
                sueldoInput.value = new Intl.NumberFormat("es-AR", {useGrouping:true}).format(valor).replace(/\./g,"'");
            } else {
                sueldoInput.value = "";
            }
        });
    }

    const resFinal = document.getElementById('resultado-final');
    if (resFinal) {
        resFinal.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>
