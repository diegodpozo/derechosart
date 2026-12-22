<?php

require_once __DIR__ . '/../../config/SEO_CONFIG.php';

class PaginasControlador {

    private $baseUrl;

    public function __construct() {
        $this->baseUrl = BASE_URL;
    }

    /**
     * RENDERIZA UNA PAGINA CON CABECERA/PIE UNIFICADOS.
     * SETEA $MetaTitulo/$MetaDescripcion/$MetaKeywords/$MetaCanonical/$ClaseBody
     * Y EXTRAE LAS VARIABLES EXTRA EN EL SCOPE DE LOS REQUIRE (IGUAL QUE LOS METODOS ORIGINALES).
     * $opts SOPORTA: MetaTitulo, MetaDescripcion, MetaKeywords, MetaRobots, extra[]
     */
    private function normalizarSlugFaq(string $texto): string {
        // FUENTE UNICA DE SLUGS DE FAQ: LA DEFINICION VIVE EN SEO_CONFIG.php
        // (normalizarSlugFaqTexto) PARA QUE CANONICAL, SITEMAP, LINKS Y BREADCRUMB COINCIDAN.
        return normalizarSlugFaqTexto($texto);
    }

    private function generarSlugsPreguntas(array $preguntas): array {
        $usados = [];
        $slugs = [];
        foreach ($preguntas as $p) {
            $base = $this->normalizarSlugFaq($p['pregunta']);
            $slug = $base;
            $sufijo = 2;
            while (isset($usados[$slug])) {
                $slug = $base . '-' . $sufijo;
                $sufijo++;
            }
            $usados[$slug] = true;
            $slugs[$p['id']] = $slug;
        }
        return $slugs;
    }

    private function renderPagina(string $slugSeo, string $canonicalSufijo, string $vista, string $claseBody, array $opts = []): void {
        $seoData = getSEOData($slugSeo);
        $MetaTitulo = $opts['MetaTitulo'] ?? $seoData['titulo'];
        $MetaDescripcion = $opts['MetaDescripcion'] ?? $seoData['descripcion'];
        $MetaKeywords = $opts['MetaKeywords'] ?? $seoData['keywords'];
        if (isset($opts['MetaRobots'])) {
            $MetaRobots = $opts['MetaRobots'];
        }
        $MetaCanonical = $this->baseUrl . $canonicalSufijo;
        $ClaseBody = $claseBody;

        // VARIABLES EXTRA PARA LA VISTA (SE EXTRAEN EN EL SCOPE DE LOS REQUIRE)
        foreach ($opts['extra'] ?? [] as $_clave => $_valor) {
            $$_clave = $_valor;
        }

        // POST-PROCESO SEO/AEO: ENLAZAR CON FUENTE UNICA LAS MENCIONES LEGALES EXISTENTES
        // (fuentesOficialesConfig() + enlazarFuentesLegales() en src/helpers.php).
        // NO AGREGA NI CAMBIA CONTENIDO VISIBLE: SOLO VUELVE LINK LAS MENCIONES YA ESCRITAS.
        ob_start();
        require_once __DIR__ . '/../../vistas/encabezado.php';
        require_once __DIR__ . '/../../vistas/paginas/' . $vista . '.php';
        require_once __DIR__ . '/../../vistas/pie_pagina.php';
        $htmlFinal = ob_get_clean();
        echo enlazarFuentesLegales($htmlFinal);
    }

    public function Inicio() {
        $this->renderPagina('inicio', '', 'inicio', 'home');
    }

    public function QuienesSomos() {
        $this->renderPagina('quienes-somos', 'quienes-somos', 'quienes-somos', 'interna');
    }

    public function Accidentes() {
        $this->renderPagina('accidentes-de-trabajo', 'accidentes-de-trabajo', 'accidentes-de-trabajo', 'interna');
    }

    public function Despidos() {
        $this->renderPagina('despidos', 'despidos', 'despidos', 'interna');
    }

    public function Enfermedades() {
        $this->renderPagina('enfermedades-profesionales', 'enfermedades-profesionales', 'enfermedades-profesionales', 'interna');
    }

    public function CalculadoraIndemnizacion() {
        $this->renderPagina('calculadora-accidentes', 'calculadora-indemnizacion', 'calculadora-indemnizacion', 'interna');
    }

    public function CalculadoraDespidos() {
        $this->renderPagina('calculadora-despidos', 'calculadora-despidos', 'calculadora-despidos', 'interna');
    }

    public function CalculadoraAccidentes() {
        $this->renderPagina('calculadora-accidentes', 'calculadora-accidentes', 'calculadora-accidentes', 'interna');
    }

    public function ComisionesMedicas() {
        $this->renderPagina('comisiones-medicas', 'comisiones-medicas', 'comisiones-medicas', 'interna');
    }

    public function QueHacer() {
        $this->renderPagina('que-hacer', 'que-hacer', 'que-hacer', 'interna');
    }

    public function CualEsMiArt() {
        $this->renderPagina('cual-es-mi-art', 'cual-es-mi-art', 'cual-es-mi-art', 'interna');
    }

    public function FormulariosSrt() {
        $this->renderPagina('formularios-srt', 'formularios-srt', 'formularios-srt', 'interna');
    }

    public function TramitesSrt() {
        $this->renderPagina('tramites-srt', 'tramites-srt', 'tramites-srt', 'interna');
    }

    public function BuscadorComisiones() {
        $this->renderPagina('buscador-comisiones', 'buscador-comisiones', 'buscador-comisiones', 'interna');
    }

    public function TablaIncapacidad() {
        $this->renderPagina('tabla-incapacidad', 'tabla-incapacidad', 'tabla-incapacidad', 'interna');
    }

    public function Contacto() {
        // CABECERAS PARA QUE CLOUDFLARE Y LITESPEED NUNCA CACHEEN LA PAGINA DEL FORMULARIO
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
        // CARGA BAJO DEMANDA DE MODELOS PESADOS (OPTIMIZACION DE VELOCIDAD)
        require_once __DIR__ . '/../Modelos/FormModel.php';
        $formModel = new FormModel();
        $provincias = array_filter($formModel->getProvincias(), function($p) {
            return esProvinciaZonaAtencion($p['nombre']);
        });
        $provincias = array_values($provincias); // REINDEXAR
        $categorias = $formModel->getCategorias();
        $art_empresas = $formModel->getArtEmpresas();
        $catIds = $formModel->getCategoriaIds();

        $this->renderPagina('contacto', 'contacto', 'contacto', 'interna', [
            'extra' => [
                'provincias' => $provincias,
                'categorias' => $categorias,
                'art_empresas' => $art_empresas,
                'catIds' => $catIds,
            ],
        ]);
    }

    public function Faq() {
        // /faq ES LA PORTADA DE PREGUNTAS FRECUENTES (RESUMEN INDEXABLE CON CANONICAL PROPIO).
        // LA GUIA COMPLETA CATEGORIZADA VIVE EN /preguntas-frecuentes (PreguntasFrecuentes()).
        // AMBAS SE DIFERENCIAN POR CONTENIDO (RESUMEN vs 380 PREGUNTAS) Y POR CANONICAL.
        $this->renderPagina('faq', 'faq', 'faq', 'interna');
    }

    public function ZonasAtencion() {
        // 6 OFICINAS PRINCIPALES: LA LISTA DE ZONAS SALE DE zonasEspecialesConfig()
        // (FUENTE UNICA EN helpers.php); AQUI SOLO SE COMPLETAN LOS DETALLES DE CADA SEDE.
        $detallesSedes = [
            'caba-y-gba' => [
                'id' => 'caba-gba',
                'icono' => 'landmark',
                'direccion' => 'Ayacucho 283',
                'maps_url' => 'https://www.google.com.ar/maps/place/Derechos+ART+Abogados+-+Accidentes+de+trabajo/@-34.6061376,-58.3975977,17z/data=!3m1!4b1!4m6!3m5!1s0x95bccbcdd64fb57f:0x905c231692a97c49!8m2!3d-34.6061376!4d-58.3950228!16s%2Fg%2F11w8jvhmkp',
            ],
            'rosario' => [
                'id' => 'rosario',
                'icono' => 'landmark',
                'direccion' => 'Rioja 644',
                'maps_url' => 'https://www.google.com.ar/maps/place/DerechosART+Rosario+Abogados+-+Accidentes+de+trabajo+y+Despidos/@-32.9488217,-60.6325779,19.83z/data=!4m6!3m5!1s0x95b7abd41f51e0f7:0x7d49a7c112d2fcfe!8m2!3d-32.9488527!4d-60.6322239!16s%2Fg%2F11x98t34k7',
            ],
            'neuquen-y-rio-negro' => [
                'id' => 'neuquen-rio-negro',
                'icono' => 'landmark',
                'direccion' => 'Fotheringham 516',
                'maps_url' => 'https://www.google.com/maps/place/DerechosART+Neuqu%C3%A9n+Abogados+-+Accidentes+de+trabajo+y+Despidos/@-38.949361,-68.0691958,17z/data=!3m1!4b1!4m6!3m5!1s0x960a33f6c915bc75:0xc722f152dcea3961!8m2!3d-38.949361!4d-68.0691958!16s%2Fg%2F11y_t7z_pq',
            ],
            'salta' => [
                'id' => 'salta',
                'icono' => 'landmark',
                'direccion' => 'Gral. Martín Güemes 1548',
                'maps_url' => 'https://www.google.com/maps/place/Gral.+Mart%C3%ADn+G%C3%BCemes+1548,+A4400+Salta',
            ],
            'cordoba' => [
                'id' => 'cordoba',
                'icono' => 'landmark',
                'direccion' => '27 de Abril 276',
                'maps_url' => 'https://www.google.com/maps/place/27+de+Abril+276,+X5000AEF+C%C3%B3rdoba',
            ],
            'mendoza' => [
                'id' => 'mendoza',
                'icono' => 'landmark',
                'direccion' => 'Patricias Mendocinas 539, Piso 2, Of. B',
                'maps_url' => 'https://www.google.com/maps/place/Patricias+Mendocinas+539,+Mendoza',
            ],
        ];

        $regiones = [];
        foreach (zonasEspecialesConfig() as $slug => $titulo) {
            $d = $detallesSedes[$slug] ?? ['id' => $slug, 'icono' => 'landmark', 'direccion' => '', 'maps_url' => ''];
            $regiones[] = [
                'id' => $d['id'],
                'titulo' => $titulo,
                'slug_base' => $slug,
                'icono' => $d['icono'],
                'direccion' => $d['direccion'],
                'maps_url' => $d['maps_url'],
            ];
        }

        $this->renderPagina('zonas-atencion', 'zonas-atencion', 'zonas-atencion', 'interna pag-zonas', [
            'extra' => ['regiones' => $regiones],
        ]);
    }

    /**
     * CONFIGURA LAS CONSTANTES DE UNA ZONA PRINCIPAL CON OFICINA PROPIA
     * SEGREGANDO CONTENIDO ENTRE LANDINGS DE ART Y DE DESPIDOS SIN DUPLICAR LOGICA.
     */
    private function configurarZonaPrincipal(string $slugPuro, string $tipoLanding, array $contenidoZonas): void {
        $datosBase = isset($contenidoZonas[$slugPuro]) && is_array($contenidoZonas[$slugPuro])
            ? $contenidoZonas[$slugPuro]
            : [];
        $datosTipo = ($tipoLanding === 'despidos' && isset($datosBase['despidos']) && is_array($datosBase['despidos']))
            ? $datosBase['despidos']
            : $datosBase;

        if (!defined("ZONA_ES_PRINCIPAL")) define("ZONA_ES_PRINCIPAL", true);
        if (!defined("ZONA_DIRECCION")) define("ZONA_DIRECCION", $datosBase['direccion'] ?? '');
        if (!defined("ZONA_TELEFONO")) define("ZONA_TELEFONO", $datosBase['telefono'] ?? '');
        if (!defined("ZONA_MAPS_URL")) define("ZONA_MAPS_URL", $datosBase['maps_url'] ?? '');
        if (!defined("ZONA_HORARIOS")) define("ZONA_HORARIOS", $datosBase['horarios'] ?? '');
        if (!defined("ZONA_SERVICIOS")) define("ZONA_SERVICIOS", $datosTipo['servicios'] ?? ($datosBase['servicios'] ?? []));
        if (!defined("ZONA_FAQS")) define("ZONA_FAQS", $datosTipo['faqs'] ?? ($datosBase['faqs'] ?? []));

        // RESENAS DE GOOGLE DE ESTA SUCURSAL (SOLO 4.5 ESTRELLAS O MAS)
        if (!defined("ZONA_RESENAS_DATOS")) define("ZONA_RESENAS_DATOS", $datosBase['resenas'] ?? []);
        if (!defined("ZONA_RESENAS_MAPS_URL")) define("ZONA_RESENAS_MAPS_URL", $datosBase['maps_url'] ?? '');
        // CARPETA DE FOTOS DE RESENAS DE ESTA SUCURSAL (EJ: 'rosario' -> publico/img/rosario/)
        // SE PUEDE SOBREESCRIBIR POR ZONA DESDE EL JSON CON LA CLAVE 'resenas_directorio_fotos' (EJ: 'rionegro')
        $resenasDirectorioFotos = ($datosBase['resenas_directorio_fotos'] ?? '') !== '' ? $datosBase['resenas_directorio_fotos'] : $slugPuro;
        if (!defined("ZONA_RESENAS_DIRECTORIO_FOTOS")) define("ZONA_RESENAS_DIRECTORIO_FOTOS", $resenasDirectorioFotos !== '' ? $resenasDirectorioFotos : '');
    }

