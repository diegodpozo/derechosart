<?php
/**
 * CONFIGURACION CENTRALIZADA DE SEO
 * Mantiene coherencia de metadatos, títulos y descripciones en todo el sitio
 */

define('SITE_NAME', 'DerechosART');
define('SITE_URL', 'https://derechosart.com.ar/');
define('SITE_LOGO', 'https://derechosart.com.ar/publico/img/Logo_negro-DerechosART.webp');
define('SITE_OG_IMAGE', 'https://derechosart.com.ar/publico/img/derechosart-og-image.jpg');
define('SITE_PHONE', '+5491124786144');
define('SITE_EMAIL', 'consultas@derechosart.com.ar');

// OFICINAS (PARA SCHEMA LOCALBUSINESS)
$OFFICES = [
    [
        'name' => 'Oficina CABA',
        'street' => 'Ayacucho 283',
        'city' => 'Buenos Aires',
        'region' => 'CABA',
        'postal_code' => '1425',
        'phone' => '+5491124786144',
        'coordinates' => ['-34.6121', '-58.3789']
    ],
    [
        'name' => 'Oficina Rosario',
        'street' => 'Rioja 644',
        'city' => 'Rosario',
        'region' => 'Santa Fe',
        'postal_code' => '2000',
        'phone' => '+5493416697443',
        'coordinates' => ['-32.9452', '-60.6523']
    ],
    [
        'name' => 'Oficina Neuquén',
        'street' => 'Fotheringham 516',
        'city' => 'Neuquén',
        'region' => 'Neuquén',
        'postal_code' => '8300',
        'phone' => '+5493416697443',
        'coordinates' => ['-38.9516', '-68.0591']
    ],
    [
        'name' => 'Oficina Salta',
        'street' => 'Gral. Martin Güemes 1548',
        'city' => 'Salta',
        'region' => 'Salta',
        'postal_code' => 'A4400',
        'phone' => '+5493416697443',
        'coordinates' => ['-24.7797', '-65.4058']
    ]
];

