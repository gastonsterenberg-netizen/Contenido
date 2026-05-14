<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [

            // ── NOTICIAS DE IA ───────────────────────────────────────────
            ['title' => 'ChatGPT en el trabajo: qué puede hacer realmente por vos',       'audience_level' => 'Laico',  'category' => 'Noticias de IA'],
            ['title' => 'Copilot en Windows 11: para qué sirve y cómo usarlo',            'audience_level' => 'Laico',  'category' => 'Noticias de IA'],
            ['title' => 'Google Gemini vs ChatGPT: cuál da mejores respuestas',           'audience_level' => 'Laico',  'category' => 'Noticias de IA'],
            ['title' => 'IA para generar imágenes gratis: mejores opciones en 2024',      'audience_level' => 'Laico',  'category' => 'Noticias de IA'],
            ['title' => '¿La IA va a reemplazar tu trabajo? La respuesta honesta',        'audience_level' => 'Laico',  'category' => 'Noticias de IA'],
            ['title' => 'Cómo usar IA para hacer resúmenes de documentos largos',        'audience_level' => 'Laico',  'category' => 'Noticias de IA'],
            ['title' => 'IA en videojuegos: cómo está cambiando la experiencia de juego', 'audience_level' => 'Gamer',  'category' => 'Noticias de IA'],
            ['title' => 'DLSS y FSR: cómo la IA mejora los gráficos en tiempo real',     'audience_level' => 'Gamer',  'category' => 'Noticias de IA'],
            ['title' => 'NPU en procesadores: qué es y para qué sirve la IA local',      'audience_level' => 'Gamer',  'category' => 'Noticias de IA'],

            // ── PLACAS DE VIDEO ──────────────────────────────────────────
            ['title' => '¿Qué es una placa de video y cuándo necesitás una?',             'audience_level' => 'Laico',  'category' => 'Placas de Video'],
            ['title' => 'GPU integrada vs dedicada: cuál conviene para oficina',          'audience_level' => 'Laico',  'category' => 'Placas de Video'],
            ['title' => 'RTX 4060 vs RX 7600: la mejor GPU mid-range de 2024',           'audience_level' => 'Gamer',  'category' => 'Placas de Video'],
            ['title' => 'RTX 4070 Super: ¿vale el precio extra sobre la 4060 Ti?',       'audience_level' => 'Gamer',  'category' => 'Placas de Video'],
            ['title' => 'VRAM: cuánta memoria necesita tu GPU para gaming en 2024',      'audience_level' => 'Gamer',  'category' => 'Placas de Video'],
            ['title' => 'Ray tracing: qué es, qué exige y cuándo vale activarlo',         'audience_level' => 'Gamer',  'category' => 'Placas de Video'],
            ['title' => 'GPU de segunda mano: guía para no caer en estafa',               'audience_level' => 'Gamer',  'category' => 'Placas de Video'],
            ['title' => 'DLSS 3 vs FSR 3 vs XeSS: comparativa de upscaling 2024',        'audience_level' => 'Gamer',  'category' => 'Placas de Video'],

            // ── MICROPROCESADORES ────────────────────────────────────────
            ['title' => '¿Qué hace el procesador en tu PC y por qué importa?',            'audience_level' => 'Laico',  'category' => 'Microprocesadores'],
            ['title' => 'Procesador viejo: cuándo reemplazarlo y cuándo no',              'audience_level' => 'Laico',  'category' => 'Microprocesadores'],
            ['title' => 'Intel vs AMD: cuál elegir para gaming en 2024',                  'audience_level' => 'Gamer',  'category' => 'Microprocesadores'],
            ['title' => 'Ryzen 7 7700X vs Core i7-13700K: benchmark completo',           'audience_level' => 'Gamer',  'category' => 'Microprocesadores'],
            ['title' => 'Núcleos vs velocidad de reloj: qué importa más en gaming',       'audience_level' => 'Gamer',  'category' => 'Microprocesadores'],
            ['title' => 'Overclocking de CPU: guía básica para principiantes',            'audience_level' => 'Gamer',  'category' => 'Microprocesadores'],
            ['title' => 'Thermal throttling: qué es y cómo saber si tu CPU lo sufre',    'audience_level' => 'Gamer',  'category' => 'Microprocesadores'],

            // ── RAM ──────────────────────────────────────────────────────
            ['title' => '¿Cuánta RAM necesita tu PC para el trabajo diario?',             'audience_level' => 'Laico',  'category' => 'RAM'],
            ['title' => 'Cómo saber si tu PC necesita más RAM',                           'audience_level' => 'Laico',  'category' => 'RAM'],
            ['title' => 'RAM DDR4 vs DDR5: diferencia real en gaming',                    'audience_level' => 'Gamer',  'category' => 'RAM'],
            ['title' => 'Dual channel RAM: el upgrade gratuito que nadie hace',           'audience_level' => 'Gamer',  'category' => 'RAM'],
            ['title' => 'XMP y EXPO: cómo activar la velocidad real de tu RAM',          'audience_level' => 'Gamer',  'category' => 'RAM'],
            ['title' => '32 GB de RAM en gaming: ¿ya es necesario?',                     'audience_level' => 'Gamer',  'category' => 'RAM'],

            // ── MANTENIMIENTO ────────────────────────────────────────────
            ['title' => 'Por qué tu PC se calienta y cómo solucionarlo',                  'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => 'Limpieza de PC: qué pasa si nunca lo hacés',                     'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => 'Pasta térmica: cuándo cambiarla y cómo aplicarla bien',          'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => 'Batería de laptop: cómo extender su vida útil',                  'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => 'Backup automático: cómo no perder tus archivos nunca más',       'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => 'Windows Update: hay que instalarlo siempre o no',                'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => '5 programas que ralentizan tu PC al iniciar (y cómo quitarlos)', 'audience_level' => 'Laico',  'category' => 'Mantenimiento'],
            ['title' => 'Cooling gaming: señales de que tu sistema de enfriamiento falla', 'audience_level' => 'Gamer',  'category' => 'Mantenimiento'],

            // ── SERVICIO TÉCNICO ─────────────────────────────────────────
            ['title' => '¿Cuándo conviene reparar la PC y cuándo comprar una nueva?',     'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],
            ['title' => 'Pantalla azul de la muerte: qué significa y qué hacer',          'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],
            ['title' => 'PC que no enciende: checklist de diagnóstico paso a paso',       'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],
            ['title' => 'Disco duro que hace ruido: señales de falla inminente',          'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],
            ['title' => 'Laptop que se apaga sola: las 3 causas más comunes',             'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],
            ['title' => 'Formateo de PC: cuándo hacerlo y qué perder (y no perder)',      'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],
            ['title' => 'Puerto USB que no funciona: cómo diagnosticar el problema',      'audience_level' => 'Laico',  'category' => 'Servicio Técnico'],

            // ── REDES ────────────────────────────────────────────────────
            ['title' => 'WiFi lento: 6 causas reales y cómo solucionarlas',               'audience_level' => 'Laico',  'category' => 'Redes'],
            ['title' => 'Cable Ethernet vs WiFi: cuál conviene en la oficina',            'audience_level' => 'Laico',  'category' => 'Redes'],
            ['title' => 'Cómo saber si te están robando el WiFi',                         'audience_level' => 'Laico',  'category' => 'Redes'],
            ['title' => 'VPN: qué es, para qué sirve y cuándo usarla',                   'audience_level' => 'Laico',  'category' => 'Redes'],
            ['title' => 'Router: cada cuánto reiniciarlo y por qué mejora la conexión',   'audience_level' => 'Laico',  'category' => 'Redes'],
            ['title' => 'WiFi 6 vs WiFi 5: vale la pena el upgrade en 2024',              'audience_level' => 'Laico',  'category' => 'Redes'],
            ['title' => 'Ping alto en gaming: causas y cómo reducirlo a mínimos',        'audience_level' => 'Gamer',  'category' => 'Redes'],
            ['title' => 'WiFi vs Ethernet para gaming: impacto real en latencia',         'audience_level' => 'Gamer',  'category' => 'Redes'],

            // ── GAMING ───────────────────────────────────────────────────
            ['title' => '¿Qué PC necesitás para empezar a jugar bien en 2024?',           'audience_level' => 'Gamer',  'category' => 'Gaming'],
            ['title' => 'FPS que necesitás realmente para cada género de juego',          'audience_level' => 'Gamer',  'category' => 'Gaming'],
            ['title' => 'Monitor gaming: 144Hz vs 240Hz ¿se nota la diferencia?',        'audience_level' => 'Gamer',  'category' => 'Gaming'],
            ['title' => 'Mouse gaming: DPI real que usan los pros en competitivo',        'audience_level' => 'Gamer',  'category' => 'Gaming'],
            ['title' => 'Teclado mecánico: qué switches elegir según tu estilo de juego', 'audience_level' => 'Gamer',  'category' => 'Gaming'],
            ['title' => 'Auriculares gaming: 7.1 virtual vs stereo real ¿cuál conviene?', 'audience_level' => 'Gamer',  'category' => 'Gaming'],
            ['title' => 'Silla gamer vs silla de oficina: qué importa para largas sesiones', 'audience_level' => 'Gamer', 'category' => 'Gaming'],
            ['title' => 'PC gaming vs consola en 2024: comparativa honesta',              'audience_level' => 'Gamer',  'category' => 'Gaming'],

            // ── JUEGOS ONLINE ────────────────────────────────────────────
            ['title' => 'Fortnite, Free Fire o Warzone: cuál consume más recursos',       'audience_level' => 'Gamer',  'category' => 'Juegos Online'],
            ['title' => 'Servidores de juegos: por qué importa elegir la región correcta', 'audience_level' => 'Gamer', 'category' => 'Juegos Online'],
            ['title' => 'Anti-cheat en juegos online: qué son y cómo afectan el rendimiento', 'audience_level' => 'Gamer', 'category' => 'Juegos Online'],
            ['title' => 'Battle Royale en 2024: cuáles vale la pena jugar',               'audience_level' => 'Gamer',  'category' => 'Juegos Online'],
            ['title' => 'MMO en 2024: los mejores juegos masivos multijugador',           'audience_level' => 'Gamer',  'category' => 'Juegos Online'],
            ['title' => 'Internet para gaming online: cuántos Mbps necesitás realmente',  'audience_level' => 'Gamer',  'category' => 'Juegos Online'],
            ['title' => 'Cross-play: qué es y por qué cambió el gaming online para siempre', 'audience_level' => 'Gamer', 'category' => 'Juegos Online'],

            // ── ESPORTS / MUNDIAL DE VIDEOJUEGOS ────────────────────────
            ['title' => 'eSports: cómo funciona la industria competitiva de videojuegos', 'audience_level' => 'Gamer',  'category' => 'eSports'],
            ['title' => 'Worlds de League of Legends 2024: todo lo que necesitás saber', 'audience_level' => 'Gamer',  'category' => 'eSports'],
            ['title' => 'Major de CS2 2024: los mejores equipos del mundo',               'audience_level' => 'Gamer',  'category' => 'eSports'],
            ['title' => 'Setup de un pro player: qué usan los mejores del mundo',        'audience_level' => 'Gamer',  'category' => 'eSports'],
            ['title' => 'Streaming en Twitch vs YouTube: diferencias para creadores',    'audience_level' => 'Gamer',  'category' => 'eSports'],
            ['title' => 'Cómo empezar a hacer streaming de videojuegos desde cero',      'audience_level' => 'Gamer',  'category' => 'eSports'],
            ['title' => 'Valorant Champions 2024: resultados y lo más destacado',         'audience_level' => 'Gamer',  'category' => 'eSports'],

            // ── QUÉ CONVIENE MÁS ────────────────────────────────────────
            ['title' => 'SSD vs HDD en 2024: ya no hay debate',                           'audience_level' => 'Laico',  'category' => 'Qué Conviene Más'],
            ['title' => 'Windows 11 vs Windows 10: cuál instalar hoy',                   'audience_level' => 'Laico',  'category' => 'Qué Conviene Más'],
            ['title' => 'Laptop vs PC de escritorio: cuál conviene para tu caso',         'audience_level' => 'Laico',  'category' => 'Qué Conviene Más'],
            ['title' => 'Antivirus gratis vs de pago: diferencias reales en 2024',        'audience_level' => 'Laico',  'category' => 'Qué Conviene Más'],
            ['title' => 'Google Drive vs OneDrive vs Dropbox: cuál elegir para trabajo',  'audience_level' => 'Laico',  'category' => 'Qué Conviene Más'],
            ['title' => 'NVMe vs SATA SSD: diferencia real en gaming y trabajo',         'audience_level' => 'Gamer',  'category' => 'Qué Conviene Más'],
            ['title' => 'AMD vs NVIDIA en 2024: cuál conviene según tu presupuesto',      'audience_level' => 'Gamer',  'category' => 'Qué Conviene Más'],
            ['title' => 'AIO vs aire: cuándo vale la pena la refrigeración líquida',     'audience_level' => 'Gamer',  'category' => 'Qué Conviene Más'],
            ['title' => 'PlayStation 5 vs Xbox Series X vs PC: comparativa honesta 2024', 'audience_level' => 'Gamer',  'category' => 'Qué Conviene Más'],

            // ── INFORMATIVO DE PC ────────────────────────────────────────
            ['title' => '¿Qué es el BIOS y para qué sirve?',                             'audience_level' => 'Laico',  'category' => 'Informativo de PC'],
            ['title' => 'Placa madre: qué hace y por qué importa elegirla bien',         'audience_level' => 'Laico',  'category' => 'Informativo de PC'],
            ['title' => '¿Qué es la fuente de alimentación y cuándo falla?',             'audience_level' => 'Laico',  'category' => 'Informativo de PC'],
            ['title' => 'Puerto USB: tipos y diferencias (USB-A, USB-C, USB 3.0)',       'audience_level' => 'Laico',  'category' => 'Informativo de PC'],
            ['title' => 'Resolución de pantalla: 1080p vs 1440p vs 4K explicado simple', 'audience_level' => 'Laico',  'category' => 'Informativo de PC'],
            ['title' => 'Hertz en monitores: qué son y por qué importan',                'audience_level' => 'Laico',  'category' => 'Informativo de PC'],
            ['title' => '¿Qué es el tiempo de respuesta del monitor y cuándo importa?',  'audience_level' => 'Gamer',  'category' => 'Informativo de PC'],
            ['title' => 'PCIe 4.0 vs PCIe 5.0: diferencia real en velocidad de NVMe',   'audience_level' => 'Gamer',  'category' => 'Informativo de PC'],

            // ── OFIMÁTICA ────────────────────────────────────────────────
            ['title' => '5 atajos de Excel que te ahorran horas de trabajo',              'audience_level' => 'Laico',  'category' => 'Ofimática'],
            ['title' => 'PDF gratis: cómo editarlos sin pagar ninguna suscripción',       'audience_level' => 'Laico',  'category' => 'Ofimática'],
            ['title' => 'Zoom vs Teams vs Google Meet: cuál funciona mejor',             'audience_level' => 'Laico',  'category' => 'Ofimática'],
            ['title' => 'Firma digital: cómo crearla legalmente sin pagar',              'audience_level' => 'Laico',  'category' => 'Ofimática'],
            ['title' => 'Cómo organizar tus archivos digitales para no perder nada',     'audience_level' => 'Laico',  'category' => 'Ofimática'],
            ['title' => 'Atajos de Word que todo profesional debería conocer',            'audience_level' => 'Laico',  'category' => 'Ofimática'],

            // ── SEGURIDAD ────────────────────────────────────────────────
            ['title' => 'Contraseñas seguras: cómo crearlas y no olvidarlas',            'audience_level' => 'Laico',  'category' => 'Seguridad'],
            ['title' => 'Phishing: cómo reconocer un correo o mensaje falso',            'audience_level' => 'Laico',  'category' => 'Seguridad'],
            ['title' => 'Ransomware: qué es y cómo proteger tu empresa',                 'audience_level' => 'Laico',  'category' => 'Seguridad'],
            ['title' => 'Autenticación en dos pasos: qué es y por qué activarla ya',    'audience_level' => 'Laico',  'category' => 'Seguridad'],
            ['title' => 'Account hacking en gaming: cómo proteger tu cuenta',           'audience_level' => 'Gamer',  'category' => 'Seguridad'],

            // ── BUILD / SETUP ────────────────────────────────────────────
            ['title' => 'Build gaming $300 USD: la mejor PC de entrada en 2024',         'audience_level' => 'Gamer',  'category' => 'Build / Setup'],
            ['title' => 'Build gaming $600 USD: el punto dulce del precio/potencia',     'audience_level' => 'Gamer',  'category' => 'Build / Setup'],
            ['title' => 'Cable management: cómo mejorar el airflow de tu gabinete',      'audience_level' => 'Gamer',  'category' => 'Build / Setup'],
            ['title' => 'Fuente de alimentación: cómo elegir la correcta para tu build', 'audience_level' => 'Gamer',  'category' => 'Build / Setup'],
            ['title' => 'RGB: cómo sincronizar todo tu setup con una sola app',          'audience_level' => 'Gamer',  'category' => 'Build / Setup'],
            ['title' => 'Setup de streaming: qué necesitás para empezar en serio',       'audience_level' => 'Gamer',  'category' => 'Build / Setup'],
        ];

        $created = 0;
        foreach ($topics as $topic) {
            $exists = Topic::where('title', $topic['title'])->exists();
            if (!$exists) {
                Topic::create(array_merge($topic, ['status' => 'pending', 'objective' => 'Informar']));
                $created++;
            }
        }

        $this->command->info("✓ {$created} temas nuevos agregados. Total pending: " . Topic::where('status', 'pending')->count());
    }
}