    /**
     * RENDERIZA LOS ALIAS HISTORICOS DE CABA Y GBA CON CANONICAL Y NOINDEX
     * HACIA LAS LANDINGS REGIONALES PRINCIPALES PARA EVITAR CONTENIDO DUPLICADO.
     */
    private function renderLandingEspecialCabaGba(string $tipoLanding): void {
        $contenidoZonas = cargarZonasContenido();
        $slugPuro = 'caba-y-gba';
        if ($tipoLanding !== 'despidos' && !defined('ZONA_H1_ESPECIAL')) {
            define('ZONA_H1_ESPECIAL', 'Abogados de ART en CABA y GBA especialistas en accidentes de trabajo');
        }
        $seoSlug = ($tipoLanding === 'despidos') ? 'abogados-despidos-caba-y-gba' : 'abogados-art-caba-y-gba';

        if (!defined("ZONA_TIPO")) define("ZONA_TIPO", $tipoLanding);
        if (!defined("ZONA_NOMBRE_SEO")) define("ZONA_NOMBRE_SEO", "<strong>CABA</strong><span style=\"font-weight: normal;\"> y </span><strong>GBA</strong>");
        if (!defined("ZONA_NOMBRE_BUSQUEDA")) define("ZONA_NOMBRE_BUSQUEDA", "CABA y GBA");
        if (!defined("ZONA_ES_CABA_GBA")) define("ZONA_ES_CABA_GBA", true);
        if (!defined("ZONA_TEXTO_DINAMICO")) define("ZONA_TEXTO_DINAMICO", "");
        if (!defined("ZONA_SLUG")) define("ZONA_SLUG", $slugPuro);

        $datosBase = $contenidoZonas[$slugPuro] ?? [];
        $zonaContenidoUnico = ($tipoLanding === 'despidos')
            ? ($datosBase['despidos']['parrafo_local'] ?? ($datosBase['parrafo_local'] ?? ''))
            : ($datosBase['parrafo_local'] ?? '');
        if (!defined("ZONA_CONTENIDO_UNICO")) define("ZONA_CONTENIDO_UNICO", $zonaContenidoUnico);

        $this->configurarZonaPrincipal($slugPuro, $tipoLanding, $contenidoZonas);

        $this->renderPagina($seoSlug, $seoSlug, 'landing-zona', 'home zona-land', [
            'MetaRobots' => 'noindex, follow',
        ]);
    }

    public function LandingEspecialDespidos() {
        header("Location: " . BASE_URL . "abogados-despidos-caba-y-gba", true, 301);
        exit();
    }

    public function LandingEspecialAccidentes() {
        header("Location: " . BASE_URL . "abogados-art-caba-y-gba", true, 301);
        exit();
    }

    public function LandingZona($slug) {
        $slug = trim($slug);
        
        // 1. DETERMINAR TIPO DE LANDING Y LIMPIAR SLUG
        $tipo_landing = "accidentes"; // DEFAULT
        $slug_puro = $slug;

        if (strpos($slug, "abogados-despidos-") === 0) {
            $tipo_landing = "despidos";
            $slug_puro = str_replace("abogados-despidos-", "", $slug);
        } elseif ($slug === "abogados-art-despidos") {
            $tipo_landing = "despidos";
            $slug_puro = "caba-o-gba";
        } else {
            $slug_puro = str_replace("abogados-art-", "", $slug);
        }

        // 2. FORMATEAR NOMBRE DE LA ZONA (Texto Plano para SEO y Búsquedas)
        // USO FUENTE UNICA: mapa de acentos centralizado en helpers.php
        $nombre_zona_plano = slugAZonaNombre($slug_puro);

        if ($slug === "abogados-art-despidos" || $slug === "abogados-art-accidentes") {
            $nombre_zona_plano = "CABA y GBA";
        }

        // --- VALIDACION DE ZONA ---
        $zonas_especiales_permitidas = array_values(zonasEspecialesConfig());

        // FUENTE UNICA: cargarZonasContenido() normaliza claves a guion normal (helpers.php)
        $existeEnJson = isset(cargarZonasContenido()[$slug_puro]);

        // SOLO SE VALIDAN LAS 6 ZONAS PRINCIPALES (OFICINAS PROPIAS)
        $es_zona_valida = in_array($nombre_zona_plano, $zonas_especiales_permitidas)
                        || $existeEnJson;

        if (!$es_zona_valida) {
            header("Location: " . BASE_URL, true, 301);
            exit();
        }

        // REGLA COMERCIAL: SOLO SE ATIENDEN DESPIDOS EN CABA Y GBA.
        // CUALQUIER LANDING DE DESPIDOS DEL INTERIOR REDIRIGE 301 A SU LANDING DE ART.
        if ($tipo_landing === 'despidos' && $slug_puro !== 'caba-y-gba' && $slug_puro !== 'caba-o-gba') {
            header("Location: " . BASE_URL . "abogados-art-" . $slug_puro, true, 301);
            exit();
        }

        if ($tipo_landing !== 'despidos' && $slug_puro === 'caba-y-gba' && !defined('ZONA_H1_ESPECIAL')) {
            define('ZONA_H1_ESPECIAL', 'Abogados de ART Especialistas en Accidentes de Trabajo en CABA y GBA');
        }

        // --- NOINDEX: NO APLICA PORQUE LAS 6 ZONAS PRINCIPALES SIEMPRE INDEXAN ---
        $es_zona_indexable = true;
        // --- FIN VALIDACION ---

        // DETECTAR SI ES CABA/GBA (EVITAR CONSULTA A BD EN LAS 6 ZONAS PRINCIPALES)
        $zonasInteriorPrincipales = ['rosario', 'neuquen-y-rio-negro', 'salta', 'cordoba', 'mendoza'];
        if ($nombre_zona_plano === "CABA y GBA" || $slug_puro === 'caba-y-gba') {
            $es_caba_gba = true;
        } elseif (in_array($slug_puro, $zonasInteriorPrincipales, true)) {
            $es_caba_gba = false;
        } else {
            try {
                require_once __DIR__ . '/../Modelos/UbicacionModel.php';
                $modeloUbicacion = new UbicacionModel();
                $es_caba_gba = $modeloUbicacion->esCABAoGBA($nombre_zona_plano);
            } catch (Throwable $e) {
                $es_caba_gba = false;
            }
        }

        // CONSTRUIR TEXTO DINAMICO CON EL NOMBRE DE LA ZONA
        $texto_dinamico = "";
        $zona_nombre_resaltado = "";
        
        if ($nombre_zona_plano !== "CABA y GBA") {
            // Dividir el nombre en palabras para resaltar cada una individualmente
            $palabras_zona = explode(" ", $nombre_zona_plano);
            $palabras_resaltadas = array_map(function($palabra) {
                return '<span class="subrayado-amarillo">' . $palabra . '</span>';
            }, $palabras_zona);
            $zona_nombre_resaltado = implode(" ", $palabras_resaltadas);
            
            if ($es_caba_gba) {
                $texto_dinamico = "Somos abogados especialistas en accidentes de trabajo y despidos en " . $zona_nombre_resaltado . ", CABA y GBA.";
            } elseif ($tipo_landing === 'despidos') {
                $texto_dinamico = "Somos abogados especialistas en despidos laborales en " . $zona_nombre_resaltado . ".";
            } else {
                $texto_dinamico = "Somos abogados especialistas en accidentes de trabajo en " . $zona_nombre_resaltado . ".";
            }
        }

        // VERSION HTML PARA VISUALIZACION (Negrita en nombres, normal en conectores)
        $conector_y_html = '<span style="font-weight: normal;"> y </span>';
        $conector_o_html = '<span style="font-weight: normal;"> o </span>';
        
        if ($nombre_zona_plano === "CABA y GBA") {
            $nombre_zona_html = '<strong>CABA</strong>' . $conector_y_html . '<strong>GBA</strong>';
        } else {
            $palabras = explode(" ", $nombre_zona_plano);
            $palabras_formateadas = array_map(function($p) use ($conector_y_html, $conector_o_html) {
                $p_lower = strtolower($p);
                if ($p_lower === "y") return $conector_y_html;
                if ($p_lower === "o") return $conector_o_html;
                return "<strong>$p</strong>";
            }, $palabras);
            $nombre_zona_html = implode(" ", $palabras_formateadas);
            $nombre_zona_html = str_replace("  ", " ", $nombre_zona_html);
        }

        // DETERMINAR LA CANONICAL CORRECTA PARA EVITAR CONTENIDO DUPLICADO EN LANDINGS
        // AHORA TODAS LAS LANDINGS SE ENCUENTRAN DIRECTAMENTE EN LA RAIZ DEL SITIO
        $MetaCanonical = $this->baseUrl . $slug;

        // SEO DINAMICO POR ZONA Y TIPO DE LANDING (ART O DESPIDOS)
        $seoSlugZona = ($tipo_landing === 'despidos' ? 'abogados-despidos-' : 'abogados-art-') . $slug_puro;
        $seoData = getSEOData($seoSlugZona);
        if ($seoData) {
            $MetaTitulo = $seoData['titulo'];
            $MetaDescripcion = $seoData['descripcion'];
            $MetaKeywords = $seoData['keywords'];
        } else {
            $zonaParaSEO = ($es_caba_gba && $nombre_zona_plano !== 'CABA y GBA')
                ? $nombre_zona_plano . ', CABA y GBA'
                : $nombre_zona_plano;
            if ($tipo_landing === 'despidos') {
                $MetaTitulo = "Abogados de Despidos en $zonaParaSEO | Indemnización Laboral | DerechosART";
                $MetaDescripcion = "¿Te despidieron en $zonaParaSEO? Abogados especialistas en despidos injustificados. Defendemos tus derechos para que cobres la máxima indemnización. Consulta gratuita.";
                $MetaKeywords = 'abogados despidos ' . strtolower($nombre_zona_plano) . ', indemnización despido, despido injustificado, abogado laboral, liquidación final';
            } else {
                $MetaTitulo = "Abogados de ART en $zonaParaSEO | Accidentes de Trabajo | DerechosART";
                $MetaDescripcion = "¿Sufriste un accidente laboral en $zonaParaSEO? Abogados especialistas en reclamos a la ART. Te ayudamos a cobrar tu indemnización. Consulta gratuita.";
                $MetaKeywords = 'abogados art ' . strtolower($nombre_zona_plano) . ', accidentes de trabajo, reclamos art, indemnización ART, abogado laboral';
            }
        }

        if (!defined("ZONA_NOMBRE_SEO")) define("ZONA_NOMBRE_SEO", $nombre_zona_html);
        if (!defined("ZONA_NOMBRE_BUSQUEDA")) define("ZONA_NOMBRE_BUSQUEDA", $nombre_zona_plano);
        if (!defined("ZONA_TIPO")) define("ZONA_TIPO", $tipo_landing);
        if (!defined("ZONA_ES_CABA_GBA")) define("ZONA_ES_CABA_GBA", $es_caba_gba);
        if (!defined("ZONA_TEXTO_DINAMICO")) define("ZONA_TEXTO_DINAMICO", $texto_dinamico);
        if (!defined("ZONA_SLUG")) define("ZONA_SLUG", $slug_puro);

        // CARGAR CONTENIDO UNICO POR ZONA Y TIPO DESDE JSON (PARA EVITAR DUPLICATE CONTENT)
        $ContenidoZonas = cargarZonasContenido();
        $ZonaContenidoUnico = '';
        if (isset($ContenidoZonas[$slug_puro])) {
            $ZonaContenidoUnico = ($tipo_landing === 'despidos' && isset($ContenidoZonas[$slug_puro]['despidos']['parrafo_local']))
                ? $ContenidoZonas[$slug_puro]['despidos']['parrafo_local']
                : ($ContenidoZonas[$slug_puro]['parrafo_local'] ?? '');
        }

        // FALLBACK: FRASE GENERICA SI NO HAY CONTENIDO PERSONALIZADO
        if (empty($ZonaContenidoUnico)) {
            $frasesAccidentes = [
                "Si sufriste un accidente de trabajo en %s, podes reclamar una indemnizacion. Te ayudamos en todo el proceso, desde la denuncia hasta el cobro.",
                "En %s ofrecemos asesoramiento legal especializado para trabajadores que sufrieron accidentes laborales. Consultanos sin costo y conoce tus derechos.",
                "Si trabajas en %s y sufriste un accidente de trabajo, nuestro equipo de abogados laboralistas esta listo para ayudarte a reclamar tu indemnizacion.",
                "En %s brindamos atencion personalizada a trabajadores que necesitan reclamar una indemnizacion por accidente laboral. Te explicamos todo en palabras simples.",
                "Nuestro estudio juridico en %s esta dedicado a defender los derechos de los trabajadores accidentados. Tenemos la experiencia para asesorarte.",
                "Si sufriste un accidente laboral en %s, no esperes mas. Reclama la indemnizacion que te corresponde por ley. Te acompanamos en cada paso.",
                "En %s ayudamos a trabajadores que sufrieron accidentes en su lugar de trabajo. Gestionamos tu reclamo ante la ART para que cobres lo justo.",
                "Si te accidentaste trabajando en %s, la ART debe indemnizarte. Te explicamos tus derechos y te guiamos en el reclamo sin costo.",
                "En %s contamos con abogados especialistas en accidentes de trabajo. Analizamos tu caso y te representamos ante la ART y comisiones medicas.",
                "Si sufriste un accidente en %s mientras trabajabas, podes obtener una indemnizacion. Te ayudamos desde la denuncia inicial hasta el cobro final."
            ];
            $indice = abs(crc32($slug_puro)) % count($frasesAccidentes);
            $ZonaContenidoUnico = sprintf($frasesAccidentes[$indice], $nombre_zona_plano);
        }

        if (!defined("ZONA_CONTENIDO_UNICO")) define("ZONA_CONTENIDO_UNICO", $ZonaContenidoUnico);

        // DETECTAR ZONAS PRINCIPALES (CON OFICINA PROPIA) PARA USAR TEMPLATE DEDICADO
        $zonas_principales = ['caba-y-gba', 'rosario', 'neuquen-y-rio-negro', 'salta', 'cordoba', 'mendoza'];
        $es_zona_principal = in_array($slug_puro, $zonas_principales);

        if ($es_zona_principal) {
            $this->configurarZonaPrincipal($slug_puro, $tipo_landing, $ContenidoZonas);
            $vistaLanding = 'landing-zona';
        } else {
            $vistaLanding = 'inicio';
        }

        $this->renderPagina($seoSlugZona, $slug, $vistaLanding, 'home zona-land', [
            'MetaTitulo' => $MetaTitulo,
            'MetaDescripcion' => $MetaDescripcion,
            'MetaKeywords' => $MetaKeywords,
            'MetaRobots' => $MetaRobots ?? null,
        ]);
    }