// CONFIGURACION DE PAGINAS - METADATOS
$SEO_PAGES = [
    'blog-la-art-no-autoriza-tratamiento-ni-estudios-que-hacer' => [
        'titulo' => 'ART no autoriza tratamiento ni estudios | Qué hacer',
        'descripcion' => 'Si la ART demora o niega tratamiento, estudios o rehabilitación, reclamá por escrito y ante la SRT. Pasos, derechos y comisión médica.',
        'keywords' => 'ART no autoriza tratamiento, ART niega estudios, reclamo SRT ART, divergencia prestaciones ART, rehabilitacion ART, Ley 24.557 art 20',
    ],
    'blog-cuanto-tarda-indemnizacion-accidente-laboral' => [
        'titulo' => 'Cu�nto tarda una indemnizaci�n ART | Plazos 2026',
        'descripcion' => 'Cu�nto tarda cobrar una indemnizaci�n por accidente laboral: plazos de la ART, la Comisi�n M�dica y qu� hacer si el tr�mite se frena.',
        'keywords' => 'indemnizaci�n ART, plazos, Comisi�n M�dica, accidente laboral, alta m�dica',
    ],
    'blog-incapacidad-parcial-total-gran-invalidez-art' => [
        'titulo' => 'Incapacidad parcial, total y gran invalidez: qué se cobra',
        'descripcion' => 'Diferencias entre incapacidad parcial, total y gran invalidez y cómo se cobra cada una: pago único y adicional mensual. Guía 2026.',
        'keywords' => 'incapacidad parcial, incapacidad total, gran invalidez, porcentaje de incapacidad, indemnizacion ART, pago unico, baremo laboral',
    ],
    'blog-ingreso-base-art-que-sueldo-toma-indemnizacion' => [
        'titulo' => 'Ingreso base: qué sueldo toma la ART para tu indemnización',
        'descripcion' => 'Qué es el ingreso base, qué salarios cuentan y cómo se actualiza con el RIPTE. Cómo revisar si la ART tomó bien tu sueldo.',
        'keywords' => 'ingreso base, RIPTE, indemnización ART, sueldo, cálculo de indemnización, salario promedio, recibo de sueldo',
    ],
    'blog-fallo-aquino-demanda-civil-accidente-trabajo' => [
        'titulo' => 'Fallo Aquino: reclamar por accidente laboral | DerechosART',
        'descripcion' => 'Qué resolvió la Corte en Aquino y cómo se relaciona con el régimen actual de ART, la opción civil y el baremo laboral vigente.',
        'keywords' => 'fallo Aquino, accidente de trabajo, reclamo civil empleador, Ley 24.557, Ley 26.773, ART',
    ],
    'blog-fallo-oliva-intereses-indemnizacion-laboral' => [
        'titulo' => 'Fallo Oliva: intereses de tu indemnización | DerechosART',
        'descripcion' => 'Cómo impacta el fallo Oliva y la Ley 27.802 en el cálculo de intereses de tu indemnización laboral. Criterios vigentes, juicios en trámite y reclamos.',
        'keywords' => 'fallo oliva, intereses laborales, Ley 27.802, actualizacion indemnizacion laboral, cálculo intereses despido, fallo lacuadra, cabana opanasiuk'
    ],
    'blog-8-mitos-sobre-la-art-que-te-hacen-perder-derechos' => [
        'titulo' => '8 mitos sobre la ART que hacen perder derechos | DerechosART',
        'descripcion' => 'Descubri los 8 mitos mas comunes sobre la ART, que dice la Ley 24.557 y que podes hacer para no perder tus derechos tras un accidente laboral.',
        'keywords' => 'mitos ART, mitos accidente laboral, ART rechaza accidente, alta ART, in itinere ART, trabajo en negro ART, prescripcion ART',
    ],
    'blog-despido-sin-causa-indemnizacion-2026-reforma-laboral' => [
        'titulo' => 'Despido sin causa 2026: qué cobrar | DerechosART',
        'descripcion' => 'Te despidieron sin causa: qué rubros revisar, cómo funciona la indemnización por antigüedad según la Ley 27.802 y qué pasos seguir.',
        'keywords' => 'indemnización por despido 2026, despido sin causa, qué cobro si me despiden, reforma laboral indemnización, Ley 27.802 despido'
    ],
    'blog-apelar-dictamen-comision-medica' => [
        'titulo' => 'Cómo apelar un dictamen de Comisión Médica | DerechosART',
        'descripcion' => 'Cómo cuestionar una resolución de Comisión Médica, qué vías prevé la Ley 27.348 y por qué debés revisar enseguida la notificación y el plazo aplicable.',
        'keywords' => 'apelar dictamen comisión médica, impugnar dictamen comisión médica, recurso comisión médica central, apelación ART, Ley 27.348 artículo 2'
    ],
    'blog-telegrama-laboral-modelos-accidente-despido' => [
        'titulo' => 'Telegrama laboral: cuándo comunicarte | DerechosART',
        'descripcion' => 'Cuándo comunicarte antes de un despido, cómo actuar ante una licencia o una acusación de abandono y qué revisar con asesoramiento legal.',
        'keywords' => 'telegrama laboral, telegrama despido, telegrama accidente de trabajo, telegrama ART, telegrama ley 23789, abandono del trabajo'
    ],
    'blog-comision-medica-rosario' => [
        'titulo' => 'Comisión Médica Rosario CM 7: qué cubre | DerechosART',
        'descripcion' => 'La CM 7 cubre la circunscripción de Rosario y San Lorenzo. Qué llevar al turno en Salta 2602, plazos y fuero laboral de Santa Fe.',
        'keywords' => 'comisión médica rosario, comisión médica rosario dirección, cm 7 srt, comisión médica san lorenzo, comisión médica villa gobernador gálvez, comisión médica granadero baigorria, comisión médica santa fe, fuero laboral santa fe'
    ],

    'blog-comision-medica-cordoba' => [
        'titulo' => 'Comisión Médica de Córdoba CM 5: sedes y reclamo',
        'descripcion' => 'Qué comisiones médicas atienden en Córdoba, qué zonas cubre cada una, qué llevar al turno y cómo impugnar el dictamen en la Justicia laboral provincial.',
        'keywords' => 'comision medica cordoba, comision medica cordoba cm 5, comision medica villa maria cm 6, comision medica cordoba direccion, reclamar art cordoba, impugnar dictamen comision medica cordoba'
    ],
    'blog-comision-medica-caba' => [
        'titulo' => 'Comisión Médica CABA CM 10: sedes y plazos | DerechosART',
        'descripcion' => 'CM 10 en Moreno 401 y sede Villa Urquiza: cómo elegir jurisdicción, documentación, plazo de 5 días hábiles y revisión ante la Justicia Nacional del Trabajo.',
        'keywords' => 'comisión médica caba, cm 10, sede comisión médica caba, villa urquiza cm 10l, opción de jurisdicción caba, divergencia de alta caba, justicia nacional del trabajo'
    ],
    'blog-comision-medica-la-plata' => [
        'titulo' => 'Comisión Médica La Plata CM 11: qué cubre | DerechosART',
        'descripcion' => 'CM 11 de La Plata: qué partidos cubre, cómo llegar desde Berisso o Ensenada, documentación y plazos para impugnar el alta médica.',
        'keywords' => 'comisión médica la plata, cm 11, comisión médica la plata berisso, comisión médica ensenada, divergencia de alta la plata, fuero laboral bonaerense'
    ],
    'inicio' => [
        'titulo' => 'Abogados de ART y Accidentes Laborales | DerechosART',
        'descripcion' => 'Estudio jurídico especialista en reclamos ante la ART y Comisiones Médicas de la SRT en toda Argentina. Cobrá tu indemnización real. Consulta sin cargo.',
        'keywords' => 'abogados de art, abogados art, abogados accidentes de trabajo, reclamos art srt, indemnizacion laboral art, estudio juridico art'
    ],
    'quienes-somos' => [
        'titulo' => 'Nuestro Equipo | Abogadas Especialistas en Reclamos de ART',
        'descripcion' => 'Conocé al equipo de DerechosART. Más de 8 años defendiendo trabajadores en reclamos ante la SRT y juicios contra las ART.',
        'keywords' => 'abogadas especialistas ART, equipo jurídico laboral, expertos en reclamos SRT'
    ],
    'accidentes-de-trabajo' => [
        'titulo' => 'Abogados de Accidentes de Trabajo y ART | DerechosART',
        'descripcion' => 'Abogados especialistas en accidentes laborales y ART. Te defendemos ante las Comisiones Médicas de la SRT para cobrar tu indemnización. Consulta gratis.',
        'keywords' => 'accidente de trabajo, accidente laboral, reclamo ART, indemnización accidente, in itinere, comisiones médicas, incapacidad laboral, ley de riesgos del trabajo'
    ],
    'despidos' => [
        'titulo' => 'Abogados de Despidos | Maximizá tu Indemnización Laboral',
        'descripcion' => '¿Te despidieron? No aceptes menos de lo que marca la ley. Calculamos tu liquidación y defendemos tus derechos en despidos injustificados. Consultá ahora.',
        'keywords' => 'abogados despidos, indemnización despido, despido injustificado, indemnización laboral'
    ],
    'enfermedades-profesionales' => [
        'titulo' => 'Enfermedades Profesionales | Reclamos y Derechos ART',
        'descripcion' => 'Hernias, túnel carpiano y más. Si tu trabajo te enfermó, la ART debe indemnizarte. Asesoramiento legal especializado sin costo inicial. ¡Informate aquí!',
        'keywords' => 'enfermedades profesionales, enfermedades ocupacionales, reclamo enfermedad del trabajo'
    ],
    'calculadora-accidentes' => [
        'titulo' => 'Calculadora Indemnización ART 2026 | Cuánto Te Corresponde',
        'descripcion' => 'Calculá gratis cuánto te paga la ART según tu sueldo, edad y % de incapacidad. Fórmula Ley 24.557 + 20% y pisos mínimos SRT vigentes.',
        'keywords' => 'calculadora indemnización ART, calculadora art 2026, cálculo incapacidad laboral, baremo SRT, cuanto paga la art por punto de incapacidad'
    ],
    'calculadora-despidos' => [
        'titulo' => 'Calculadora de Despidos 2026 | Liquidación Final Online',
        'descripcion' => 'Calculá gratis en 1 minuto tu indemnización por despido sin causa, preaviso, integración y vacaciones según la LCT. Sin registro ni demoras.',
        'keywords' => 'calculadora despido, cálculo indemnización despido, liquidación despido'
    ],
    'comisiones-medicas' => [
        'titulo' => 'Comisiones Médicas SRT 2026: Sedes, Turnos y Direcciones',
        'descripcion' => 'Encontrá la Comisión Médica SRT de tu zona: CABA (Moreno 401), GBA, Rosario, Córdoba, Neuquén, Salta y Mendoza. Direcciones y horarios.',
        'keywords' => 'comisiones médicas, SRT, moreno 401 caba, comision medica lomas de zamora, comision medica quilmes, comision medica pilar, sedes comisiones medicas, que comision medica me corresponde'
    ],
    'abogados-art-rosario' => [
        'titulo' => 'Abogados de ART en Rosario | Accidentes de Trabajo 2026',
        'descripcion' => '¿Sufriste un accidente laboral en Rosario? Abogados especialistas en reclamos a la ART y Comisiones Médicas. Reclamá la indemnización máxima. Consulta gratuita.',
        'keywords' => 'abogados art rosario, abogados laboralistas rosario, accidente de trabajo rosario, indemnización art rosario'
    ],
    'abogados-art-neuquen-y-rio-negro' => [
        'titulo' => 'Abogados de ART en Neuquén y Río Negro | DerechosART',
        'descripcion' => '¿Sufriste un accidente laboral en Neuquén y Río Negro? Abogados especialistas en ART y Comisiones Médicas. Consulta gratuita en Fotheringham 516 y online.',
        'keywords' => 'abogados art neuquén, abogados art río negro, abogados art cipolletti, accidente de trabajo neuquén, abogado laboralista neuquén'
    ],
    'abogados-art-salta' => [
        'titulo' => 'Abogados de ART en Salta | Accidentes de Trabajo 2026',
        'descripcion' => '¿Sufriste un accidente laboral en Salta? Especialistas en accidentes de trabajo y reclamos de ART. Reclamá tu indemnización máxima. Consulta gratuita.',
        'keywords' => 'abogados art salta, abogados laboralistas salta, accidente de trabajo salta, indemnización art salta'
    ],
    'abogados-art-cordoba' => [
        'titulo' => 'Abogados de ART en Córdoba | Accidentes de Trabajo 2026',
        'descripcion' => '¿Sufriste un accidente laboral en Córdoba? Abogados especialistas en accidentes de trabajo y reclamos a la ART en 27 de Abril 276. Consulta gratuita.',
        'keywords' => 'abogados art córdoba, abogados laboralistas córdoba, accidente de trabajo córdoba, indemnización art córdoba'
    ],
    'abogados-art-mendoza' => [
        'titulo' => 'Abogados de ART en Mendoza | Accidentes de Trabajo 2026',
        'descripcion' => '¿Sufriste un accidente laboral en Mendoza? Abogados especialistas en accidentes de trabajo y reclamos a la ART en Patricias Mendocinas 539. Consulta gratis.',
        'keywords' => 'abogados art mendoza, abogados laboralistas mendoza, accidente de trabajo mendoza, indemnización art mendoza'
    ],
    'que-hacer' => [
        'titulo' => 'Qué hacer ante un Accidente Laboral | Guía ART',
        'descripcion' => '¿Qué hacer ante un accidente laboral? Guía paso a paso: denuncia a la ART, alta médica e indemnización. Evitá errores que perjudiquen tu reclamo.',
        'keywords' => 'que hacer ante un accidente laboral, que hacer ante accidente laboral, que hacer accidente laboral, que hago con un accidente laboral, que hago si sufro un accidente laboral, accidente laboral que hacer, que hacer ante un accidente de trabajo, que hacer accidente trabajo, denuncia ART, procedimiento accidente laboral, pasos accidente laboral'
    ],
    'cual-es-mi-art' => [
        'titulo' => '¿Cuál es mi ART? Consultá Gratis con DNI o CUIL (SRT)',
        'descripcion' => 'Averiguá al instante qué ART tenés con tu DNI, CUIL o CUIT de la empresa en el padrón oficial SRT. Teléfonos 0800 para denunciar tu accidente.',
        'keywords' => 'cual es mi art, que art tengo, mi art, consultar ART por CUIL, consultar ART por DNI, consultar ART por CUIT, aseguradoras de riesgos del trabajo'
    ],
    'tabla-incapacidad' => [
        'titulo' => 'Nuevo Baremo ART 2026 | Tabla de Incapacidades y Porcentajes',
        'descripcion' => 'Tabla actualizada del nuevo Baremo ART 2026 (Decreto 549/2025). Consultá los porcentajes de incapacidad laboral por lesión y calculá tu indemnización.',
        'keywords' => 'baremo 2026, nuevo baremo art, decreto 549/2025, tabla incapacidad, porcentaje incapacidad laboral, cómo saber mi porcentaje de incapacidad, baremo srt 2026, incapacidad laboral, tabla lesiones art, calculo incapacidad art, indemnización por incapacidad'
    ],
    'faq' => [
        'titulo' => 'Dudas Frecuentes sobre ART | DerechosART',
        'descripcion' => 'Respondemos tus preguntas sobre accidentes, enfermedades, plazos y pagos de la ART. Información clara y profesional para trabajadores argentinos.',
        'keywords' => 'preguntas frecuentes ART, dudas indemnización, consultas accidente trabajo'
    ],
    'formularios-srt' => [
        'titulo' => 'Formularios SRT 2026: Carta Poder, Patrocinio y PDF',
        'descripcion' => 'Descargá gratis los formularios oficiales SRT 2026 en PDF: Carta Poder, Opción de Jurisdicción, Designación de Patrocinio, Anexo I y cómo revocar patrocinio.',
        'keywords' => 'formularios SRT, formularios srt 2026 editables, carta poder srt, designacion patrocinio srt, revoca patrocinio srt, opcion de jurisdiccion srt'
    ],
    'tramites-srt' => [
        'titulo' => 'Trámites SRT | Guía para Reclamar en Comisiones Médicas',
        'descripcion' => 'Conocé los trámites que podés iniciar ante las Comisiones Médicas SRT: rechazo del siniestro, divergencia, determinación y más.',
        'keywords' => 'trámites SRT, reclamos ART, comisiones médicas, iniciar trámite SRT, que trámite hacer en la SRT'
    ],
    'buscador-comisiones' => [
        'titulo' => 'Buscador de Comisiones Médicas SRT por Localidad (2026)',
        'descripcion' => 'Ingresá tu localidad o domicilio y sabé qué Comisión Médica SRT te corresponde en CABA, GBA y todo el país. Gratis y actualizado.',
        'keywords' => 'buscador comisiones medicas, comisiones médicas, buscador SRT, sedes SRT argentina, dónde está la comisión médica, comisión médica cerca, que comision medica me corresponde'
    ],
    'contacto' => [
        'titulo' => 'Consulta Legal Gratuita | Hablá con un Abogado de ART ahora',
        'descripcion' => 'Sacate las dudas hoy mismo. Envianos tu consulta por WhatsApp o formulario. Analizamos tu caso sin cargo en todo el país. Respuesta inmediata.',
        'keywords' => 'contacto abogados ART, consulta gratuita, contactar estudio jurídico'
    ],
    'zonas-atencion' => [
        'titulo' => 'Oficinas y Sedes en Argentina | DerechosART',
        'descripcion' => 'Conocé nuestras sedes de atención en CABA, GBA, Rosario, Neuquén, Córdoba, Mendoza y Salta. Atención presencial y virtual en todo el país.',
        'keywords' => 'oficinas derechosart, sedes estudio juridico laboral, zonas de atencion, abogados por provincia'
    ],
    'abogados-art-despidos' => [
        'titulo' => 'Abogados de Despidos en CABA y GBA | DerechosART',
        'descripcion' => '¿Te despidieron en CABA o GBA? Defendemos tus derechos para que cobres la indemnización que corresponde por ley (LCT y Ley 27.802). Consulta gratuita.',
        'keywords' => 'abogados despidos caba, abogados despidos gba, indemnización por despido, calcular indemnización despido, abogado laboralista despidos'
    ],
    'abogados-art-accidentes' => [
        'titulo' => 'Abogados de ART en CABA y GBA | DerechosART',
        'descripcion' => 'Abogados especialistas en accidentes de trabajo y ART en CABA y GBA (Ayacucho 283). Defensa ante Comisiones Médicas SRT. Consulta gratuita.',
        'keywords' => 'abogados art caba, abogados art gba, accidente laboral caba, abogado de art, reclamos art caba, estudio jurídico art, comisión médica abogado'
    ],
    'abogados-art-caba-y-gba' => [
        'titulo' => 'Abogados de ART en CABA y Capital Federal | Reclamos SRT',
        'descripcion' => 'Abogados de ART en CABA y Capital Federal (Ayacucho 283) y GBA. Reclamos ante CM 10, CM 10L y Justicia Nacional del Trabajo. Consulta gratis.',
        'keywords' => 'abogados art caba, abogados art capital federal, abogados especialistas en accidentes de trabajo capital federal, abogado accidente de trabajo caba, comision medica 10 caba'
    ],
    'abogados-despidos-caba-y-gba' => [
        'titulo' => 'Abogados de Despidos en CABA y GBA | Liquidación 2026',
        'descripcion' => '¿Te despidieron en CABA o GBA? Calculamos tu liquidación final (LCT y Ley 27.802), redactamos tu telegrama gratis y te representamos en SECLO y Provincia.',
        'keywords' => 'abogados despidos caba y gba, abogado laboral despido caba, seclo despido, despido sin causa gba, liquidacion final caba'
    ],
    'blog-index' => [
        'titulo' => 'Blog de DerechosART | Guías sobre Accidentes Laborales y ART',
        'descripcion' => 'Guías claras y actualizadas sobre accidentes laborales, ART, despidos y derechos del trabajador en Argentina. Información sin palabras difíciles.',
        'keywords' => 'blog accidentes laborales, guía ART Argentina, derechos laborales blog, abogados laborales blog'
    ],
    'blog-comision-medica-neuquen' => [
        'titulo' => 'Comisión Médica Neuquén CM 9: qué cubre | DerechosART',
        'descripcion' => 'La CM 9 atiende la capital y deriva el interior a Plaza Huincul, Zapala y Chos Malal. Dirección, documentación, plazos y fuero laboral de Neuquén.',
        'keywords' => 'comisión médica neuquén, comisión médica neuquén dirección, cm 9 srt, comisión médica neuquén turno, comisión médica zapala, comisión médica plaza huincul, comisión médica chos malal, fuero laboral neuquén'
    ],
    'blog-comision-medica-cipolletti' => [
        'titulo' => 'Comisión Médica Cipolletti CM 35.3: qué cubre | DerechosART',
        'descripcion' => 'La CM 35.3 depende de General Roca y cubre Cipolletti, Allen, Cinco Saltos y Fernández Oro. Dirección, turno, plazos y fuero laboral de Río Negro.',
        'keywords' => 'comisión médica cipolletti, comisión médica cipolletti dirección, cm 35.3 srt, comisión médica allen, comisión médica cinco saltos, comisión médica fernández oro, comisión médica alto valle, fuero laboral río negro'
    ],
    'blog-accidente-laboral' => [
        'titulo' => 'Accidente laboral: Qué hacer y cómo reclamar | Guía 2026',
        'descripcion' => 'Si sufriste un accidente laboral o in itinere, esta guía te explica cómo denunciarlo, qué cubre el tratamiento y cómo cobrar tu indemnización.',
        'keywords' => 'accidente laboral qué hacer, accidente in itinere indemnización, ART, riesgos del trabajo, SRT, Comisión Médica, incapacidad laboral'
    ],
    'blog-art-rechazo' => [
        'titulo' => 'La ART rechazó mi accidente: qué hacer paso a paso',
        'descripcion' => '¿La ART rechazó tu accidente laboral? Conocé qué hacer si la ART rechaza el accidente, los plazos para impugnar en la SRT y cómo reclamar.',
        'keywords' => 'la art rechazo mi accidente, la ART rechazó mi accidente laboral, qué hacer si la ART rechaza el accidente, impugnar rechazo ART, rechazo siniestro ART'
    ],
    'blog-examen-comision-medica' => [
        'titulo' => 'Examen en Comisión Médica: Qué Preguntan y Guía',
        'descripcion' => '¿Tenés turno en la Comisión Médica? Qué preguntas te hace el dictaminador, cómo es la revisión física, papeles obligatorios y cómo defender tu porcentaje.',
        'keywords' => 'examen comision medica, que te preguntan en la comision medica, audiencia medica srt, prepararse comision medica, comision medica srt, examen fisico comision medica, dictamen medico srt'
    ],
    'blog-alta-medica-dolor' => [
        'titulo' => 'Alta de la ART con dolor: qué hacer | DerechosART',
        'descripcion' => '¿Te dieron el alta médica de la ART pero seguís con dolor o limitaciones físicas? Guía paso a paso sobre cómo impugnar ante la SRT e iniciar la divergencia.',
        'keywords' => 'alta de la art con dolor, divergencia en el alta, alta medica art, impugnar alta art, comision medica alta art, reclamo art alta'
    ],
    'blog-baremo-2026' => [
        'titulo' => 'Cómo funciona el Baremo 2026 (Decreto 549/2025) | Guía',
        'descripcion' => 'Cómo se aplica el Baremo Laboral del Decreto 549/2025 en tu indemnización: fórmula, factores de ponderación y ejemplos reales de cálculo.',
        'keywords' => 'como funciona baremo laboral, decreto 549/2025 explicado, calculo incapacidad ART, factores de ponderacion baremo, ejemplos baremo 2026'
    ],
    'blog-amputacion-dedo' => [
        'titulo' => '¿Cuánto Paga la ART por Dedo de la Mano? Tabla y Montos',
        'descripcion' => 'Tabla oficial de cuánto paga la ART por cada dedo de la mano (amputación o fractura), porcentajes del Baremo 2026 y pisos mínimos SRT vigentes.',
        'keywords' => 'cuanto vale cada dedo de la mano, cual es el dedo mas caro, valor de cada dedo de la mano, que dedo de la mano vale mas, cuanto paga la art por corte de dedo, amputacion dedo ART, porcentaje incapacidad dedo'
    ],
    'blog-examen-preocupacional' => [
        'titulo' => 'Examen Preocupacional: Qué Detecta y Si Te Pueden Rechazar',
        'descripcion' => 'Qué detecta el examen preocupacional, si te pueden rechazar por lesión preexistente y cómo defenderte si la ART desconoce tu accidente.',
        'keywords' => 'examen preocupacional, examen preocupacional qué es, lesión preexistente ART, examen de ingreso, preocupacional rechazo ART, derechos examen preocupacional, examen preocupacional obligatorio'
    ],
    'blog-alta-medica-vuelta-al-trabajo-empleador-no-reincorpora' => [
        'titulo' => 'Alta médica: si el empleador no te reincorpora | DerechosART',
        'descripcion' => 'Tras el alta médica por accidente laboral, si tu empleador no te reincorpora puede haber un despido. Guía con pasos, pruebas y qué hacer.',
        'keywords' => 'alta medica no me reincorporan, empleador no reincorpora tras accidente, despido tras alta art, reincorporacion despues accidente laboral'
    ],
    'blog-cuanto-cobra-abogado-accidente-laboral' => [
        'titulo' => 'Cuánto cobra un abogado por accidente laboral | DerechosART',
        'descripcion' => 'Cómo cobran los abogados por accidentes laborales en Argentina: cuota litis, gastos, cuándo conviene contratarlo y qué preguntar antes de firmar.',
        'keywords' => 'abogado accidente de trabajo cuanto cobra, honorarios abogado art, cuota litis accidente laboral, solo cobramos si vos cobras, abogado art honorarios'
    ],
    'blog-enfermedad-profesional-como-se-reconoce-si-art-dice-que-no-figura-en-el-listado' => [
        'titulo' => 'Enfermedad profesional fuera del listado: qué hacer',
        'descripcion' => 'Que no figure en el listado no descarta el origen laboral. Conocé cómo acreditar el nexo causal y qué hacer si la ART rechaza el reclamo.',
        'keywords' => 'enfermedad profesional ART, no figura en el listado, nexo causal, rechazo enfermedad profesional, nexo laboral, decreto 658 96'
    ],
    'blog-que-cubre-la-art' => [
        'titulo' => '¿Qué Cubre la ART y Qué No? Lista Completa y Reclamos',
        'descripcion' => 'Conocé todo lo que la ART está obligada a cubrir por ley (médicos, remedios, traslados, sueldo e indemnización) y qué hacer si te niegan atención.',
        'keywords' => 'que cubre la art, que no cubre la art, art cobertura, prestaciones art, indemnizacion art, accidente in itinere cubierto, ley 24557, prestaciones en especie art, rechazo cobertura art'
    ],

    'blog-me-obligan-a-renunciar-despido-indirecto' => [
        'titulo' => 'Me obligan a renunciar: despido indirecto y qué hacer',
        'descripcion' => 'Si te presionan para renunciar, no firmes. Qué es el despido indirecto, cuándo corresponde y cómo reclamar sin perder la indemnización.',
        'keywords' => 'me obligan a renunciar, despido indirecto, renuncia forzada, presion para renunciar, como reclamar despido indirecto, indemnizacion despido indirecto, telegrama despido indirecto, art 242 lct, art 246 lct'
    ],

    'blog-me-despidieron-en-periodo-de-prueba-puedo-reclamar' => [
        'titulo' => 'Despido en período de prueba: qué podés reclamar',
        'descripcion' => 'Te despidieron en período de prueba. Qué te tienen que pagar, cuánto dura y cuándo podés reclamar aunque no haya indemnización.',
        'keywords' => 'despido periodo de prueba, me despidieron en periodo de prueba, liquidacion periodo de prueba, periodo de prueba art 92 bis lct, despido sin indemnizacion periodo de prueba'
    ],

    'blog-cuanto-paga-art-puntos-sutura-cicatrices' => [
        'titulo' => 'Cuánto paga la ART por puntos de sutura y cicatrices 2027',
        'descripcion' => 'La ART no paga por punto de sutura, sino por secuelas estéticas en rostro/cuello o funcionales según el Decreto 549/2025. Cuándo reclamar.',
        'keywords' => 'cuanto paga la art por puntos de sutura, indemnizacion cicatriz art, cicatriz en la cara art porcentaje, baremo decreto 549/2025 cicatrices, corte accidente laboral art'
    ],
    'blog-cuanto-paga-art-rotura-manguito-rotador' => [
        'titulo' => 'Cuánto paga la ART por rotura de manguito rotador | 2027',
        'descripcion' => 'Porcentajes orientativos del Baremo por rotura de manguito rotador, cómo se calcula tu indemnización y qué hacer si la ART da el alta con 0%.',
        'keywords' => 'cuanto paga la art por rotura de manguito rotador, indemnizacion manguito rotador art, porcentaje incapacidad hombro baremo, rotura manguito rotador accidente laboral'
    ],
    'blog-me-despidieron-estando-enfermo-enfermedad-inculpable-derechos' => [
        'titulo' => 'Me despidieron estando enfermo: derechos 2026',
        'descripcion' => 'Si te despidieron con licencia por enfermedad inculpable, la LCT prevé indemnizaciones y salarios. Qué hacer y cuándo reclamar.',
        'keywords' => 'despido estando enfermo, enfermedad inculpable despido, art 208 lct, art 213 lct, licencia por enfermedad despido argentina, despido discriminatorio enfermedad'
    ],
    'blog-despidos-en-negro' => [
        'titulo' => 'Despido en Negro: qué Indemnización Cobrás | 2026',
        'descripcion' => 'Te despidieron trabajando en negro: qué rubros podés reclamar, cálculo sobre tu salario real y telegrama laboral gratuito paso a paso.',
        'keywords' => 'despido en negro, trabajo en negro despido, indemnizacion despido no registrado, liquidacion despido en negro, reclamar despido trabajo no registrado, trabajador en negro despido, antiguedad sin registracion, telegrama laboral gratuito, despido discriminatorio, ley 20744'
    ],
    'blog-incapacidad-laboral-temporaria-ilt' => [
        'titulo' => 'Incapacidad laboral temporaria: cuánto dura y cuánto cobrás',
        'descripcion' => 'Incapacidad laboral temporaria (ILT): cuánto dura y cuánto cobrás. Duración máxima, cálculo de la prestación, quién paga y cómo reclamar.',
        'keywords' => 'incapacidad laboral temporaria, incapacidad temporal art, ilt accidente de trabajo, cuanto dura la ilt, cuanto dura la incapacidad temporal, cuanto cobro de licencia por accidente de trabajo, prestacion ilt art, quien paga la ilt, ingreso base ilt, 70 o 100 por ciento durante la baja'
    ],
    'blog-accidente-in-itinere-como-denunciar' => [
        'titulo' => 'Accidente in itinere: cómo denunciarlo y qué cubre la ART',
        'descripcion' => 'Qué cubre la ART en un accidente in itinere, cómo denunciarlo paso a paso y qué plazos tenés. Cómo probar que fue en el trayecto y qué hacer si te rechazan.',
        'keywords' => 'accidente in itinere, como denunciar accidente in itinere, que cubre la art in itinere, accidente yendo al trabajo, accidente volviendo del trabajo, trayecto habitual art, accidente in itinere rechazo, ley 24557 in itinere, como probar accidente in itinere, accidente in itinere art'
    ],
    'blog-despido-con-licencia-por-accidente' => [
        'titulo' => 'Despido con licencia por accidente de trabajo: qué hacer',
        'descripcion' => '¿Te despidieron durante la licencia por accidente laboral? Conocé qué rubros revisar, cuándo podría corresponder un agravamiento y cómo actuar.',
        'keywords' => 'despido con licencia por accidente, despido por accidente de trabajo, me despidieron estando de baja, despedido con licencia medica, indemnizacion despido accidente de trabajo, despido discriminatorio por accidente, art 213 lct, art 245 bis lct, ley 27.742, licencia por accidente de trabajo, reclamo despido accidente'
    ],
    'blog-pisos-minimos-indemnizacion-2026' => [
        'titulo' => 'Pisos Mínimos Indemnización ART 2026 | Cuánto Cobrar',
        'descripcion' => 'Pisos mínimos vigentes (Res. SRT 39/2026) por accidente de trabajo: montos según porcentaje de incapacidad, fórmula oficial y ejemplos en 2026.',
        'keywords' => 'pisos minimos indemnizacion accidentes 2026, cuanto me corresponde cobrar por accidente de trabajo, cuanto cobrar por accidente laboral, indemnizacion accidente de trabajo, resolucion SRT 39/2026, indemnizacion art 2026, piso minimo art 14.2, compensacion adicional art 11.4, calculadora indemnizacion accidente, nuevos pisos minimos accidente'
    ],
    'blog-cuanto-paga-art-lumbalgia' => [
        'titulo' => 'Cuánto paga la ART por lumbalgia | Valores 2026',
        'descripcion' => 'La ART paga la lumbalgia laboral según incapacidad del baremo: con Res. SRT 39/2026 cada punto parte de $1.143.541. Calculá tu indemnización 2026.',
        'keywords' => 'cuanto paga la art por lumbalgia, lumbalgia laboral art indemnizacion, dolor lumbar accidente laboral, lumbalgia por sobreesfuerzo, esguince lumbar art, porcentaje incapacidad lumbalgia, resolución srt 39/2026 lumbalgia'
    ],
    'blog-cuanto-paga-art-meniscos' => [
        'titulo' => 'Cuánto paga la ART por menisco | Valores 2026',
        'descripcion' => 'Lesión de menisco laboral: meniscectomía 4% y sin operar con secuelas 8% en el Baremo 2026. Conocé los pisos de la Res. SRT 39/2026.',
        'keywords' => 'cuanto paga la art por meniscos, lesion de menisco art, meniscectomia indemnizacion, menisco roto accidente laboral, porcentaje incapacidad menisco, menisco sin operar art, baremo 549/2025 rodilla menisco'
    ],
    'blog-cuanto-paga-art-hernia-de-disco' => [
        'titulo' => 'Cuánto paga la ART por hernia de disco | Valores 2026',
        'descripcion' => 'La hernia de disco operada vale 5% en el Baremo 2026: piso mínimo de $5.717.705 (Res. SRT 39/2026) más 20% adicional si ocurrió en el trabajo.',
        'keywords' => 'cuanto paga la art por hernia de disco, hernia de disco laboral indemnizacion, hernia discal art, hernia de columna accidente laboral, porcentaje incapacidad hernia de disco, hernia operada 5 por ciento art, enfermedad profesional decreto 49/2014'
    ],
    'blog-cuanto-paga-art-tunel-carpiano' => [
        'titulo' => 'Cuánto paga la ART por túnel carpiano | 2026',
        'descripcion' => 'El túnel carpiano laboral se mide por compromiso del nervio mediano (2% a 10%). Conocé cuánto cobrás con los pisos de la Res. SRT 39/2026.',
        'keywords' => 'cuanto paga la art por tunel carpiano, sindrome tunel carpiano laboral, tunel carpiano art indemnizacion, enfermedad profesional mano muneca, porcentaje incapacidad tunel carpiano, nervio mediano art, reclamo art tunel carpiano'
    ],
    'blog-cuanto-paga-art-fractura-clavicula' => [
        'titulo' => 'Cuánto paga la ART por fractura de clavícula (2026)',
        'descripcion' => 'La fractura de clavícula no tiene monto fijo: se indemniza por secuelas y limitación de hombro. Conocé cuánto cobrás con los pisos de la Res. SRT 39/2026.',
        'keywords' => 'cuanto paga la art por fractura de clavicula, fractura clavicula accidente laboral, indemnizacion art clavicula, callo vicioso clavicula baremo, pseudoartrosis clavicula art, porcentaje incapacidad clavicula, resolucion srt 39/2026 clavicula'
    ],
    'blog-cuanto-paga-art-tendinitis-hombro' => [
        'titulo' => 'Cuánto paga la ART por tendinitis de hombro | Valores 2026',
        'descripcion' => 'La tendinitis de hombro no tiene porcentaje fijo: se mide por la limitación funcional, de 0% a 35%. Conocé cuánto cobrás con los pisos de la Res. SRT 39/2026.',
        'keywords' => 'cuanto paga la art por tendinitis de hombro, tendinitis hombro laboral, manguito rotador art indemnizacion, limitacion funcional hombro, enfermedad profesional hombro, porcentaje incapacidad hombro, reclamo art hombro'
    ],
    'rechazo-del-siniestro' => [
        'titulo' => 'Rechazo del Siniestro ART | Qué Hacer Ante la SRT',
        'descripcion' => 'Si la ART no reconoce tu accidente laboral o enfermedad, te explicamos cómo reclamar ante la Comisión Médica. Asesoramiento legal sin cargo.',
        'keywords' => 'rechazo siniestro ART, ART no reconoce accidente, impugnar rechazo ART'
    ],
    'rechazo-de-enfermedad-no-listada' => [
        'titulo' => 'Enfermedad No Listada ART | Reclamo en Comisión Médica',
        'descripcion' => 'Enfermedades no incluidas en el Decreto 658/96 pero causadas por el trabajo: cómo reclamar tu indemnización con abogados especialistas.',
        'keywords' => 'enfermedad no listada, decreto 658/96, enfermedad profesional no listada, reclamo ART'
    ],
    'divergencia-en-el-alta-medica' => [
        'titulo' => 'Divergencia en el Alta Médica | Impugná el Alta de la ART',
        'descripcion' => 'Si no estás de acuerdo con el alta médica de la ART, podés iniciar una divergencia. Te explicamos cómo hacerlo paso a paso.',
        'keywords' => 'divergencia alta médica, impugnar alta ART, alta médica disconforme, reclamo ART'
    ],
    'divergencia-en-las-prestaciones' => [
        'titulo' => 'Divergencia en las Prestaciones ART | DerechosART',
        'descripcion' => 'Si la ART no te brinda el tratamiento médico adecuado, iniciá una divergencia en las prestaciones. Asesoramiento legal gratuito.',
        'keywords' => 'divergencia prestaciones ART, ART no brinda tratamiento, negación tratamiento ART'
    ],
    'reingreso-al-tratamiento' => [
        'titulo' => 'Reingreso al Tratamiento ART | Volvé a la Cobertura Médica',
        'descripcion' => 'Si necesitás volver a la cobertura médica de la ART, te explicamos cómo solicitar el reingreso al tratamiento. Consulta gratuita.',
        'keywords' => 'reingreso tratamiento ART, volver a cobertura ART, reingreso ART'
    ],
    'divergencia-en-la-incapacidad' => [
        'titulo' => 'Divergencia en la Incapacidad | Porcentaje Injusto de la ART',
        'descripcion' => 'Si el porcentaje de incapacidad fijado por la ART es injusto, peleamos por una reevaluación. Abogados especialistas en comisiones médicas.',
        'keywords' => 'divergencia incapacidad, porcentaje incapacidad injusto, impugnar incapacidad ART'
    ],
    'determinacion-de-incapacidad' => [
        'titulo' => 'Determinación de Incapacidad | Que la SRT Fije tu Grado',
        'descripcion' => 'Trámite ante la Comisión Médica para que la SRT determine tu grado de incapacidad permanente. Te acompañamos en todo el proceso.',
        'keywords' => 'determinación incapacidad, grado incapacidad SRT, incapacidad permanente ART'
    ],
    'valoracion-de-dano' => [
        'titulo' => 'Valoración de Daño ART | Homologación para Cobrar',
        'descripcion' => 'Homologación previa al cobro de la indemnización ante la Comisión Médica. Gestionamos todo el trámite por vos.',
        'keywords' => 'valoración daño ART, homologación indemnización, cobro indemnización ART'
    ],
    'fallecimiento-del-trabajador' => [
        'titulo' => 'Fallecimiento Laboral | Indemnización Derechohabientes',
        'descripcion' => 'Si un trabajador falleció por un accidente laboral o enfermedad profesional, los derechohabientes tienen derecho a cobrar la indemnización.',
        'keywords' => 'fallecimiento trabajador ART, indemnización derechohabientes, muerte accidente laboral'
    ],
    'baremo-fracturas-vertebrales' => [
        'titulo' => 'Fracturas Vertebrales: incapacidad | DerechosART',
        'descripcion' => 'Conocé los porcentajes de incapacidad por fracturas vertebrales según el Baremo Laboral 2026. Compresión, estallido, luxación y más.',
        'keywords' => 'fractura vertebral incapacidad, baremo 2026 columna, compresion vertebral porcentaje, estallido vertebral, luxacion vertebral, columna lumbar accidente trabajo'
    ],
    'baremo-lesion-hombro' => [
        'titulo' => 'Lesiones de Hombro: incapacidad | DerechosART',
        'descripcion' => 'Fracturas, prótesis, luxaciones y lesiones del manguito rotador del hombro. Todos los porcentajes del Baremo 2026. Consulta gratuita.',
        'keywords' => 'lesion hombro incapacidad, baremo 2026 hombro, manguito rotador porcentaje, protesis hombro, luxacion hombro, fractura humero'
    ],
    'baremo-lesion-rodilla' => [
        'titulo' => 'Lesiones de Rodilla: porcentajes de incapacidad | DerechosART',
        'descripcion' => 'Fracturas, prótesis, lesiones de ligamentos y meniscos de la rodilla. Porcentajes del Baremo 2026. Consulta gratuita.',
        'keywords' => 'lesion rodilla incapacidad, baremo 2026 rodilla, protesis rodilla porcentaje, ligamento cruzado, menisco, fractura rotula'
    ],
    'baremo-lesion-mano-dedo' => [
        'titulo' => 'Lesiones de Mano y Dedos: incapacidad | DerechosART',
        'descripcion' => 'Fracturas, amputaciones, síndrome del túnel carpiano y lesiones de la mano. Porcentajes del Baremo 2026. Consulta gratuita.',
        'keywords' => 'lesion mano incapacidad, baremo 2026 mano, tunel carpiano, fractura mano, amputacion dedo, incapacidad mano'
    ],
    'baremo-lesion-femur' => [
        'titulo' => 'Fractura de Fémur: porcentajes de incapacidad | DerechosART',
        'descripcion' => 'Fractura de fémur: porcentajes de incapacidad según el Baremo Laboral 2026. Sin secuelas, con secuelas y pseudoartrosis. Consulta gratuita.',
        'keywords' => 'fractura femur incapacidad, baremo 2026 femur, cuello femoral, diafisis femoral, pseudoartrosis femur'
    ],
    'baremo-lesion-tibia-perone' => [
        'titulo' => 'Fractura de Tibia y Peroné: incapacidad | DerechosART',
        'descripcion' => 'Fracturas de tibia y peroné: porcentajes del Baremo 2026. Sin secuelas, con secuelas y pseudoartrosis. Consulta gratuita.',
        'keywords' => 'fractura tibia perone incapacidad, baremo 2026 tibia, fractura pierna porcentaje, pseudoartrosis tibia'
    ],
    'baremo-lesion-tobillo' => [
        'titulo' => 'Lesiones de Tobillo: porcentajes de incapacidad | DerechosART',
        'descripcion' => 'Fracturas, esguinces y luxaciones del tobillo. Porcentajes de incapacidad del Baremo 2026. Consulta gratuita.',
        'keywords' => 'lesion tobillo incapacidad, baremo 2026 tobillo, fractura tobillo, esguince tobillo, malaleo, astragalo'
    ],
    'baremo-amputaciones-miembro-superior' => [
        'titulo' => 'Amputaciones Miembro Superior: incapacidad | DerechosART',
        'descripcion' => 'Amputaciones del brazo, antebrazo y mano. Porcentajes de incapacidad del Baremo 2026. Consulta gratuita.',
        'keywords' => 'amputacion brazo incapacidad, baremo 2026 amputacion, amputacion mano, amputacion dedo, miembro superior'
    ],
    'baremo-lesion-brazo-radio-cubito' => [
        'titulo' => 'Fractura Radio y Cúbito: incapacidad | DerechosART',
        'descripcion' => 'Fracturas de radio y cúbito en el brazo. Porcentajes de incapacidad del Baremo 2026. Consulta gratuita.',
        'keywords' => 'fractura radio cubito, baremo 2026 brazo, fractura antebrazo, radio cubito incapacidad'
    ],
    'baremo-lesion-cadera' => [
        'titulo' => 'Fractura de Cadera: porcentajes de incapacidad | DerechosART',
        'descripcion' => 'Fracturas de cadera: cuello femoral, pertrocantérea y acetábulo. Porcentajes del Baremo 2026. Consulta gratuita.',
        'keywords' => 'fractura cadera incapacidad, baremo 2026 cadera, cuello femoral, pertrocanterea, protesis cadera'
    ],
    'baremo-lesion-dedos-pie' => [
        'titulo' => 'Lesiones de Dedos del Pie: incapacidad | DerechosART',
        'descripcion' => 'Fracturas y amputaciones de dedos del pie. Porcentajes de incapacidad del Baremo 2026. Consulta gratuita.',
        'keywords' => 'lesion dedos pie incapacidad, baremo 2026 dedos pie, fractura dedo pie, amputacion dedo pie'
    ],
    'baremo-cicatrices-rostro' => [
        'titulo' => 'Cicatrices en Rostro: incapacidad | DerechosART',
        'descripcion' => 'Cicatrices en el rostro y cuero cabelludo: porcentajes de incapacidad según el Baremo 2026. Consulta gratuita.',
        'keywords' => 'cicatriz rostro incapacidad, baremo 2026 cicatrices, scalp, cicatriz cuero cabelludo, cicatriz fea'
    ],
    'baremo-lesiones-oculares' => [
        'titulo' => 'Lesiones Oculares: porcentajes de incapacidad | DerechosART',
        'descripcion' => 'Lesiones oculares: pérdida de visión, enucleación y trauma ocular. Porcentajes del Baremo 2026. Consulta gratuita.',
        'keywords' => 'lesion ocular incapacidad, baremo 2026 ojos, perdida de vision, enucleacion, trauma ocular'
    ],
    'baremo-enfermedades-profesionales' => [
        'titulo' => 'Enfermedades Profesionales: incapacidad | DerechosART',
        'descripcion' => 'Enfermedades profesionales: hernia discal, túnel carpiano, asma ocupacional y más. Porcentajes del Baremo 2026. Consulta gratuita.',
        'keywords' => 'enfermedad profesional incapacidad, baremo 2026 enfermedades, hernia discal, asma ocupacional, enfermedades listadas'
    ],
    'baremo-gran-invalidez' => [
        'titulo' => 'Gran Invalidez: porcentajes y prestaciones | DerechosART',
        'descripcion' => 'Qué es la gran invalidez, quién la determina y qué prestaciones otorga. Información según la Ley de Riesgos del Trabajo. Consulta gratuita.',
        'keywords' => 'gran invalidez, incapacidad permanente total, asistencia permanente ajena, tercera persona'
    ],
    'baremo-pisos-minimos-indemnizacion' => [
        'titulo' => 'Pisos Mínimos de Indemnización | DerechosART',
        'descripcion' => 'Pisos mínimos de indemnización por accidente de trabajo según el Baremo 2026. Consulta gratuita.',
        'keywords' => 'pisos minimos indemnizacion, baremo 2026 pisos, minimo indemnizacion ART'
    ],
    'baremo-fallecimiento-trabajador' => [
        'titulo' => 'Fallecimiento Laboral: indemnización ART | DerechosART',
        'descripcion' => 'Si un trabajador fallece por accidente laboral, los derechohabientes tienen derecho a cobrar la indemnización. Consulta gratuita.',
        'keywords' => 'fallecimiento trabajador, indemnizacion derechohabientes, muerte accidente laboral, prestaciones fallecimiento'
    ],
    'preguntas-frecuentes' => [
        'titulo' => 'Todas las Preguntas sobre ART y Accidentes | DerechosART',
        'descripcion' => 'Respondemos tus dudas sobre ART, accidentes laborales, comisiones médicas, indemnizaciones y baremo 2026 en Argentina.',
        'keywords' => 'preguntas frecuentes ART, dudas accidente trabajo, consultas ART, indemnizacion ART, baremo 2026 preguntas'
    ],
];

