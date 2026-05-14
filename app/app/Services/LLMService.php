<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LLMService
{
    protected $apiKey;
    protected $model;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
        $this->model = env('LLM_MODEL', 'gemini-1.5-flash');
        $this->baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';
    }

    private function getMockContent(string $prompt): array
    {
        // Extract only the topic portion of the prompt to avoid false keyword matches
        // (e.g. "instagram" contains "ram", "historia" contains "ia")
        if (preg_match('/sobre este tema:\s*(.+)$/iu', $prompt, $m)) {
            $topicTitle = trim($m[1]);
            $p = strtolower($topicTitle);
        } else {
            $topicTitle = trim($prompt);
            $p = strtolower($prompt);
        }

        // Clean title: strip leading ¿¡ question/exclamation marks for display
        $cleanTitle = trim(preg_replace('/^[¿¡\s]+/', '', $topicTitle));
        $cleanTitle = mb_strtoupper(mb_substr($cleanTitle, 0, 1)) . mb_substr($cleanTitle, 1);

        // Detect "vs" comparisons FIRST — before any category keyword can steal the match
        if (preg_match('/\bvs\.?\b/iu', $p)) {
            return $this->buildComparisonMock($cleanTitle, $p);
        }

        // Get the category template (value, cta, hashtags, pexels_keywords)
        $template = $this->getTemplateByCategory($p, $prompt);

        // Always override hook and first caption line with the actual topic title
        $template['hook'] = $cleanTitle;
        $parts = explode("\n", $template['caption'], 2);
        $template['caption'] = $cleanTitle . "\n" . ($parts[1] ?? '');

        return $template;
    }

    private function buildComparisonMock(string $topicTitle, string $p): array
    {
        // Extract both sides: "RAM DDR4 vs DDR5" → sideA="RAM DDR4", sideB="DDR5"
        if (preg_match('/^(.+?)\s+vs\.?\s+(.+)$/iu', $topicTitle, $m)) {
            $sideA = trim($m[1]);
            $sideB = trim($m[2]);
            // Remove trailing question/colon fragments from sideB
            $sideB = trim(preg_replace('/[?:,].*$/u', '', $sideB));
        } else {
            $sideA = 'Opcion A';
            $sideB = 'Opcion B';
        }

        return [
            'hook'            => $topicTitle,
            'value'           => "> {$sideA}: rendimiento probado\n! {$sideB}: la alternativa moderna\n+ Precio: cambia segun el caso\n- No hay respuesta universal\n> Tu uso define cual conviene",
            'cta'             => 'Consultame cual te conviene',
            'caption'         => "{$topicTitle}\n\nNo hay un ganador absoluto: depende de tu uso, tu presupuesto y tus prioridades. Cada opcion tiene ventajas claras en distintos contextos.\n\nEscribime y te digo exactamente cual conviene para tu caso.",
            'hashtags'        => '#TecnologiaArgentina #ServicioTecnico #Comparacion #PC #GastonTechOK',
            'pexels_keywords' => $this->guessPexelsFromTopic($p),
        ];
    }

    private function guessPexelsFromTopic(string $p): string
    {
        if (str_contains($p, 'gaming') || str_contains($p, 'gamer') || str_contains($p, 'gpu') || str_contains($p, 'rtx') || str_contains($p, 'rx ') || str_contains($p, 'dlss') || str_contains($p, 'fsr')) {
            return 'gaming PC RGB battlestation setup desk esports';
        }
        if (str_contains($p, 'ram') || str_contains($p, 'ddr') || str_contains($p, 'memoria')) {
            return 'computer hardware memory upgrade professional technology';
        }
        if (str_contains($p, 'ssd') || str_contains($p, 'hdd') || str_contains($p, 'nvme') || str_contains($p, 'disco') || str_contains($p, 'storage')) {
            return 'computer storage hardware technology desk professional';
        }
        if (str_contains($p, 'cpu') || str_contains($p, 'procesador') || str_contains($p, 'ryzen') || str_contains($p, 'intel') || str_contains($p, 'amd')) {
            return 'processor motherboard hardware computer technology desktop';
        }
        if (str_contains($p, 'monitor') || str_contains($p, 'pantalla') || str_contains($p, 'display') || str_contains($p, 'hz')) {
            return 'gaming monitor desk setup professional display screen';
        }
        if (str_contains($p, 'streaming') || str_contains($p, 'twitch') || str_contains($p, 'obs')) {
            return 'streaming setup microphone gaming desk RGB';
        }
        if (str_contains($p, 'wifi') || str_contains($p, 'router') || str_contains($p, 'red') || str_contains($p, 'internet')) {
            return 'office professional workspace desk laptop router network';
        }
        if (str_contains($p, 'cooling') || str_contains($p, 'refriger') || str_contains($p, 'temperatura') || str_contains($p, 'overclock')) {
            return 'gaming PC build RGB setup case fans cooling';
        }
        return 'technology computer professional office workspace desk';
    }

    private function getTemplateByCategory(string $p, string $prompt): array
    {
        // ── Seguridad / Antivirus ──────────────────────────────────────────────
        if (str_contains($p, 'antivirus') || str_contains($p, 'phishing') || str_contains($p, 'ransomware')) {
            return [
                'hook'            => '',
                'value'           => "+ Pago: proteccion en tiempo real\n- Gratis: sin soporte tecnico\n+ Pago: bloquea ransomware\n- Gratis: popups y ads molestos\n> Empresa con datos: siempre pago",
                'cta'             => 'Consultame gratis',
                'caption'         => "Antivirus gratis o de pago?\n\nPara uso hogareño, Defender o Avast cumple. Si tenes datos de clientes o usas la PC para trabajo, el pago te protege mucho mejor.\n\nEscribime y te ayudo a elegir.",
                'hashtags'        => '#Antivirus #SeguridadInformatica #ServicioTecnico #WindowsDefender #TecnologiaArgentina',
                'pexels_keywords' => 'cybersecurity office laptop professional shield',
            ];
        }

        if (str_contains($p, 'seguridad') || str_contains($p, 'contraseña') || str_contains($p, 'password') || str_contains($p, 'vpn') || str_contains($p, 'firewall')) {
            return [
                'hook'            => '',
                'value'           => "+ VPN: cifra toda tu conexion\n+ Firewall activo: bloquea intrusos\n- Sin parches: vulnerabilidades abiertas\n+ Contraseñas largas > cortas complejas\n> Auditoria anual: imprescindible",
                'cta'             => 'Auditamos tu red gratis',
                'caption'         => "La seguridad informatica no es solo para grandes empresas.\n\nUna VPN, un buen firewall y contraseñas robustas pueden protegerte de la mayoria de los ataques.\n\nEscribime y revisamos tu configuracion.",
                'hashtags'        => '#Seguridad #CiberSeguridad #VPN #Firewall #TecnologiaArgentina',
                'pexels_keywords' => 'cybersecurity office network professional laptop',
            ];
        }

        // ── PC lenta / Windows ─────────────────────────────────────────────────
        if (str_contains($p, 'lento') || str_contains($p, 'lenta') || (str_contains($p, 'windows') && str_contains($p, 'caus'))) {
            return [
                'hook'            => '',
                'value'           => "- Muchos programas al inicio\n- RAM llena: memoria insuficiente\n- HDD viejo: sin mantenimiento\n- Malware corriendo en segundo plano\n+ Revision profesional lo soluciona",
                'cta'             => 'Llamame y lo resolvemos',
                'caption'         => "Tu PC tarda siglos en arrancar?\n\nNo es normal ni inevitable. La mayoria de las PCs lentas tienen solucion sin cambiar piezas. Desde limpiar el inicio hasta eliminar malware.\n\nEscribime y te digo exactamente que tiene tu equipo.",
                'hashtags'        => '#PCLenta #ServicioTecnico #Windows #Optimizacion #TecnologiaArgentina',
                'pexels_keywords' => 'computer repair professional desk technician',
            ];
        }

        if (str_contains($p, 'windows 11') || str_contains($p, 'actualizar windows') || str_contains($p, 'windows 10')) {
            return [
                'hook'            => '',
                'value'           => "+ Win11: soporte hasta 2031\n- Win10: fin de soporte oct 2025\n+ Win11: mejor rendimiento en nuevas CPUs\n> TPM 2.0 obligatorio para Win11\n! Migracion gratis si tu hardware lo soporta",
                'cta'             => 'Verificamos tu PC gratis',
                'caption'         => "Windows 10 termina su soporte en octubre 2025.\n\nSi tu PC tiene menos de 5 años, probablemente pueda correr Windows 11 sin problemas. Si no, es momento de pensar en un upgrade.\n\nEscribime y chequeamos tu equipo.",
                'hashtags'        => '#Windows11 #Windows10 #Actualizacion #ServicioTecnico #TecnologiaArgentina',
                'pexels_keywords' => 'laptop computer upgrade desk professional office',
            ];
        }

        // ── RAM / Memoria ──────────────────────────────────────────────────────
        if (str_contains($p, 'ram') || str_contains($p, 'memoria') || str_contains($p, 'ddr5') || str_contains($p, 'ddr4') || str_contains($p, 'ddr')) {
            return [
                'hook'            => '',
                'value'           => "+ 8 GB: uso diario, office, web\n! 16 GB: multitarea fluida + Zoom\n> 32 GB: edicion de video y diseno\n- 4 GB: insuficiente en 2025\n! Duplicar la RAM mejora todo",
                'cta'             => 'Cotiza tu upgrade gratis',
                'caption'         => "Cuanta RAM necesitas?\n\nCon 16 GB notas la diferencia desde el primer dia: sin freezes, sin cuellos de botella, apps abriendo al instante. 8 GB ya empieza a quedarse corto para trabajo intensivo.\n\nEscribime y te cotizo el upgrade sin compromiso.",
                'hashtags'        => '#RAM #MemoriaRAM #UpgradePC #ServicioTecnico #TecnologiaArgentina',
                'pexels_keywords' => 'computer hardware memory upgrade professional technology',
            ];
        }

        // ── Redes / WiFi / Internet ────────────────────────────────────────────
        if (str_contains($p, 'wifi') || str_contains($p, 'router') || str_contains($p, 'internet lento') || str_contains($p, 'red doméstica') || str_contains($p, 'red hogar')) {
            return [
                'hook'            => '',
                'value'           => "- Router lejos: senal debil y cortes\n- Canal saturado: muchos vecinos\n- Router viejo: no soporta 5 GHz\n+ Extender la senal o cambiar canal\n! Cable siempre > WiFi para trabajo",
                'cta'             => 'Revisamos tu red gratis',
                'caption'         => "El WiFi corta todo el tiempo?\n\nNo siempre es culpa del proveedor. La mayoria se resuelve con configuracion o reubicacion del router.\n\nEscribime y lo diagnosticamos sin costo.",
                'hashtags'        => '#WiFi #RedEmpresarial #ServicioTecnico #Conectividad #TecnologiaArgentina',
                'pexels_keywords' => 'office professional workspace desk laptop router',
            ];
        }

        if (str_contains($p, 'ethernet') || str_contains($p, 'switch') || str_contains($p, 'networking') || str_contains($p, 'mesh')) {
            return [
                'hook'            => '',
                'value'           => "! Ethernet: latencia <1ms siempre estable\n+ WiFi 6: 9.6 Gbps teoricos\n- WiFi: interferencias y paredes\n+ Mesh: cubre casas grandes sin dead zones\n> Para trabajo critico: cable siempre",
                'cta'             => 'Diseñamos tu red ideal',
                'caption'         => "Para gaming, videollamadas o trabajo remoto la red hace toda la diferencia.\n\nWiFi 6 es impresionante, pero un cable Ethernet sigue siendo imbatible en estabilidad.\n\nEscribime y diseñamos la solucion perfecta para tu espacio.",
                'hashtags'        => '#Redes #WiFi6 #Ethernet #Networking #TecnologiaArgentina',
                'pexels_keywords' => 'network server office professional ethernet cable',
            ];
        }

        // ── Mantenimiento / Temperatura ────────────────────────────────────────
        if (str_contains($p, 'calent') || str_contains($p, 'limpieza pc') || str_contains($p, 'pasta termica') || str_contains($p, 'mantenimiento preventivo') || (str_contains($p, 'temperatura') && !str_contains($p, 'gaming'))) {
            return [
                'hook'            => '',
                'value'           => "- Pasta termica vieja: +20C innecesarios\n- Ventiladores sucios: sin flujo de aire\n- Carcasa cerrada: sin ventilacion\n- Ambiente caluroso: verano es el peor\n+ Mantenimiento anual = PC fria y rapida",
                'cta'             => 'Trae tu PC a revisar',
                'caption'         => "Tu PC se apaga sola o el ventilador suena como turbina?\n\nEl calor es el enemigo numero uno del hardware. Un mantenimiento basico puede bajar la temperatura 20 grados y alargarle la vida al equipo varios años.\n\nTraeme tu PC o escribime para coordinar.",
                'hashtags'        => '#MantenimientoPC #ServicioTecnico #LimpiezaPC #PCCaliente #TecnologiaArgentina',
                'pexels_keywords' => 'computer repair technician professional tools workshop',
            ];
        }

        if (str_contains($p, 'mantenimiento') || str_contains($p, 'vida util') || str_contains($p, 'backup') || str_contains($p, 'respaldo')) {
            return [
                'hook'            => '',
                'value'           => "+ Limpieza interna: -15C temperatura\n+ Backup semanal: cero perdida de datos\n+ Desfrag SSD: no! Solo HDD\n+ Actualizar drivers: mas estabilidad\n! Mantenimiento vs reemplazo: 10x mas barato",
                'cta'             => 'Agendamos revision gratis',
                'caption'         => "Un mantenimiento preventivo anual puede triplicar la vida util de tu equipo.\n\nNo es solo limpiar el polvo. Es actualizar drivers, verificar el sistema de archivos, revisar el cooling y hacer backup de todo lo importante.\n\nEscribime y lo coordinamos.",
                'hashtags'        => '#MantenimientoPC #ServicioTecnico #Backup #TecnologiaArgentina #CuidaTuPC',
                'pexels_keywords' => 'computer maintenance professional technician repair workshop',
            ];
        }

        // ── Placas de video / GPU ──────────────────────────────────────────────
        if (str_contains($p, 'rtx') || str_contains($p, 'rx 7') || str_contains($p, 'rx 6') || str_contains($p, 'gpu') || str_contains($p, 'tarjeta de video') || str_contains($p, 'placa de video')) {
            return [
                'hook'            => '',
                'value'           => "> RTX: DLSS 3 + Frame Generation\n! RX: rasterizacion pura brutal\n+ RTX: mejor ray tracing por lejos\n+ RX: mas VRAM al mismo precio\n> Veredicto: depende de tus juegos",
                'cta'             => 'Arma tu build conmigo',
                'caption'         => "GPU mid-range 2025: el duelo mas dificil.\n\nEn rasterizacion pura AMD aguanta. Pero si queres DLSS 3 y Frame Gen, Nvidia se escapa. Todo depende de tus juegos y tu presupuesto.\n\nContame tu setup y te digo cual te conviene.",
                'hashtags'        => '#GPU #BuildPC #Gaming #TecnologiaArgentina #PlacaDeVideo',
                'pexels_keywords' => 'gaming PC RGB setup battlestation desktop',
            ];
        }

        if (str_contains($p, 'vram') || str_contains($p, 'ray tracing') || str_contains($p, 'dlss') || str_contains($p, 'fsr') || str_contains($p, 'upscaling')) {
            return [
                'hook'            => '',
                'value'           => "+ DLSS 3: FPS x2 con calidad casi nativa\n+ FSR 3: funciona en cualquier GPU\n! DLSS necesita RTX\n+ FSR: open source, compatible con AMD/Intel\n> 1080p: FSR alcanza. 4K: DLSS gana",
                'cta'             => 'Optimizamos tu PC de gaming',
                'caption'         => "DLSS o FSR? La respuesta depende de tu GPU.\n\nSi tenes una RTX, DLSS 3 es una locura: mas FPS con menos calidad perdida. Si tenes AMD o Intel, FSR 3 hace un trabajo excelente y es gratis para todos.\n\nEscribime y optimizamos tu setup.",
                'hashtags'        => '#DLSS #FSR #Gaming #GPU #BuildPC #TecnologiaArgentina',
                'pexels_keywords' => 'gaming monitor setup RGB esports battlestation',
            ];
        }

        // ── Microprocesadores / CPU ────────────────────────────────────────────
        if (str_contains($p, 'intel') || str_contains($p, 'core i') || str_contains($p, 'core ultra') || str_contains($p, 'i5') || str_contains($p, 'i7') || str_contains($p, 'i9')) {
            return [
                'hook'            => '',
                'value'           => "+ i5: gaming igual que i7 en FPS\n! i7: mejor multitarea y creacion\n- i9: calor extremo, overkill para gaming\n+ i5: mejor precio/rendimiento\n> Para trabajo creativo: i7 o i9",
                'cta'             => 'Elegimos el CPU ideal para vos',
                'caption'         => "Para gaming, la diferencia entre un i5 y un i7 es minima en FPS.\n\nDonde realmente se nota el i7 es en streaming simultaneo, edicion de video y multitarea pesada. Si solo jugás, el i5 es imbatible en precio/rendimiento.\n\nEscribime y te ayudo a elegir.",
                'hashtags'        => '#Intel #CPU #CoreI7 #BuildPC #Gaming #TecnologiaArgentina',
                'pexels_keywords' => 'computer processor motherboard hardware technology',
            ];
        }

        if (str_contains($p, 'amd') || str_contains($p, 'ryzen') || str_contains($p, 'cpu') || str_contains($p, 'procesador')) {
            return [
                'hook'            => '',
                'value'           => "+ Ryzen 7 7800X3D: rey del gaming\n+ Intel i9: mejor en single-core pesado\n! AMD: mejor precio en media gama\n+ Intel: soporte mas largo por plataforma\n> Productividad: empate tecnico",
                'cta'             => 'Asesoramiento de build gratis',
                'caption'         => "En 2025 la batalla entre AMD e Intel esta mas cerrada que nunca.\n\nPara gaming puro, el Ryzen con 3D V-Cache sigue siendo imbatible. Para trabajo creativo y multitarea, Intel Arrow Lake da pelea.\n\nEscribime y armamos tu build ideal.",
                'hashtags'        => '#AMD #Ryzen #Intel #CPU #BuildPC #TecnologiaArgentina',
                'pexels_keywords' => 'processor motherboard hardware computer technology desktop',
            ];
        }

        // ── Storage / SSD / NVMe ───────────────────────────────────────────────
        if (str_contains($p, 'nvme') || str_contains($p, 'sata') || (str_contains($p, 'ssd') && str_contains($p, 'gaming'))) {
            return [
                'hook'            => '',
                'value'           => "! NVMe: 7000 MB/s en Gen4\n+ SATA: 550 MB/s suficiente para OS\n> NVMe: cargas 40% mas rapido en juegos pesados\n+ SATA: precio mas bajo\n> Gaming serio: NVMe Gen4 sin dudarlo",
                'cta'             => 'Upgrade tu SSD ahora',
                'caption'         => "Vale la pena pagar mas por NVMe?\n\nEn benchmarks la diferencia es enorme. En gaming real depende del juego: open worlds y shaders se cargan notablemente mas rapido con Gen4.\n\nArmando una PC nueva? Escribime.",
                'hashtags'        => '#NVMe #SSD #SATA #BuildPC #Gaming #TecnologiaArgentina',
                'pexels_keywords' => 'gaming PC RGB desk setup esports',
            ];
        }

        if (str_contains($p, 'ssd') || str_contains($p, 'hdd') || str_contains($p, 'disco')) {
            return [
                'hook'            => '',
                'value'           => "+ SSD: arranca en 20 segundos\n- HDD: tarda 2-3 minutos\n+ SSD: sin partes moviles, mas duracion\n- HDD: se daña con golpes\n! SSD = mejor inversion 2025",
                'cta'             => 'Escribime para cotizar',
                'caption'         => "SSD o HDD? Sin tecnicismos.\n\nSi tu PC tarda 3 minutos en arrancar, probablemente tenga un HDD. Un SSD lo baja a 20 segundos y cuesta mucho menos de lo que pensas.\n\nEscribime al cel o por DM para una cotizacion sin compromiso.",
                'hashtags'        => '#ServicioTecnico #SSD #HDD #PCLenta #TecnologiaArgentina',
                'pexels_keywords' => 'laptop office professional repair desk',
            ];
        }

        // ── Cooling / Overclocking ─────────────────────────────────────────────
        if (str_contains($p, 'cooling') || str_contains($p, 'refriger') || str_contains($p, 'overclocking') || str_contains($p, 'overclock') || (str_contains($p, 'aire') && str_contains($p, 'build'))) {
            return [
                'hook'            => '',
                'value'           => "+ Aire: mas barato, cero mantenimiento\n+ Liquido: mejor termica bajo carga\n> OC agresivo: necesitas liquido\n+ Gaming normal: aire 240mm alcanza\n! Ruido: similar en misma gama",
                'cta'             => 'Consultame tu build',
                'caption'         => "Cooling de aire o refrigeracion liquida?\n\nPara la mayoria de los gamers, un buen torre de aire o AIO 240mm es suficiente. El liquido brilla cuando haces OC serio o tenes CPUs de alta gama.\n\nQue procesador tenes? Escribime y te ayudo.",
                'hashtags'        => '#Cooling #Overclocking #BuildPC #AIO #Gaming #TecnologiaArgentina',
                'pexels_keywords' => 'gaming PC build RGB setup case fans',
            ];
        }

        if (str_contains($p, 'temperatura') && str_contains($p, 'gaming')) {
            return [
                'hook'            => '',
                'value'           => "+ Normal en gaming: 70-80C\n! Limite aceptable: hasta 90C\n- Critico: mas de 95C reduce FPS\n- Throttling: la CPU baja velocidad\n> Pasta + limpieza = 15C menos",
                'cta'             => 'Revisa tu temperatura gratis',
                'caption'         => "Tu CPU llega a 90C mientras jugás?\n\nHasta 80C es normal. Mas de 90C consistentemente es señal de que necesita mantenimiento. El throttling baja tus FPS sin que lo notes.\n\nEscribime y te digo como medirlo.",
                'hashtags'        => '#CPU #Gaming #Temperatura #Overheating #BuildPC #TecnologiaArgentina',
                'pexels_keywords' => 'gaming setup PC RGB battlestation esports',
            ];
        }

        // ── Monitor / Pantalla ─────────────────────────────────────────────────
        if (str_contains($p, 'tiempo de respuesta') || str_contains($p, 'response time') || str_contains($p, 'input lag') || str_contains($p, 'panel ips') || str_contains($p, 'panel va') || str_contains($p, 'panel tn')) {
            return [
                'hook'            => '',
                'value'           => "> 1ms: competitivo, sin ghosting\n+ 4ms: ideal para la mayoria\n! IPS: mejores colores, algo mas lento\n+ VA: contraste brutal, gris a negro ok\n- TN: colores pobres pero el mas rapido",
                'cta'             => 'Te ayudo a elegir el tuyo',
                'caption'         => "El tiempo de respuesta del monitor importa, pero no como te lo vendieron.\n\n1ms es marketing en muchos casos. Lo que realmente marca diferencia es el tipo de panel: IPS para imagen y colores, VA para contraste, TN para competitivo puro.\n\nEscribime y te recomiendo el monitor ideal para tu uso.",
                'hashtags'        => '#Monitor #Gaming #IPS #PanelGaming #TecnologiaArgentina',
                'pexels_keywords' => 'gaming monitor desk setup professional display screen',
            ];
        }

        if ((str_contains($p, 'monitor') || str_contains($p, 'pantalla') || str_contains($p, 'display')) && !str_contains($p, 'hz')) {
            return [
                'hook'            => '',
                'value'           => "+ 24\": estandar, comodo para todo\n! 27\" 1440p: el punto dulce en 2025\n+ Curvo: inmersion en simulacion\n- 4K en gaming: necesitas GPU brutal\n> Brillo y contraste: mas importante que el tamanio",
                'cta'             => 'Te recomiendo el tuyo gratis',
                'caption'         => "Inversion en GPU, CPU, RAM... y despues un monitor de 60Hz de 2015.\n\nEl monitor es lo que ves todo el dia. Un buen panel 1440p 144Hz cambia completamente la experiencia, tanto en gaming como en trabajo.\n\nEscribime y armamos el setup visual ideal para tu presupuesto.",
                'hashtags'        => '#Monitor #Setup #Gaming #1440p #TecnologiaArgentina',
                'pexels_keywords' => 'monitor desk setup professional workspace display',
            ];
        }

        // ── Gaming / Juegos ────────────────────────────────────────────────────
        if (str_contains($p, 'fps') || str_contains($p, '144hz') || str_contains($p, '240hz') || str_contains($p, 'monitor gaming') || str_contains($p, 'monitor gamer')) {
            return [
                'hook'            => '',
                'value'           => "+ 144Hz: punto dulce para la mayoria\n+ 240Hz: ventaja real en shooters competitivos\n! 360Hz: diferencia marginal salvo pro players\n- 60Hz en 2025: desventaja real\n> GPU potente primero, Hz despues",
                'cta'             => 'Armamos tu setup competitivo',
                'caption'         => "El salto de 60Hz a 144Hz es brutal. De 144Hz a 240Hz ya depende de si juegas competitivo.\n\nPara CS2, Valorant y Fortnite, 240Hz marca diferencia real. Para single player, 144Hz es mas que suficiente.\n\nContame tu juego favorito y te armo el setup ideal.",
                'hashtags'        => '#Monitor #144Hz #240Hz #Gaming #Esports #TecnologiaArgentina',
                'pexels_keywords' => 'gaming monitor setup desk battlestation esports',
            ];
        }

        if (str_contains($p, 'gaming') || str_contains($p, 'gamer') || str_contains($p, 'juego') || str_contains($p, 'videojuego')) {
            return [
                'hook'            => '',
                'value'           => "+ GPU: el 70% del presupuesto\n+ CPU: no escatimes, bottleneck caro\n! RAM: 16 GB minimo, 32 GB ideal\n+ SSD NVMe: carga rapida en open worlds\n> Fuente: no ahorres, cuida tu build",
                'cta'             => 'Arma tu PC conmigo',
                'caption'         => "Cuanto cuesta una buena PC gamer en 2025?\n\nLa clave esta en distribuir bien el presupuesto: GPU primero, CPU a la par, y nunca ahorrar en la fuente. Un build bien balanceado rinde el doble que uno mal proporcionado.\n\nEscribime y lo armamos juntos.",
                'hashtags'        => '#Gaming #BuildPC #PCGamer #GPU #TecnologiaArgentina',
                'pexels_keywords' => 'gaming PC RGB battlestation setup desk esports',
            ];
        }

        // ── eSports / Competitivo ──────────────────────────────────────────────
        if (str_contains($p, 'esport') || str_contains($p, 'cs2') || str_contains($p, 'valorant') || str_contains($p, 'league') || str_contains($p, 'competitivo')) {
            return [
                'hook'            => '',
                'value'           => "! CPU rapido: mas FPS en competitivos\n+ 240Hz+ monitor: ventaja real\n+ Baja latencia: cable > WiFi siempre\n+ Periferico preciso: mouse 400 DPI base\n> 16 GB RAM dual channel obligatorio",
                'cta'             => 'Optimizamos tu PC competitiva',
                'caption'         => "En eSports cada milisegundo cuenta.\n\nLos pros usan PCs y perifericos optimizados especificamente para latencia ultra baja. No necesitas gastar una fortuna, pero si saber en que invertir primero.\n\nEscribime y te digo exactamente que priorizar en tu presupuesto.",
                'hashtags'        => '#Esports #CS2 #Valorant #Gaming #CompetitiveGaming #TecnologiaArgentina',
                'pexels_keywords' => 'esports gaming tournament competitive setup battlestation',
            ];
        }

        if (str_contains($p, 'mundial') || str_contains($p, 'torneo') || str_contains($p, 'campeonato')) {
            return [
                'hook'            => '',
                'value'           => "! The International (Dota2): $40M en premios\n+ Worlds (LoL): 73M espectadores 2023\n> Major CS2: arenas de 20.000 personas\n+ Argentina tiene jugadores clasificados\n! Los gamers son atletas profesionales",
                'cta'             => 'Prepara tu setup pro',
                'caption'         => "Los torneos de videojuegos ya mueven mas dinero que muchos deportes tradicionales.\n\nArgentina tiene representantes en los principales circuitos de Dota2, CS2 y League of Legends. El gaming competitivo ya no es el futuro: es el presente.\n\nEscribime si queres optimizar tu setup para jugar a nivel competitivo.",
                'hashtags'        => '#Esports #Gaming #Argentina #Torneo #TecnologiaArgentina #Gamer',
                'pexels_keywords' => 'esports tournament gaming arena crowd competitive',
            ];
        }

        // ── Juegos Online / Streaming ──────────────────────────────────────────
        if (str_contains($p, 'online') || str_contains($p, 'multiplayer') || str_contains($p, 'ping') || str_contains($p, 'latencia') || str_contains($p, 'lag')) {
            return [
                'hook'            => '',
                'value'           => "- WiFi: +30ms extra vs cable\n+ Ethernet Cat6: latencia estable\n- Servidor lejano: elige el mas cercano\n+ QoS en router: prioriza gaming\n! Ping <50ms: experiencia optima",
                'cta'             => 'Optimizamos tu conexion',
                'caption'         => "El lag arruina partidas y la conexion es lo primero a revisar.\n\nEn la mayoria de los casos, pasar de WiFi a cable baja el ping 30-50ms instantaneamente. Si ya tenes cable y seguís con lag, hay mas factores a revisar.\n\nEscribime y diagnosticamos tu red.",
                'hashtags'        => '#GamingOnline #Ping #Latencia #WiFi #Gaming #TecnologiaArgentina',
                'pexels_keywords' => 'gaming online multiplayer desk setup headset',
            ];
        }

        if (str_contains($p, 'streaming') || str_contains($p, 'twitch') || str_contains($p, 'obs')) {
            return [
                'hook'            => '',
                'value'           => "+ OBS Studio: gratis y profesional\n+ 6 Mbps upload: calidad 1080p60\n! i7 o Ryzen 7: streaming sin lag\n+ Microfono USB: gran diferencia\n> NVENC en RTX: CPU libre mientras streams",
                'cta'             => 'Armamos tu setup de streaming',
                'caption'         => "Queres empezar a streamear pero no sabes por donde?\n\nCon una buena conexion, OBS Studio gratuito y una CPU de media-alta gama ya podes transmitir en 1080p60 sin problemas. El microfono hace la mayor diferencia en calidad percibida.\n\nEscribime y te ayudo a empezar.",
                'hashtags'        => '#Streaming #Twitch #OBS #Content #Gaming #TecnologiaArgentina',
                'pexels_keywords' => 'streaming setup microphone gaming desk RGB',
            ];
        }

        // ── Noticias de IA ─────────────────────────────────────────────────────
        if (str_contains($p, 'inteligencia artificial') || str_contains($p, 'chatgpt') || str_contains($p, 'copilot') || str_contains($p, 'gemini') || str_contains($p, 'claude') || str_contains($p, 'llm') || (str_contains($p, ' ia ') || str_ends_with($p, ' ia'))) {
            return [
                'hook'            => '',
                'value'           => "+ Copilot en Windows: gratis y potente\n+ ChatGPT: responde emails en segundos\n+ Gemini: analiza documentos adjuntos\n! NPU en nuevas CPUs: IA local offline\n> La IA no reemplaza: multiplica tu trabajo",
                'cta'             => 'Actualiza tu equipo para IA',
                'caption'         => "La inteligencia artificial ya esta en tu PC aunque no lo notes.\n\nDesde Copilot integrado en Windows hasta herramientas que redactan emails, analizan datos y generan codigo. El que aprende a usarlas hoy tiene ventaja competitiva clara.\n\nEscribime si queres saber como sacarle partido.",
                'hashtags'        => '#InteligenciaArtificial #IA #Copilot #ChatGPT #Productividad #TecnologiaArgentina',
                'pexels_keywords' => 'artificial intelligence technology computer laptop modern office',
            ];
        }

        // ── Ofimática / Productividad ──────────────────────────────────────────
        if (str_contains($p, 'office') || str_contains($p, 'excel') || str_contains($p, 'word') || str_contains($p, 'powerpoint') || str_contains($p, 'sheets') || str_contains($p, 'ofimática') || str_contains($p, 'ofimatica')) {
            return [
                'hook'            => '',
                'value'           => "+ CTRL+SHIFT+L: filtros al instante\n+ CTRL+T: tabla dinamica rapida\n! Flash Fill: detecta patrones solos\n+ VLOOKUP vs XLOOKUP: usa XLOOKUP\n> Power Query: transforma datos en segundos",
                'cta'             => 'Capacitacion Excel gratis',
                'caption'         => "Excel tiene funciones que pueden ahorrarte horas de trabajo por semana.\n\nLa mayoria de los usuarios conoce el 10% de lo que puede hacer. Power Query, tablas dinamicas y Flash Fill son game changers para cualquier oficina.\n\nEscribime si queres una capacitacion basica para tu equipo.",
                'hashtags'        => '#Excel #Ofimatica #Productividad #MicrosoftOffice #ServicioTecnico #TecnologiaArgentina',
                'pexels_keywords' => 'office laptop professional workspace desk spreadsheet',
            ];
        }

        if (str_contains($p, 'productividad') || str_contains($p, 'trabajo remoto') || str_contains($p, 'home office') || str_contains($p, 'telework')) {
            return [
                'hook'            => '',
                'value'           => "! Monitor extra: +42% productividad (estudio)\n+ Silla ergonomica: menos lumbalgia\n+ Microfono decente: reunion sin quejas\n+ SSD + 16 GB RAM: sin esperas\n> Luz natural o lampara: ojo descansado",
                'cta'             => 'Armamos tu home office',
                'caption'         => "El home office vino para quedarse y la configuracion de tu espacio impacta directamente en tu rendimiento.\n\nEl mayor salto de productividad viene de tener dos monitores: comprobado en estudios de eficiencia laboral. El segundo es la velocidad de tu equipo.\n\nEscribime y te ayudo a armar el setup ideal para tu presupuesto.",
                'hashtags'        => '#HomeOffice #TrabajoRemoto #Productividad #ServicioTecnico #TecnologiaArgentina',
                'pexels_keywords' => 'home office workspace laptop desk professional remote work',
            ];
        }

        // ── Servicio Técnico / Reparación ──────────────────────────────────────
        if (str_contains($p, 'reparacion') || str_contains($p, 'arreglo') || str_contains($p, 'tecnico') || str_contains($p, 'service') || str_contains($p, 'garantia')) {
            return [
                'hook'            => '',
                'value'           => "+ Falla de software: siempre repara\n+ Pantalla rota: repara si es <50% del valor\n! Placa madre quemada: evalua costo vs PC nueva\n+ Upgrade > PC nueva en 90% de los casos\n> Diagnostico gratis = decision informada",
                'cta'             => 'Diagnostico gratis sin turno',
                'caption'         => "Antes de comprar una PC nueva, vale la pena un diagnostico.\n\nEn la mayoria de los casos, un upgrade de RAM, un SSD o una limpieza profunda le da 3-5 años mas de vida al equipo. Y sale 5 veces menos que una PC nueva.\n\nTrae tu equipo o escribime y lo evaluamos juntos.",
                'hashtags'        => '#ServicioTecnico #ReparacionPC #Diagnostico #TecnologiaArgentina #UpgradePC',
                'pexels_keywords' => 'computer repair technician service workshop professional tools',
            ];
        }

        // ── Build / Setup / Armado ─────────────────────────────────────────────
        if (str_contains($p, 'build') || str_contains($p, 'armado') || str_contains($p, 'fuente') || str_contains($p, 'gabinete') || str_contains($p, 'placa madre') || str_contains($p, 'motherboard')) {
            return [
                'hook'            => '',
                'value'           => "- Fuente barata: riesgo real de dano\n- Bottleneck CPU/GPU: dinero tirado\n- 1 solo stick RAM: bye dual channel\n- Cable management: calor innecesario\n+ Planifica antes de comprar",
                'cta'             => 'Reviso tu lista de componentes',
                'caption'         => "Armar una PC parece simple hasta que algo falla.\n\nLos errores mas costosos no son de montaje sino de planificacion: fuente subdimensionada, bottleneck evitable o RAM en single channel. Un asesoramiento previo puede ahorrarte mucho dinero.\n\nMandame tu lista de componentes y la reviso gratis.",
                'hashtags'        => '#BuildPC #Armado #Componentes #Gaming #ServicioTecnico #TecnologiaArgentina',
                'pexels_keywords' => 'computer build hardware components RGB setup desk',
            ];
        }

        // ── Informativo PC / Basico ────────────────────────────────────────────
        if (str_contains($p, 'informatica') || str_contains($p, 'informatico') || str_contains($p, 'curso') || str_contains($p, 'aprender') || str_contains($p, 'basico') || str_contains($p, 'que es')) {
            return [
                'hook'            => '',
                'value'           => "! Driver: el idioma entre hardware y OS\n+ Driver viejo: crasheos y bajo rendimiento\n+ Actualizar GPU driver: +15% FPS a veces\n+ DDU: desinstala limpio antes de actualizar\n> Windows Update: no siempre tiene los ultimos",
                'cta'             => 'Actualizamos tus drivers gratis',
                'caption'         => "Los drivers son el puente entre tu hardware y el sistema operativo.\n\nMuchos problemas de rendimiento, crasheos y pantallazos azules se solucionan simplemente actualizando drivers. Y muchos usuarios nunca lo hacen.\n\nEscribime si queres que revisemos los tuyos.",
                'hashtags'        => '#Drivers #InformaticoPC #ServicioTecnico #Windows #TecnologiaArgentina',
                'pexels_keywords' => 'computer laptop professional office technology learning',
            ];
        }

        // ── Periféricos ────────────────────────────────────────────────────────
        if (str_contains($p, 'teclado') || str_contains($p, 'mouse') || str_contains($p, 'periférico') || str_contains($p, 'periferico') || str_contains($p, 'mecanico') || str_contains($p, 'auricular') || str_contains($p, 'headset')) {
            return [
                'hook'            => '',
                'value'           => "+ Tactil superior: menos fatiga en manos\n+ Duracion: 50-100M pulsaciones vs 5M membrane\n+ Switches intercambiables: personalizas el feeling\n- Precio: 3-5x mas caro que membrana\n> Para escribir muchas horas: si, definitivamente",
                'cta'             => 'Recomendamos el mejor para vos',
                'caption'         => "Un teclado mecanico es una de esas inversiones que notas desde el primer dia.\n\nNo es solo gaming: para programadores, escritores y cualquiera que pase horas escribiendo, la diferencia en fatiga y precision es real.\n\nEscribime y te recomiendo el switch ideal para tu uso.",
                'hashtags'        => '#TecladoMecanico #Gaming #Periferico #MX #TecnologiaArgentina',
                'pexels_keywords' => 'mechanical keyboard gaming desk RGB setup',
            ];
        }

        // ── Default ────────────────────────────────────────────────────────────
        return [
            'hook'            => '',
            'value'           => "+ Lo que necesitas saber\n+ Sin tecnicismos innecesarios\n! La clave esta en los detalles\n+ Tecnologia al alcance de todos\n> Resultado: mejor experiencia",
            'cta'             => 'Consultame sin compromiso',
            'caption'         => "En tecnologia.\n\nLa informacion correcta marca la diferencia. Sin importar tu nivel tecnico, hay soluciones simples y efectivas para cada necesidad.\n\nEscribime y te explico todo sin vueltas.",
            'hashtags'        => '#ServicioTecnico #Tecnologia #TecnologiaArgentina #GastonTechOK',
            'pexels_keywords' => $this->guessPexelsFromTopic($p),
        ];
    }

    /**
     * Generate content using the LLM.
     */
    public function generate(string $systemPrompt, string $userPrompt)
    {
        try {
            if (empty($this->apiKey) || $this->apiKey === 'your_key_here') {
                Log::info("LLMService: Simulating generation for prompt: {$userPrompt}");
                return json_encode($this->getMockContent($userPrompt));
            }

            $text = $this->callWithRetry($systemPrompt, $userPrompt);

            if ($text === null) {
                Log::warning("LLMService: API unavailable, falling back to mock.");
                return json_encode($this->getMockContent($userPrompt));
            }

            return $text;

        } catch (\Exception $e) {
            Log::error("LLM Exception: " . $e->getMessage());
            return null;
        }
    }

    private function callWithRetry(string $systemPrompt, string $userPrompt, int $maxAttempts = 3): ?string
    {
        // Use configured model, fallback to known-good alternatives
        $models = array_unique([$this->model, 'gemini-flash-latest', 'gemini-2.0-flash']);

        foreach ($models as $model) {
            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                $response = Http::timeout(30)->post(
                    "{$this->baseUrl}/{$model}:generateContent?key={$this->apiKey}",
                    [
                        'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                        'contents'           => [['role' => 'user', 'parts' => [['text' => $userPrompt]]]],
                        'generationConfig'   => [
                            'temperature'      => 0.8,
                            'maxOutputTokens'  => 1024,
                            'responseMimeType' => 'application/json',
                        ],
                    ]
                );

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    Log::info("LLM OK — model={$model} attempt={$attempt} chars=" . strlen((string)$text));
                    return $text;
                }

                $status = $response->status();
                Log::warning("LLM {$status} — model={$model} attempt={$attempt}");

                // Retry on 503/429 (overload/rate limit), give up on other errors
                if (!in_array($status, [429, 503])) {
                    Log::error("LLM API error {$status}: " . $response->body());
                    break;
                }

                // Quota exhausted (not transient rate limit) — bail immediately, no point retrying
                if ($status === 429 && str_contains($response->body(), 'quota')) {
                    Log::warning("LLM quota exhausted — skipping retries, will use mock.");
                    return null;
                }

                // Exponential backoff for transient overload: 5s, 15s, 45s
                sleep(5 * (int)pow(3, $attempt - 1));
            }
        }

        return null;
    }
}