    // ============================================================
    // BAREMO LABORAL 2026 - PAGINAS DE LESIONES
    // ============================================================
    private function getBaremoLesiones() {
        $rutaData = __DIR__ . '/../../vistas/paginas/lesiones_data.php';
        if (file_exists($rutaData)) {
            return require $rutaData;
        }
        return [];
    }

    public function BaremoLesion($slug = null) {
        if (!$slug) {
            header("Location: " . $this->baseUrl . "tabla-incapacidad");
            exit;
        }

        $lesiones = $this->getBaremoLesiones();
        if (!isset($lesiones[$slug])) {
            header("Location: " . $this->baseUrl . "tabla-incapacidad");
            exit;
        }

        $baremo = $lesiones[$slug];
        $seoData = getSEOData('baremo-' . $slug);

        $this->renderPagina('baremo-' . $slug, 'baremo/' . $slug, 'baremo-lesion', 'interna', [
            'MetaTitulo' => $seoData['titulo'] ?? ($baremo['titulo'] . ' | DerechosART'),
            'MetaDescripcion' => $seoData['descripcion'] ?? $baremo['lead'],
            'MetaKeywords' => $seoData['keywords'] ?? 'baremo 2026, incapacidad laboral, ' . $baremo['tag'],
            'extra' => ['baremo' => $baremo],
        ]);
    }

    // ============================================================
    // PREGUNTAS FRECUENTES IA - 500 RESPUESTAS
    // ============================================================
    public function PreguntasFrecuentes($categoria = null) {
        $rutaData = __DIR__ . '/../../vistas/paginas/preguntas_ia.php';
        if (!file_exists($rutaData)) {
            header("Location: " . $this->baseUrl . "faq");
            exit;
        }
        $preguntas = require $rutaData;

        // FUENTE UNICA DE SLUGS: normalizarSlugFaq() + generarSlugsPreguntas() (metodos privados de esta clase)
        // FILTRAR POR CATEGORIA SI SE SOLICITA (COMPARA CON SLUG NORMALIZADO SIN ACENTOS)
        $categoriaActual = null;
        if ($categoria) {
            $categoriaLimpia = strtolower(htmlspecialchars_decode(urldecode($categoria)));
            $categoriaLimpiaNorm = $this->normalizarSlugFaq($categoriaLimpia);
            foreach ($preguntas as $p) {
                $catNorm = $this->normalizarSlugFaq($p['categoria']);
                if ($catNorm === $categoriaLimpiaNorm) {
                    $categoriaActual = $p['categoria'];
                    break;
                }
            }
        }

        // OBTENER CATEGORIAS UNICAS
        $categorias = [];
        foreach ($preguntas as $p) {
            $cat = !empty($p['categoria']) ? $p['categoria'] : null;
            if ($cat && !in_array($cat, $categorias)) {
                $categorias[] = $p['categoria'];
            }
        }
        sort($categorias);

        // MAPA DE SLUGS NORMALIZADOS POR CATEGORIA (PARA LINKS Y CANONICAL SIN ACENTOS)
        $slugsCategoria = [];
        foreach ($categorias as $cat) {
            $slugsCategoria[$cat] = $this->normalizarSlugFaq($cat);
        }

        // MAPA DE SLUGS POR PREGUNTA (id => slug) PARA LOS LINKS A LAS PAGINAS HOJA
        $slugsPregunta = $this->generarSlugsPreguntas($preguntas);

        // FILTRAR PREGUNTAS
        $preguntasFiltradas = $categoriaActual
            ? array_values(array_filter($preguntas, function($p) use ($categoriaActual) {
                return $p['categoria'] === $categoriaActual;
            }))
            : $preguntas;

        // SEO GENERICO DE FALLBACK
        $seoData = getSEOData('preguntas-frecuentes');
        $MetaTitulo = $seoData['titulo'];
        $MetaDescripcion = $seoData['descripcion'];
        $MetaKeywords = $seoData['keywords'];

        // SEO DINAMICO POR CATEGORIA PARA POSICIONAR CADA GRUPO DE PREGUNTAS
        if ($categoriaActual) {
            $seoPorCategoria = [
                'Accidente de Trabajo' => [
                    'titulo' => 'Preguntas sobre Accidentes de Trabajo | Respuestas y Derechos ART',
                    'descripcion' => 'Respuestas a las dudas más frecuentes sobre accidentes laborales: denuncia, rechazo de la ART, plazos y cobro de indemnización.',
                    'keywords' => 'accidente de trabajo preguntas, denuncia accidente laboral, rechazo ART, plazos accidente trabajo'
                ],
                'Accidente In Itinere' => [
                    'titulo' => 'Accidente In Itinere: Preguntas y Respuestas | DerechosART',
                    'descripcion' => 'Todo sobre el accidente in itinere: qué cubre la ART, cómo denunciarlo, requisitos del trayecto y reclamo de indemnización.',
                    'keywords' => 'accidente in itinere, accidente camino al trabajo, trayecto laboral ART, in itinere cobertura'
                ],
                'Alta Médica' => [
                    'titulo' => 'Alta Médica de la ART: Preguntas y Respuestas | DerechosART',
                    'descripcion' => 'Qué hacer cuando la ART te da el alta: plazos para reincorporarte al tratamiento, divergencia en el alta y reclamo de secuelas.',
                    'keywords' => 'alta médica ART, divergencia en el alta, reingreso al tratamiento, alta prematura ART, sigo con dolor después del alta'
                ],
                'ART y Cobertura' => [
                    'titulo' => 'ART y Cobertura: Preguntas Frecuentes | DerechosART',
                    'descripcion' => 'Qué cubre la ART, qué prestaciones incluye, cómo saber tu aseguradora y qué hacer si no te brinda atención.',
                    'keywords' => 'qué cubre la ART, cobertura ART, prestaciones ART, no me atiende la ART, saber mi ART'
                ],
                'Cirugía' => [
                    'titulo' => 'Cirugías por Accidente de Trabajo: Preguntas y Respuestas | DerechosART',
                    'descripcion' => 'Cobertura de cirugías por la ART, prótesis, rehabilitación postquirúrgica y plazos de la aseguradora.',
                    'keywords' => 'cirugía ART, operación accidente laboral, prótesis ART, cirugía cobertura ART'
                ],
                'Comisión Médica' => [
                    'titulo' => 'Comisión Médica: Preguntas Frecuentes | DerechosART',
                    'descripcion' => 'Cómo funcionan las Comisiones Médicas de la SRT: trámites, plazos, junta médica y cómo impugnar la incapacidad.',
                    'keywords' => 'comisión médica SRT, junta médica, impugnar incapacidad, trámite comisión médica, porcentaje incapacidad'
                ],
                'Indemnización' => [
                    'titulo' => 'Indemnización por ART: Preguntas y Respuestas | DerechosART',
                    'descripcion' => 'Cuánto puedo cobrar, cómo se calcula la indemnización por accidente laboral, plazos y qué hacer si no te pagan.',
                    'keywords' => 'indemnización ART, cuánto cobro por accidente laboral, cálculo indemnización, no me paga la ART'
                ],
                'Juicio Laboral' => [
                    'titulo' => 'Juicio Laboral por Accidente de Trabajo: Preguntas | DerechosART',
                    'descripcion' => 'Cómo es el juicio contra la ART, plazos, costos, cuánto tarda y qué necesito para reclamar en la justicia.',
                    'keywords' => 'juicio contra la ART, demanda ART, juicio laboral accidente, abogado juicio ART'
                ],
                'Lesiones' => [
                    'titulo' => 'Lesiones por Accidente Laboral: Preguntas y Respuestas | DerechosART',
                    'descripcion' => 'Cobertura y reclamo por lesiones de trabajo: fracturas, amputaciones, secuelas y porcentajes de incapacidad.',
                    'keywords' => 'lesiones accidente laboral, fractura trabajo ART, secuelas incapacidad, baremo lesiones'
                ],
                'Tipos de Incapacidad' => [
                    'titulo' => 'Tipos de Incapacidad Laboral: Preguntas y Respuestas | DerechosART',
                    'descripcion' => 'Incapacidad laboral temporaria, permanente, parcial y total: qué significa cada tipo y cómo impacta en tu indemnización.',
                    'keywords' => 'tipos de incapacidad laboral, incapacidad permanente, ILT IPP, incapacidad laboral temporaria'
                ],
            ];

            $seoCat = $seoPorCategoria[$categoriaActual] ?? null;
            if ($seoCat) {
                $MetaTitulo = $seoCat['titulo'];
                $MetaDescripcion = $seoCat['descripcion'];
                $MetaKeywords = $seoCat['keywords'];
            } else {
                $MetaTitulo = 'Preguntas sobre ' . $categoriaActual . ' | DerechosART';
                $MetaDescripcion = 'Respuestas claras a las dudas más frecuentes sobre ' . mb_strtolower($categoriaActual, 'UTF-8') . ' en accidentes laborales y ART.';
            }
}

        $this->renderPagina('preguntas-frecuentes', 'preguntas-frecuentes' . ($categoriaActual ? "/" . $slugsCategoria[$categoriaActual] : ''), 'preguntas-frecuentes', 'interna', [
            'MetaTitulo' => $MetaTitulo,
            'MetaDescripcion' => $MetaDescripcion,
            'MetaKeywords' => $MetaKeywords,
            'extra' => [
                'preguntas' => $preguntas,
                'preguntasFiltradas' => $preguntasFiltradas,
                'categoriaActual' => $categoriaActual,
                'categorias' => $categorias,
                'slugsCategoria' => $slugsCategoria,
                'slugsPregunta' => $slugsPregunta,
            ],
        ]);
    }