/**
 * FUNCTION: GENERATEBLOGFAQSCHEMAAQUINO
 * FAQ ESPECIFICO DEL POST SOBRE AQUINO, COINCIDENTE CON EL CONTENIDO VISIBLE.
 */
function generateBlogFAQSchemaAquino(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            ['@type' => 'Question', 'name' => '¿Aquino permite cobrar la ART y además demandar civilmente al empleador?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. El fallo declaró inconstitucional una norma en un caso concreto, pero no habilitó acumular sistemas. Hoy el artículo 4 de la Ley 26.773 establece una opción excluyente: elegir un sistema implica no poder cobrar el otro.']],
            ['@type' => 'Question', 'name' => '¿El artículo 39, inciso 1, de la Ley 24.557 sigue vigente?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. Fue derogado por la Ley 26.773 en 2012. Aquino es importante como antecedente, pero hoy el análisis se hace con las reglas actuales.']],
            ['@type' => 'Question', 'name' => '¿Tengo que ir primero a una Comisión Médica?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'En las jurisdicciones adheridas a la Ley 27.348, la Comisión Médica es una instancia previa y obligatoria, y con patrocinio letrado. Cómo se aplica en tu caso depende de dónde te corresponda reclamar y de la vía que se elija, por eso conviene revisarlo con un abogado antes de dar cualquier paso.']],
            ['@type' => 'Question', 'name' => '¿Qué pasa si ya recibí atención médica o pagos de la ART?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No necesariamente perdés opciones. Las prestaciones en especie y los pagos durante la curación no implican por sí solos haber ejercido la opción excluyente (art. 5, Ley 26.773). Lo importante es no firmar ni cobrar nada sin entender qué estás aceptando.']],
            ['@type' => 'Question', 'name' => '¿Cuánto me corresponde?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No podemos darte un número sin conocer tu caso: depende de tu edad, tu porcentaje de incapacidad y tu salario. Usá la calculadora del sitio o escribinos y lo vemos juntos.']],
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: getSEOData
 * Retorna los metadatos de una pagina segun su slug
 */
function getSEOData($page_slug) {
    global $SEO_PAGES;
    return isset($SEO_PAGES[$page_slug]) ? $SEO_PAGES[$page_slug] : null;
}

/**
 * FUNCTION: limpiarNombreBreadcrumb
 * Limpia el nombre de una pagina para usarlo como breadcrumb:
 * quita la marca (" | DerechosART", " | ...") y normaliza espacios.
 */
function limpiarNombreBreadcrumb($nombre) {
    $nombre = trim($nombre);
    // QUITAR TODO LO QUE SIGA A UN SEPARADOR DE MARCA (|  u  -  DerechosART)
    $nombre = preg_replace('/\s*\|\s*.*$/u', '', $nombre);
    $nombre = preg_replace('/\s*-\s*DerechosART.*$/iu', '', $nombre);
    return trim($nombre);
}

/**
 * FUNCTION: formatearNombreSlug
 * Convierte un slug en un nombre legible (solo para FALLBACK cuando no hay titulo SEO).
 */
function formatearNombreSlug($slug) {
    $nombre = ucwords(str_replace('-', ' ', $slug));
    // CONECTORES Y PREPOSICIONES EN MINUSCULA PARA NOMBRES NATURALES
    $conectores = [' De ', ' Del ', ' La ', ' El ', ' Los ', ' Las ', ' Y ', ' O ', ' En ', ' Por ', ' Para ', ' A '];
    foreach ($conectores as $c) {
        $nombre = str_replace($c, strtolower($c), $nombre);
    }
    $nombre = preg_replace('/\s+/', ' ', $nombre);
    return trim($nombre);
}

/**
 * NORMALIZA UN TEXTO A SLUG DE PREGUNTA FRECUENTE (SIN ACENTOS, CONECTORES A GUION).
 * FUENTE UNICA DE SLUGS DE FAQ: PaginasControlador::normalizarSlugFaq() DELEGA ACA
 * PARA QUE CANONICAL, SITEMAP, LINKS Y BREADCRUMB USEN SIEMPRE EL MISMO SLUG.
 */
function normalizarSlugFaqTexto(string $texto): string {
    $texto = mb_strtolower($texto, 'UTF-8');
    $mapa = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ü' => 'u', 'ñ' => 'n', 'Á' => 'a', 'É' => 'e', 'Í' => 'i',
        'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n'
    ];
    $texto = strtr($texto, $mapa);
    // SIMBOLOS Y PUNTUACION NO VALIDOS EN UNA URL SE REEMPLAZAN POR ESPACIO.
    // INCLUYE % Y COMILLAS: UN % CRUDO EN LA RUTA ES PUNCTUACION INVALIDA Y ROMPE EL SITEMAP.
    $aReemplazar = ['(', ')', '/', '.', ',', ';', ':', '¿', '?', '¡', '!', '%', '"', "'", '°', '#', '&', '+', '@', '´', '“', '”', '–', '—', '<', '>', '[', ']', '{', '}', '|', '\\', '^', '~', '`'];
    $texto = str_replace($aReemplazar, ' ', $texto);
    return preg_replace('/\s+/', '-', trim($texto));
}

/**
 * MAPA slug => nombre real (con acentos) de las categorias de preguntas frecuentes.
 * SE USA EN generateBreadcrumbSchema PARA QUE EL BREADCRUMB MUESTRE EL NOMBRE LIMPIO
 * DE LA CATEGORIA (NO EL TITULO SEO) EN PAGINAS DE CATEGORIA Y EN HOJAS.
 */
function obtenerNombresCategoriasFaq(): array {
    static $mapa = null;
    if ($mapa !== null) return $mapa;
    $mapa = [];
    $rutaData = __DIR__ . '/../vistas/paginas/preguntas_ia.php';
    if (!file_exists($rutaData)) return $mapa;
    $data = require $rutaData;
    foreach ($data as $p) {
        $cat = $p['categoria'] ?? null;
        if (!$cat || empty($cat)) continue;
        $slug = normalizarSlugFaqTexto($cat);
        if (!isset($mapa[$slug])) $mapa[$slug] = $cat;
    }
    return $mapa;
}

/**
 * FUNCTION: generateBreadcrumbSchema
 * Genera el JSON-LD para breadcrumbs DINAMICO segun la estructura real de la ruta:
 * - Blog:        Inicio > Blog > Post
 * - Baremo:      Inicio > Baremo > Lesion
 * - Preguntas:   Inicio > Preguntas Frecuentes > Categoria
 * - Tramites:    Inicio > Comisiones Medicas > Tramite
 * - Landings:    Inicio > Accidentes de Trabajo | Despidos > Abogados en Zona
 * - Estaticas:   Inicio > Pagina
 */
function generateBreadcrumbSchema($canonical_url, $nombrePagina = null) {
    $base_url = 'https://derechosart.com.ar/';
    
    // SI ES UNA URL RELATIVA, CONVERTIRLA EN ABSOLUTA PARA LA LOGICA SIGUIENTE
    if (strpos($canonical_url, 'http') !== 0) {
        $canonical_url = rtrim($base_url, '/') . '/' . ltrim($canonical_url, '/');
    }
    
    // SANITIZAR canonical_url
    $canonical_url = filter_var($canonical_url, FILTER_VALIDATE_URL);
    if (!$canonical_url) {
        $canonical_url = $base_url;
    }
    
    // NORMALIZAR PARA COMPARACION (QUITAR SLASH FINAL)
    $canonical_norm = rtrim($canonical_url, '/');
    $base_norm = rtrim($base_url, '/');
    
    // NO GENERAR BREADCRUMB EN HOMEPAGE (GSC NO ACEPTA LISTAS VACIAS)
    if ($canonical_norm === $base_norm || $canonical_norm === $base_norm . '/inicio' || empty($canonical_url)) {
        return null;
    }
    
    // RUTA RELATIVA SIN BARRA INICIAL (EJ: "blog/slug" | "baremo/slug" | "rechazo-del-siniestro")
    $rutaRelativa = ltrim(str_replace($base_norm, '', $canonical_norm), '/');
    $segmentos = array_values(array_filter(explode('/', $rutaRelativa), 'strlen'));
    $primerSegmento = $segmentos[0] ?? '';
    $ultimoSegmento = end($segmentos) ?: '';
    
    // EMPEZAR SIEMPRE CON "Inicio"
    $breadcrumbs = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Inicio',
            'item' => $base_url
        ]
    ];
    
    // DETERMINAR EL NOMBRE DE LA PAGINA ACTUAL
    // PRIORIDAD: TITULO REAL (SEO) > NOMBRE DE LANDING > FALLBACK DEL SLUG
    if ($nombrePagina !== null && trim($nombrePagina) !== '') {
        $name = limpiarNombreBreadcrumb($nombrePagina);
    } elseif (defined('ZONA_NOMBRE_BUSQUEDA')) {
        $tipo = (defined('ZONA_TIPO') && ZONA_TIPO === 'despidos') ? 'Despidos' : 'Accidentes';
        $name = "Abogados $tipo en " . ZONA_NOMBRE_BUSQUEDA;
    } else {
        $name = formatearNombreSlug($ultimoSegmento);
        // AJUSTES ESPECIALES DE NOMBRES PARA PAGINAS ESTATICAS Y BLOG (FALLBACK)
        if ($name === 'Abogados Art Despidos') $name = 'Abogados Despidos CABA y GBA';
        if ($name === 'Abogados Art Accidentes') $name = 'Abogados Accidentes CABA y GBA';
        if ($name === 'Abogados Art Rosario') $name = 'Abogados ART Rosario';
        if ($name === 'Abogados Art Neuquen') $name = 'Abogados ART Neuquén';
        if ($name === 'Accidente Laboral Guia 2026') $name = 'Guía Accidentes de Trabajo 2026';
        if ($name === 'Preguntas Frecuentes') $name = 'Preguntas Frecuentes';
        if ($name === 'Faq') $name = 'Preguntas Frecuentes';
    }
    
    // BREADCRUMB JERARQUICO POR TIPO DE RUTA
    $padre = null;
    $padre2 = null;
    
    // BLOG: Inicio > Blog > Post (o Inicio > Blog en el indice)
    if ($primerSegmento === 'blog') {
        if (count($segmentos) > 1) {
            $padre = ['name' => 'Blog', 'item' => $base_url . 'blog'];
        } else {
            $name = 'Blog';
        }
    }
    // BAREMO: Inicio > Baremo > Lesion
    elseif ($primerSegmento === 'baremo' && count($segmentos) > 1) {
        $padre = ['name' => 'Baremo', 'item' => $base_url . 'tabla-incapacidad'];
    }
    // PREGUNTAS FRECUENTES: Inicio > Preguntas Frecuentes > Categoria
    // HOJA INDIVIDUAL: Inicio > Preguntas Frecuentes > Categoria > Pregunta
    // (/faq es la portada general INDEXABLE; /preguntas-frecuentes es la guia completa categorizada)
    // EL NOMBRE DE LA CATEGORIA SE RESUELVE CON EL MAPA REAL (CON ACENTOS), NO CON TITULO SEO
    // EL MAPA SOLO SE CARGA EN RUTAS FAQ PARA NO PENALIZAR AL RESTO DE PAGINAS
    $esRutaFaq = ($primerSegmento === 'preguntas-frecuentes' || $primerSegmento === 'faq');
    $mapaCategoriasFaq = null;
    if ($esRutaFaq && count($segmentos) >= 3) {
        $mapaCategoriasFaq = obtenerNombresCategoriasFaq();
        $padre = ['name' => 'Preguntas Frecuentes', 'item' => $base_url . 'preguntas-frecuentes'];
        $categoriaSlugHoja = $segmentos[1] ?? '';
        $padre2 = [
            'name' => $mapaCategoriasFaq[$categoriaSlugHoja] ?? formatearNombreSlug($categoriaSlugHoja),
            'item' => $base_url . 'preguntas-frecuentes/' . $categoriaSlugHoja
        ];
    }
    elseif ($esRutaFaq && count($segmentos) > 1) {
        $mapaCategoriasFaq = obtenerNombresCategoriasFaq();
        $padre = ['name' => 'Preguntas Frecuentes', 'item' => $base_url . 'preguntas-frecuentes'];
        // PAGINA DE CATEGORIA: MOSTRAR SOLO EL NOMBRE DE LA CATEGORIA, NO EL TITULO SEO REPETIDO
        $categoriaSlugCat = $segmentos[1] ?? '';
        if (!empty($mapaCategoriasFaq[$categoriaSlugCat])) {
            $name = $mapaCategoriasFaq[$categoriaSlugCat];
        }
    }
    elseif ($esRutaFaq) {
        $name = 'Preguntas Frecuentes';
    }
    // TRAMITES DE COMISIONES MEDICAS (RUTAS EN RAIZ)
    else {
        $tramitesSlugs = [
            'rechazo-del-siniestro' => 'Rechazo del Siniestro',
            'rechazo-de-enfermedad-no-listada' => 'Rechazo de Enfermedad No Listada',
            'divergencia-en-el-alta-medica' => 'Divergencia en el Alta Médica',
            'divergencia-en-las-prestaciones' => 'Divergencia en las Prestaciones',
            'reingreso-al-tratamiento' => 'Reingreso al Tratamiento',
            'divergencia-en-la-incapacidad' => 'Divergencia en la Incapacidad',
            'determinacion-de-incapacidad' => 'Determinación de Incapacidad',
            'valoracion-de-dano' => 'Valoración de Daño',
            'fallecimiento-del-trabajador' => 'Fallecimiento del Trabajador'
        ];
        if (array_key_exists($rutaRelativa, $tramitesSlugs)) {
            $name = $tramitesSlugs[$rutaRelativa];
            $padre = [
                'name' => 'Comisiones Médicas',
                'item' => $base_url . 'comisiones-medicas'
            ];
        }
        // LANDINGS DE ZONA: Inicio > Area de Practica > Abogados en Zona
        elseif (defined('ZONA_TIPO')) {
            $tipoLanding = (ZONA_TIPO === 'despidos') ? 'Despidos' : 'Accidentes de Trabajo';
            $padre = [
                'name' => $tipoLanding,
                'item' => $base_url . ($tipoLanding === 'Despidos' ? 'despidos' : 'accidentes-de-trabajo')
            ];
        }
    }
    
    if ($padre2) {
        $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => $padre['name'],
            'item' => $padre['item']
        ];
        $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $padre2['name'],
            'item' => $padre2['item']
        ];
    } elseif ($padre) {
        $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => $padre['name'],
            'item' => $padre['item']
        ];
    }
    $breadcrumbs[] = [
        '@type' => 'ListItem',
        'position' => $padre2 ? 4 : ($padre ? 3 : 2),
        'name' => $name,
        'item' => $canonical_url
    ];
    
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateOrganizationSchema
 * Genera el JSON-LD para Organization con multiples sedes
 */
function generateOrganizationSchema() {
    global $OFFICES;
    
    $address_array = array_map(function($office) {
        return [
            '@type' => 'PostalAddress',
            'streetAddress' => $office['street'],
            'addressLocality' => $office['city'],
            'addressRegion' => $office['region'],
            'postalCode' => $office['postal_code'],
            'addressCountry' => 'AR',
            'telephone' => $office['phone']
        ];
    }, $OFFICES);
    
    // VARIABLES EN PASCALCASE EN ESPANOL Y SIN ACENTOS PARA CUMPLIR NORMAS DEL PROYECTO
    // FUNDADORES PARA E-E-A-T
    $FundadoresEstudio = [
        [
            '@type' => 'Person',
            'name' => 'Dra. Romina Koñiuch'
        ],
        [
            '@type' => 'Person',
            'name' => 'Dra. Athina B. Pereyra'
        ]
    ];

    // MIEMBROS DEL EQUIPO CON SUS TITULOS Y MATRICULAS
    $MiembrosEquipo = [
        [
            '@type' => 'Person',
            'name' => 'Dra. Romina Koñiuch',
            'jobTitle' => 'Socia Fundadora - Especialista en Accidentes Laborales y ART'
        ],
        [
            '@type' => 'Person',
            'name' => 'Dra. Athina B. Pereyra',
            'jobTitle' => 'Socia Fundadora - Especialista en Despidos'
        ],
        [
            '@type' => 'Person',
            'name' => 'Dra. Nair Chemes',
            'jobTitle' => 'Abogada Asociada - Experta en Enfermedades Profesionales'
        ],
        [
            '@type' => 'Person',
            'name' => 'Dra. María José Zalazar',
            'jobTitle' => 'Abogada Asociada - Especialista en Accidentes Laborales'
        ],
        [
            '@type' => 'Person',
            'name' => 'Dra. Carolina Estrada',
            'jobTitle' => 'Abogada Asociada - Especialista en Accidentes Laborales (Sede Salta)'
        ]
    ];

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => ['Organization', 'LegalService'],
        'name' => SITE_NAME,
        'description' => 'Estudio Jurídico especializado en accidentes laborales, despidos y enfermedades profesionales en Argentina. Expertos en reclamos de ART y trámites ante la SRT.',
        'url' => SITE_URL,
        'logo' => SITE_LOGO,
        'image' => SITE_OG_IMAGE,
        'telephone' => SITE_PHONE,
        'email' => SITE_EMAIL,
        'address' => $address_array,
        'priceRange' => '$$',
        'openingHours' => 'Mo-Fr 09:00-20:00',
        'founder' => $FundadoresEstudio,
        'employee' => $MiembrosEquipo,
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Buenos Aires'],
            ['@type' => 'City', 'name' => 'Rosario'],
            ['@type' => 'City', 'name' => 'Neuquén'],
            ['@type' => 'City', 'name' => 'Cipolletti'],
            ['@type' => 'State', 'name' => 'Buenos Aires'],
            ['@type' => 'State', 'name' => 'Santa Fe'],
            ['@type' => 'State', 'name' => 'Neuquén'],
            ['@type' => 'State', 'name' => 'Río Negro']
        ],
        'sameAs' => [
            'https://www.instagram.com/derechosart/',
            'https://www.tiktok.com/@derechosart',
            'https://www.facebook.com/Derechosart',
            'https://www.youtube.com/@DerechosART'
        ],
        'knowsAbout' => [
            'Ley 24.557 de Riesgos del Trabajo',
            'Comisiones Médicas de la SRT',
            'Decreto 549/2025 Baremo Laboral',
            'Accidentes de Trabajo y Enfermedades Profesionales',
            'Indemnizaciones por Incapacidad Laboral',
            'Accidentes In Itinere',
            'Divergencia en el Alta Médica',
            'Rechazo de Siniestros por la ART',
            'Derecho Laboral Argentino y Despidos'
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Servicios Jurídicos de ART y Derecho Laboral',
            'itemListElement' => [
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Reclamos por Accidentes de Trabajo y ART',
                        'description' => 'Asesoramiento y representación legal en reclamos ante la ART y Comisiones Médicas de la SRT por indemnizaciones de accidentes laborales.'
                    ]
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Trámite de Divergencia en el Alta Médica',
                        'description' => 'Impugnación de altas prematuras otorgadas por la aseguradora para continuar con tratamiento y rehabilitación.'
                    ]
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Cálculo y Cobro de Indemnización por Incapacidad',
                        'description' => 'Determinación del porcentaje de incapacidad bajo el Baremo 2026 y cálculo de la prestación dineraria por Ley 24.557.'
                    ]
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Asesoramiento por Despidos Laborales',
                        'description' => 'Reclamo de indemnización por despido sin justa causa, diferencias salariales y trabajo no registrado.'
                    ]
                ]
            ]
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (function_exists('obtenerReputacionGlobal') ? obtenerReputacionGlobal()['promedio'] : '4.9'),
            'reviewCount' => (function_exists('obtenerReputacionGlobal') ? (string)obtenerReputacionGlobal()['cantidad'] : '156')
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateZonaFAQSchema
 * GENERA EL JSON-LD FAQPage A PARTIR DE LAS FAQ VISIBLES DE LA ZONA (ZONA_FAQS)
 * PARA QUE EL SCHEMA COINCIDA EXACTAMENTE CON EL CONTENIDO QUE SE MUESTRA EN LA LANDING
 */