    public function PreguntaFaq($catSlug, $preguntaSlug) {
        // REDIRECCION 301 DESDE SLUGS LEGACY TRAS ELIMINAR PREGUNTAS HOMONIMAS DUPLICADAS
        if ($catSlug === 'art-y-cobertura' && $preguntaSlug === 'la-art-me-puede-rechazar-la-denuncia-del-accidente-2') {
            header("Location: " . $this->baseUrl . "preguntas-frecuentes/art-y-cobertura/la-art-me-puede-rechazar-la-denuncia-del-accidente", true, 301);
            exit;
        }
        if ($catSlug === 'art-y-cobertura' && $preguntaSlug === 'como-calcula-la-art-la-indemnizacion-por-incapacidad') {
            header("Location: " . $this->baseUrl . "preguntas-frecuentes/art-y-cobertura/como-se-calcula-la-indemnizacion-de-la-art", true, 301);
            exit;
        }

        $rutaData = __DIR__ . '/../../vistas/paginas/preguntas_ia.php';
        if (!file_exists($rutaData)) {
            header("Location: " . $this->baseUrl . "faq");
            exit;
        }
        $preguntas = require $rutaData;
        $slugsPregunta = $this->generarSlugsPreguntas($preguntas);

        // RESOLVER CATEGORIA POR SLUG
        $categoriaActual = null;
        $slugsCategoria = [];
        foreach ($preguntas as $p) {
            $cat = !empty($p['categoria']) ? $p['categoria'] : null;
            if ($cat && !isset($slugsCategoria[$cat])) {
                $slugsCategoria[$cat] = $this->normalizarSlugFaq($cat);
            }
        }
        $invertidosCategoria = array_flip($slugsCategoria);
        $categoriaActual = $invertidosCategoria[$catSlug] ?? null;

        if (!$categoriaActual) {
            header("Location: " . $this->baseUrl . "preguntas-frecuentes");
            exit;
        }

        // RESOLVER LA PREGUNTA POR SLUG DENTRO DE ESA CATEGORIA
        $pregunta = null;
        foreach ($preguntas as $p) {
            if (($p['categoria'] ?? null) === $categoriaActual && ($slugsPregunta[$p['id']] ?? null) === $preguntaSlug) {
                $pregunta = $p;
                break;
            }
        }

        if (!$pregunta) {
            header("Location: " . $this->baseUrl . "preguntas-frecuentes/" . $catSlug);
            exit;
        }

        // CATEGORIAS PARA EL SIDEBAR (RECICLA $slugsCategoria AUN SIN FILTRAR)
        $categorias = array_keys($slugsCategoria);
        sort($categorias);

        // CONTEO POR CATEGORIA PARA EL SIDEBAR (MISMO PATRON QUE EL HUB: NUMERO EN EL CIRCULO + NOMBRE FUERA)
        $conteoCategorias = [];
        foreach ($preguntas as $p) {
            $cat = !empty($p['categoria']) ? $p['categoria'] : null;
            if ($cat) $conteoCategorias[$cat] = ($conteoCategorias[$cat] ?? 0) + 1;
        }
        $totalPreguntas = count($preguntas);

        // PREGUNTAS RELACIONADAS DE LA MISMA CATEGORIA (MAX 5) PARA LINKS INTERNOS
        $relacionadas = [];
        foreach ($preguntas as $p) {
            if ($p['id'] === $pregunta['id']) continue;
            if (($p['categoria'] ?? null) === $categoriaActual) {
                $relacionadas[] = $p;
            }
            if (count($relacionadas) >= 5) break;
        }

        // GUIAS DEL BLOG RELACIONADAS CON ESTA HOJA (FUENTE UNICA: guiasBlogPorFaq())
        // TITULO REAL DESDE SEO_PAGES (getSEOData) Y URL REAL DE getBlogPosts()
        $guiasRelacionadas = [];
        $mapaGuias = guiasBlogPorFaq();
        if (!empty($mapaGuias[$pregunta['id']])) {
            $blogPorSlug = [];
            foreach ($this->getBlogPosts() as $b) {
                $blogPorSlug[$b['slug']] = $b;
            }
            foreach ($mapaGuias[$pregunta['id']] as $blogSlug) {
                if (!isset($blogPorSlug[$blogSlug])) continue;
                $seoBlog = getSEOData($blogPorSlug[$blogSlug]['seo_slug']);
                $tituloBlog = !empty($seoBlog['titulo'])
                    ? limpiarNombreBreadcrumb($seoBlog['titulo'])
                    : formatearNombreSlug($blogSlug);
                $guiasRelacionadas[] = [
                    'titulo' => $tituloBlog,
                    'url' => rtrim(SITE_URL, '/') . '/blog/' . $blogSlug,
                ];
            }
        }

        // SEO DINAMICO POR PREGUNTA (LA PREGUNTA EN SINOPSIS CON ACENTOS)
        $MetaTitulo = htmlspecialchars_decode($pregunta['pregunta']) . ' | DerechosART';
        $MetaDescripcion = trim(htmlToSchemaText($pregunta['respuesta_corta']));
        $MetaDescripcion = mb_substr($MetaDescripcion, 0, 155, 'UTF-8');

        $cantidadRespuesta = strlen($pregunta['respuesta_completa']);

        // PASS 2: NOINDEX EN HOJAS CON RESPUESTA FINA (< 1KB) PARA EVITAR CONTENIDO POBRE INDEXADO
        // SOLO LAS HOJAS CON RESPUESTA REAL (> 1KB) VAN AL SITEMAP EN Sitemap()
        $MetaRobots = $cantidadRespuesta > 1024 ? 'index, follow' : 'noindex, follow';

        $this->renderPagina('preguntas-frecuentes', 'preguntas-frecuentes/' . $catSlug . '/' . $preguntaSlug, 'faq-pregunta', 'interna', [
            'MetaTitulo' => $MetaTitulo,
            'MetaDescripcion' => $MetaDescripcion,
            'MetaKeywords' => 'preguntas frecuentes ART, ' . mb_strtolower($categoriaActual, 'UTF-8'),
            'MetaRobots' => $MetaRobots,
            'extra' => [
                'pregunta' => $pregunta,
                'categoriaActual' => $categoriaActual,
                'categorias' => $categorias,
                'slugsCategoria' => $slugsCategoria,
                'slugsPregunta' => $slugsPregunta,
                'preguntasRelacionadas' => $relacionadas,
                'guiasRelacionadas' => $guiasRelacionadas,
                'cantidadRespuesta' => $cantidadRespuesta,                'conteoCategorias' => $conteoCategorias,
                'totalPreguntas' => $totalPreguntas,
            ],
        ]);
    }

    public function blogIndex() {
        // ITEMLIST DEL INDICE DEL BLOG (AEO / GEO): ORDEN getBlogPosts() (MAS NUEVO PRIMERO)
        $itemsBlog = [];
        foreach ($this->getBlogPosts() as $post) {
            $seo = getSEOData($post['seo_slug']);
            $titulo = !empty($seo['titulo'])
                ? limpiarNombreBreadcrumb($seo['titulo'])
                : formatearNombreSlug($post['slug']);
            $itemsBlog[] = [
                'titulo' => $titulo,
                'url' => rtrim(SITE_URL, '/') . '/blog/' . $post['slug'],
            ];
        }
        $this->renderPagina('blog-index', 'blog', 'blog-index', 'blog-index-page', [
            'extra' => [
                'itemsBlog' => $itemsBlog,
            ],
        ]);
    }