function generateZonaFAQSchema() {
    if (!defined('ZONA_FAQS') || empty(ZONA_FAQS)) {
        return '';
    }
    $mainEntity = [];
    foreach (ZONA_FAQS as $faq) {
        $pregunta = trim($faq['pregunta'] ?? '');
        $respuesta = trim($faq['respuesta'] ?? '');
        if ($pregunta === '' || $respuesta === '') {
            continue;
        }
        $mainEntity[] = [
            '@type' => 'Question',
            'name' => $pregunta,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $respuesta
            ]
        ];
    }
    if (empty($mainEntity)) {
        return '';
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: getAggregateRatingZona
 * COMPUTA aggregateRating REAL desde las resenas publicadas en contenido_zonas.json
 * PARA LA ZONA DADA. RETORNA ARRAY SCHEMA O null SI LA ZONA NO TIENE RESENAS.
 */
function getAggregateRatingZona(string $zonaClave): ?array {
    static $cache = null;
    if ($cache === null) {
        $ruta = __DIR__ . '/contenido_zonas.json';
        if (!is_file($ruta)) {
            return null;
        }
        $cache = json_decode(file_get_contents($ruta), true) ?? [];
    }
    $claveNormalizada = str_replace('-', '_', $zonaClave);
    $resenas = $cache[$zonaClave]['resenas'] ?? $cache[$claveNormalizada]['resenas'] ?? [];
    $resenas = array_values(array_filter($resenas, function ($r) {
        return isset($r['estrellas']) && (int)$r['estrellas'] > 0;
    }));
    if (empty($resenas)) {
        return null;
    }
    $total = 0;
    foreach ($resenas as $r) {
        $total += (int)$r['estrellas'];
    }
    return [
        '@type' => 'AggregateRating',
        'ratingValue' => number_format($total / count($resenas), 1, '.', ''),
        'bestRating' => '5',
        'worstRating' => '1',
        'ratingCount' => (string)count($resenas),
        'reviewCount' => (string)count($resenas)
    ];
}

/**
 * FUNCTION: getReviewsSchemaZona
 * FORMATEA RESENAS REALES DE LA ZONA PARA SCHEMA JSON-LD (E-E-A-T)
 */
function getReviewsSchemaZona(string $zonaClave, int $limite = 5): array {
    static $cache = null;
    if ($cache === null) {
        $ruta = __DIR__ . '/contenido_zonas.json';
        if (!is_file($ruta)) {
            return [];
        }
        $cache = json_decode(file_get_contents($ruta), true) ?? [];
    }
    $claveNormalizada = str_replace('-', '_', $zonaClave);
    $resenas = $cache[$zonaClave]['resenas'] ?? $cache[$claveNormalizada]['resenas'] ?? [];
    $resenas = array_values(array_filter($resenas, function ($r) {
        return isset($r['estrellas']) && (int)$r['estrellas'] >= 4.5 && !empty($r['texto']);
    }));
    if (empty($resenas)) {
        return [];
    }
    $resenas = array_slice($resenas, 0, $limite);
    $items = [];
    foreach ($resenas as $r) {
        $items[] = [
            '@type' => 'Review',
            'author' => [
                '@type' => 'Person',
                'name' => $r['nombre']
            ],
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => (string)$r['estrellas'],
                'bestRating' => '5',
                'worstRating' => '1'
            ],
            'reviewBody' => $r['texto']
        ];
    }
    return $items;
}

/**
 * FUNCTION: generateZonaRatingSchema
 * GENERA ESQUEMA DE CALIFICACION CON ESTRELLAS (CreativeWorkSeries)
 * PARA LANDINGS LOCALES CON OPINIONES VERIFICADAS EN GOOGLE (ROSARIO, NEUQUEN),
 * HABILITANDO EL RICH SNIPPET DE ESTRELLAS DORADAS EN GOOGLE SERP.
 */
function generateZonaRatingSchema(string $zonaClave): ?string {
    $rating = getAggregateRatingZona($zonaClave);
    if ($rating === null) {
        return null;
    }
    
    $slugLimpio = str_replace('_', '-', $zonaClave);
    $url = SITE_URL . 'abogados-art-' . $slugLimpio;
    
    if (strpos($zonaClave, 'rosario') !== false) {
        $nombre = 'Abogados de ART en Rosario - DerechosART';
        $descripcion = 'Servicio legal y asesoramiento ante la Comision Medica N° 7 y Tribunales de Trabajo de Rosario por accidentes laborales y reclamos de indemnizacion.';
    } elseif (strpos($zonaClave, 'neuquen') !== false) {
        $nombre = 'Abogados de ART en Neuquen y Rio Negro - DerechosART';
        $descripcion = 'Asesoramiento legal por accidentes de trabajo y reclamos de indemnizacion en Neuquen, Cipolletti y Alto Valle.';
    } else {
        $nombre = 'Abogados de ART en ' . ucfirst($slugLimpio) . ' - DerechosART';
        $descripcion = 'Asesoramiento legal y reclamos de indemnizacion por accidentes de trabajo.';
    }

    $reviews = getReviewsSchemaZona($zonaClave, 4);

    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWorkSeries',
        'name' => $nombre,
        'description' => $descripcion,
        'url' => $url,
        'aggregateRating' => $rating
    ];
    if (!empty($reviews)) {
        $data['review'] = $reviews;
    }

    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateServiceSchemaPorArea
 * GENERA SERVICE SCHEMA INDIVIDUAL POR AREA DE PRACTICA (ART / DESPIDOS).
 * USA LAS CONSTANTES DE ZONA YA DEFINIDAS (ZONA_SLUG, ZONA_TIPO, ZONA_NOMBRE_SEO)
 * Y EL RATING REAL DE LA ZONA COMO AGGREGATE_RATING.
 */
function generateServiceSchemaPorArea(string $area = 'accidentes'): string {
    $areas = [
        'accidentes' => [
            'servicio' => 'Abogados de Accidentes de Trabajo y Reclamos ART',
            'descripcion' => 'Representación legal en reclamos ante la ART y Comisiones Médicas de la SRT por accidentes de trabajo, enfermedades profesionales, divergencias en el alta médica y rechazo de siniestros.',
            'tipoServicio' => 'Asesoramiento y representación legal en accidentes de trabajo y ART'
        ],
        'despidos' => [
            'servicio' => 'Abogados de Despidos e Indemnizaciones Laborales',
            'descripcion' => 'Reclamo de indemnización por despido sin justa causa, diferencias salariales, trabajo no registrado y demás derechos laborales conforme la Ley de Contrato de Trabajo.',
            'tipoServicio' => 'Asesoramiento y representación legal en despidos e indemnizaciones laborales'
        ]
    ];

    $cfg = $areas[$area] ?? $areas['accidentes'];
    $razonSocial = defined('ZONA_NOMBRE_SEO') && ZONA_NOMBRE_SEO
        ? 'DerechosART ' . trim(strip_tags(ZONA_NOMBRE_SEO))
        : SITE_NAME;
    $urlServicio = SITE_URL . ($area === 'despidos' ? 'despidos/' : 'accidentes-de-trabajo/');

    // SCHEMA TIPO SERVICE PURO (EVITA EXIGENCIA DE ADDRESS DE LOCALBUSINESS)
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $cfg['servicio'],
        'description' => $cfg['descripcion'],
        'url' => $urlServicio,
        'provider' => [
            '@type' => 'Organization',
            '@id' => SITE_URL . '#organization',
            'name' => SITE_NAME,
            'url' => SITE_URL,
            'telephone' => SITE_PHONE,
            'email' => SITE_EMAIL
        ],
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Argentina'
        ],
        'serviceType' => $cfg['tipoServicio'],
        'image' => SITE_OG_IMAGE
    ];

    if (defined('ZONA_SLUG') && ZONA_SLUG) {
        $data['name'] = trim(strip_tags($razonSocial)) . ' - ' . $data['name'];
        $data['areaServed'] = [
            '@type' => 'Place',
            'name' => $razonSocial
        ];
        $rating = getAggregateRatingZona(ZONA_SLUG);
        if ($rating !== null) {
            $data['aggregateRating'] = $rating;
        }
    }

    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateFAQSchema
 * Genera el JSON-LD para FAQ (Accidentes/ART)
 */
function generateFAQSchema() {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para reclamar un accidente a la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El plazo de prescripción para reclamar la indemnización por un accidente de trabajo o enfermedad profesional es de 2 años contados a partir de la fecha en que se determinó la incapacidad o se tuvo conocimiento de la misma. Sin embargo, se recomienda iniciar el trámite inmediatamente después del alta médica para evitar demoras administrativas.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hacer ante un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los pasos fundamentales tras un accidente son: 1) Denuncia inmediata al empleador o a la ART. 2) Recibir la atención médica integral cubierta al 100% por la ART. 3) Iniciar el trámite ante la Comisión Médica (SRT) para fijar el porcentaje de incapacidad y cobrar la indemnización correspondiente. Se recomienda contar con patrocinio letrado desde el inicio.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART paga el 100% de mi sueldo mientras estoy de baja médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Durante el período de Incapacidad Laboral Temporaria (ILT), la ART debe abonar una prestación equivalente al 100% de tu remuneración habitual, calculada según el artículo 208 de la Ley de Contrato de Trabajo (Decreto 1694/2009). Los primeros 10 días los paga tu empleador y desde el día 11 la ART. Si la ART paga menos de lo que figura en tu recibo de sueldo, podés reclamar la diferencia.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si mi ART me da el alta y sigo con dolor?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si recibís el alta médica pero continuás con secuelas o dolor, podés iniciar una "Divergencia en el Alta" ante la Comisión Médica dentro de un plazo muy corto (generalmente 5 días hábiles) para exigir que continúen las prestaciones médicas y de rehabilitación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo atenderme con mi obra social por un accidente de trabajo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La obligación legal de brindar atención médica, farmacia y rehabilitación por accidentes laborales es exclusivamente de la ART. Si bien podés realizar una interconsulta con tu obra social de manera particular, todo el tratamiento oficial debe ser canalizado y cubierto por la ART.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es el "Baremo" y cómo afecta mi indemnización?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El Baremo es la tabla oficial de porcentajes de incapacidad que usan los médicos de la SRT para medir el daño de cada lesión. Unos pocos puntos de diferencia en la aplicación del Baremo pueden representar una gran diferencia económica en tu indemnización, por lo que es vital el control de un abogado especialista.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es el accidente in itinere?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es el accidente que ocurre en el trayecto directo e inmediato entre tu domicilio y tu lugar de trabajo, por el camino habitual, siempre que no haya sido interrumpido o modificado por motivos personales. Está cubierto por la ART exactamente igual que un accidente dentro del trabajo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Tengo derechos si trabajo en negro y me accidento?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Si trabajás sin registración ("en negro") y sufrís un accidente, tu empleador es el responsable directo de cubrir los gastos médicos y la indemnización. La falta de registración agrava la responsabilidad legal del empleador, habilitando reclamos con indemnizaciones superiores a las del sistema de ART.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => 'Me llaman "abogados" que no conozco. ¿Cómo consiguieron mi número?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Existe un mercado ilegal de datos donde se filtran denuncias de accidentes a estudios jurídicos inescrupulosos. Si te contactan sin que los hayas llamado, desconfiá. Un profesional ético no compra datos de lesionados ni realiza acoso telefónico.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART puede rechazar mi accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, la ART puede rechazar la denuncia argumentando preexistencias o que la lesión no ocurrió en el trabajo. Este rechazo se puede impugnar e iniciar un trámite de "Rechazo de Siniestro" ante la Comisión Médica (SRT) para revertir la decisión con las pruebas correspondientes.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿El abogado puede cobrar la indemnización por mí?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Absolutamente no. Por ley, la indemnización es personal e inalienable. El dinero se deposita siempre en una cuenta bancaria (CBU) a nombre exclusivo del trabajador. Los abogados nunca intermediamos en el cobro directo de tu dinero.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puede el abogado acordar la indemnización sin mi presencia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. Todo acuerdo económico ante la Comisión Médica o el SECLO requiere de tu consentimiento expreso y tu participación (presencial o virtual) en la audiencia de homologación para firmar la conformidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo cambiar de abogado si no estoy conforme?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, podés revocar el poder en cualquier momento y designar un nuevo profesional. La sustitución de patrocinio se realiza de forma legal y ética sin que el proceso de reclamo ante la ART o la justicia se detenga.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Tengo que pagar algún adelanto para iniciar mi reclamo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No, en absoluto. Trabajamos bajo la modalidad de "Cuota Litis" (o de resultado), lo que significa que solo cobramos honorarios profesionales si vos lográs cobrar tu indemnización. No hay gastos administrativos ni de consulta inicial.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateFAQSchemaDespidos
 * Genera el JSON-LD para FAQ específico de Despidos
 */
function generateFAQSchemaDespidos() {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué rubros incluye la indemnización por despido?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La indemnización por despido sin causa en Argentina incluye: antigüedad o indemnización por despido (1 mes de sueldo por año de servicio o fracción mayor a 3 meses), indemnización sustitutiva de preaviso, integración del mes de despido, vacaciones no gozadas con su respectivo SAC proporcional y SAC proporcional del año en curso.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hacer si me envían un telegrama de despido?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No firmes ningún acuerdo de conformidad ni renuncia. Debés consultar de inmediato con un abogado laboralista para verificar si la causa alegada es legalmente válida, si el preaviso fue otorgado correctamente y si la liquidación final ofrecida respeta la totalidad de tus derechos según la Ley de Contrato de Trabajo (LCT).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para reclamar por un despido?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El plazo de prescripción para entablar una acción judicial o iniciar el reclamo administrativo ante el SECLO o el Ministerio de Trabajo por un despido, diferencias salariales o cobro de indemnizaciones es de 2 años, contados a partir de la fecha de extinción del contrato de trabajo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es el despido indirecto y cuándo se puede aplicar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El despido indirecto ocurre cuando el trabajador se ve obligado a dar por terminado el contrato de trabajo debido a un incumplimiento contractual grave por parte del empleador (como falta de pago de salarios, registración deficiente, maltrato o cambios unilaterales perjudiciales en las condiciones de trabajo). Previa intimación por telegrama colacionado, el trabajador se coloca en situación de despido indirecto y tiene derecho a reclamar las mismas indemnizaciones que en un despido directo sin causa.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si estoy trabajando en negro y me despiden?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si trabajás sin estar registrado ("en negro") y te despiden, tenés el derecho legal de reclamar la totalidad de las indemnizaciones por despido sin causa, además de multas especiales por falta de registración. El reclamo se inicia mediante el envío de telegramas laborales gratuitos intimando al empleador a regularizar el vínculo laboral bajo apercibimiento de considerarse despedido.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cómo se calcula la indemnización por antigüedad en Argentina?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Según el Artículo 245 de la Ley de Contrato de Trabajo (LCT), la indemnización por antigüedad se calcula tomando un mes de sueldo por cada año de servicio o fracción mayor a 3 meses. La base de cálculo debe ser la mejor remuneración mensual, normal y habitual percibida durante el último año de servicios o tiempo de prestación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es el despido con causa y cómo funciona?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El despido con causa es la ruptura del contrato dispuesta por el empleador ante un incumplimiento contractual grave del trabajador (injuria laboral) que imposibilite la continuidad laboral. Para ser válido, debe notificarse por escrito con expresión clara de los motivos. Si los motivos invocados no son reales, son insuficientes o no están probados, el trabajador puede reclamar judicialmente la indemnización completa por despido sin causa.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateLocalBusinessSchema
 * Genera el JSON-LD para la sede física de CABA
 */
function generateLocalBusinessSchema() {
    global $OFFICES;
    $caba = $OFFICES[0]; // Sede CABA
    
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => 'DerechosART - Abogados Laboralistas CABA',
        'image' => SITE_OG_IMAGE,
        '@id' => SITE_URL . '#localbusiness',
        'url' => SITE_URL,
        'telephone' => $caba['phone'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $caba['street'],
            'addressLocality' => $caba['city'],
            'addressRegion' => $caba['region'],
            'postalCode' => $caba['postal_code'],
            'addressCountry' => 'AR'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => $caba['coordinates'][0],
            'longitude' => $caba['coordinates'][1]
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '20:00'
            ]
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (function_exists('obtenerReputacionGlobal') ? obtenerReputacionGlobal()['promedio'] : '4.9'),
            'reviewCount' => (function_exists('obtenerReputacionGlobal') ? (string)obtenerReputacionGlobal()['cantidad'] : '156')
        ]
    ]);
}

/**
 * Generar Schema LocalBusiness para la sede Rosario
 */
function generateLocalBusinessSchemaRosario() {
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => 'DerechosART Rosario - Abogados Accidentes de Trabajo',
        'description' => 'Estudio Jurídico especialista en accidentes laborales y enfermedades profesionales en Rosario y Santa Fe.',
        'url' => SITE_URL . 'abogados-art-rosario',
        'image' => SITE_URL . 'publico/img/derechosart-og-image.jpg',
        'telephone' => '+5493416697443',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Rioja 644',
            'addressLocality' => 'Rosario',
            'addressRegion' => 'Santa Fe',
            'postalCode' => '2000',
            'addressCountry' => 'AR'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '-32.9477033',
            'longitude' => '-60.6385108'
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '20:00'
            ]
        ]
    ];
    $rating = getAggregateRatingZona('rosario');
    if ($rating !== null) {
        $data['aggregateRating'] = $rating;
    }
    $reviews = getReviewsSchemaZona('rosario', 5);
    if (!empty($reviews)) {
        $data['review'] = $reviews;
    }
    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * Generar Schema LocalBusiness para la sede Neuquén
 */
function generateLocalBusinessSchemaNeuquen() {
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => 'DerechosART Neuquén - Abogados ART y Despidos',
        'description' => 'Asesoramiento legal por accidentes de trabajo en Neuquén, Cipolletti y Alto Valle.',
        'url' => SITE_URL . 'abogados-art-neuquen-y-rio-negro',
        'image' => SITE_URL . 'publico/img/derechosart-og-image.jpg',
        'telephone' => '+5493416697443',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Fotheringham 516',
            'addressLocality' => 'Neuquén',
            'addressRegion' => 'Neuquén',
            'postalCode' => '8300',
            'addressCountry' => 'AR'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '-38.9517173',
            'longitude' => '-68.0591523'
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '20:00'
            ]
        ]
    ];
    $rating = getAggregateRatingZona('neuquen_y_rio_negro');
    if ($rating !== null) {
        $data['aggregateRating'] = $rating;
    }
    $reviews = getReviewsSchemaZona('neuquen_y_rio_negro', 5);
    if (!empty($reviews)) {
        $data['review'] = $reviews;
    }
    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}
/**
 * Generar Schema LocalBusiness para la sede Salta
 */
function generateLocalBusinessSchemaSalta() {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => 'DerechosART Salta - Abogados ART y Despidos',
        'description' => 'Asesoramiento legal por accidentes de trabajo y despidos en Salta. Reclamá tu indemnización.',
        'url' => SITE_URL . 'abogados-art-salta',
        'image' => SITE_URL . 'publico/img/derechosart-og-image.jpg',
        'telephone' => '+5493416697443',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Gral. Martin Güemes 1548',
            'addressLocality' => 'Salta',
            'addressRegion' => 'Salta',
            'postalCode' => 'A4400',
            'addressCountry' => 'AR'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '-24.7797087',
            'longitude' => '-65.4057814'
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '20:00'
            ]
        ]
    ]);
}

/**
 * FUNCION: GenerarSchemaArticuloBlog
 * GENERA EL JSON-LD PARA UN ARTICULO DE BLOG PARA IMPULSAR EL GEO
 */
function GenerarSchemaArticuloBlog($Titulo, $Descripcion, $Canonical, $FechaPublicacion, $FechaModificacion, $AutorSlug, $CuerpoArticulo = '', $Seccion = '', $Palabras = 0) {
    // NORMALIZAR LA URL A ABSOLUTA: BASE_URL ES RELATIVA, ASI QUE EL CANONICAL LLEGA COMO /blog/slug.
    // SE APLICA EL MISMO CRITERIO QUE EL <link rel="canonical"> DE encabezado.php Y generateBreadcrumbSchema().
    if (strpos($Canonical, 'http') !== 0) {
        $Canonical = rtrim(SITE_URL, '/') . '/' . ltrim($Canonical, '/');
    }
    $Canonical = rtrim($Canonical, '/');

    // AUTORES ABOGADAS CON SUS CREDENCIALES PARA E-E-A-T EN GEO
    $AutoresAbogadas = [
        'romina-koniuch' => [
            '@type' => 'Person',
            'name' => 'Dra. Romina Koñiuch',
            'honorificPrefix' => 'Dra.',
            'jobTitle' => 'Abogada Laboralista - Especialista en Accidentes de Trabajo y ART',
            'url' => SITE_URL . 'quienes-somos',
            'image' => SITE_URL . 'publico/img/equipo/romi.webp',
            'sameAs' => ['https://www.linkedin.com/in/romina-ko%C3%B1iuch-044583445/'],
            'knowsAbout' => ['Derecho Laboral', 'Reclamos de ART', 'Accidentes de Trabajo', 'Comisiones Médicas SRT', 'Ley de Riesgos del Trabajo'],
            'hasCredential' => [
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'Matrícula Profesional',
                    'name' => 'C.P.A.C.F. T° 126 F° 403'
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'Matrícula Profesional',
                    'name' => 'C.A.S.I. T° 53 F° 331'
                ]
            ],
            'worksFor' => [
                '@type' => 'Organization',
                '@id' => SITE_URL . '#organization',
                'name' => SITE_NAME,
                'url' => SITE_URL
            ]
        ],
        'athina-pereyra' => [
            '@type' => 'Person',
            'name' => 'Dra. Athina B. Pereyra',
            'honorificPrefix' => 'Dra.',
            'jobTitle' => 'Especialista en Despidos e Indemnizaciones',
            'url' => SITE_URL . 'quienes-somos',
            'knowsAbout' => ['Derecho Laboral', 'Cálculo de Indemnizaciones', 'Despidos'],
            'hasCredential' => [
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'Matrícula Profesional',
                    'name' => 'C.P.A.C.F. T° 124 F° 846'
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'Matrícula Profesional',
                    'name' => 'C.A.S.I. T° 49 F° 269'
                ]
            ],
            'worksFor' => [
                '@type' => 'Organization',
                '@id' => SITE_URL . '#organization',
                'name' => SITE_NAME,
                'url' => SITE_URL
            ]
        ],
        'nair-chemes' => [
            '@type' => 'Person',
            'name' => 'Dra. Nair Chemes',
            'honorificPrefix' => 'Dra.',
            'jobTitle' => 'Experta en Accidentes y Enfermedades Profesionales',
            'url' => SITE_URL . 'quienes-somos',
            'knowsAbout' => ['Derecho Laboral', 'Enfermedades Profesionales', 'Comisiones Médicas'],
            'hasCredential' => [
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'Matrícula Profesional',
                    'name' => 'Col. Ab. Rosario Libro 47 F° 365'
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'Matrícula Profesional',
                    'name' => 'Mat. Federal T° 404 F° 503'
                ]
            ],
            'worksFor' => [
                '@type' => 'Organization',
                '@id' => SITE_URL . '#organization',
                'name' => SITE_NAME,
                'url' => SITE_URL
            ]
        ],
        'maria-jose-zalazar' => [
            '@type' => 'Person',
            'name' => 'Dra. María José Zalazar',
            'jobTitle' => 'Especialista en Accidentes Laborales',
            'knowsAbout' => ['Derecho Laboral', 'Accidentes Laborales', 'SRT']
        ],
        'carolina-estrada' => [
            '@type' => 'Person',
            'name' => 'Dra. Carolina Estrada',
            'jobTitle' => 'Abogada en Salta Especialista en Accidentes Laborales',
            'knowsAbout' => ['Derecho Laboral', 'Accidentes Laborales']
        ],
        'maria-luz-fernandez' => [
            '@type' => 'Person',
            'name' => 'Dra. María Luz Fernández',
            'jobTitle' => 'Abogada en Córdoba Especialista en Derecho Laboral',
            'knowsAbout' => ['Derecho Laboral', 'Accidentes Laborales', 'Despidos']
        ],
        'josefina-rizzato' => [
            '@type' => 'Person',
            'name' => 'Dra. Josefina Rizzato',
            'jobTitle' => 'Abogada Laboralista en Mendoza',
            'knowsAbout' => ['Derecho Laboral', 'Accidentes Laborales', 'Enfermedades Profesionales']
        ]
    ];

    // SI EL AUTOR NO EXISTE, ASIGNAMOS POR DEFECTO A LA DRA. ROMINA KOÑIUCH COMO FIRMA PRINCIPAL
    $DatosAutor = isset($AutoresAbogadas[$AutorSlug]) ? $AutoresAbogadas[$AutorSlug] : $AutoresAbogadas['romina-koniuch'];

    $Schema = [
        '@context' => 'https://schema.org',
        '@type' => ['Article', 'BlogPosting'],
        'headline' => $Titulo,
        'description' => $Descripcion,
        'url' => $Canonical,
        'datePublished' => $FechaPublicacion,
        'dateModified' => $FechaModificacion,
        'author' => $DatosAutor,
        'publisher' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => SITE_LOGO
            ]
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $Canonical
        ],
        'image' => SITE_OG_IMAGE
    ];

    // SECCION DEL ARTICULO (articleSection) Y CANTIDAD DE PALABRAS (wordCount): SOLO SI SE INFORMAN.
    if ($Seccion !== '') {
        $Schema['articleSection'] = $Seccion;
    }
    if ((int) $Palabras > 0) {
        $Schema['wordCount'] = (int) $Palabras;
    }

    $Schema['articleBody'] = $CuerpoArticulo;

    return json_encode($Schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCION: generateLocalBusinessSchemaCordoba
 * GENERA EL JSON-LD PARA LA SEDE FISICA DE CORDOBA
 */
function generateLocalBusinessSchemaCordoba() {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => 'DerechosART Córdoba - Abogados ART y Despidos',
        'description' => 'Asesoramiento legal por accidentes de trabajo y despidos en Córdoba Capital y provincia.',
        'url' => SITE_URL . 'abogados-art-cordoba',
        'image' => SITE_OG_IMAGE,
        'telephone' => '+5493416697443',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '27 de Abril 276',
            'addressLocality' => 'Córdoba',
            'addressRegion' => 'Córdoba',
            'postalCode' => 'X5000AEF',
            'addressCountry' => 'AR'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '-31.4147',
            'longitude' => '-64.1869'
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '20:00'
            ]
        ]
    ]);
}

/**
 * FUNCION: generateLocalBusinessSchemaMendoza
 * GENERA EL JSON-LD PARA LA SEDE FISICA DE MENDOZA
 */
function generateLocalBusinessSchemaMendoza() {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        'name' => 'DerechosART Mendoza - Abogados ART y Despidos',
        'description' => 'Asesoramiento legal por accidentes de trabajo y despidos en Mendoza Capital y provincia.',
        'url' => SITE_URL . 'abogados-art-mendoza',
        'image' => SITE_OG_IMAGE,
        'telephone' => '+5493416697443',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Patricias Mendocinas 539, piso 2, of. B',
            'addressLocality' => 'Mendoza',
            'addressRegion' => 'Mendoza',
            'postalCode' => '5500',
            'addressCountry' => 'AR'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '-32.8833',
            'longitude' => '-68.8397'
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '20:00'
            ]
        ]
    ]);
}

/**
 * FUNCION: generateTeamSchema
 * GENERA EL SCHEMA LD+JSON DETALLADO CON MATRICULAS PROFESIONALES DE LAS SOCIAS (E-E-A-T)
 */
function generateTeamSchema() {
    $MiembrosEquipo = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'item' => [
                '@type' => 'Person',
                'name' => 'Romina Koñiuch',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada Laboralista - Especialista en Accidentes de Trabajo y ART',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'C.P.A.C.F. T° 126 F° 403'
                    ],
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'C.A.S.I. T° 53 F° 331'
                    ]
                ],
                'knowsAbout' => [
                    'Accidentes laborales',
                    'Reclamos ART',
                    'Comisión Médica SRT',
                    'Ley de Riesgos del Trabajo',
                    'Decreto 549/2025'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'item' => [
                '@type' => 'Person',
                'name' => 'Athina B. Pereyra',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada Laboralista - Especialista en Despidos e Indemnizaciones',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'C.P.A.C.F. T° 124 F° 846'
                    ],
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'C.A.S.I. T° 49 F° 269'
                    ]
                ],
                'knowsAbout' => [
                    'Despidos laborales',
                    'Indemnizaciones',
                    'LCT Ley 20744',
                    'SECLO',
                    'Ley de Modernización Laboral'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 3,
            'item' => [
                '@type' => 'Person',
                'name' => 'Nair Chemes',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada - Especialista en Enfermedades Profesionales',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'Colegio de Abogados de Rosario - Libro 47 F° 365'
                    ],
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Federal',
                        'name' => 'T° 404 F° 503'
                    ]
                ],
                'knowsAbout' => [
                    'Enfermedades profesionales',
                    'Accidentes laborales Rosario',
                    'Comisión Médica Rosario'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 4,
            'item' => [
                '@type' => 'Person',
                'name' => 'María José Zalazar',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada Laboralista - Especialista en Accidentes Laborales Neuquén y Río Negro',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'CAYPN (Neuquén) Mat. N° 4235'
                    ],
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'CAAVO (Río Negro) Mat. N° 6507'
                    ],
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Federal',
                        'name' => 'T° 145 F° 188'
                    ]
                ],
                'knowsAbout' => [
                    'Accidentes laborales Neuquén',
                    'Reclamos ART Río Negro',
                    'Comisión Médica Neuquén'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 5,
            'item' => [
                '@type' => 'Person',
                'name' => 'Carolina Estrada',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada Asociada - Especialista en Accidentes Laborales (Sede Salta)',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'M.P. 6792 (Salta)'
                    ]
                ],
                'knowsAbout' => [
                    'Accidentes laborales Salta',
                    'Reclamos ART Salta',
                    'Comisión Médica Salta'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 6,
            'item' => [
                '@type' => 'Person',
                'name' => 'Maria Luz Fernandez',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada Asociada - Especialista en Accidentes Laborales (Sede Córdoba)',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'M.P. 1-43441 (Córdoba)'
                    ]
                ],
                'knowsAbout' => [
                    'Accidentes laborales Córdoba',
                    'Reclamos ART Córdoba',
                    'Comisión Médica Córdoba'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 7,
            'item' => [
                '@type' => 'Person',
                'name' => 'Josefina Rizzato',
                'honorificPrefix' => 'Dra.',
                'jobTitle' => 'Abogada Laboralista - Especialista en Accidentes Laborales (Sede Mendoza)',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => SITE_URL . '#organization',
                    'name' => SITE_NAME,
                    'url' => SITE_URL
                ],
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Matrícula Profesional',
                        'name' => 'M.P 12.058 SCJM (Mendoza)'
                    ]
                ],
                'knowsAbout' => [
                    'Accidentes laborales Mendoza',
                    'Reclamos ART Mendoza',
                    'Comisión Médica Mendoza'
                ],
                'url' => SITE_URL . 'quienes-somos'
            ]
        ]
    ];

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Equipo de Abogadas - ' . SITE_NAME,
        'itemListElement' => $MiembrosEquipo
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR SCHEMA WebSite BASICO
// ============================================================
function generateWebSiteSchema(): string {
    // URL ABSOLUTA: BASE_URL ES RELATIVA (EL SITIO SIRVE EN RAIZ), Y schema.org ESPERA UNA URL ABSOLUTA.
    $url = rtrim(SITE_URL, '/') . '/';
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => SITE_NAME,
        'url' => $url,
        '@id' => $url . '#website'
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR Review Schema INDIVIDUAL PARA CADA TESTIMONIO
// ============================================================
function generateReviewSchemas(): string {
    $reviews = [
        ['author' => 'Agus Bebi', 'text' => 'Excelente atención, muy profesionales y humanos. Me ayudaron con todo mi trámite de ART.'],
        ['author' => 'Emanuel Galecki', 'text' => 'Super recomendables. Me explicaron todo claro y me acompañaron en cada paso del reclamo.'],
        ['author' => 'Daiana Serrano', 'text' => 'Muy conforme con el trato y el resultado. Se encargaron de todo y siempre me mantuvieron informada.'],
        ['author' => 'Ivan Brunello', 'text' => 'Grandes profesionales. Te dan la tranquilidad que necesitás en momentos difíciles.'],
        ['author' => 'Paula Tesseyre', 'text' => 'Increíble el equipo de abogadas. Muy eficientes y dedicadas al trabajador.'],
        ['author' => 'Tico Molina', 'text' => 'Excelente estudio. Transparencia total desde el primer día. Los recomiendo sin dudar.'],
        ['author' => 'Valentina López', 'text' => 'Muy agradecida por la paciencia y la calidez humana. Excelentes abogadas.'],
        ['author' => 'Nico Fontán', 'text' => 'Resolvieron mi caso mucho más rápido de lo que esperaba. Muy profesionales.'],
        ['author' => 'Stella Maris', 'text' => 'Excelente asesoramiento legal. Me sentí muy protegida por el equipo.'],
        ['author' => 'Rodri Nahuel', 'text' => 'Atención de diez. Saben mucho y te explican para que uno entienda bien.'],
        ['author' => 'Maria Buktenica', 'text' => 'Muy profesionales y responsables. Cumplieron con todo lo acordado.'],
        ['author' => 'Jose Cerda', 'text' => 'Los mejores en accidentes laborales. No perdí tiempo y obtuve mi indemnización.'],
        ['author' => 'Kiara Zuviria', 'text' => 'Excelente trato y gestión. Se nota la experiencia que tienen.'],
        ['author' => 'Carlos Santacruz', 'text' => 'Muy recomendables por su honestidad y compromiso con el cliente.'],
        ['author' => 'Sandra Birgy', 'text' => 'Impecable la atención de las abogadas. Muy humanas y claras.'],
        ['author' => 'Agustín Sanlar', 'text' => 'Excelente equipo. Me ayudaron a cobrar lo que me correspondía por ley.'],
        ['author' => 'Norma Navarro', 'text' => 'Muy agradecida con Derechos ART por su excelente trabajo y acompañamiento.'],
        ['author' => 'Ernesto Allesandrini', 'text' => 'Muy buena experiencia. Me asesoraron gratis y me guiaron en todo el proceso.'],
        ['author' => 'Rebeca Fuertes', 'text' => 'Atención profesional y personalizada. Muy conformes con el resultado final.'],
        ['author' => 'Mora Mendez', 'text' => 'Excelente gestión de mi caso. Son abogadas muy capacitadas y amables.']
    ];

    $graph = [
        '@context' => 'https://schema.org',
        '@graph' => []
    ];

    foreach ($reviews as $r) {
        $graph['@graph'][] = [
            '@type' => 'Review',
            'author' => [
                '@type' => 'Person',
                'name' => $r['author']
            ],
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => '5',
                'bestRating' => '5'
            ],
            'reviewBody' => $r['text'],
            'itemReviewed' => [
                '@type' => 'LegalService',
                'name' => SITE_NAME,
                'image' => SITE_OG_IMAGE,
                'telephone' => SITE_PHONE,
                'url' => SITE_URL,
                'priceRange' => '$$',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Ayacucho 283',
                    'addressLocality' => 'Buenos Aires',
                    'addressRegion' => 'CABA',
                    'postalCode' => '1425',
                    'addressCountry' => 'AR'
                ]
            ]
        ];
    }

    return json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR WebApplication Schema PARA CALCULADORAS