    private function getBlogPosts() {
        return [
            [
                'slug' => 'cuanto-paga-art-puntos-sutura-cicatrices',
                'vista' => 'blog-cuanto-paga-art-puntos-sutura-cicatrices',
                'seo_slug' => 'blog-cuanto-paga-art-puntos-sutura-cicatrices',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-12-22T16:45:00-03:00',
                'fecha_modificacion' => '2026-12-22T16:45:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'cuanto-paga-art-rotura-manguito-rotador',
                'vista' => 'blog-cuanto-paga-art-rotura-manguito-rotador',
                'seo_slug' => 'blog-cuanto-paga-art-rotura-manguito-rotador',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-12-21T18:00:00-03:00',
                'fecha_modificacion' => '2026-12-21T18:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'me-despidieron-estando-enfermo-enfermedad-inculpable-derechos',
                'vista' => 'blog-me-despidieron-estando-enfermo-enfermedad-inculpable-derechos',
                'seo_slug' => 'blog-me-despidieron-estando-enfermo-enfermedad-inculpable-derechos',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-12-16T13:00:00-03:00',
                'fecha_modificacion' => '2026-12-16T13:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'me-despidieron-en-periodo-de-prueba-puedo-reclamar',
                'vista' => 'blog-me-despidieron-en-periodo-de-prueba-puedo-reclamar',
                'seo_slug' => 'blog-me-despidieron-en-periodo-de-prueba-puedo-reclamar',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-12-16T12:00:00-03:00',
                'fecha_modificacion' => '2026-12-16T12:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'comision-medica-cordoba-guia',
                'vista' => 'blog-comision-medica-cordoba',
                'seo_slug' => 'blog-comision-medica-cordoba',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-12-16T11:00:00-03:00',
                'fecha_modificacion' => '2026-12-16T11:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'me-obligan-a-renunciar-despido-indirecto',
                'vista' => 'blog-me-obligan-a-renunciar-despido-indirecto',
                'seo_slug' => 'blog-me-obligan-a-renunciar-despido-indirecto',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-12-16T10:00:00-03:00',
                'fecha_modificacion' => '2026-12-16T10:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'la-art-no-autoriza-tratamiento-ni-estudios-que-hacer',
                'vista' => 'blog-art-no-autoriza-tratamiento-ni-estudios-que-hacer',
                'seo_slug' => 'blog-la-art-no-autoriza-tratamiento-ni-estudios-que-hacer',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-12-14T10:00:00-03:00',
                'fecha_modificacion' => '2026-12-14T10:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'cuanto-tarda-indemnizacion-accidente-laboral',
                'vista' => 'blog-cuanto-tarda-indemnizacion-accidente-laboral',
                'seo_slug' => 'blog-cuanto-tarda-indemnizacion-accidente-laboral',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-12-07T12:30:00-03:00',
                'fecha_modificacion' => '2026-12-07T12:30:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'incapacidad-parcial-total-gran-invalidez-art',
                'vista' => 'blog-incapacidad-parcial-total-gran-invalidez-art',
                'seo_slug' => 'blog-incapacidad-parcial-total-gran-invalidez-art',
                'categoria' => 'Baremo laboral',
                'fecha_publicacion' => '2026-12-15T10:00:00-03:00',
                'fecha_modificacion' => '2026-12-15T10:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'ingreso-base-art-que-sueldo-toma-indemnizacion',
                'vista' => 'blog-ingreso-base-art-que-sueldo-toma-indemnizacion',
                'seo_slug' => 'blog-ingreso-base-art-que-sueldo-toma-indemnizacion',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-12-03T09:00:00-03:00',
                'fecha_modificacion' => '2026-12-03T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'fallo-aquino-demanda-civil-accidente-trabajo',
                'vista' => 'blog-fallo-aquino-demanda-civil-accidente-trabajo',
                'seo_slug' => 'blog-fallo-aquino-demanda-civil-accidente-trabajo',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-11-27T12:00:00-03:00',
                'fecha_modificacion' => '2026-11-27T12:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'fallo-oliva-intereses-indemnizacion-laboral',
                'vista' => 'blog-fallo-oliva-intereses-indemnizacion-laboral',
                'seo_slug' => 'blog-fallo-oliva-intereses-indemnizacion-laboral',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-11-20T12:00:00-03:00',
                'fecha_modificacion' => '2026-11-20T12:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'cuanto-paga-la-art-por-fractura-de-clavicula',
                'vista' => 'blog-cuanto-paga-art-fractura-clavicula',
                'seo_slug' => 'blog-cuanto-paga-art-fractura-clavicula',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-11-17T13:30:00-03:00',
                'fecha_modificacion' => '2026-11-17T13:30:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'despido-sin-causa-indemnizacion-2026-reforma-laboral',
                'vista' => 'blog-despido-sin-causa-indemnizacion-2026-reforma-laboral',
                'seo_slug' => 'blog-despido-sin-causa-indemnizacion-2026-reforma-laboral',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-11-02T09:00:00-03:00',
                'fecha_modificacion' => '2026-11-02T09:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => '8-mitos-sobre-la-art-que-te-hacen-perder-derechos',
                'vista' => 'blog-8-mitos-sobre-la-art-que-te-hacen-perder-derechos',
                'seo_slug' => 'blog-8-mitos-sobre-la-art-que-te-hacen-perder-derechos',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-11-04T09:00:00-03:00',
                'fecha_modificacion' => '2026-11-04T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'como-apelar-dictamen-comision-medica',
                'vista' => 'blog-apelar-dictamen-comision-medica',
                'seo_slug' => 'blog-apelar-dictamen-comision-medica',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-11-03T14:00:00-03:00',
                'fecha_modificacion' => '2026-11-03T14:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'examen-comision-medica-preguntas-preparacion',
                'vista' => 'blog-examen-comision-medica',
                'seo_slug' => 'blog-examen-comision-medica',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-10-31T13:45:00-03:00',
                'fecha_modificacion' => '2026-10-31T13:45:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'telegrama-laboral-modelos-accidente-despido',
                'vista' => 'blog-telegrama-laboral-modelos-accidente-despido',
                'seo_slug' => 'blog-telegrama-laboral-modelos-accidente-despido',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-10-30T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-30T09:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'comision-medica-rosario-guia',
                'vista' => 'blog-comision-medica-rosario',
                'seo_slug' => 'blog-comision-medica-rosario',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-10-27T10:30:00-03:00',
                'fecha_modificacion' => '2026-10-27T10:30:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'comision-medica-caba-guia',
                'vista' => 'blog-comision-medica-caba',
                'seo_slug' => 'blog-comision-medica-caba',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-10-27T08:40:00-03:00',
                'fecha_modificacion' => '2026-10-27T08:40:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'comision-medica-la-plata-guia',
                'vista' => 'blog-comision-medica-la-plata',
                'seo_slug' => 'blog-comision-medica-la-plata',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-10-27T07:30:00-03:00',
                'fecha_modificacion' => '2026-10-27T07:30:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'alta-medica-vuelta-al-trabajo-empleador-no-reincorpora',
                'vista' => 'blog-alta-medica-vuelta-al-trabajo-empleador-no-reincorpora',
                'seo_slug' => 'blog-alta-medica-vuelta-al-trabajo-empleador-no-reincorpora',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-10-30T10:00:00-03:00',
                'fecha_modificacion' => '2026-10-30T10:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'cuanto-cobra-abogado-accidente-laboral',
                'vista' => 'blog-cuanto-cobra-abogado-accidente-laboral',
                'seo_slug' => 'blog-cuanto-cobra-abogado-accidente-laboral',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-10-30T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-30T09:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'enfermedad-profesional-como-se-reconoce-si-art-dice-que-no-figura-en-el-listado',
                'vista' => 'blog-enfermedad-profesional-como-se-reconoce-si-art-dice-que-no-figura-en-el-listado',
                'seo_slug' => 'blog-enfermedad-profesional-como-se-reconoce-si-art-dice-que-no-figura-en-el-listado',
                'categoria' => 'Enfermedades profesionales',
                'fecha_publicacion' => '2026-10-21T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-21T09:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'cuanto-paga-la-art-por-tendinitis-de-hombro',
                'vista' => 'blog-cuanto-paga-art-tendinitis-hombro',
                'seo_slug' => 'blog-cuanto-paga-art-tendinitis-hombro',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-10-20T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-20T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'accidente-in-itinere-como-denunciar',
                'vista' => 'blog-accidente-in-itinere-como-denunciar',
                'seo_slug' => 'blog-accidente-in-itinere-como-denunciar',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-10-19T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-19T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'incapacidad-laboral-temporaria-ilt',
                'vista' => 'blog-incapacidad-laboral-temporaria-ilt',
                'seo_slug' => 'blog-incapacidad-laboral-temporaria-ilt',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-10-16T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-16T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'despido-con-licencia-por-accidente-de-trabajo',
                'vista' => 'blog-despido-con-licencia-por-accidente',
                'seo_slug' => 'blog-despido-con-licencia-por-accidente',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-10-13T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-13T09:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'examen-preocupacional',
                'vista' => 'blog-examen-preocupacional',
                'seo_slug' => 'blog-examen-preocupacional',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-10-01T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-01T09:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'cuanto-paga-la-art-por-tunel-carpiano',
                'vista' => 'blog-cuanto-paga-art-tunel-carpiano',
                'seo_slug' => 'blog-cuanto-paga-art-tunel-carpiano',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-09-28T09:00:00-03:00',
                'fecha_modificacion' => '2026-09-28T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'cuanto-paga-la-art-por-hernia-de-disco',
                'vista' => 'blog-cuanto-paga-art-hernia-de-disco',
                'seo_slug' => 'blog-cuanto-paga-art-hernia-de-disco',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-09-28T09:00:00-03:00',
                'fecha_modificacion' => '2026-09-28T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'cuanto-paga-la-art-por-meniscos',
                'vista' => 'blog-cuanto-paga-art-meniscos',
                'seo_slug' => 'blog-cuanto-paga-art-meniscos',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-09-28T09:00:00-03:00',
                'fecha_modificacion' => '2026-09-28T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'cuanto-paga-la-art-por-lumbalgia',
                'vista' => 'blog-cuanto-paga-art-lumbalgia',
                'seo_slug' => 'blog-cuanto-paga-art-lumbalgia',
                'categoria' => 'Cuánto paga la ART',
                'fecha_publicacion' => '2026-09-28T09:00:00-03:00',
                'fecha_modificacion' => '2026-09-28T09:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'nuevos-pisos-minimos-indemnizacion-2026',
                'vista' => 'blog-pisos-minimos-indemnizacion-2026',
                'seo_slug' => 'blog-pisos-minimos-indemnizacion-2026',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-09-25T09:30:00-03:00',
                'fecha_modificacion' => '2026-09-25T09:30:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'despido-en-negro',
                'vista' => 'blog-despidos-en-negro',
                'seo_slug' => 'blog-despidos-en-negro',
                'categoria' => 'Despidos',
                'fecha_publicacion' => '2026-09-25T09:00:00-03:00',
                'fecha_modificacion' => '2026-09-25T09:00:00-03:00',
                'autor' => 'athina-pereyra',
            ],
            [
                'slug' => 'comision-medica-neuquen-guia',
                'vista' => 'blog-comision-medica-neuquen',
                'seo_slug' => 'blog-comision-medica-neuquen',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-08-11T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-27T09:05:00-03:00',
                'autor' => 'maria-jose-zalazar',
            ],
            [
                'slug' => 'comision-medica-cipolletti-guia',
                'vista' => 'blog-comision-medica-cipolletti',
                'seo_slug' => 'blog-comision-medica-cipolletti',
                'categoria' => 'Comisión médica',
                'fecha_publicacion' => '2026-08-11T09:00:00-03:00',
                'fecha_modificacion' => '2026-10-27T09:10:00-03:00',
                'autor' => 'maria-jose-zalazar',
            ],
            [
                'slug' => 'accidente-laboral-guia-2026',
                'vista' => 'blog-guia-accidentes',
                'seo_slug' => 'blog-accidente-laboral',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-05-14T09:00:00-03:00',
                'fecha_modificacion' => '2026-06-03T18:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'art-rechazo-accidente-laboral',
                'vista' => 'blog-art-rechazo',
                'seo_slug' => 'blog-art-rechazo',
                'categoria' => 'Rechazo de ART',
                'fecha_publicacion' => '2026-06-25T10:00:00-03:00',
                'fecha_modificacion' => '2026-06-25T10:00:00-03:00',
                'autor' => 'maria-jose-zalazar',
            ],
            [
                'slug' => 'me-dieron-el-alta-de-la-art-pero-sigo-con-dolor-que-hacer',
                'vista' => 'blog-alta-medica-dolor',
                'seo_slug' => 'blog-alta-medica-dolor',
                'categoria' => 'Divergencia de alta',
                'fecha_publicacion' => '2026-07-02T12:00:00-03:00',
                'fecha_modificacion' => '2026-07-02T12:00:00-03:00',
                'autor' => 'romina-koniuch',
            ],
            [
                'slug' => 'baremo-2026-completo-explicado',
                'vista' => 'blog-baremo-2026',
                'seo_slug' => 'blog-baremo-2026',
                'categoria' => 'Baremo laboral',
                'fecha_publicacion' => '2026-07-10T09:00:00-03:00',
                'fecha_modificacion' => '2026-07-10T09:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'amputacion-dedo-accidente-laboral',
                'vista' => 'blog-amputacion-dedo',
                'seo_slug' => 'blog-amputacion-dedo',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-08-24T10:00:00-03:00',
                'fecha_modificacion' => '2026-08-24T10:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
            [
                'slug' => 'que-cubre-la-art-y-que-no',
                'vista' => 'blog-que-cubre-la-art',
                'seo_slug' => 'blog-que-cubre-la-art',
                'categoria' => 'Accidentes laborales',
                'fecha_publicacion' => '2026-09-24T09:00:00-03:00',
                'fecha_modificacion' => '2026-09-24T09:00:00-03:00',
                'autor' => 'nair-chemes',
            ],
        ];
    }

    public function blog($slug = null) {
        if (!$slug) {
            header("Location: " . $this->baseUrl . "blog");
            exit;
        }

        $post = null;
        foreach ($this->getBlogPosts() as $p) {
            if ($p['slug'] === $slug) {
                $post = $p;
                break;
            }
        }

        if (!$post) {
            header("Location: " . $this->baseUrl . "inicio");
            exit;
        }

        $seoData = getSEOData($post['seo_slug']);
        $MetaTitulo = $seoData['titulo'];
        $MetaDescripcion = $seoData['descripcion'];
        $MetaKeywords = $seoData['keywords'];

        $FechaPublicacionBlog = $post['fecha_publicacion'];
        $FechaModificacionBlog = $post['fecha_modificacion'];
        $AutorBlogSlug = $post['autor'];
        $SeccionBlog = $post['categoria'] ?? '';

        // EXTRACTO DE 5000 CARACTERES PARA articleBody EN SCHEMA BLOGPOSTING
        $vista = $post['vista'];
        $RutaVistaBlog = __DIR__ . "/../../vistas/paginas/$vista.php";
        $PalabrasBlog = 0;
        if (file_exists($RutaVistaBlog)) {
            $HtmlBlog = file_get_contents($RutaVistaBlog);
            $HtmlBlog = preg_replace('/<\?.*?\?>/s', '', $HtmlBlog); // STRIP PHP Y SHORT-TAGS DE ECO
            $TextoPlano = strip_tags($HtmlBlog); // STRIP HTML
            $TextoPlano = html_entity_decode($TextoPlano, ENT_QUOTES | ENT_HTML5, 'UTF-8'); // DECODIFICAR ENTIDADES
            $TextoPlano = preg_replace('/\s+/u', ' ', $TextoPlano); // NORMALIZAR ESPACIOS
            $TextoPlano = trim($TextoPlano);
            // wordCount A PARTIR DEL TEXTO PLANO COMPLETO (MISMA FUENTE QUE articleBody)
            $PalabrasBlog = count(preg_split('/\s+/u', $TextoPlano, -1, PREG_SPLIT_NO_EMPTY));
            $CuerpoArticuloBlog = mb_substr($TextoPlano, 0, 5000);
        } else {
            $CuerpoArticuloBlog = '';
        }

        $this->renderPagina($post['seo_slug'], 'blog/' . $slug, $post['vista'], 'blog-post-page', [
            'MetaTitulo' => $MetaTitulo,
            'MetaDescripcion' => $MetaDescripcion,
            'MetaKeywords' => $MetaKeywords,
            'extra' => [
                'FechaPublicacionBlog' => $FechaPublicacionBlog,
                'FechaModificacionBlog' => $FechaModificacionBlog,
                'AutorBlogSlug' => $AutorBlogSlug,
                'CuerpoArticuloBlog' => $CuerpoArticuloBlog,
                'SeccionBlog' => $SeccionBlog,
                'PalabrasBlog' => $PalabrasBlog,
            ],
        ]);
    }

    // ============================================================
    // GENERADOR DINAMICO DE SITEMAP.XML (DESDE BD + contenido_zonas.json)
    // ============================================================
    private function getPaginasPrincipales() {
        return [
            ['loc' => '/', 'priority' => '1.00'],
            ['loc' => '/quienes-somos', 'priority' => '0.80'],
            ['loc' => '/accidentes-de-trabajo', 'priority' => '0.90'],
            ['loc' => '/despidos', 'priority' => '0.90'],
            ['loc' => '/enfermedades-profesionales', 'priority' => '0.85'],
            ['loc' => '/comisiones-medicas', 'priority' => '0.85'],
            ['loc' => '/buscador-comisiones', 'priority' => '0.85'],
            ['loc' => '/formularios-srt', 'priority' => '0.85'],
            ['loc' => '/tramites-srt', 'priority' => '0.85'],
            ['loc' => '/tabla-incapacidad', 'priority' => '0.85'],
            ['loc' => '/contacto', 'priority' => '0.80'],
            ['loc' => '/calculadora-accidentes', 'priority' => '0.90'],
            ['loc' => '/calculadora-despidos', 'priority' => '0.90'],
            ['loc' => '/que-hacer', 'priority' => '0.85'],
            ['loc' => '/cual-es-mi-art', 'priority' => '0.80'],
            ['loc' => '/zonas-atencion', 'priority' => '0.90'],
            ['loc' => '/blog', 'priority' => '0.90'],
            ['loc' => '/preguntas-frecuentes', 'priority' => '0.90'],
            ['loc' => '/faq', 'priority' => '0.80'],
            ['loc' => '/rechazo-del-siniestro', 'priority' => '0.70'],
            ['loc' => '/rechazo-de-enfermedad-no-listada', 'priority' => '0.70'],
            ['loc' => '/divergencia-en-el-alta-medica', 'priority' => '0.70'],
            ['loc' => '/divergencia-en-las-prestaciones', 'priority' => '0.70'],
            ['loc' => '/reingreso-al-tratamiento', 'priority' => '0.70'],
            ['loc' => '/divergencia-en-la-incapacidad', 'priority' => '0.70'],
            ['loc' => '/determinacion-de-incapacidad', 'priority' => '0.70'],
            ['loc' => '/valoracion-de-dano', 'priority' => '0.70'],
            ['loc' => '/fallecimiento-del-trabajador', 'priority' => '0.70'],
            ['loc' => '/baremo/fracturas-vertebrales', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-hombro', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-rodilla', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-mano-dedo', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-femur', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-tibia-perone', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-tobillo', 'priority' => '0.85'],
            ['loc' => '/baremo/amputaciones-miembro-superior', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-brazo-radio-cubito', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-cadera', 'priority' => '0.85'],
            ['loc' => '/baremo/lesion-dedos-pie', 'priority' => '0.85'],
            ['loc' => '/baremo/cicatrices-rostro', 'priority' => '0.85'],
            ['loc' => '/baremo/lesiones-oculares', 'priority' => '0.85'],
            ['loc' => '/baremo/enfermedades-profesionales', 'priority' => '0.85'],
            ['loc' => '/baremo/gran-invalidez', 'priority' => '0.85'],
            ['loc' => '/baremo/pisos-minimos-indemnizacion', 'priority' => '0.85'],
            ['loc' => '/baremo/fallecimiento-trabajador', 'priority' => '0.85'],
        ];
    }

    public function Sitemap() {
        header('Content-Type: application/xml; charset=utf-8');

        $siteUrl = rtrim(SITE_URL, '/');
        $hoy = date('Y-m-d');

        $paginasPrincipales = $this->getPaginasPrincipales();

        // ZONAS ESPECIALES (SIEMPRE INDEXABLES) + SLUGS CON CONTENIDO PARTEN DE FUENTE UNICA
        // (helpers.php: zonasEspecialesConfig() y cargarZonasContenido() con claves normalizadas)
        $zonasEspeciales = array_keys(zonasEspecialesConfig());
        $slugsValidos = array_keys(cargarZonasContenido());
        $slugsConContenido = array_fill_keys($slugsValidos, true);

        $slugsZona = array_unique(array_merge($zonasEspeciales, $slugsValidos));
        sort($slugsZona);

        // ARMAR XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // PAGINAS PRINCIPALES
        foreach ($paginasPrincipales as $pag) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$siteUrl}{$pag['loc']}</loc>\n";
            $xml .= "    <lastmod>{$hoy}</lastmod>\n";
            $xml .= "    <priority>{$pag['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        // POSTS DEL BLOG (DINAMICO DESDE getBlogPosts())
        foreach ($this->getBlogPosts() as $post) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$siteUrl}/blog/{$post['slug']}</loc>\n";
            $xml .= "    <lastmod>" . substr($post['fecha_modificacion'], 0, 10) . "</lastmod>\n";
            $xml .= "    <priority>0.80</priority>\n";
            $xml .= "  </url>\n";
        }

        // CATEGORIAS DE PREGUNTAS FRECUENTES (SUBPAGINAS CON SEO PROPIO)
        // + HOJAS INDIVIDUALES CON RESPUESTA REAL (> 1KB); EL RESTO ES NOINDEX (Paso 2)
        $rutaFaqData = __DIR__ . '/../../vistas/paginas/preguntas_ia.php';
        if (file_exists($rutaFaqData)) {
            $faqPreguntas = require $rutaFaqData;
            $slugsFaqCategoria = [];
            foreach ($faqPreguntas as $p) {
                $cat = !empty($p['categoria']) ? $p['categoria'] : null;
                if ($cat && !in_array($cat, $slugsFaqCategoria)) {
                    $slugsFaqCategoria[] = $cat;
                }
            }
            foreach ($slugsFaqCategoria as $cat) {
                $slugCat = $this->normalizarSlugFaq($cat);
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$siteUrl}/preguntas-frecuentes/{$slugCat}</loc>\n";
                $xml .= "    <lastmod>{$hoy}</lastmod>\n";
                $xml .= "    <priority>0.70</priority>\n";
                $xml .= "  </url>\n";
            }

            // HOJAS INDIVIDUALES CON RESPUESTA COMPLETA SIGNIFICATIVA (> 1KB)
            $slugsFaqPregunta = $this->generarSlugsPreguntas($faqPreguntas);
            $slugsFaqPreguntaCat = [];
            foreach ($faqPreguntas as $p) {
                if (empty($p['categoria'])) continue;
                $slugsFaqPreguntaCat[$p['id']] = $this->normalizarSlugFaq($p['categoria']);
            }
            foreach ($faqPreguntas as $p) {
                if (strlen($p['respuesta_completa']) <= 1024) continue;
                $catSlugHoja = $slugsFaqPreguntaCat[$p['id']] ?? '';
                $pregSlugHoja = $slugsFaqPregunta[$p['id']] ?? '';
                if ($catSlugHoja === '' || $pregSlugHoja === '') continue;
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$siteUrl}/preguntas-frecuentes/{$catSlugHoja}/{$pregSlugHoja}</loc>\n";
                $xml .= "    <lastmod>{$hoy}</lastmod>\n";
                $xml .= "    <priority>0.60</priority>\n";
                $xml .= "  </url>\n";
            }
        }

        // LANDINGS DE ZONAS
        foreach ($slugsZona as $slug) {
            // CONVERTIR SLUG A NOMBRE DE ZONA (mapa de acentos centralizado en helpers.php)
            $nombreZona = slugAZonaNombre($slug);

            // VALIDAR CONTRA ZONAS ESPECIALES O LOCALIDADES CON CONTENIDO EN JSON
            $esValida = in_array($nombreZona, array_values(zonasEspecialesConfig()))
                        || isset($slugsConContenido[$slug]);

            if (!$esValida) continue;

            $xml .= "  <url>\n";
            $xml .= "    <loc>{$siteUrl}/abogados-art-{$slug}</loc>\n";
            $xml .= "    <lastmod>{$hoy}</lastmod>\n";
            $xml .= "    <priority>0.60</priority>\n";
            $xml .= "  </url>\n";

            // SOLO EMITIR LANDING DE DESPIDOS PARA CABA Y GBA (REGLA DEL ESTUDIO)
            if ($slug === 'caba-y-gba') {
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$siteUrl}/abogados-despidos-{$slug}</loc>\n";
                $xml .= "    <lastmod>{$hoy}</lastmod>\n";
                $xml .= "    <priority>0.60</priority>\n";
                $xml .= "  </url>\n";
            }
        }

        $xml .= '</urlset>';

        echo $xml;
        exit();
    }

    // ============================================================
    // GENERADOR DINAMICO DE RSS 2.0 (/rss.xml) PARA SYNDICACION Y GEO
    // MISMA FUENTE QUE EL SITEMAP Y LOS LLMS: getBlogPosts() + getSEOData()
    // ============================================================
    public function Rss() {
        header('Content-Type: application/rss+xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600, stale-while-revalidate=86400');

        $siteUrl = rtrim(SITE_URL, '/');
        $posts = $this->getBlogPosts();

        $ultimaModificacion = '';
        foreach ($posts as $p) {
            if ($p['fecha_modificacion'] > $ultimaModificacion) {
                $ultimaModificacion = $p['fecha_modificacion'];
            }
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= "  <channel>\n";
        $xml .= '    <title>' . htmlspecialchars(SITE_NAME . ' - Guias de Derecho Laboral', ENT_QUOTES, 'UTF-8') . "</title>\n";
        $xml .= "    <link>{$siteUrl}/blog</link>\n";
        $xml .= '    <description>' . htmlspecialchars('Guias y articulos sobre accidentes de trabajo, reclamos a la ART, despidos e indemnizaciones en Argentina.', ENT_QUOTES, 'UTF-8') . "</description>\n";
        $xml .= "    <language>es-AR</language>\n";
        if ($ultimaModificacion !== '') {
            $xml .= '    <lastBuildDate>' . date(DATE_RSS, strtotime($ultimaModificacion)) . "</lastBuildDate>\n";
        }
        $xml .= '    <atom:link href="' . $siteUrl . '/rss.xml" rel="self" type="application/rss+xml" />' . "\n";

        foreach ($posts as $post) {
            $seo = getSEOData($post['seo_slug']);
            $enlace = "{$siteUrl}/blog/{$post['slug']}";

            $xml .= "    <item>\n";
            $xml .= '      <title>' . htmlspecialchars($seo['titulo'], ENT_QUOTES, 'UTF-8') . "</title>\n";
            $xml .= "      <link>{$enlace}</link>\n";
            $xml .= '      <guid isPermaLink="true">' . $enlace . "</guid>\n";
            $xml .= '      <pubDate>' . date(DATE_RSS, strtotime($post['fecha_publicacion'])) . "</pubDate>\n";
            if (!empty($post['categoria'])) {
                $xml .= '      <category>' . htmlspecialchars($post['categoria'], ENT_QUOTES, 'UTF-8') . "</category>\n";
            }
            $xml .= '      <description>' . htmlspecialchars($seo['descripcion'], ENT_QUOTES, 'UTF-8') . "</description>\n";
            $xml .= "    </item>\n";
        }

        $xml .= "  </channel>\n";
        $xml .= '</rss>';

        echo $xml;
        exit();
    }

    // ============================================================
    // GENERADOR DINAMICO DE LLMS.TXT Y LLMS-FULL.TXT (AEO/GEO)
    // MISMA FUENTE QUE EL SITEMAP: getPaginasPrincipales(), getBlogPosts() Y DATOS FAQ.
    // EL TEXTO LARGO (SECCIONES 1 A 5) VIVE EN src/plantillas/llms-full-prologo.txt
    // CON PLACEHOLDERS DE CONTEOS; EL DIRECTORIO DE ENLACES SE GENERA ACA.
    // ============================================================

    // QUITA ACENTOS Y NORMALIZA TIPOGRAFIA PARA EL ESTILO ASCII DE LOS ARCHIVOS LLMS
    private function llmsSinAcentos($texto) {
        $mapa = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N',
            '¿' => '', '¡' => '', '“' => '"', '”' => '"', '‘' => "'", '’' => "'",
            '–' => '-', '—' => '-', '…' => '...', '°' => ' grados', '·' => '-'
        ];
        return strtr($texto, $mapa);
    }

    // ETIQUETA LEGIBLE PARA UNA URL PRINCIPAL (MAPA CURADO + FALLBACK HUMANIZADO)
    private function llmsEtiquetaPrincipal($loc) {
        $mapa = [
            '/' => 'Inicio',
            '/quienes-somos' => 'Quienes Somos',
            '/accidentes-de-trabajo' => 'Accidentes de Trabajo',
            '/despidos' => 'Despidos Laborales',
            '/enfermedades-profesionales' => 'Enfermedades Profesionales',
            '/comisiones-medicas' => 'Comisiones Medicas',
            '/buscador-comisiones' => 'Buscador de Comisiones Medicas',
            '/formularios-srt' => 'Formularios SRT',
            '/tramites-srt' => 'Tramites ante la SRT',
            '/tabla-incapacidad' => 'Tabla de Incapacidad - Baremo 2026',
            '/contacto' => 'Contacto',
            '/calculadora-accidentes' => 'Calculadora de Indemnizacion por Accidente',
            '/calculadora-despidos' => 'Calculadora de Indemnizacion por Despido',
            '/que-hacer' => 'Que Hacer Ante un Accidente Laboral',
            '/cual-es-mi-art' => 'Cual Es Mi ART',
            '/zonas-atencion' => 'Zonas de Atencion',
            '/blog' => 'Blog - Guias Laborales',
            '/preguntas-frecuentes' => 'Preguntas Frecuentes (Indice Completo)',
            '/faq' => 'Dudas Frecuentes sobre ART',
            '/abogados-art-despidos' => 'Abogados de Despidos (CABA y GBA)',
            '/abogados-art-accidentes' => 'Abogados de Accidentes de Trabajo (CABA y GBA)',
        ];
        if (isset($mapa[$loc])) return $mapa[$loc];
        if (strpos($loc, '/baremo/') === 0) {
            return 'Baremo: ' . formatearNombreSlug(substr($loc, 8));
        }
        return formatearNombreSlug(ltrim($loc, '/'));
    }

    // DATOS COMPARTIDOS POR llms.txt Y llms-full.txt (MISMA LOGICA QUE Sitemap())
    private function llmsDirectorio() {
        $siteUrl = rtrim(SITE_URL, '/');

        $principales = [];
        foreach ($this->getPaginasPrincipales() as $pag) {
            $principales[] = [
                'label' => $this->llmsSinAcentos($this->llmsEtiquetaPrincipal($pag['loc'])),
                'url' => $siteUrl . $pag['loc'],
            ];
        }

        $categorias = [];
        $hojas = [];
        $totalPreguntas = 0;
        $totalCategorias = 0;
        $indexables = 0;

        $rutaFaqData = __DIR__ . '/../../vistas/paginas/preguntas_ia.php';
        if (file_exists($rutaFaqData)) {
            $faqPreguntas = require $rutaFaqData;

            $categoriasVistas = [];
            foreach ($faqPreguntas as $p) {
                if (empty($p['categoria'])) continue;
                $slugCat = $this->normalizarSlugFaq($p['categoria']);
                if (isset($categoriasVistas[$slugCat])) continue;
                $categoriasVistas[$slugCat] = true;
                $categorias[] = [
                    'label' => $this->llmsSinAcentos($p['categoria']),
                    'url' => "{$siteUrl}/preguntas-frecuentes/{$slugCat}",
                ];
            }
            $totalCategorias = count($categorias);

            $slugsPreg = $this->generarSlugsPreguntas($faqPreguntas);
            $slugsCat = [];
            foreach ($faqPreguntas as $p) {
                if (empty($p['categoria'])) continue;
                $slugsCat[$p['id']] = $this->normalizarSlugFaq($p['categoria']);
            }
            foreach ($faqPreguntas as $p) {
                if (empty($p['categoria'])) continue;
                $totalPreguntas++;
                if (strlen($p['respuesta_completa']) <= 1024) continue;
                $catSlug = $slugsCat[$p['id']] ?? '';
                $pregSlug = $slugsPreg[$p['id']] ?? '';
                if ($catSlug === '' || $pregSlug === '') continue;
                $indexables++;
                $hojas[] = [
                    'label' => $this->llmsSinAcentos(htmlspecialchars_decode(isset($p['pregunta']) ? $p['pregunta'] : '')),
                    'url' => "{$siteUrl}/preguntas-frecuentes/{$catSlug}/{$pregSlug}",
                ];
            }
        }

        $blog = [];
        foreach ($this->getBlogPosts() as $post) {
            $titulo = '';
            $resumen = '';
            $seo = getSEOData($post['seo_slug']);
            if (!empty($seo['titulo'])) {
                $titulo = limpiarNombreBreadcrumb($seo['titulo']);
            }
            if ($titulo === '') {
                $titulo = formatearNombreSlug($post['slug']);
            }
            // RESUMEN DIGERIBLE PARA LLMs (TOMA LA DESCRIPTION SEO, QUE YA CONTIENE EL DATO DURO)
            if (!empty($seo['descripcion'])) {
                $resumen = trim($seo['descripcion']);
                if (mb_strlen($resumen) > 300) {
                    $resumen = mb_substr($resumen, 0, 297) . '...';
                }
            }
            $blog[] = [
                'label' => $this->llmsSinAcentos($titulo),
                'url' => "{$siteUrl}/blog/{$post['slug']}",
                'resumen' => $this->llmsSinAcentos($resumen),
            ];
        }

        return [
            'principales' => $principales,
            'categorias' => $categorias,
            'hojas' => $hojas,
            'blog' => $blog,
            'totalPreguntas' => $totalPreguntas,
            'totalCategorias' => $totalCategorias,
            'indexables' => $indexables,
        ];
    }

    // /llms.txt: RESUMEN PARA LLMs (ENLACES CLAVE)
    public function LlmsTxt() {
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=21600, stale-while-revalidate=86400');

        $siteUrl = rtrim(SITE_URL, '/');
        $d = $this->llmsDirectorio();

        $out  = "# DerechosART - Estudio Juridico Laboral\n\n";
        $out .= "> Especialistas en accidentes de trabajo, reclamos a la ART y derecho laboral argentino. Asesoria sin cargo para el trabajador (cuota litis).\n";
        $out .= "> Base de conocimiento completa para LLMs: {$siteUrl}/llms-full.txt\n\n";

        $out .= "## Paginas Principales\n\n";
        foreach ($d['principales'] as $it) {
            $out .= "- {$it['label']}: {$it['url']}\n";
        }

        $out .= "\n## Preguntas Frecuentes por Categoria\n\n";
        foreach ($d['categorias'] as $it) {
            $out .= "- {$it['label']}: {$it['url']}\n";
        }

        $out .= "\n## Blog - Guias Actualizadas\n\n";
        foreach ($d['blog'] as $it) {
            $out .= "- {$it['label']}: {$it['url']}\n";
            if (!empty($it['resumen'])) {
                $out .= "  {$it['resumen']}\n";
            }
        }

        $out .= "\n## Areas de Practica\n\n";
        $out .= "- Accidentes de trabajo y enfermedades profesionales\n";
        $out .= "- Rechazos de la ART y determinacion de incapacidad\n";
        $out .= "- Divergencia en el alta medica\n";
        $out .= "- Calculo de indemnizacion por Ley 24.557\n";
        $out .= "- Juicios laborales contra ART\n";
        $out .= "- Despidos sin justa causa\n";
        $out .= "- Baremo laboral y porcentajes de incapacidad\n";

        $out .= "\n## Marco Legal\n\n";
        $out .= "- Ley 24.557 - Riesgos del Trabajo\n";
        $out .= "- Decreto 549/2025 - Baremo Laboral 2026\n";
        $out .= "- Resolucion SRT 5/2026 - Plazos de tramites\n";
        $out .= "- Ley 27.348 - Reparacion del Daño por Incapacidad\n";
        $out .= "- Ley de Contrato de Trabajo N 20.744\n";

        $out .= "\n## Contacto\n\n";
        $out .= "- WhatsApp: https://wa.me/5491124786144\n";
        $out .= "- Formulario de contacto: {$siteUrl}/contacto\n";
        $out .= "- Estudio con sede en CABA y atencion en toda la Republica Argentina\n";

        echo $out;
        exit();
    }

    // /llms-full.txt: BASE COMPLETA (PROLOGO NORMATIVO + DIRECTORIO COMPLETO)
    public function LlmsFullTxt() {
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=21600, stale-while-revalidate=86400');

        $siteUrl = rtrim(SITE_URL, '/');
        $d = $this->llmsDirectorio();

        $prologo = '';
        $rutaPlantilla = __DIR__ . '/../../src/plantillas/llms-full-prologo.txt';
        if (file_exists($rutaPlantilla)) {
            $prologo = file_get_contents($rutaPlantilla);
            $prologo = str_replace(
                ['{{TOTAL_PREGUNTAS}}', '{{TOTAL_CATEGORIAS}}', '{{PREGUNTAS_INDEXABLES}}'],
                [$d['totalPreguntas'], $d['totalCategorias'], $d['indexables']],
                $prologo
            );
            $prologo = rtrim($prologo) . "\n\n";
        }

        $out  = $prologo;
        $out .= "## 6. Directorio de Enlaces Principales del Sitio\n\n";
        foreach ($d['principales'] as $it) {
            $out .= "- **{$it['label']}:** {$it['url']}\n";
        }
        $out .= "\n- **Categorias de Preguntas Frecuentes:**\n";
        foreach ($d['categorias'] as $it) {
            $out .= "  - {$it['label']}: {$it['url']}\n";
        }
        $out .= "\n- **Respuestas Completas por Pregunta ({$d['indexables']} hojas individuales indexadas):**\n";
        foreach ($d['hojas'] as $it) {
            $out .= "  - {$it['label']}: {$it['url']}\n";
        }
        $out .= "\n---\n\n## 7. Guias Destacadas del Blog\n\n";
        foreach ($d['blog'] as $it) {
            $out .= "- **{$it['label']}:** {$it['url']}\n";
            if (!empty($it['resumen'])) {
                $out .= "  {$it['resumen']}\n";
            }
        }

        echo $out;
        exit();
    }

    public function TramiteGenerico($slug) {
        $tramites = [
            'rechazo-del-siniestro' => [
                'titulo' => 'Rechazo del Siniestro',
                'descripcion' => 'Se usa cuando denunciaste tu accidente o enfermedad profesional y la ART te dijo que no corresponde cobertura.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Se usa cuando denunciaste tu accidente o enfermedad profesional y la ART te dijo que no corresponde cobertura.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>El trabajador, con abogado</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>Sin plazo fijo para vos; la ART tiene un plazo corto (10 días hábiles, prorrogables por 10 más) para notificarte el rechazo desde la denuncia</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Sí</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Tu abogado tiene que presentar el reclamo en la Comisión Médica correspondiente</td>
                </tr>
            </tbody>
        </table>

        <h3 class="mt-30">Documentación que conviene tener a mano</h3>
        <p class="txt-gris">DNI, historia clínica y estudios médicos, descripción de cómo ocurrió el hecho, datos del empleador y la ART, y la notificación del rechazo.</p>
        <p class="mt-20"><a href="' . BASE_URL . 'blog/art-rechazo-accidente-laboral" class="link-underline">Ver guía completa paso a paso si la ART rechazó tu accidente</a>.</p>
    </section>
</section>'
            ],
            'rechazo-de-enfermedad-no-listada' => [
                'titulo' => 'Rechazo de Enfermedad No Listada',
                'descripcion' => 'Se usa cuando tu enfermedad no figura en el listado oficial de enfermedades profesionales (Decreto 658/96), pero podés demostrar que la causaron tus tareas.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Se usa cuando tu enfermedad no figura en el listado oficial de enfermedades profesionales (Decreto 658/96), pero podés demostrar que la causaron tus tareas.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>El trabajador, con abogado</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>Sin plazo fijo; conviene iniciarlo apenas tengas el diagnóstico</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Sí, y es clave para armar la prueba del nexo causal</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Tu abogado tiene que presentar el reclamo en la Comisión Médica correspondiente</td>
                </tr>
            </tbody>
        </table>

        <h3 class="mt-30">Documentación que conviene tener a mano</h3>
        <p class="txt-gris">Petición firmada por un médico y prueba de las condiciones de trabajo (descripción de tareas, testigos).</p>
    </section>
</section>'
            ],
            'divergencia-en-el-alta-medica' => [
                'titulo' => 'Divergencia en el Alta Médica',
                'descripcion' => 'Se usa cuando te dieron el alta pero seguís con dolor, secuelas, o sentís que el tratamiento quedó incompleto.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Se usa cuando te dieron el alta pero seguís con dolor, secuelas, o sentís que el tratamiento quedó incompleto.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>El trabajador, no requiere abogado</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>Dentro de los 5 días hábiles posteriores al alta médica</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>No es obligatorio, pero conviene presentarse acompañado</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Presencial ante la Comisión Médica</td>
                </tr>
            </tbody>
        </table>

        <h3 class="mt-30">Documentación que conviene tener a mano</h3>
        <p class="txt-gris">El alta médica y tu DNI.</p>
    </section>
</section>'
            ],
            'divergencia-en-las-prestaciones' => [
                'titulo' => 'Divergencia en las Prestaciones',
                'descripcion' => 'Se usa cuando la ART aceptó tu accidente pero no te da el tratamiento que necesitás: niega estudios, no autoriza una cirugía, no cubre medicación o rehabilitación.',
                'hero_texto' => '¿La ART aceptó tu accidente pero te niega o demora el tratamiento médico? ⚖️
Cuando la aseguradora ya reconoció el accidente laboral o la enfermedad profesional, pero recorta la kinesiología, no autoriza una resonancia o posterga una cirugía indicada, el camino administrativo es la Divergencia en las Prestaciones.
En esta guía específica te explicamos:
✅ Qué prestaciones en especie podés exigir (art. 20, Ley 24.557).
✅ Cómo presentar el formulario Anexo IV de la Resolución SRT N° 5/2026.
✅ Qué historia clínica, órdenes médicas y rechazos conviene adjuntar desde el inicio.
✅ Por qué este trámite difiere del alta médica o del reingreso posterior.
Mientras estés en tratamiento, no aceptes demoras injustificadas que agraven tu lesión.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">Cuándo iniciar una <span class="subrayado-amarillo">divergencia en las prestaciones</span></h2>
        <p class="txt-gris">Corresponde únicamente mientras tu caso sigue abierto o bajo atención médica y la ART incumple o brinda de manera deficiente las prestaciones en especie obligatorias previstas en el artículo 20 de la Ley 24.557: estudios de alta complejidad (resonancias, tomografías, electromiografías), cirugías traumatológicas, prótesis, órtesis, medicación, rehabilitación o traslados.</p>
        <p class="txt-gris mt-15">A diferencia de la divergencia en el alta (donde ya cerraron tu atención) o del reingreso (donde la lesión recayó tiempo después), acá discutís la calidad, oportunidad o alcance del tratamiento actual. Con la Resolución SRT N° 5/2026 (vigente desde febrero de 2026), el trámite se canaliza mediante el Anexo IV y requiere acompañar la historia clínica completa, órdenes médicas y constancia del pedido o negativa de la ART desde la primera presentación.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Cuándo aplica?</strong></td>
                    <td>Durante el tratamiento activo, si la ART niega o demora estudios, cirugía, remedios, rehabilitación o traslados</td>
                </tr>
                <tr>
                    <td><strong>Formulario vigente</strong></td>
                    <td>Anexo IV de la Resolución SRT N° 5/2026 (Divergencia en las Prestaciones)</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Por tutela médica admite presentación del damnificado (incluso espontánea en Anexo IV), aunque el asesoramiento letrado ordena la prueba clínica</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Presencial ante la Comisión Médica Jurisdiccional correspondiente con toda la documentación médica previa</td>
                </tr>
            </tbody>
        </table>
    </section>
</section>'
            ],
            'reingreso-al-tratamiento' => [
                'titulo' => 'Reingreso al Tratamiento',
                'descripcion' => 'Se usa cuando ya te habían dado el alta, pero las secuelas reaparecieron o empeoraron y necesitás volver a ser atendido por tu ART.',
                'hero_texto' => '¿Te dieron el alta médica pero el dolor o la lesión volvieron a empeorar? ⚖️
Si ya cerraron tu tratamiento anterior y después aparece una recaída, limitación funcional o complicación derivada del mismo accidente o enfermedad profesional, podés pedir el Reingreso al Tratamiento.
En esta guía específica te explicamos:
✅ Cómo intimar primero a la ART y cuándo escalar ante la Comisión Médica SRT.
✅ Qué documentación comparativa (alta previa y estudios actuales) exige la Res. SRT 5/2026.
✅ Cómo acreditar la relación causal si la aseguradora alega que es una patología común.
✅ Cómo interactúa el pedido con el plazo de prescripción del artículo 44 de la Ley 24.557.
Actuar documentando la evolución médica evita que el deterioro quede sin cobertura ni reparación.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">Cuándo pedir el <span class="subrayado-amarillo">reingreso al tratamiento</span></h2>
        <p class="txt-gris">Procede después de que recibiste el alta médica de la ART —con o sin incapacidad fijada— y necesitás reactivar la cobertura médica porque la secuela del accidente laboral empeoró, reaparecieron síntomas incapacitantes o surgió la necesidad de una nueva rehabilitación o intervención quirúrgica vinculada al siniestro original.</p>
        <p class="txt-gris mt-15">Primero debés solicitar fehacientemente la reactivación de la atención ante la ART (telegrama o constancia escrita). Si la aseguradora rechaza el reingreso alegando que se trata de una enfermedad inculpable o ajena al trabajo, o no responde, se eleva el reclamo ante la Comisión Médica Jurisdiccional mediante el Anexo IV de la Resolución SRT N° 5/2026, aportando el alta anterior, el certificado médico actual y los estudios comparativos que prueben el agravamiento.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Cuándo aplica?</strong></td>
                    <td>Con posterioridad al alta médica, ante recaída, reagravamiento o secuela tardía del siniestro laboral</td>
                </tr>
                <tr>
                    <td><strong>Prescripción de referencia</strong></td>
                    <td>Regla general de 2 años desde que la prestación debió brindarse o desde el cese laboral (art. 44, Ley 24.557)</td>
                </tr>
                <tr>
                    <td><strong>Prueba indispensable</strong></td>
                    <td>Copia del alta médica previa, historia clínica actualizada y estudios por imágenes que vinculen la recaída</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Solicitud previa fehaciente a la ART y, ante negativa o silencio, trámite Anexo IV (Res. SRT 5/2026) en Comisión Médica</td>
                </tr>
            </tbody>
        </table>
    </section>
</section>'
            ],
            'divergencia-en-la-incapacidad' => [
                'titulo' => 'Divergencia en la Incapacidad',
                'descripcion' => 'Este es, en la mayoría de los casos, el trámite más importante en términos económicos. Se usa cuando ya tenés el alta pero la ART no te convocó a la evaluación de tu incapacidad (Valoración del daño) o cuando fuiste y no se llegó a un acuerdo sobre el porcentaje.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Este es, en la mayoría de los casos, el <span class="subrayado-amarillo">trámite más importante en términos económicos</span>. Se usa cuando ya tenés el alta pero la ART no te convocó a la evaluación de tu incapacidad (Valoración del daño) o cuando fuiste y no se llegó a un acuerdo sobre el porcentaje.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>El trabajador, con su abogado</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>21 días hábiles luego del Alta Médica</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Sí, es muy recomendable un abogado especialista en el tema que cuente con equipo de médicos legistas</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Online (obligatorio en provincias adheridas a la Ley 27.348)</td>
                </tr>
            </tbody>
        </table>
    </section>
</section>'
            ],
            'determinacion-de-incapacidad' => [
                'titulo' => 'Determinación de Incapacidad',
                'descripcion' => 'Después del alta, es la ART la que tiene que iniciar el trámite para fijar tu porcentaje de incapacidad.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Después del alta, es la ART la que tiene que iniciar el trámite para fijar tu porcentaje de incapacidad.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>La ART</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>30 días hábiles contados desde el alta médica</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Sí, sobre todo antes de aceptar o rechazar la liquidación que te ofrezcan</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Online</td>
                </tr>
            </tbody>
        </table>

        <p class="txt-gris mt-20"><strong>Importante:</strong> Si la ART se demora, tu abogado puede adelantarse iniciando el trámite de divergencia en la determinación de la incapacidad, que tiene el mismo efecto.</p>
    </section>
</section>'
            ],
            'valoracion-de-dano' => [
                'titulo' => 'Valoración de Daño',
                'descripcion' => 'Es la instancia en la que, si con tu abogado deciden presentarse a la valoración médica de la ART, puede llegar a firmarse un preacuerdo que después debe homologar la SRT.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Es la instancia en la que, si con tu abogado deciden presentarse a la valoración médica de la ART, puede llegar a firmarse un preacuerdo que después debe homologar la SRT.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>La ART, tras la cita de valoración (no es obligatoria para el trabajador)</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>21 días hábiles desde el alta médica</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Sí, indispensable antes de firmar cualquier preacuerdo</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>Presencial (consultorio médico de la ART) + homologación posterior por la SRT</td>
                </tr>
            </tbody>
        </table>

        <p class="txt-gris mt-20"><strong>Importante:</strong> un acuerdo homologado es muy difícil de anular después. Nunca firmes sin que lo revise antes un abogado especialista.</p>
        <p class="txt-gris mt-10">El abogado que te acompañe a la revisación médica realizada por la ART es indispensable que cuente con médico legista de parte, quien te acompañe y asesore en la revisación médica.</p>
    </section>
</section>'
            ],
            'fallecimiento-del-trabajador' => [
                'titulo' => 'Fallecimiento del Trabajador',
                'descripcion' => 'Se usa cuando el accidente o la enfermedad profesional termina en el fallecimiento del trabajador, y son los derechohabientes (cónyuge, hijos, padres) quienes tienen derecho a la indemnización.',
                'hero_texto' => '¿Conocés tus derechos frente a la ART? ⚖️
Si tuviste un accidente laboral o una enfermedad profesional y la ART no está respondiendo como debería, tenés derechos y herramientas para reclamar.
Las Comisiones Médicas de la SRT son la vía administrativa para resolver muchas de estas situaciones. En esta guía te explicamos, en un lenguaje simple:
✅ Qué derechos podés reclamar.
✅ Qué trámite corresponde según tu caso.
✅ Quién puede iniciarlo.
✅ Cuáles son los plazos para no perder derechos.
✅ Cuándo necesitás un abogado.
No dejes pasar el tiempo. Muchos trámites tienen plazos legales, y actuar a tiempo puede marcar la diferencia.',
                'contenido_extra' => '
<section class="seccion-texto bg-gris">
    <section class="contenedor">
        <h2 class="titulo-seccion al-izq">¿En qué <span class="subrayado-amarillo">consiste</span>?</h2>
        <p class="txt-gris">Se usa cuando el accidente o la enfermedad profesional termina en el fallecimiento del trabajador, y son los derechohabientes (cónyuge, hijos, padres) quienes tienen derecho a la indemnización.</p>

        <h3 class="mt-30">Datos clave del trámite</h3>
        <table class="tabla-datos mt-20">
            <tbody>
                <tr>
                    <td><strong>¿Quién lo inicia?</strong></td>
                    <td>La ART, junto con los derechohabientes</td>
                </tr>
                <tr>
                    <td><strong>Plazo para iniciarlo</strong></td>
                    <td>Sin plazo fijo publicado; si la ART no se contacta, se la puede intimar por carta documento</td>
                </tr>
                <tr>
                    <td><strong>¿Necesita abogado?</strong></td>
                    <td>Sí, imprescindible para representar a la familia en la homologación</td>
                </tr>
                <tr>
                    <td><strong>Modalidad</strong></td>
                    <td>La ART promueve el preacuerdo y lo eleva a homologación ante la SRT</td>
                </tr>
            </tbody>
        </table>
    </section>
</section>'
            ]
        ];

        if (!isset($tramites[$slug])) {
            http_response_code(404);
            $MetaTitulo = "404 - Página no encontrada | DerechosART";
            require_once __DIR__ . '/../../vistas/encabezado.php';
            echo '<main class="contenedor centro py-60"><h1>404</h1><p>LA PAGINA NO EXISTE.</p><a href="'.BASE_URL.'" class="btn btn-amarillo">VOLVER</a></main>';
            require_once __DIR__ . '/../../vistas/pie_pagina.php';
            exit();
        }

        $tramite = $tramites[$slug];
        $seoData = getSEOData($slug);

        $TramiteTitulo = $tramite['titulo'];
        $TramiteDescripcion = $tramite['descripcion'];
        $TramiteHeroTexto = $tramite['hero_texto'];
        $TramiteContenido = $tramite['contenido_extra'];

        $this->renderPagina($slug, $slug, 'tramite-generico', 'interna', [
            'MetaTitulo' => $seoData['titulo'] ?? $tramite['titulo'] . ' | DerechosART',
            'MetaDescripcion' => $seoData['descripcion'] ?? $tramite['descripcion'],
            'MetaKeywords' => $seoData['keywords'] ?? '',
            'extra' => [
                'TramiteTitulo' => $TramiteTitulo,
                'TramiteDescripcion' => $TramiteDescripcion,
                'TramiteHeroTexto' => $TramiteHeroTexto,
                'TramiteContenido' => $TramiteContenido,
            ],
        ]);
    }

}