// ============================================================
function generateWebApplicationSchema(string $tipo = 'accidentes'): string {
    if ($tipo === 'despidos') {
        $name = 'Calculadora de Indemnización por Despido';
        $desc = 'Calculá de forma orientativa cuánto te corresponde cobrar por tu despido laboral.';
        $url = SITE_URL . 'calculadora-despidos';
    } else {
        $name = 'Calculadora de Indemnización por Accidente ART';
        $desc = 'Calculá de forma orientativa cuánto te corresponde cobrar por tu accidente laboral o enfermedad profesional.';
        $url = SITE_URL . 'calculadora-accidentes';
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => ['SoftwareApplication', 'WebApplication'],
        'name' => $name,
        'description' => $desc,
        'url' => $url,
        'applicationCategory' => 'FinanceApplication',
        'operatingSystem' => 'Web',
        'browserRequirements' => 'Requiere JavaScript',
        'offers' => [
            '@type' => 'Offer',
            'price' => '0',
            'priceCurrency' => 'ARS'
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (function_exists('obtenerReputacionGlobal') ? obtenerReputacionGlobal()['promedio'] : '4.9'),
            'bestRating' => '5',
            'worstRating' => '1',
            'ratingCount' => (function_exists('obtenerReputacionGlobal') ? (string)obtenerReputacionGlobal()['cantidad'] : '156'),
            'reviewCount' => (function_exists('obtenerReputacionGlobal') ? (string)obtenerReputacionGlobal()['cantidad'] : '156')
        ],
        'author' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'url' => SITE_URL
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR CreativeWorkSeries Schema CON AGGREGATERATING PARA CALCULADORAS
// ============================================================
function generateCalculadoraRatingSchema(string $tipo = 'accidentes'): string {
    $name = ($tipo === 'despidos') 
        ? 'Calculadora de Indemnización por Despido' 
        : 'Calculadora de Indemnización por Accidente de Trabajo';
    $url = SITE_URL . ($tipo === 'despidos' ? 'calculadora-despidos' : 'calculadora-accidentes');
    $reputacion = function_exists('obtenerReputacionGlobal') ? obtenerReputacionGlobal() : ['promedio' => '4.9', 'cantidad' => 156];

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWorkSeries',
        'name' => $name,
        'url' => $url,
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (string)$reputacion['promedio'],
            'bestRating' => '5',
            'worstRating' => '1',
            'ratingCount' => (string)$reputacion['cantidad']
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR HowTo Schema PARA CALCULADORAS
// ============================================================
function generateHowToSchema(string $tipo = 'accidentes'): string {
    if ($tipo === 'despidos') {
        $steps = [
            ['name' => 'Ingresá tu sueldo', 'text' => 'Completá tu sueldo bruto mensual promedio.'],
            ['name' => 'Ingresá los años trabajados', 'text' => 'Indicá los años y meses que trabajaste en la empresa.'],
            ['name' => 'Seleccioná el tipo de despido', 'text' => 'Elegí si fue un despido sin causa, con causa o indirecto.'],
            ['name' => 'Calculá tu indemnización', 'text' => 'Hacé clic en Calcular para ver el resultado estimado.']
        ];
    } else {
        $steps = [
            ['name' => 'Ingresá tu sueldo', 'text' => 'Completá tu sueldo bruto mensual promedio.'],
            ['name' => 'Ingresá el porcentaje de incapacidad', 'text' => 'Indicá el porcentaje de incapacidad determinado por la SRT.'],
            ['name' => 'Ingresá tu edad', 'text' => 'Indicá tu edad al momento del accidente.'],
            ['name' => 'Seleccioná el lugar del hecho', 'text' => 'Elegí si fue en tu lugar de trabajo o in itinere.'],
            ['name' => 'Calculá tu indemnización', 'text' => 'Hacé clic en Calcular para ver el resultado estimado.']
        ];
    }

    $itemList = [];
    foreach ($steps as $i => $s) {
        $itemList[] = [
            '@type' => 'HowToStep',
            'position' => $i + 1,
            'name' => $s['name'],
            'text' => $s['text']
        ];
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        'name' => ($tipo === 'despidos') ? 'Cómo calcular tu indemnización por despido' : 'Cómo calcular tu indemnización por accidente',
        'description' => 'Pasos para calcular tu indemnización usando nuestra calculadora online.',
        'step' => $itemList
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR ItemList Schema PARA EL INDICE DEL BLOG (AEO / GEO)
// DECLARA LA COLECCION DE GUIAS COMO LISTA ORDENADA PARA MOTORES DE RESPUESTA.
// $items = lista de ['titulo' => string, 'url' => string absoluta].
// ============================================================
function generateBlogItemListSchema(array $items): string {
    if (empty($items)) {
        return '';
    }
    $lista = [];
    $pos = 1;
    foreach ($items as $it) {
        if (empty($it['titulo']) || empty($it['url'])) continue;
        $lista[] = [
            '@type' => 'ListItem',
            'position' => $pos,
            'name' => $it['titulo'],
            'url' => $it['url'],
        ];
        $pos++;
    }
    if (empty($lista)) {
        return '';
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => rtrim(SITE_URL, '/') . '/blog#collection',
        'name' => 'Guías laborales de DerechosART',
        'description' => 'Guías sobre accidentes de trabajo, reclamos a la ART, indemnizaciones y despidos.',
        'url' => rtrim(SITE_URL, '/') . '/blog',
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListOrder' => 'https://schema.org/ItemListOrderDescending',
            'numberOfItems' => count($lista),
            'itemListElement' => $lista,
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR Speakable Schema (PARA ASISTENTES DE VOZ)
// ============================================================
function generateSpeakableSchema(string $url, array $cssSelectors = []): string {    // NORMALIZAR A URL ABSOLUTA: LOS LLAMADORES PASAN BASE_URL O MetaCanonical, QUE SON RELATIVAS.
    if (strpos($url, 'http') !== 0) {
        $url = rtrim(SITE_URL, '/') . '/' . ltrim($url, '/');
    }
    $url = rtrim($url, '/');

    $defaultSelectors = [
        'h1',
        '.titulo-hero',
        '.articulo-lead',
        '.articulo-titulo'
    ];
    $selectors = !empty($cssSelectors) ? $cssSelectors : $defaultSelectors;

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => $url . '#speakable',
        'speakable' => [
            '@type' => 'SpeakableSpecification',
            'cssSelector' => $selectors
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR FAQ Schema PARA LA PAGINA QUE-HACER
// CUBRE LAS CONSULTAS "QUE HACER ANTE ACCIDENTE LABORAL" Y VARIANTES
// ============================================================
function generateQueHacerFAQSchema(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué hacer ante un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los pasos fundamentales son: 1) Realizar la denuncia del accidente a la ART, incluso si tu empleador no la hace. 2) Recibir atención médica integral cubierta al 100% por la ART dentro de las 72 horas hábiles. 3) Tras el alta, iniciar el reclamo por indemnización ante la Comisión Médica de la SRT. Lo ideal es contar con patrocinio letrado desde el inicio.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hago con un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Lo primero es denunciar el accidente a la ART por teléfono, mail o telegrama gratuito. La ART debe brindarte atención médica en un máximo de 72 horas hábiles y tiene 10 días hábiles para aceptar o rechazar el siniestro. Guardá toda la documentación y no firmes nada con la ART sin asesoramiento.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hacer si sufro un accidente de trabajo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Denunciá el hecho a la ART lo antes posible, aunque tu empleador no lo haga. Pedí atención médica inmediata y conservá los recibos, estudios y certificados. Si la ART te da el alta con secuelas, tenés derecho a reclamar una indemnización por incapacidad ante la SRT.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la ART no me da atención después del accidente?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La ART está obligada a brindarte atención médica en un plazo máximo de 72 horas hábiles. Si no lo hace o rechaza el siniestro, no es definitivo: podés impugnar el rechazo ante la Comisión Médica de la SRT para revertir la decisión con las pruebas correspondientes.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hacer si me dan el alta médica y sigo con dolor?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si recibís el alta pero continuás con secuelas o dolor, tenés 5 días hábiles para solicitar la reincorporación al tratamiento. Si la ART se niega, se debe intervenir ante la SRT. Además, si quedaron secuelas, podés reclamar la indemnización por incapacidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cómo cobro la indemnización por un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La indemnización se calcula según tu porcentaje de incapacidad, edad, sueldo y lugar del hecho. Es fundamental ir a la junta médica con un médico de parte para asegurar que el porcentaje sea real. Si pasaron 31 días desde el alta y la ART no te citó, podés iniciar el trámite directamente.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR HowTo Schema PARA LA PAGINA QUE-HACER
// ============================================================
function generateQueHacerHowToSchema(): string {
    $steps = [
        ['name' => 'Realizá la denuncia a la ART', 'text' => 'Denunciá el accidente por teléfono, mail o telegrama gratuito por Correo Argentino. La ART debe brindarte atención médica en un plazo máximo de 72 horas hábiles.'],
        ['name' => 'Cumplí el tratamiento y manejá el alta médica', 'text' => 'Si te dieron el alta pero seguís con dolores, tenés 5 días hábiles para pedir la reincorporación al tratamiento. Si la ART se niega, intervenimos ante la SRT.'],
        ['name' => 'Cobrá tu indemnización', 'text' => 'La ART tiene 30 días para citarte tras el alta. Andá a la junta médica con un médico de parte para asegurar el porcentaje de incapacidad real. Si pasaron 31 días y no te citaron, iniciamos nosotros el trámite.']
    ];

    $itemList = [];
    foreach ($steps as $i => $s) {
        $itemList[] = [
            '@type' => 'HowToStep',
            'position' => $i + 1,
            'name' => $s['name'],
            'text' => $s['text']
        ];
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        'name' => 'Qué hacer ante un accidente laboral',
        'description' => 'Guía paso a paso sobre cómo actuar tras un accidente laboral para proteger tus derechos y asegurar tu indemnización.',
        'step' => $itemList
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR FAQPage Schema PARA LA PAGINA CUAL ES MI ART
// PREGUNTAS PROPIAS DE LA PAGINA (IDENTIFICAR/CONSULTAR LA ART),
// SIN DUPLICAR LAS DEL HUB /preguntas-frecuentes
// ============================================================
function generateCualEsMiArtFAQSchema(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Puedo consultar cuál es mi ART solo con el DNI?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El buscador oficial de la SRT pide el CUIL del trabajador o el CUIT del empleador. El DNI por sí solo no alcanza: si únicamente tenés el DNI, primero averiguá tu CUIL (por ejemplo, desde Mi ANSES) y con ese número hacés la consulta.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hago si el buscador dice que no tengo ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si el sistema no te muestra una ART vigente, puede ser que tu empleador no te haya declarado o no tenga la cobertura al día. Ante un accidente en esa situación, la Ley 24.557 pone la responsabilidad en cabeza del empleador, que debe responder con su propio patrimonio. Te conviene consultar con un abogado para analizar tu caso.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo elegir o cambiar la ART que tengo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La ART la contrata el empleador, no el trabajador. Vos podés consultar con tu CUIL qué ART te corresponde, pero la elección o el cambio de aseguradora es una decisión del empleador.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿A qué teléfono denuncio un accidente si no sé cuál es mi ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Primero averiguá tu ART con el buscador de la SRT y usá el 0800 de denuncia de siniestros de esa aseguradora. En esta página tenés los teléfonos de las principales ART. Si tu empleador no hace la denuncia, podés hacerla vos directamente a la ART.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La consulta de cuál es mi ART tiene costo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El buscador de la Superintendencia de Riesgos del Trabajo (SRT) es oficial, gratuito y no requiere intermediarios. Solo necesitás tu CUIL o el CUIT del empleador.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR HowTo Schema PARA LA PAGINA CUAL ES MI ART
// ============================================================
function generateCualEsMiArtHowToSchema(): string {
    $steps = [
        ['name' => 'Tené a mano tu CUIL', 'text' => 'El buscador oficial pide el CUIL del trabajador (sin puntos ni guiones) o el CUIT del empleador. Si no recordás tu CUIL, averigualo en Mi ANSES.'],
        ['name' => 'Entrá al buscador de la SRT', 'text' => 'Ingresá al sitio de la Superintendencia de Riesgos del Trabajo y abrí la sección Cuál es mi ART.'],
        ['name' => 'Cargá el CUIL y consultá', 'text' => 'Escribí tu CUIL (o el CUIT del empleador) y presioná Buscar. El sistema te muestra la ART asignada.'],
        ['name' => 'Anotá tu ART y sus teléfonos', 'text' => 'Guardá el nombre de tu ART y su 0800 de denuncia de siniestros (los tenés en la tabla de esta página) por si sufrís un accidente.']
    ];

    $itemList = [];
    foreach ($steps as $i => $s) {
        $itemList[] = [
            '@type' => 'HowToStep',
            'position' => $i + 1,
            'name' => $s['name'],
            'text' => $s['text']
        ];
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        'name' => 'Cómo saber cuál es mi ART',
        'description' => 'Guía paso a paso para consultar cuál es tu ART en el buscador oficial de la SRT.',
        'step' => $itemList
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR FAQPAGE SCHEMA DEL POST TELEGRAMA LABORAL Y COMUNICACIONES
// LAS PREGUNTAS COINCIDEN CON LAS FAQ VISIBLES EN LA VISTA
// ============================================================
function generateBlogFAQSchemaTelegramaLaboral(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Conviene dejar constancia antes de que me despidan?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Puede ser útil si existe un problema que necesitás documentar, pero no es un requisito universal ni toda situación requiere el mismo canal. Consultá antes de enviar una intimación para definir el objetivo, el destinatario y sus efectos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hago si me despiden durante una licencia médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Guardá la notificación y comprobantes de la licencia. El artículo 213 de la LCT regula licencias por accidentes o enfermedades inculpables; no se aplica automáticamente a una ILT por contingencia laboral. Revisá el régimen con asesoramiento.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si el empleador no me reincorpora tras el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Conservá el alta, las restricciones médicas y los registros de tus comunicaciones. La asignación de tareas compatibles y las consecuencias de una negativa dependen del régimen aplicable; el artículo 212 de la LCT no genera automáticamente una indemnización para toda contingencia laboral.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuándo se considera abandono del trabajo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 244 de la LCT exige una intimación fehaciente previa para reintegrarse y un plazo acorde a las modalidades del caso. Si recibís una intimación, revisá la fecha, la licencia o restricciones vigentes y la prueba de tus avisos; no ignores la notificación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART tiene un plazo único de 10 días más otros 10 para responder?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No afirmamos ese plazo como regla general sin identificar el trámite y verificar la normativa actual. El silencio o la demora no equivalen automáticamente a aceptar el siniestro. Revisá el procedimiento vigente en la SRT y consultá cuál es la vía aplicable.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Necesito asesoramiento antes de enviar una comunicación?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es recomendable que una abogada revise el documento recibido, los hechos y la respuesta que querés dar. Además, ante las Comisiones Médicas el patrocinio letrado es obligatorio conforme a la Ley 27.348; sus honorarios y gastos se rigen por esa norma y sus excepciones.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR FAQPage Schema DEL POST DE ILT (INCAPACIDAD LABORAL TEMPORARIA)
// LAS PREGUNTAS TIENEN QUE COINCIDIR CON LAS FAQ VISIBLES EN LA VISTA.
// ============================================================
function generateBlogFAQSchemaILT(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo puede durar la ILT?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No tiene una duración fija: depende de tu recuperación y de la evaluación médica. La ley pone un tope de dos (2) años desde la primera manifestación invalidante, y la ILT también cesa antes si recibís el alta médica o si se declara una incapacidad permanente. Si recaés por el mismo accidente, los períodos se suman hasta ese tope.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto cobro durante la ILT: el 70% o el 100%?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El 100% de tu remuneración, equivalente a tu ingreso habitual (artículo 13 de la Ley 24.557). El 70% corresponde a otros supuestos, como la incapacidad permanente en su etapa provisional (artículos 14 y 15), no a la ILT. Si te están pagando menos que tu ingreso, podés reclamar la diferencia.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Quién me paga los primeros días de la ILT?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los primeros 10 días los asume el empleador. Desde el día 11 los paga la ART y así sigue hasta el alta o el cese de la ILT. Las prestaciones médicas las cubre la ART desde el primer momento.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la ART me da el alta y sigo con dolor?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si no estás de acuerdo con el alta, podés plantear la divergencia del alta ante la Comisión Médica Jurisdiccional, dentro de un plazo breve desde la notificación. No dejes pasar los días.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ILT es lo mismo que la indemnización?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. La ILT es la prestación que cobrás mientras estás de baja. La indemnización se paga cuando, terminado el tratamiento, te queda una incapacidad permanente. Son etapas distintas: primero la ILT y, si quedan secuelas, después la indemnización por el porcentaje de incapacidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo seguir cobrando la ILT mientras tramito un juicio?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Son trámites independientes: mientras dure la incapacidad temporaria, la ART tiene que seguir pagando la prestación, sin que el juicio por incapacidad permanente lo interrumpa.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR FAQPage Schema DEL POST DE ACCIDENTE IN ITINERE
// LAS PREGUNTAS TIENEN QUE COINCIDIR CON LAS FAQ VISIBLES EN LA VISTA.
// ============================================================
function generateBlogFAQSchemaInItinere(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué cubre la ART en un accidente in itinere?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Las mismas prestaciones que en cualquier accidente laboral: atención médica, estudios, medicamentos, rehabilitación y traslados; la prestación dineraria por la baja (ILT, el 100% de tu ingreso base); la indemnización si queda una incapacidad permanente; y las prestaciones por fallecimiento si correspondieran.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para denunciar un accidente in itinere?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Denuncialo de inmediato: avisale a tu empleador y a la ART cuanto antes y quedate con la constancia. Para las prestaciones de la LRT, el artículo 44 establece dos años desde que la prestación debió abonarse o prestarse y, en todo caso, desde el cese de la relación laboral. El cómputo y los plazos de otros trámites requieren revisar el reclamo concreto.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Me corresponde el 20% adicional en un accidente in itinere?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El adicional de pago único del 20% (artículo 3 de la Ley 26.773) está previsto para los daños ocurridos en el lugar de trabajo o a disposición del empleador, y la Corte Suprema lo excluyó expresamente para los in itinere. Igual sí te corresponden las prestaciones médicas, la ILT y la indemnización por incapacidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hago si la ART rechaza el accidente in itinere?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Pedí el rechazo por escrito y verificá el trámite que corresponde ante la Comisión Médica de tu jurisdicción. Si la ART no responde o no brinda atención, consultá el procedimiento vigente para el silencio; no uses un plazo de otro trámite sin confirmar que aplica.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo denunciar si mi empleador no hace la denuncia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Si tu empleador no denuncia el accidente, podés hacerlo vos directamente ante la ART (por teléfono, en la sede o a través del prestador médico). Dejá constancia por escrito de que le avisaste apenas ocurrió y quedate con la copia. Cualquier persona que haya tomado conocimiento del hecho también puede denunciarlo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pruebas conviene reunir el mismo día del accidente?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Guardá la constancia de la denuncia con el número de siniestro de la ART, fotos del lugar y de tus lesiones, el parte policial o de la guardia médica, los datos de testigos y los comprobantes del viaje (boleto, SUBE, combustible o peaje). Cuanto antes reúnas esa prueba, más fácil es demostrar que ibas o volvías del trabajo por tu recorrido habitual.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar si el accidente in itinere lo causó otra persona?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Puede analizarse un reclamo contra el tercero responsable además del trámite de la ART, pero no se deben sumar automáticamente reparaciones completas. Los artículos 4 y 5 de la Ley 26.773 regulan la opción entre sistemas y aclaran que ciertas prestaciones de la LRT no implican por sí solas haber elegido la vía civil. Consultá antes de iniciar una acción para revisar la notificación y los créditos aplicables.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: GENERAR ItemList Schema CON FAQs PARA EL BLOG
// ============================================================
function generateBlogFAQSchemaMitosART(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Me cubre la ART si el accidente ocurrió yendo o volviendo del trabajo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La Ley 24.557 contempla el trayecto entre el domicilio y el trabajo, con las condiciones y excepciones de su artículo 6, apartado 1. La ART puede revisar las circunstancias y la prueba del recorrido.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo cuestionar el rechazo de la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, el rechazo puede cuestionarse por el procedimiento aplicable. La Ley 27.348 y la normativa SRT vigente determinan las vías y la prueba; verificá la notificación, la jurisdicción y los plazos antes de actuar.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Firmar el alta médica impide revisar el caso?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No necesariamente. El efecto depende del contenido del documento y de si se trata de una constancia de recepción, una conformidad, una liquidación o un acuerdo homologado. Conservá una copia y revisá su alcance antes de aceptar sus efectos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Una lesión o enfermedad previa excluye siempre la cobertura?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No automáticamente. La Ley 24.557 contempla una exclusión para incapacidades preexistentes acreditadas mediante el examen preocupacional en las condiciones legales; la causalidad y las secuelas atribuibles al trabajo deben revisarse con la historia clínica y la prueba.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Pierdo el reclamo ante la ART si me despiden?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El despido posterior no elimina automáticamente un reclamo por una contingencia laboral ocurrida durante la cobertura. Hay que determinar cuándo ocurrió el hecho, qué ART debía responder y qué prestación se reclama.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Quién paga al abogado que me patrocina ante la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La Ley 27.348 establece que los honorarios y gastos de esa instancia están a cargo de la ART, salvo la excepción legal para trabajadores no registrados cuyo empleador se encuentre en el supuesto del artículo 28, apartado 1, de la Ley 24.557. La etapa judicial se rige por las normas locales y el acuerdo profesional correspondiente.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaEnfermedadProfesional(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Si mi enfermedad no figura en el Decreto 658/96, ¿no me corresponde nada?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No necesariamente. Si lográs acreditar el nexo causal entre tu enfermedad y las tareas realizadas, puede corresponder el reconocimiento. La clave es la relación con el trabajo y la prueba del caso.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es el nexo causal para una enfermedad profesional?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es la relación entre tu dolencia y las condiciones a las que estuviste expuesto en tu trabajo. Hay que vincular agente nocivo, tarea y diagnóstico con elementos probatorios.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar aunque la ART ya me rechazó verbalmente?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Pedí la negativa por escrito, reuní la documentación y evaluá el reclamo ante las Comisiones Médicas o por la vía que corresponda a tu caso. Un rechazo verbal no cierra todos los caminos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Sirve una descripción de tareas para acreditar el nexo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Puede ser una prueba útil. Detallá qué hacías, con qué elementos, cómo eran las posturas, el tiempo de exposición y la frecuencia.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART tiene que atenderme aunque diga que no figura en el listado?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Pedí que la decisión y sus fundamentos queden por escrito. Si la ART rechaza la contingencia, reuní los antecedentes y consultá la vía de revisión aplicable; no des por cerrado el reclamo sin revisar el procedimiento.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tiene la ART para responder si una enfermedad no figura en el listado?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No conviene repetir como regla general un plazo de 10 días hábiles más otros 10 sin confirmar que corresponde a este trámite y que sigue vigente. La respuesta depende de la contingencia, la notificación y el procedimiento aplicable; los plazos del trámite ante la Comisión Médica no son automáticamente el plazo de respuesta de la ART. Pedí la decisión por escrito y consultá la normativa vigente y los canales oficiales de la SRT.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaAltaReincorporacion(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Si me dan el alta, ¿el empleador me tiene que reincorporar obligatoriamente?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No siempre de forma automática. Depende de si quedaste en relación laboral, si hay puesto disponible y acorde a tu aptitud. Si hay despido tras el alta, hay que evaluar si es válido.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar si mi empleador no me reincorpora tras el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. En muchos casos puede tratarse de un despido. Es importante tener constancia de la negativa y asesorarte cuanto antes.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hago si sigo con dolor y me dan el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Podés impugnar el alta ante la Comisión Médica. No firmes el alta sin entenderla y, si seguís con síntomas, solicitá una evaluación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Me pueden despedir por haber tenido un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El despido por el hecho de haber sufrido un accidente puede ser discriminatorio. Hay que analizar el caso concreto para ver si corresponde agravar la indemnización.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Tengo que volver al mismo puesto?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No necesariamente. El artículo 212 de la LCT contempla tareas compatibles sin disminución de remuneración en el supuesto regulado por esa norma; si se trata de una contingencia cubierta por la LRT, su aplicación y las consecuencias de que no haya tareas deben revisarse según el encuadre concreto. No implica una indemnización automática.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si el empleador dice que no tiene tareas compatibles?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Hay que determinar si efectivamente no puede asignarlas, por qué motivo y qué restricciones médicas están acreditadas. El artículo 212 de la LCT prevé consecuencias distintas según el empleador no pueda asignar tareas por una causa no imputable o pueda hacerlo y no lo haga; su aplicación a un accidente laboral debe analizarse junto con la LRT y los hechos del caso.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaHonorariosAbogado(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto cobra un abogado por un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No hay un monto único para todas las etapas. Ante la Comisión Médica, el patrocinio es obligatorio y los honorarios y gastos están a cargo de la ART, salvo la excepción legal. En la vía judicial pueden regir normas arancelarias y procesales locales.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Tengo que pagar para que me asesoren?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La consulta inicial y otras gestiones privadas pueden tener condiciones distintas según el profesional. En el procedimiento ante la Comisión Médica, la Ley 27.348 pone los honorarios y gastos a cargo de la ART, con una excepción legal. Preguntá por escrito qué incluye cualquier servicio fuera de esa instancia.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es la cuota litis?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es un acuerdo de honorarios vinculado al resultado. El artículo 2 de la Ley 27.348 prohíbe ese pacto en los procesos judiciales comprendidos en su Título I. Antes de aceptar cualquier modalidad, verificá qué etapa cubre y si está permitida por las reglas aplicables.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo contratar abogado si ya inicié el reclamo solo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Podés consultar a un abogado aunque el trámite ya haya empezado. La oportunidad y la forma de incorporarlo dependen del estado del expediente; en Comisión Médica el patrocinio letrado es obligatorio y la prueba debe revisarse desde la primera presentación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Quién paga al abogado que me patrocina ante la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 1 de la Ley 27.348 pone los honorarios y gastos de esa instancia a cargo de la ART, excepto para trabajadores no registrados cuyo empleador se encuentre en el supuesto del artículo 28, apartado 1, de la Ley 24.557. La regla no define automáticamente el costo de una etapa judicial posterior.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cómo elegir un abogado para mi reclamo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Preguntá quién llevará el expediente, qué experiencia tiene en reclamos por riesgos del trabajo, qué etapas incluye el servicio, cómo se informarán los avances y qué honorarios o gastos podrían corresponder fuera de la Comisión Médica. Pedí que las condiciones queden claras por escrito antes de contratar.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaDespidoLicencia(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Es legal que te despidan estando de licencia por ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El régimen general no garantiza el puesto de por vida, pero el empleador debe abonar los rubros que correspondan. Si el despido se relaciona con el accidente o sus secuelas, puede analizarse discriminación y el agravante del artículo 245 bis de la LCT.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿El despido durante una licencia por accidente siempre genera un pago extra?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El artículo 213 de la LCT regula licencias por accidentes o enfermedades inculpables y no se aplica automáticamente a una ILT de la ART. Además de los rubros de un despido, puede analizarse discriminación si hay indicios suficientes; el encuadre depende de los hechos y de la prueba.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo cobrar la indemnización del despido y la de la ART a la vez?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Son reclamos distintos: la indemnización por despido se analiza frente al empleador conforme a la LCT y las prestaciones por el accidente conforme a la Ley 24.557. La procedencia de cada rubro depende de sus requisitos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto dura la licencia por accidente de trabajo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La duración depende de la evolución y de las causas legales de cese de la ILT, como el alta, la declaración de incapacidad permanente, el plazo máximo legal o el fallecimiento. No es un plazo fijo que pueda establecerse de antemano.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Y si me despidieron en el período de prueba?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El período de prueba permite rescindir el contrato bajo sus reglas, pero no habilita a discriminar. Conservá la prueba y consultá si el despido estuvo vinculado con el accidente o sus secuelas.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué tengo que hacer primero si me despidieron estando de baja?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Conservá la notificación del despido, los certificados y las constancias de la ART, no firmes renuncias o acuerdos sin asesorarte y consultá cuanto antes. El plazo depende del reclamo y de sus circunstancias.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}



function generateBlogFAQSchemaMeObliganARenunciarDespidoIndirecto(): string {
    $faq = [
        ['q' => '¿Qué hago si me piden que renuncie?', 'a' => 'No firmes ni mandes ninguna renuncia. Guardá las pruebas de las presiones y consultá con un abogado laboral antes de decidir. La renuncia es un acto voluntario y puede hacerte perder la indemnización por despido.'],
        ['q' => '¿Qué es el despido indirecto?', 'a' => 'Es cuando el trabajador se considera despedido porque el empleador incumplió gravemente sus obligaciones, por ejemplo no pagarle el sueldo o no registrarlo. Se funda en una injuria grave (arts. 242 y 263 de la LCT) y, si se acredita, da derecho a las indemnizaciones del despido sin causa.'],
        ['q' => '¿Tengo que intimar antes de darme por despedido?', 'a' => 'En general conviene intimar por escrito al empleador para que cumpla, dejando constancia, antes de darte por despedido. Los plazos y la forma dependen del incumplimiento, por eso conviene que un abogado revise el caso antes de enviar el telegrama.'],
        ['q' => '¿Cuánto tiempo tengo para darme por despedido?', 'a' => 'No conviene esperar meses: hay que actuar en un plazo razonable desde que se produjo la injuria. Consultá apenas empiece el problema.'],
        ['q' => '¿Puedo reclamar si ya firmé la renuncia?', 'a' => 'Depende de cómo se firmó y de las pruebas de la presión sufrida. Es más difícil, pero no siempre imposible. Consultá cuanto antes y llevá todo lo que firmaste.'],
    ];

    $mainEntity = [];
    foreach ($faq as $item) {
        $mainEntity[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity,
    ];

    return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}
function generateBlogFAQSchema(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para denunciar un accidente laboral a la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No hay un plazo fijo para el trabajador, pero lo ideal es hacerlo el mismo día o al día siguiente. Cuanto antes avises, más fácil es demostrar que el accidente ocurrió mientras trabajabas.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar si ya me dieron el alta médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. El alta no cierra tu derecho a reclamar. Si quedaron secuelas, la ART tiene que evaluar tu incapacidad y pagarte la indemnización que corresponda, aunque ya hayas vuelto a trabajar.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la ART rechaza mi accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No lo aceptes como definitivo. Un rechazo se puede cuestionar ante la Comisión Médica y otras instancias de la SRT. Lo importante es actuar rápido y tener documentación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tarda una indemnización por accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Depende de cada caso: el tipo de lesión, cuánto dura el tratamiento, cuándo te dan el alta y cuándo la ART avanza con la evaluación de incapacidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Un accidente in itinere tiene los mismos derechos que uno laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Si te accidentaste yendo o volviendo del trabajo por el recorrido de siempre, tenés derecho a atención médica completa y a la indemnización si quedaron secuelas.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaRechazo(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Si la ART rechazó mi accidente laboral, puedo igual reclamar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. El rechazo de la ART no es una resolución definitiva ni cierra tus derechos. Podés impugnar ese rechazo iniciando el trámite de Determinación de la Incapacidad ante la Comisión Médica Jurisdiccional. Si la Comisión confirma que el accidente existió y generó incapacidad, la ART queda obligada a dar cobertura y pagar la indemnización correspondiente.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART tiene plazo para rechazar un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. La Ley 24.557 establece que la ART tiene 10 días hábiles desde que recibe la denuncia para rechazar o aceptar la cobertura. Si no responde en ese plazo, el silencio se interpreta como aceptación tácita del accidente. Un rechazo emitido fuera de ese plazo puede cuestionarse legalmente.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para impugnar el rechazo de la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El plazo de prescripción es de 2 años contados desde la fecha del accidente o desde que el derecho pudo ser exigido, conforme al artículo 44 de la Ley 24.557. Sin embargo, actuar lo antes posible es siempre más conveniente: mientras más tiempo pasa, más difícil resulta reunir pruebas y testigos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué argumentos usa la ART para rechazar un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los argumentos más comunes son: que el accidente no ocurrió en ocasión del trabajo, que no existe nexo causal entre el hecho y la lesión, que la lesión era preexistente, que la enfermedad profesional no figura en el listado oficial, o que el trabajador alteró el trayecto habitual (casos in itinere).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si me rechazaron un accidente camino al trabajo o de regreso?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los accidentes in itinere —los que ocurren entre el domicilio y el trabajo, o viceversa— también están cubiertos por la ART bajo la Ley 24.557. Si te rechazaron alegando que alteraste el trayecto habitual, ese rechazo puede impugnarse ante la Comisión Médica igual que cualquier otro rechazo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Necesito un abogado para impugnar el rechazo de la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, es obligatorio contar con patrocinio letrado para iniciar el trámite ante la Comisión Médica por rechazo de la contingencia. La ART siempre llega con su equipo de abogados y médicos especializados; tener representación letrada especializada marca una diferencia clave en el resultado del caso.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaPeriodoDePruebaDespido(): string {
    $faq = [
        ['q' => '¿Puedo reclamar si me despidieron en período de prueba?', 'a' => 'Sí. Aunque no corresponda la indemnización por antigüedad, podés reclamar días trabajados, SAC y vacaciones proporcionales. Si no estabas registrado desde el primer día, el período de prueba no vale y el despido se puede reclamar como despido sin causa (art. 92 bis, LCT).'],
        ['q' => '¿Cuánto dura el período de prueba en Argentina?', 'a' => 'Seis meses en el contrato por tiempo indeterminado. Los convenios colectivos pueden ampliarlo hasta 8 meses en empresas de 6 a 100 trabajadores y hasta 1 año en empresas de hasta 5 trabajadores (art. 92 bis, LCT).'],
        ['q' => '¿Me tienen que dar preaviso si me despiden en período de prueba?', 'a' => 'El art. 92 bis de la LCT permite extinguir la relación durante la prueba sin expresión de causa y sin indemnización con motivo de la extinción. Cómo se aplica en tu caso concreto también depende de tu convenio y de la documentación laboral, por eso conviene revisar la liquidación antes de firmar.'],
        ['q' => '¿Pueden usarme el período de prueba más de una vez?', 'a' => 'No. El empleador no puede contratar a la misma persona más de una vez usando el período de prueba. Si lo hace, se considera que renunció a él (art. 92 bis, LCT).'],
        ['q' => '¿Qué pasa si me despiden estando de baja por un accidente en período de prueba?', 'a' => 'La ART debe cubrirte igual desde el primer día. Un despido durante una licencia por accidente tiene consecuencias particulares, por eso conviene consultar antes de firmar o aceptar nada.'],
    ];
    $mainEntity = [];
    foreach ($faq as $item) {
        $mainEntity[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

function generateBlogFAQSchemaDespidoEnfermedadInculpable(): string {
    $faq = [
        ['q' => '¿Pueden despedirme mientras estoy de licencia por enfermedad?', 'a' => 'Pueden hacerlo, pero tiene consecuencias. Si te despiden durante el plazo de licencia paga por enfermedad inculpable, el empleador debe pagar las indemnizaciones por despido sin causa y además los salarios que faltaban hasta el vencimiento de ese plazo o hasta tu alta médica, lo que ocurra primero (art. 213, LCT).'],
        ['q' => '¿Cuánto tiempo me tienen que pagar si estoy enfermo?', 'a' => 'Depende de tu antigüedad y de tus cargas de familia: 3 meses si tenés menos de 5 años de antigüedad y 6 meses si tenés más de 5 años; con cargas de familia, 6 y 12 meses respectivamente (art. 208, LCT). Si tu antigüedad es justo de 5 años, conviene revisar el cómputo concreto.'],
        ['q' => '¿Qué es la reserva del puesto?', 'a' => 'Es la obligación del empleador de conservarte el puesto durante un año después de vencido el plazo de licencia paga, sin pagarte sueldo (art. 211, LCT). Vencido ese año, la relación subsiste hasta que alguna de las partes notifique la rescisión.'],
        ['q' => '¿Mi despido por enfermedad puede ser discriminatorio?', 'a' => 'Puede serlo si el motivo real fue tu enfermedad o una condición de salud vinculada a un motivo protegido. En ese caso se puede reclamar por discriminación (Ley 23.592 y, según el caso, art. 245 bis LCT). Hay que reunir pruebas y no hay un resultado automático.'],
        ['q' => '¿Y si mi enfermedad se originó en el trabajo?', 'a' => 'Entonces aplica el régimen de riesgos del trabajo (ART), no el de enfermedad inculpable. Tenés derecho a cobertura médica y prestaciones según corresponda.'],
    ];
    $mainEntity = [];
    foreach ($faq as $item) {
        $mainEntity[] = [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

function generateBlogFAQSchemaComision(string $sede = 'neuquen'): string {
    $datos = datosComisionesMedicasBlog();
    if (!isset($datos[$sede])) {
        $sede = 'neuquen';
    }
    $comision = $datos[$sede];

    $preguntas = [
        [
            'name' => $comision['q1'],
            'text' => $comision['a1']
        ],
        [
            'name' => '¿Qué pasa si no estoy de acuerdo con el porcentaje de incapacidad?',
            'text' => 'Podés presentar la divergencia dentro de los 5 días hábiles desde la notificación (Resolución SRT 5/2026) y, si no se resuelve, el caso sigue en ' . $comision['justicia']
        ],
        [
            'name' => '¿Cuánto voy a cobrar de indemnización?',
            'text' => 'Depende de tu edad, tu sueldo y el porcentaje de incapacidad que te asignen: no hay un monto fijo. Usá la calculadora para tener una referencia o consultanos directamente.'
        ]
    ];

    $mainEntity = array_map(function($p) {
        return [
            '@type' => 'Question',
            'name' => $p['name'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $p['text']
            ]
        ];
    }, $preguntas);

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaBaremo
 * FAQ SPECIFICO DEL POST DEL BAREBO LABORAL 2026.
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaBaremo(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué es el Baremo Laboral 2026?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es la tabla oficial, aprobada como Anexo del Decreto 549/2025, que usan las Comisiones Médicas de la SRT y los juzgados laborales para asignar un porcentaje de incapacidad a cada tipo de lesión o enfermedad profesional. Entró en vigencia obligatoria el 1° de febrero de 2026 y reemplazó a la tabla que regía desde 1996.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto vale una hernia de disco en el nuevo baremo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El anexo asigna un valor fijo de 5% a la hernia de disco operada. Si además hay una limitación funcional objetivada (por goniometría) o una secuela discal-ligamentaria distinta, esos porcentajes se ponderan de manera adicional según las tablas correspondientes.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué diferencia hay entre ILPP, ILPT y Gran Invalidez?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La ILPP se da cuando el porcentaje de incapacidad es menor al 66% y da derecho a una indemnización de pago único. La ILPT se configura cuando la propia tabla clasifica la lesión como Total y el porcentaje alcanza o supera el 66%. Si la tabla clasifica tu lesión como Parcial, el porcentaje nunca puede llegar a 66% solo por el efecto de los factores de ponderación: queda topado en 65,99%. La Gran Invalidez se suma cuando, además de una ILPT, la persona necesita asistencia de otra persona para su vida diaria.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cómo se calculan los factores de ponderación por edad y actividad?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se suman dos valores fijos: uno según la dificultad que la secuela genera para tus tareas habituales (5%, 10% o 20%) y otro según tu edad (5%, 4%, 3% o 2%, siendo más alto cuanto más joven sos). La suma de ambos se aplica como un incremento porcentual sobre el valor de la lesión, no se suma en puntos directos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART puede asignarme un porcentaje más bajo que el que marca el baremo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No debería, pero es una práctica frecuente para reducir el costo de la indemnización. Si el dictamen no respeta los parámetros del Decreto 549/2025 para tu lesión, podés impugnarlo e iniciar el trámite de revisión ante la Comisión Médica.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Necesito un abogado para que me revisen el porcentaje que me dio la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Para impugnar un porcentaje ante la Comisión Médica, el patrocinio letrado es obligatorio por ley. Además, la ART siempre concurre con equipos médicos y legales propios; ir acompañado de un abogado laboralista y un perito de parte es la forma de asegurarte una valoración justa.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para reclamar si no estoy de acuerdo con mi porcentaje?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El plazo general de prescripción es de 2 años desde el accidente o desde que el derecho pudo ejercerse, según el artículo 44 de la Ley 24.557. Cuanto antes actúes, más fácil es reunir la prueba médica que respalda tu reclamo.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaAltaDolor
 * FAQ SPECIFICO DEL POST DE ALTA DE LA ART CON DOLOR.
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaAltaDolor(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Puedo cambiar de médico si no estoy de acuerdo con el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, absolutamente. Si los médicos prestadores de la ART minimizan tus síntomas o se niegan a revisarte adecuadamente, podés acudir a médicos especialistas de forma particular o a través de la cobertura de tu Obra Social. Los informes médicos detallados, las órdenes de reposo y los estudios de diagnóstico por imágenes que obtengas por fuera de la ART constituyen la prueba documental de mayor peso para desarticular los informes sesgados de la aseguradora cuando te presentes ante la Superintendencia de Riesgos del Trabajo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si mi empleador me exige volver a trabajar pero no puedo moverme del dolor?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Desde el momento en que la ART emite el alta, para el sistema laboral estás apto; por ende, si no te presentás a trabajar, corrés el riesgo de que el empleador compute las ausencias como abandono de trabajo. Para proteger tu puesto mientras tramitás la divergencia ante la SRT, debés presentarle a tu empleador un certificado médico de un profesional particular o de tu Obra Social que indique que tenés una inaptitud física temporal y que requerís días de reposo, encuadrando la situación bajo las licencias por enfermedad inculpable (Artículo 208 de la Ley de Contrato de Trabajo N° 20.744).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Necesito un abogado para iniciar la divergencia en el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Para la presentación administrativa inicial de los primeros 5 días hábiles, la normativa de la SRT no exige de manera obligatoria el patrocinio de un letrado. Sin embargo, en la práctica contar con un estudio jurídico especializado en derecho laboral y accidentes desde el minuto uno es sumamente recomendable, porque la junta médica es una instancia técnica compleja donde los médicos de la ART intentarán minimizar tus secuelas para pagar de menos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tengo de plazo para presentar la divergencia en el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El plazo es de 5 días hábiles desde la notificación del alta (Resolución SRT 5/2026). Si dejás pasar ese plazo sin presentarte, la ART puede considerar el alta firme y cortar las prestaciones. Aun así, pasado ese plazo seguís pudiendo reclamar la determinación de tu incapacidad ante la Comisión Médica.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la Comisión Médica acepta mi divergencia en el alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si la Comisión Médica admite tu divergencia, el alta queda sin efecto: la ART debe restablecer el pago de las prestaciones y continuar con el tratamiento hasta el alta definitiva. Mientras tanto, conviene acompañar el trámite con certificados médicos propios para justificar las ausencias ante tu empleador (Artículo 208 de la Ley de Contrato de Trabajo N° 20.744).'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaLumbalgia
 * FAQ SPECIFICO DEL POST "CUANTO PAGA LA ART POR LUMBALGIA".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaLumbalgia(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿La lumbalgia por esfuerzo laboral es una enfermedad profesional?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, en los casos típicos. La lumbalgia crónica post esfuerzo está reconocida como enfermedad profesional desde el Decreto 49/2014, para tareas que requieren levantar, empujar o movilizar pesos, así como trabajo físico intenso o posturas forzadas. Con el diagnóstico y la descripción de tus tareas, el reclamo tiene fundamento.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto me dan por una lumbalgia en el baremo actual?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La lumbalgia no tiene un porcentaje fijo en el baremo: se valora según la secuela que te quede objetivada, como una limitación funcional de la columna medida con goniometría o un compromiso radicular. Por eso los dictámenes pueden ir de unos pocos puntos hasta porcentajes mayores, y lo que define el caso son tus estudios y cómo te evalúen.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART me paga el tratamiento de la lumbalgia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, si el cuadro tiene origen laboral: consultas con especialistas, kinesiología, estudios (RMN, radiografías), medicamentos y rehabilitación. La cobertura médica no se descuenta de la indemnización por incapacidad, son prestaciones independientes.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la ART dice que mi lumbalgia es "degenerativa"?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es el rechazo más común y la mayoría de las veces se desmonta. Si la lumbalgia no figuraba en tu examen preocupacional y apareció con las tareas de esfuerzo, el argumento de lo "degenerativo" se discute ante la Comisión Médica presentando el diagnóstico y la descripción del puesto. No te conformes con la primera negativa.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuántos puntos me pueden dar por lumbalgia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Depende del cuadro: una lumbalgia con limitación funcional leve puede rondar el 5%, y casos más serios con compromiso de columna llegar a porcentajes mayores. Lo importante es que el porcentaje sea producto de estudios objetivos (goniometría, RMN) y no solo de la palabra del médico de la ART.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaTendinitisHombro
 * FAQ SPECIFICO DEL POST "CUANTO PAGA LA ART POR TENDINITIS DE HOMBRO".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaTendinitisHombro(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿La tendinitis de hombro por esfuerzo laboral es una enfermedad profesional?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Puede serlo. Si trabajás con movimientos repetitivos, cargas sobre el hombro o posturas forzadas del brazo y desarrollaste una tendinitis o una lesión del manguito rotador, puede encuadrar como enfermedad profesional. Como la ART suele rechazar estos cuadros, muchas veces el origen laboral se acredita ante la Comisión Médica o en la Justicia.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto me dan por una tendinitis de hombro en el baremo actual?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La tendinitis no tiene un porcentaje fijo: se valora según la secuela que te quede objetivada, sobre todo la limitación funcional del hombro medida con goniometría, que puede ir del 0% al 35%. Por eso lo que define el caso son tus estudios y cómo te evalúen, no el nombre del diagnóstico.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART me paga el tratamiento de la tendinitis?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, mientras el cuadro tenga origen laboral. La ART debe cubrir las consultas, los estudios por imágenes, la kinesiología, los medicamentos y la cirugía si está indicada. La cobertura médica no se descuenta de la indemnización.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la ART dice que mi tendinitis es "degenerativa"?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Ese es el rechazo más común en lesiones de hombro. Si tu trabajo agravó o generó la lesión, el cuadro puede ser indemnizable igual. Ese origen se discute con tus estudios médicos y, si la ART mantiene la negativa, ante la Comisión Médica.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuántos puntos me pueden dar por una rotura del manguito rotador?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se mide por la limitación funcional del hombro: cuanto más movimientos perdiste y en mayor grado, mayor es el porcentaje, que va del 0% al 35%. La rotura del manguito rotador no tiene un valor fijo como la hernia operada, así que la goniometría y los estudios son la prueba clave para no quedar por debajo de lo que te corresponde.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaMeniscos
 * FAQ SPECIFICO DEL POST "CUANTO PAGA LA ART POR MENISCOS".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaMeniscos(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto paga la ART por una meniscectomía?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La meniscectomía (operación del menisco) tiene un valor fijo del 4% en el Baremo vigente (Decreto 549/2025). Con el piso de la Res. SRT 39/2026, eso representa un mínimo de $4.574.164, que sube a $5.488.997 si el caso fue en el trabajo por el +20%.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La lesión de menisco sin operar vale más o menos?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Puede valer más: el menisco sin operar con hipotrofia del muslo, hidrartrosis o bloqueo articular tiene un valor fijo del 8% en el baremo vigente. Por eso no conviene firmar la primera oferta de la ART por una lesión de menisco sin que te evalúen bien las secuelas reales.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si además tengo el ligamento cruzado roto?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se suman los porcentajes: el ligamento cruzado anterior (LCA) vale 7% y el ligamento cruzado posterior (LCP) 4% en el baremo vigente, y una artroscopia aislada suma 1%. Menisco más LCA suele superar holgadamente el 10% de incapacidad, lo que representa montos siete dígitos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART cubre la cirugía de menisco?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, si la lesión tiene origen laboral: estudios (resonancia), la cirugía, la internación, la kinesiología y los medicamentos están a cargo de la ART. La cobertura médica no se descuenta de la indemnización por la secuela.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar si mis meniscos se rompieron por hacer fuerza todos los días, sin un golpe puntual?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. La lesión de menisco que aparece por sobreesfuerzo habitual (rotación, carga, cuclillas repetidas) es una enfermedad profesional derivada del trabajo. Se reclama igual que un accidente y la ART debe reconocerla y pagar la indemnización si quedó la secuela.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaHerniaDeDisco
 * FAQ SPECIFICO DEL POST "CUANTO PAGA LA ART POR HERNIA DE DISCO".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaHerniaDeDisco(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto paga la ART por una hernia de disco operada?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El baremo vigente (Decreto 549/2025) asigna un valor fijo del 5% a la hernia de disco operada, sin distinguir el nivel. Con el piso de la Res. SRT 39/2026 eso da un mínimo de $5.717.705, que puede crecer con la limitación funcional objetivada, los factores de ponderación y el +20% si el caso fue en el trabajo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La hernia de disco sin operar se indemniza?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Depende de las secuelas. Si no se opera pero quedó una limitación funcional objetivada (goniometría) o compromiso radicular, se valora con las tablas de columna. Lo que no suma por sí solo es el dolor: el baremo exige secuela comprobada con estudios.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tarda el trámite de una hernia de disco laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Depende del caso: desde la denuncia hasta la determinación de la incapacidad pueden pasar varios meses. Si la ART rechaza o no avanza con la evaluación, el trámite se extiende. Cuanto antes actúes, más rápido avanza.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART me cubre la cirugía de la hernia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, si el cuadro tiene origen laboral. La ART debe cubrir estudios, cirugía, internación, rehabilitación y medicamentos. La cobertura médica no se descuenta de la indemnización.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => 'Si la hernia es cervical por levantar peso, ¿es igual de válida que la lumbar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, la hernia discal puede aparecer en distintos niveles y todas se evalúan con las tablas de columna del baremo. El sector cervical tiene su propio tope (40%) y las tareas de esfuerzo cervical (posturas, sobreesfuerzo) también habilitan el reclamo.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaTunelCarpiano
 * FAQ SPECIFICO DEL POST "CUANTO PAGA LA ART POR TUNEL CARPIANO".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaTunelCarpiano(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto paga la ART por síndrome del túnel carpiano?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No hay un valor fijo: el porcentaje se mide según el compromiso del nervio mediano (motor y sensitivo) con escalas específicas. Con el piso de la Res. SRT 39/2026, un 5% representa un mínimo de $5.717.705, y un 10%, $11.435.411 (más el 20% si el caso fue en el trabajo).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué porcentaje me pueden dar por túnel carpiano?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Depende de la severidad de la compresión que muestre el EMG y de si quedó deterioro de fuerza. Los dictámenes suelen moverse entre el 2% y el 10%; con compromiso bilateral o secuelas de cirugía, los valores tienden a ser más altos.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Si me operan del túnel carpiano cobro más?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No automáticamente: lo que se indemniza es la secuela que te queda, no la operación en sí. Si la cirugía dejó limitación funcional o el cuadro avanzó en su compromiso, eso sí puede sumar porcentaje y, por lo tanto, plata.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si tengo túnel carpiano en las dos manos?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los porcentajes de cada mano se suman. Ese es un punto que muchas veces se pierde en la primera evaluación: el reclamo bilateral suele terminar en un porcentaje considerablemente mayor.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART me paga el tratamiento del túnel carpiano?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, si el cuadro tiene origen laboral: consultas, estudios (EMG), kinesiología y la cirugía si está indicada. La cobertura médica no se descuenta de la indemnización.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: htmlToSchemaText
 * CONVIERTE HTML EN TEXTO PLANO ESTRUCTURADO PARA SCHEMAS (FAQPAGE, etc.)
 * PRESERVA SALTOS DE LINEA Y ESTRUCTURA SIN TAGS HTML.
 */
// ============================================================
// FUNCION: FAQ SCHEMA PARA EL BLOG DE AMPUTACION / VALOR DE DEDO
// COINCIDE CON LAS PREGUNTAS VISIBLES EN blog-amputacion-dedo.php
// ============================================================
function generateBlogFAQSchemaAmputacionDedo(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuál es el dedo más caro de la mano en un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El pulgar es el dedo más valioso y con mayor indemnización según el Baremo Oficial (Decreto 549/2025). Su pérdida o amputación representa entre un 8% (falange distal) y hasta un 40% de incapacidad laboral (articulación trapeciometacarpiana) por su rol indispensable de pinza y prensión. En contraste, los otros cuatro dedos (índice, mayor, anular y meñique) tienen porcentajes que van del 1% al 15%.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto vale cada dedo de la mano según el Baremo de la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'En el Baremo 2026 de la SRT, el pulgar cotiza entre 8% y 40% de incapacidad. Los dedos índice, mayor, anular y meñique cotizan idéntico entre sí según el nivel: pulpejo 1%, falange distal 3%, interfalángica distal 6%, falange media 7%, interfalángica proximal 8%, falange proximal 9%, metacarpofalángica 10%, metacarpiano 11% y carpo 15%.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto cobro por la amputación de un dedo de la mano?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Depende de qué dedo fue y a qué nivel. Por ejemplo, un pulgar amputado a nivel metacarpofalángico vale 30% de incapacidad, mientras que un dedo amputado a nivel del pulpejo (sin lesión ósea) vale 1%. El porcentaje final se usa en la fórmula de la indemnización junto con tu edad y tu salario.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Me corresponden puntos extra si la lesión fue en la mano hábil?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El Decreto 549/2025 no contempla un adicional por miembro hábil. Lo que existen son los factores de ponderación por dificultad de tareas y por edad, que se suman al porcentaje base siempre que estén acreditados en la pericia médica.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART puede rechazar mi reclamo por amputación de dedo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No debería, pero si lo hace, podés impugnar la decisión ante la Comisión Médica de la SRT. Lo importante es que el accidente haya ocurrido en relación con el trabajo y que haya sido denunciado oportunamente.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tarda en definirse la indemnización?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Desde la denuncia hasta la fijación definitiva de incapacidad pueden pasar entre 3 y 8 meses. Si la ART no avanza con la junta médica o si hay desacuerdo con el porcentaje, el trámite se extiende pero devenga intereses.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar si me dieron el alta y ya estoy trabajando?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. El alta médica no extingue tu derecho a reclamar la indemnización por incapacidad laboral permanente si te quedaron secuelas funcionales o anatómicas.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: FAQ SCHEMA PARA LA PAGINA DE COMISIONES MEDICAS SRT
// COINCIDE CON LAS PREGUNTAS VISIBLES EN comisiones-medicas.php
// ============================================================
function generateComisionesMedicasFAQSchema(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto se demora un trámite en Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los plazos legales varían, pero un trámite normal desde el inicio hasta la audiencia de acuerdo suele demorar entre 4 y 8 meses, dependiendo de la jurisdicción y la complejidad del caso médico.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si no estoy de acuerdo con el porcentaje que me dieron?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Tenés derecho a apelar el dictamen médico ante la Comisión Médica Central o directamente ante los tribunales laborales competentes para obtener el porcentaje que realmente te corresponde.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Tengo que pagar para ir a la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El trámite es 100% gratuito para el trabajador. Los honorarios profesionales en esta etapa los cubre la ART o se pactan a resultado sin adelantos de dinero.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es el Baremo de evaluación de incapacidades?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es la tabla oficial que establece cuántos puntos porcentuales de incapacidad corresponden a cada lesión física o psicológica, utilizada para calcular tu indemnización final.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// ============================================================
// FUNCION: FAQ SCHEMA PARA EL BLOG DE EXAMEN EN COMISION MEDICA
// COINCIDE CON LAS PREGUNTAS VISIBLES EN blog-examen-comision-medica.php
// ============================================================
function generateBlogFAQSchemaExamenComisionMedica(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué te preguntan exactamente en la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El médico dictaminador te pregunta cómo fue el hecho denunciado, qué tareas habituales desempeñás en tu puesto, qué tratamientos y cirugías recibiste por parte de la ART, qué dolores o limitaciones tenés hoy en tu vida diaria y si contás con antecedentes médicos o lesiones previas en la misma zona del cuerpo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto dura la revisión física en la SRT?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Por lo general dura entre 15 y 30 minutos. El médico realiza una serie de preguntas, revisa los estudios complementarios que aportaste (resonancias, radiografías, etc.) y realiza mediciones de movilidad articular con goniómetro y maniobras ortopédicas sobre la zona afectada.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Mi abogado puede entrar conmigo al consultorio médico?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La normativa del procedimiento no establece expresamente una regla general sobre el ingreso del abogado al consultorio durante el examen. El artículo 7 de la Resolución SRT 298/2017, según su texto sustituido por la Resolución SRT 5/2026, sí permite designar médicos propios como asesores técnicos, pero no garantiza que ingresen al consultorio o presencien cada maniobra. Consultá con tu patrocinio y con la Comisión Médica cómo se organizará la revisión.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si no voy el día que me citaron?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si no te presentás sin justificación médica fehaciente previa, el expediente se puede archivar o demorar varios meses hasta fijar una nueva fecha. Si tenés un impedimento de fuerza mayor, tu abogado debe presentar un escrito con certificado médico antes de la audiencia para solicitar la reprogramación del turno.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tiene la Comisión Médica para resolver?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 3 de la Ley 27.348 prevé 60 días hábiles administrativos desde la primera presentación debidamente cumplimentada, con posibilidad de prórroga fundada por hechos relativos a acreditar la contingencia. El plazo no se cuenta desde el examen y la vía posterior al vencimiento debe analizarse según el expediente y la jurisdicción.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué hago si no estoy de acuerdo con el porcentaje que me dieron?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No estás obligado a aceptar el dictamen ni a firmar el acuerdo de la ART. Si el porcentaje es insuficiente o te dieron 0% de incapacidad, podés apelar la decisión ante la Justicia Laboral mediante una demanda, donde un perito judicial independiente evaluará tu daño real.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaApelarDictamenComisionMedica(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Se puede apelar un dictamen de la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 2 de la Ley 27.348 permite al trabajador recurrir lo resuelto por la Comisión Médica jurisdiccional ante la justicia laboral competente o solicitar la revisión ante la Comisión Médica Central. La decisión de esta última tiene una vía de recurso directo ante los tribunales laborales que correspondan.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Hay un plazo único de 15 días hábiles para apelar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. La SRT distingue, por ejemplo, ciertos recursos de 5 días hábiles bajo la Resolución 179/15 y recursos de 15 días hábiles ante la Comisión Médica Central contra determinados actos del Servicio de Homologación bajo la Resolución 298/17. Para la vía judicial pueden regir plazos locales. Revisá el acto notificado, el trámite y la jurisdicción sin trasladar un plazo de un supuesto a otro.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo ir directamente a la Justicia Laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 2 de la Ley 27.348 reconoce al trabajador la opción de recurrir lo resuelto por la Comisión Médica jurisdiccional ante la justicia ordinaria laboral provincial o de la Ciudad Autónoma de Buenos Aires, según la jurisdicción de la comisión que intervino. La aplicación concreta requiere revisar el caso y las normas locales.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué documentación necesito para cuestionar la resolución?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Reuní la resolución y su notificación, las actuaciones administrativas y la documentación médica relevante, como estudios, informes y constancias de tratamiento. El abogado debe revisar el expediente completo y definir qué prueba respalda cada punto cuestionado.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si no recurro una decisión de la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 2 de la Ley 27.348 establece que los decisorios de las comisiones médicas que no sean recurridos pueden adquirir autoridad de cosa juzgada administrativa. Por eso es importante revisar de inmediato el acto notificado y la vía aplicable.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function htmlToSchemaText(string $html): string {
    $text = $html;
    $text = str_replace(['<p>', '<P>'], "\n\n", $text);
    $text = str_replace(['<br>', '<br/>', '<br />', '<BR>', '<BR/>', '<BR />'], "\n", $text);
    $text = str_replace(['</p>', '</P>'], "\n", $text);
    $text = preg_replace('/<strong>(.*?)<\/strong>/i', '$1', $text);
    $text = preg_replace('/<b>(.*?)<\/b>/i', '$1', $text);
    $text = preg_replace('/<em>(.*?)<\/em>/i', '$1', $text);
    $text = preg_replace('/<a[^>]*>(.*?)<\/a>/i', '$1', $text);
    $text = strip_tags($text);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/[ \t]+/', ' ', $text);
    $text = preg_replace('/\n{3,}/', "\n\n", $text);
    return trim($text);
}

// SCHEMA FAQPAGE PARA CALCULADORA DE INDEMNIZACION ART
function generateCalculadoraAccidentesFAQSchema(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿La ART me cubre si me desvié del camino habitual para buscar a mi hijo a la escuela o ir al médico?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. El artículo 6 de la Ley 24.557 establece que el trayecto entre el trabajo y el domicilio no se interrumpe si el desvío ocurre por razones de fuerza mayor, asistencia médica o auxilio familiar debidamente justificado. Si la aseguradora te rechazó el siniestro alegando que te apartaste del camino, tenés derecho a iniciar el trámite de divergencia en el rechazo ante la Comisión Médica de la SRT con patrocinio letrado gratuito para revocar la negativa y exigir la cobertura y el cobro de la indemnización.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si me asaltan en la parada del colectivo o sufro un choque en moto yendo a trabajar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los asaltos violentos en la vía pública y los siniestros viales durante el recorrido laboral son genuinos accidentes in itinere protegidos por la ley. La aseguradora debe cubrir la totalidad de la asistencia médica, medicamentos, cirugías y, fundamentalmente, la terapia psicológica o psiquiátrica por trauma. Si te quedan secuelas físicas o pánico (estrés postraumático), la Comisión Médica debe cuantificar el porcentaje de incapacidad física y psíquica para cobrar la indemnización correspondiente.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => 'Hice fuerza levantando peso en el trabajo, me quedé duro de la cintura y la ART dice que es degenerativo inculpable. ¿Tienen razón?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. Catalogar hernias de disco o lumbalgias agudas como patologías inculpables preexistentes es la maniobra habitual de las ART para denegar la cobertura. Si el esfuerzo físico laboral desencadenó o agravó la afección, se inicia la divergencia ante la SRT acreditando el nexo de causalidad laboral. Conforme al nuevo Baremo Laboral (Decreto 549/2025), una hernia de disco operada fija un 5% de incapacidad garantizando el cobro íntegro del piso mínimo de ley más el 20% adicional de la Ley 26.773.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto es lo mínimo garantizado que tiene que pagarme la ART si mi sueldo o mi edad dan un monto bajo?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La ley protege al trabajador mediante un piso mínimo legal obligatorio que se actualiza periódicamente por la variación del índice RIPTE (Secretaría de Seguridad Social). Aunque por la fórmula matemática el cálculo arrojara una cifra menor debido a un salario bajo o edad avanzada, la aseguradora está obligada a abonar como mínimo el piso legal garantizado para tu porcentaje de incapacidad, más el adicional del 20% de compensación integral si el accidente ocurrió en el lugar de trabajo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => 'La ART me dio el alta médica diciendo que tengo 0% de incapacidad pero me sigue doliendo y no puedo trabajar. ¿Qué hago?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No prestes conformidad con el alta médica. Las aseguradoras suelen emitir altas precipitadas para cortar el pago de prestaciones dinerarias. Dentro de los plazos legales, tenés derecho a interponer un trámite de divergencia en el alta médica ante la Comisión Médica de la SRT. Con intervención de un perito médico de parte y patrocinio legal, se exige la continuidad del tratamiento o la apertura del expediente de determinación de incapacidad para fijar el porcentaje real que te corresponde cobrar.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Tengo que pagarle honorarios a un abogado para que me defienda ante la Comisión Médica de la SRT?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El artículo 1 de la Ley 27.348 establece que el patrocinio letrado ante las comisiones médicas es obligatorio y 100% gratuito para el trabajador accidentado, quedando los honorarios profesionales a cargo exclusivo de las ART. En DerechosART no cobramos ningún adelanto ni consulta: solo percibimos honorarios si vos cobrás efectivamente tu indemnización.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

// SCHEMA FAQPAGE PARA CALCULADORA DE DESPIDOS
function generateCalculadoraDespidosFAQSchema(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Mi jefe me mandó un WhatsApp diciendo no vengas más, estás despedido. ¿Eso es legal o sigo yendo a trabajar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El despido comunicado por WhatsApp, llamada o de forma verbal carece de validez legal según la Ley de Contrato de Trabajo 20.744. Para que un despido surta efectos debe notificarse por escrito mediante telegrama o carta documento. Si dejás de concurrir sin hacer nada, el empleador puede alegar abandono de trabajo para no pagar indemnización. Lo que corresponde es enviar de inmediato un telegrama laboral gratuito intimando a que aclaren tu situación laboral y te otorguen tareas bajo apercibimiento de considerarte despedido.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué me tienen que pagar exactamente si me despidieron sin causa y cuánto tiempo tienen para depositarme?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'En un despido sin justa causa te corresponde: indemnización por antigüedad (1 sueldo por año o fracción mayor a 3 meses, Art. 245 LCT), indemnización sustitutiva de preaviso de 1 o 2 meses según tu antigüedad si no fue otorgado con su SAC (Arts. 231 y 232), días trabajados del mes, integración del mes de despido (Art. 233), vacaciones proporcionales no gozadas (Art. 156) y aguinaldo (SAC) proporcional. Conforme a los Arts. 128 y 255 bis de la LCT, el empleador tiene exactamente 4 días hábiles desde la notificación para liquidar y abonar la totalidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => 'Trabajaba en negro o con parte del sueldo sin registrar y me echaron. ¿Puedo cobrar indemnización igual?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, plenamente. El trabajo no registrado o falsamente registrado no priva al trabajador de su derecho a percibir la liquidación completa. La indemnización por antigüedad, preaviso y rubros salariales debe calcularse sobre la remuneración real de bolsillo total y no sobre el recibo parcial. Mediante telegramas laborales gratuitos con patrocinio letrado se intima la regularización registral, el pago de diferencias salariales y la liquidación de ley.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si tengo un sueldo alto y el convenio colectivo me quiere topear la indemnización a la mitad?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La Corte Suprema de Justicia de la Nación estableció en el célebre fallo Vizzoti que el tope indemnizatorio del artículo 245 de la LCT es inconstitucional cuando reduce en más de un 33% la mejor remuneración mensual normal y habitual. De esta forma, tenés garantizado por doctrina judicial que la base salarial de cálculo no puede ser inferior al 67% de tu sueldo real devengado, protegiendo tu indemnización.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => 'Me despidieron mientras estaba con licencia médica por reposo o enfermedad. ¿Me corresponde más dinero?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. El artículo 213 de la Ley de Contrato de Trabajo tutela especialmente al trabajador en período de convalecencia. Si la empresa te despide sin causa durante una licencia médica paga por enfermedad inculpable o reposo médico, además de todas las indemnizaciones comunes por despido debe abonarte íntegramente los salarios que hubieses percibido hasta recibir el alta médica o hasta el vencimiento del plazo máximo legal de licencia paga.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}


/**
 * FUNCTION: generateBlogFAQSchemaFracturaClavicula
 * FAQ ESPECIFICO DEL POST 'CUANTO PAGA LA ART POR FRACTURA DE CLAVICULA'.
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL ARTICULO.
 */
function generateBlogFAQSchemaFracturaClavicula(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tarda la ART en pagar la indemnización por fractura de clavícula?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Una vez que la Comisión Médica emite el dictamen final con el porcentaje de incapacidad y las partes firman el acuerdo de homologación en el Servicio de Homologación de la SRT, la ART tiene un plazo legal de 15 días hábiles para depositar el dinero directamente en tu cuenta bancaria (CBU).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Me corresponde indemnización si la fractura curó sin cirugía?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, absolutamente. El derecho a cobrar la indemnización no depende de si te operaron o si usaste un cabestrillo o yeso, sino de las secuelas físicas que te quedaron. Si el hueso consolidó con acortamiento, deformidad o si tenés dolor y menor movilidad en el hombro, te corresponde indemnización por baremo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART debe cubrir la cirugía para retirar la placa y los tornillos?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. El material de osteosíntesis muchas veces genera molestias o intolerancia. La ART tiene la obligación de brindar todas las prestaciones médicas necesarias, lo que incluye la intervención quirúrgica de extracción de material, los controles postoperatorios y la rehabilitación kinesiológica correspondiente.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la fractura de clavícula fue en moto o colectivo yendo a trabajar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se trata de un accidente in itinere (art. 6 Ley 24.557). La ART tiene la obligación plena de cubrir la atención médica, los sueldos durante la licencia y la indemnización final por incapacidad. La única diferencia con un accidente en el trabajo es que en el in itinere no aplica el adicional del 20% de la Ley 26.773.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo perder mi empleo por reclamar la indemnización de la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. La indemnización por incapacidad laboral la paga exclusivamente la compañía aseguradora (la ART), no tu empleador. Reclamar lo que por ley te corresponde por una secuela física es un derecho consagrado que no afecta la relación laboral con la empresa.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Quién paga los honorarios de la abogada que me representa ante la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Conforme a la Ley 27.348, los honorarios y gastos del abogado patrocinante en el trámite ante las Comisiones Médicas de la SRT están a cargo exclusivo de la ART. En DerechosART trabajamos con el compromiso de que vos no adelantás ningún gasto: solo cobramos si vos cobrás.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaFalloOliva
 * FAQ ESPECIFICO DEL POST 'FALLO OLIVA Y LEY 27.802: INTERESES INDEMNIZACION LABORAL'.
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL ARTICULO.
 */
function generateBlogFAQSchemaFalloOliva(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿El fallo Oliva significa que los trabajadores van a cobrar menos?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Oliva eliminó la capitalización periódica que generaba resultados que la Corte consideró desproporcionados. Cuánto se cobra hoy depende del criterio que aplique el tribunal en cada caso (arts. 54 y 55 de la Ley 27.802) y de la fecha de inicio del juicio. Por eso es clave que un abogado analice tu situación puntual.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si mi juicio ya tenía sentencia firme antes de Oliva?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si la sentencia estaba firme y consentida, rige la cosa juzgada y no se reabre la liquidación. Si el expediente seguía abierto o apelado, los jueces debían aplicar la doctrina de la Corte.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Se aplica todo esto a los accidentes de trabajo y reclamos contra la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los reclamos por accidentes y enfermedades profesionales se rigen por la Ley 24.557 (LRT), que tiene su propio sistema: el ingreso base se actualiza por RIPTE y el art. 12 prevé intereses según su texto vigente (Ley 27.348). Los pisos mínimos se ajustan cada semestre por resolución de la Secretaría de Seguridad Social. La Ley 27.802 no modificó la LRT, y hoy se discute si sus arts. 54 y 55 alcanzan a los créditos del sistema de riesgos del trabajo. Hay sentencias que, para esos créditos, actualizaron por RIPTE y aplicaron intereses solo en caso de mora. Cada caso requiere análisis individual.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar la actualización desde el despido en una conciliación?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. En las instancias prejudiciales (SECLO en CABA o el Ministerio de Trabajo de la Provincia), la actualización del crédito desde la fecha del despido es un parámetro razonable para evaluar la oferta de la empresa. Te recomendamos hacerlo con asesoramiento letrado.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaDespidoSinCausa2026
 * FAQPage Schema para el artículo de Despido sin causa 2026 y reforma laboral (Ley 27.802).
 */
function generateBlogFAQSchemaDespidoSinCausa2026(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué me corresponde cobrar si me despiden sin causa?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Según el caso, pueden corresponder la indemnización por antigüedad del artículo 245 de la LCT, indemnización sustitutiva de preaviso, integración del mes de despido cuando se cumplen sus requisitos, salarios pendientes y rubros proporcionales como sueldo anual complementario y vacaciones no gozadas. La liquidación debe revisarse con los datos concretos del vínculo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cómo se calcula la indemnización por antigüedad?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 245 de la LCT establece como regla un mes de sueldo por cada año de servicio o fracción mayor de tres meses, sobre la mejor remuneración mensual, normal y habitual devengada durante el último año o el tiempo trabajado si fuera menor. La base y el tope requieren revisar remuneraciones, convenio y situación individual.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La Ley 27.802 eliminó la indemnización por despido sin causa?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. El texto vigente del artículo 245 de la LCT mantiene la indemnización por antigüedad y regula la base salarial, el tope y el piso. Pueden existir sistemas de cese previstos por convenio colectivo; su aplicación debe verificarse para la actividad y el caso.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Pueden pagar la indemnización en cuotas?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 277 de la LCT regula cuotas para cancelar sentencias judiciales condenatorias: hasta seis cuotas para grandes empresas y hasta doce para micro, pequeñas y medianas empresas. No conviene trasladar esa regla automáticamente a cualquier liquidación directa o acuerdo; hay que revisar el instrumento y su homologación.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué plazo tengo para reclamar?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El artículo 256 de la LCT establece como regla general dos años para las acciones relativas a créditos individuales de trabajo. El inicio, la interrupción o suspensión del cómputo pueden depender del reclamo y de actuaciones realizadas, por lo que conviene consultar pronto.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaCuantoTardaIndemnizacion
 * FAQ ESPECIFICO DEL POST SOBRE PLAZOS DE INDEMNIZACION POR ACCIDENTE LABORAL.
 */
function generateBlogFAQSchemaCuantoTardaIndemnizacion(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tarda en general una indemnización por accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No hay un plazo fijo. Depende de cuánto dure el tratamiento, de cuándo te dan el alta y de si el porcentaje de incapacidad queda firme o se discute. En general puede llevar varios meses.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiene la ART para aceptar o rechazar un accidente laboral?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La ART tiene 10 días hábiles para aceptar o rechazar el accidente, con una prórroga posible de 10 días más. Si en ese tiempo no te notifica el rechazo, queda obligada a darte todas las prestaciones de la Ley de Riesgos del Trabajo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tarda la Comisión Médica en resolver?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'La ley fija un plazo de 60 días hábiles para que la Comisión Médica resuelva. Puede demorarse si hacen falta estudios complementarios.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si la ART no me llama después del alta?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No te quedes esperando: los plazos de prescripción corren igual. Podés iniciar el trámite ante la Comisión Médica con patrocinio letrado para que evalúen tus secuelas.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Cuánto tiempo tengo para reclamar a la ART?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El reclamo prescribe a los 2 años (art. 44, Ley 24.557). Conviene revisar tu fecha exacta con un abogado, porque el momento desde el que se cuenta puede variar según tu caso.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FUNCTION: generateBlogFAQSchemaArtNoAutorizaTratamiento
 * FAQ SPECIFICO DEL POST "LA ART NO ME AUTORIZA EL TRATAMIENTO NI LOS ESTUDIOS".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaArtNoAutorizaTratamiento(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Qué hago si la ART no me autoriza un estudio que me indicó el médico?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Pedilo por escrito indicando qué estudio es y quién lo indicó, guardá la respuesta y, si no lo autorizan o no contestan, presentá el reclamo ante la SRT. La ART tiene la obligación legal de darte la asistencia médica y los estudios que tu lesión requiere (art. 20, Ley 24.557).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La ART puede dejar de pagarme porque falté a un turno?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No por decisión propia. La ley prevé que la ART puede suspender las prestaciones en dinero solo si la Comisión Médica determina que te negaste de forma injustificada a recibir las prestaciones médicas. Igual, conviene no faltar y avisar por escrito cualquier imposibilidad.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Dónde reclamo si la ART no me responde?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Ante la SRT, por teléfono al 0800-666-6778 o desde su sitio web. También podés mandar un telegrama laboral gratuito a la ART para dejar constancia.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo cambiar de tratamiento si no estoy conforme?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Si no estás de acuerdo con el contenido o el alcance del tratamiento, existe el trámite de divergencia en las prestaciones en especie ante la Comisión Médica, que se inicia de manera personal y presencial y con patrocinio letrado obligatorio (art. 1, Ley 27.348).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Necesito abogado para reclamar el tratamiento?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Para el reclamo ante la SRT no siempre, pero para los trámites ante la Comisión Médica el patrocinio letrado es obligatorio (art. 1, Ley 27.348). En DerechosART solo cobramos si vos cobrás.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function generateBlogFAQSchemaIncapacidadParcialTotalGranInvalidez(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿Cuándo una incapacidad es parcial y cuándo es total?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es parcial cuando el porcentaje es menor al 66% y total cuando llega al 66% o más. El porcentaje lo determina la Comisión Médica según el baremo vigente, hoy el del Decreto 549/2025.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿La incapacidad total se cobra de una sola vez?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'En los casos nuevos, sí: se cobra como indemnización de pago único, con las compensaciones adicionales que correspondan. La excepción son las prestaciones en ejecución, es decir, rentas que ya estaban en curso antes de la Ley 26.773.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué es la gran invalidez?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Es una incapacidad total en la que además necesitás la asistencia continua de otra persona para los actos elementales de la vida. Cobrás la indemnización de la incapacidad total en pago único y, además, una prestación adicional que se abona todos los meses. El valor se consulta en la ficha oficial de gran invalidez de la SRT.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué se cobra todos los meses y qué se cobra una sola vez?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se paga mes a mes la ILT mientras estás en tratamiento y el adicional por gran invalidez. Se paga una sola vez la indemnización por incapacidad permanente parcial o total en los casos nuevos, junto con las compensaciones adicionales que correspondan. Siguen cobrando mes a mes, como excepción, las rentas antiguas ya en ejecución.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Los valores de la Resolución SRT 39/2026 son pagos mensuales?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'No. Son compensaciones adicionales de pago único. Para el período 1°/09/2026 al 28/02/2027, la Res. SRT 39/2026 fija .824.055 para la incapacidad parcial mayor al 50% y menor al 66%, y .530.069 para la total y la gran invalidez. El adicional mensual por gran invalidez se consulta por separado en la ficha oficial de la SRT.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Se puede discutir el porcentaje que fija la Comisión Médica?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí. Si el porcentaje no refleja tus secuelas, se puede cuestionar el dictamen dentro de los plazos legales. Conviene asesorarte apenas te notifican.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}
/**
 * FUNCTION: generateBlogFAQSchemaIngresoBase
 * FAQ SPECIFICO DEL POST "INGRESO BASE: QUE SUELDO TOMA LA ART".
 * COINCIDE EXACTAMENTE CON EL FAQ VISIBLE DEL POST.
 */
function generateBlogFAQSchemaIngresoBase(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => '¿El aguinaldo, las horas extra y los bonos cuentan para el ingreso base?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Los conceptos remunerativos que cobrabas habitualmente deben quedar reflejados en el promedio; no todos los rubros no remunerativos entran. Si la ART tomó solo el sueldo básico y vos cobrabas horas extra, adicionales o bonos de forma habitual, revisalo con un abogado: una diferencia en el promedio se multiplica en todo el cálculo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Qué pasa si cobraba una parte del sueldo en negro?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'El ingreso base debería reflejar tu salario real, no solo la parte registrada. Si cobrabas una porción sin registrar, esa diferencia se puede discutir con pruebas: recibos, transferencias, mensajes o testigos. Es un punto para trabajar con un abogado antes de aceptar la liquidación de la ART.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿El ingreso base se toma sobre el sueldo bruto o sobre lo que cobro en mano?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se toma sobre la remuneración, no sobre el neto que te queda después de los descuentos. Por eso no sirve comparar con lo que efectivamente cobrabas en mano: hay que mirar los conceptos brutos de los recibos de sueldo.'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Desde qué momento y hasta cuándo se actualiza el ingreso base por RIPTE?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Se actualiza por la variación del RIPTE desde la primera manifestación invalidante hasta la liquidación. Por eso, si la ART demora en pagar, el ingreso base se sigue actualizando; y si además hay mora, corresponden intereses (art. 770 del Código Civil y Comercial).'
                ]
            ],
            [
                '@type' => 'Question',
                'name' => '¿Puedo reclamar si ya me pagaron con un ingreso base menor?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sí, si la diferencia se puede probar. Cobrar no siempre cierra el reclamo, pero si firmaste un finiquito o un acuerdo hay que revisar qué aceptaste. Lo mejor es consultar cuanto antes con los recibos y la liquidación en mano.'
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * FAQ SCHEMA PARA GUIA COMISION MEDICA CORDOBA (PREGUNTAS VISIBLES EN LA VISTA)
 */
function generateBlogFAQSchemaComisionCordobaGuia(): string {
    $preguntas = [
        [
            'name' => '¿Cuántas Comisiones Médicas hay en Córdoba?',
            'text' => 'Funcionan la CM N° 5 (Ciudad de Córdoba, con delegaciones en San Francisco y Villa Dolores), la CM N° 6 (Villa María, con delegaciones en Bell Ville y Río Tercero) y la CM N° 33 (segunda circunscripción judicial, con delegación en Laboulaye).'
        ],
        [
            'name' => '¿Cuál es la Comisión Médica de Córdoba capital?',
            'text' => 'La Comisión Médica N° 5, con asiento en la ciudad de Córdoba. Atiende en Rivadavia 765/767, de lunes a viernes de 8 a 15 h.'
        ],
        [
            'name' => '¿Qué fuero revisa el dictamen en Córdoba?',
            'text' => 'La Justicia laboral de la Provincia de Córdoba, no la Justicia federal. Por eso conviene actuar con asesoramiento apenas te notifican la resolución.'
        ],
        [
            'name' => '¿Es obligatorio ir con abogado a la Comisión Médica?',
            'text' => 'Sí. El patrocinio letrado es obligatorio (art. 1, Ley 27.348). Los honorarios se cobran sobre el resultado obtenido.'
        ],
        [
            'name' => '¿Qué hago si no estoy de acuerdo con el porcentaje de incapacidad?',
            'text' => 'Podés cuestionar el dictamen dentro de los plazos legales. Revisá el porcentaje y las secuelas con un abogado antes de firmar o dejar vencer el plazo.'
        ]
    ];

    $mainEntity = array_map(function($p) {
        return [
            '@type' => 'Question',
            'name' => $p['name'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $p['text']
            ]
        ];
    }, $preguntas);

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity
    ];

    $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    return str_replace('</', '<\/', $json);
}

/**
 * FAQ SCHEMA PARA ROTURA DE MANGUITO ROTADOR
 */
function generateBlogFAQSchemaManguitoRotador(): string {
    $preguntas = [
        [
            'name' => '¿La rotura de manguito rotador siempre da incapacidad?',
            'text' => 'Da incapacidad cuando deja limitación funcional medible en la movilidad del hombro o secuelas dolorosas objetivables tras el alta.'
        ],
        [
            'name' => '¿Qué pasa si me operaron y quedé con dolor?',
            'text' => 'La cirugía no elimina el derecho a indemnización: la Comisión Médica debe medir el rango de movilidad residual después de la rehabilitación.'
        ],
        [
            'name' => '¿Suma porcentaje si es mi brazo hábil?',
            'text' => 'Sí, cuando la lesión afecta el miembro superior hábil corresponde aplicar el factor de miembro hábil previsto en el baremo.'
        ]
    ];

    $mainEntity = array_map(function($p) {
        return [
            '@type' => 'Question',
            'name' => $p['name'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $p['text']
            ]
        ];
    }, $preguntas);

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity
    ];

    $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    return str_replace('</', '<\/', $json);
}

/**
 * FAQ SCHEMA PARA PUNTOS DE SUTURA Y CICATRICES
 */
function generateBlogFAQSchemaPuntosSuturaCicatrices(): string {
    $preguntas = [
        [
            'name' => '¿Se paga por cada punto de sutura?',
            'text' => 'No. El Baremo del Decreto 549/2025 no fija un valor por cantidad de puntos, sino por la secuela estética o funcional permanente que quede tras la cicatrización.'
        ],
        [
            'name' => '¿Cuándo se evalúa una cicatriz en la cara?',
            'text' => 'Por regla general de cicatrización normal sin complicaciones, la incapacidad permanente por cicatrices en cabeza y cuello se evalúa una vez transcurrido el plazo de evolución de 4 meses desde la lesión.'
        ],
        [
            'name' => '¿Qué pasa si la herida fue en la mano y me quedó hormigueo o rigidez?',
            'text' => 'Aunque la cicatriz en sí esté fuera del rostro, si comprometió tendones, nervios o la movilidad de un dedo, corresponde reclamar la incapacidad por esa secuela funcional o sensitiva.'
        ]
    ];

    $mainEntity = array_map(function($p) {
        return [
            '@type' => 'Question',
            'name' => $p['name'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $p['text']
            ]
        ];
    }, $preguntas);

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainEntity
    ];

    $json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    return str_replace('</', '<\/', $json);
}

?>
