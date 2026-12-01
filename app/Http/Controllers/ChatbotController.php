<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class ChatbotController extends Controller
{
    /**
     * Obtiene las campañas reales de la BD y las combina con las campañas base de Cusco
     */
    private function obtenerCampanasDisponibles()
    {
        $lista = collect();

        if (Schema::hasTable('oportunidades')) {
            $dbCampanas = DB::table('oportunidades')
                ->where('estado', '!=', 'Cerrada')
                ->orderByDesc('id')
                ->get();

            foreach ($dbCampanas as $c) {
                $lista->push([
                    'titulo' => $c->titulo,
                    'ong' => $c->ong_nombre ?? $c->organizacion ?? 'ONG Aliada Cusco',
                    'distrito' => $c->distrito ?? 'Cusco',
                    'horas' => (int) ($c->horas ?? 20),
                    'cupos' => (int) ($c->cupos_disponibles ?? $c->cupos ?? 0),
                ]);
            }
        }

        // Campañas base de respaldo para que siempre haya oferta visible
        $base = [
            [
                'titulo' => 'Reforestación e Impacto Ambiental en Valle Sagrado',
                'ong' => 'EcoAndina Cusco',
                'distrito' => 'San Jerónimo',
                'horas' => 20,
                'cupos' => 4,
            ],
            [
                'titulo' => 'Soporte TI y Digitalización de Archivos Históricos',
                'ong' => 'Biblioteca Cultural Cusco',
                'distrito' => 'Cusco Centro',
                'horas' => 30,
                'cupos' => 2,
            ],
            [
                'titulo' => 'Tutoría Académica y Refuerzo Escolar',
                'ong' => 'KUSI WSI Niñez',
                'distrito' => 'Santiago',
                'horas' => 15,
                'cupos' => 12,
            ],
        ];

        foreach ($base as $b) {
            if (!$lista->contains('titulo', $b['titulo'])) {
                $lista->push($b);
            }
        }

        return $lista->take(8);
    }

    /**
     * Chatbot Inteligente Contextual (Visitante, Estudiante Voluntario y ONG)
     */
    public function preguntar(Request $request)
    {
        try {
            $mensaje = trim((string) ($request->input('mensaje') ?? $request->input('pregunta') ?? ''));
            $idioma = (string) $request->input('idioma', 'es');

            if ($mensaje === '') {
                $bienvenidaVacia = match ($idioma) {
                    'en' => 'Hello! I am **VoluntBot Cusco**, your smart assistant. Write any question about campaigns, applicants, hours, donations, or QR certificates and I will guide you step by step.',
                    'qu' => 'Allillanchu! Ñuqam kani **VoluntBot Qusqu**, yachaysapa yanapaqniyki. Llamk\'aykunamanta, pachakunamanta utaq QR chiqaq qillqakunamanta tapuway.',
                    default => '¡Hola! Soy **VoluntBot Cusco**, tu asistente inteligente. Escribe cualquier duda sobre campañas, postulantes, donaciones, horas o certificados QR y te guío paso a paso.',
                };
                return response()->json(['respuesta' => $bienvenidaVacia]);
            }

            $reglaIdioma = match ($idioma) {
                'en' => "CRITICAL LANGUAGE RULE: Respond 100% in natural, clear English. Never respond in Spanish.",
                'qu' => "CRITICAL LANGUAGE RULE: Responde 100% en Quechua Cusqueño (Runasimi) claro, natural y amable. Nunca respondas en español.",
                default => "Responde siempre en español de forma muy clara, amable, estructurada con viñetas o pasos numerados y bien explicada.",
            };

            $user = Auth::user();
            $rol = $user ? strtolower((string) ($user->rol ?? $user->tipo_usuario ?? 'voluntario')) : 'guest';
            $esOng = in_array($rol, ['organizacion', 'ong']);
            $esVoluntario = $user && !$esOng && $rol !== 'admin';

            // 1. Obtener catálogo completo de campañas disponibles
            $campanasPublicas = $this->obtenerCampanasDisponibles();

            $resumenPublico = $campanasPublicas->map(function ($c) {
                return "• **{$c['titulo']}** ({$c['ong']} — {$c['distrito']}, **{$c['horas']} hrs**, {$c['cupos']} cupos disponibles)";
            })->implode("\n");

            // Datos reales si es ONG
            $contextoOng = '';
            $misCampanasOng = collect();
            $misPostulacionesOng = collect();
            if ($esOng && Schema::hasTable('oportunidades')) {
                $misCampanasOng = DB::table('oportunidades')
                    ->where(function ($q) use ($user) {
                        if (Schema::hasColumn('oportunidades', 'ong_id')) {
                            $q->where('ong_id', $user->id);
                        }
                        if (Schema::hasColumn('oportunidades', 'user_id')) {
                            $q->orWhere('user_id', $user->id);
                        }
                        if (Schema::hasColumn('oportunidades', 'ong_nombre')) {
                            $q->orWhere('ong_nombre', $user->name);
                        }
                    })
                    ->orderByDesc('id')
                    ->get();

                $idsCampanas = $misCampanasOng->pluck('id')->all();
                if (!empty($idsCampanas) && Schema::hasTable('postulaciones')) {
                    $misPostulacionesOng = DB::table('postulaciones')
                        ->where(function ($q) use ($idsCampanas, $user) {
                            $q->whereIn('oportunidad_id', $idsCampanas);
                            if (Schema::hasColumn('postulaciones', 'ong_id')) {
                                $q->orWhere('ong_id', $user->id);
                            }
                        })
                        ->get();
                }

                $detalleOng = $misCampanasOng->map(function ($c) use ($misPostulacionesOng) {
                    $inscritos = $misPostulacionesOng->where('oportunidad_id', $c->id);
                    $aceptados = $inscritos->whereIn('estado', ['Aceptada', 'Aprobada', 'Completada'])->count();
                    return "• **{$c->titulo}** ({$c->distrito} • {$c->horas}h): **{$inscritos->count()} postulantes** totales ({$aceptados} aceptados/completados, cupo máx: {$c->cupos})";
                })->implode("\n");

                $contextoOng = "Usuario conectado: ONG '{$user->name}' (RUC: " . ($user->ruc ?? 'Verificado') . ").\n"
                    . "Campañas propias de esta ONG (" . $misCampanasOng->count() . "):\n" . ($detalleOng ?: 'Aún no ha publicado campañas.');
            }

            // Datos reales si es Voluntario
            $contextoVol = '';
            $horasAcumuladas = 0;
            $misPostulacionesVol = collect();
            if ($esVoluntario && Schema::hasTable('postulaciones')) {
                $misPostulacionesVol = DB::table('postulaciones')->where('user_id', $user->id)->orderByDesc('id')->get();
                $horasAcumuladas = $misPostulacionesVol->where('estado', 'Completada')
                    ->sum(fn($p) => ($p->horas_validadas ?? 0) ?: ($p->horas ?? 0));
                $faltan = max(0, 100 - $horasAcumuladas);

                $contextoVol = "Usuario conectado: Estudiante Voluntario '{$user->name}'.\n"
                    . "Horas certificadas acumuladas: {$horasAcumuladas} hrs de 100 hrs (le faltan {$faltan} hrs).\n"
                    . "Postulaciones registradas: {$misPostulacionesVol->count()}.";
            }

            // 2. Intentar Gemini API si está disponible
            $systemPrompt = "{$reglaIdioma}\n"
                . "Eres VoluntBot Cusco, el asistente oficial e interactivo de VoluntMatch Cusco (Ecosistema Universitario de Proyección Social en Cusco, Perú). "
                . "Conoces todas las funciones del sistema: registro con DNI/RUC, postulación a campañas, validación de horas, certificados con código QR, constancia consolidada de 100 horas, donaciones solidarias (Yape/transferencia/especie) con voucher verificable y soporte con Coordinación UC.\n"
                . ($esOng ? "ESTÁS ATENDIENDO A UNA ONG:\n{$contextoOng}\nGuíala sobre cómo publicar campañas, aceptar postulantes, registrar avances de horas, rendir gastos de donaciones y emitir certificados QR.\n" : '')
                . ($esVoluntario ? "ESTÁS ATENDIENDO A UN ESTUDIANTE VOLUNTARIO:\n{$contextoVol}\nGuíalo sobre sus horas, postulaciones, donaciones solidarias y descarga de certificados QR.\n" : '')
                . "Convocatorias activas en Cusco:\n{$resumenPublico}\n"
                . "Responde siempre de forma útil, amable y enfocada en VoluntMatch Cusco.";

            $ia = $this->consultarGemini($systemPrompt, $mensaje);
            if ($ia !== null) {
                return response()->json(['respuesta' => $ia]);
            }

            // Respuestas locales si Gemini no responde y el idioma es Inglés o Quechua
            if ($idioma === 'en') {
                if ($esVoluntario) {
                    $faltan = max(0, 100 - $horasAcumuladas);
                    return response()->json([
                        'respuesta' => "🎓 **Your Academic Progress ({$user->name}):**\n\n• **Certified Hours:** {$horasAcumuladas} / 100 hrs\n• **Remaining:** {$faltan} hrs\n• **Total Applications:** {$misPostulacionesVol->count()}\n\n**Active Campaigns in Cusco:**\n{$resumenPublico}"
                    ]);
                }
                if ($esOng) {
                    return response()->json([
                        'respuesta' => "🏢 **NGO Summary ({$user->name}):**\n\n• **Published Campaigns:** {$misCampanasOng->count()}\n• **Total Applicants:** {$misPostulacionesOng->count()}\n\nGo to **My Dashboard** to publish new campaigns, approve volunteers, and issue **QR Certificates**."
                    ]);
                }
                return response()->json([
                    'respuesta' => "**VoluntMatch Cusco** connects university students with verified NGOs in Cusco to complete their **100 hours of social outreach** with official **QR Code Certificates**.\n\n**Active Campaigns in Cusco:**\n{$resumenPublico}"
                ]);
            }

            if ($idioma === 'qu') {
                if ($esVoluntario) {
                    $faltan = max(0, 100 - $horasAcumuladas);
                    return response()->json([
                        'respuesta' => "🎓 **Yachay Ñawpariyniyki ({$user->name}):**\n\n• **Chiqaqchasqa Pachakuna:** {$horasAcumuladas} / 100 pacha\n• **Puchuq Pachakuna:** {$faltan} pacha\n• **Mañakusqaykikuna:** {$misPostulacionesVol->count()}\n\n**Qusqupi Kawsaq Llamk'aykuna:**\n{$resumenPublico}"
                    ]);
                }
                if ($esOng) {
                    return response()->json([
                        'respuesta' => "🏢 **ONG Tantanakuy Willakuy ({$user->name}):**\n\n• **Willasqa Llamk'aykuna:** {$misCampanasOng->count()}\n• **Chaskisqa Yachakuqkuna:** {$misPostulacionesOng->count()}\n\n**Ñuqap Panelniy** nisqaman yaykuspa musuq llamk'aykunata willay hinallataq **QR Chiqaq Qillqakunata** quypuni."
                    ]);
                }
                return response()->json([
                    'respuesta' => "**VoluntMatch Qusqu** llaqtapi yachakuqkunata yanapaq ONGs tantanakuykunawan tinkichin, **100 pacha llaqta yanapayta** hunt'anaykipaq **QR Chiqaq Qillqakunawan**.\n\n**Qusqupi Kawsaq Llamk'aykuna:**\n{$resumenPublico}"
                ]);
            }

            // 3. Motor Conversacional Inteligente y Contextual en Español
            $msg = mb_strtolower($mensaje, 'UTF-8');

            // Identidad del bot
            if (preg_match('/(quien eres|quién eres|como te llamas|cómo te llamas|tu nombre|presentate|preséntate|volumai|voluntbot)/u', $msg)) {
                $perfil = $esOng ? "estoy configurado como tu **Asistente Institucional ONG**" : ($esVoluntario ? "estoy configurado como tu **Coach Académico de 100 Horas**" : "soy tu guía oficial en la plataforma");
                return response()->json([
                    'respuesta' => "¡Hola" . ($user ? ", **{$user->name}**" : '') . "! Soy **VoluntBot Cusco**, el asistente inteligente de **VoluntMatch Cusco**. Ahora mismo {$perfil}. Puedo ayudarte con campañas activas, postulaciones, validación de horas, certificados QR y donaciones solidarias."
                ]);
            }

            // Saludos y agradecimientos
            if (preg_match('/^(hola|holi|buenos dias|buenos días|buenas tardes|buenas noches|hey|que tal|qué tal|saludos|gracias|muchas gracias|ok|listo|genial|perfecto)[\s!?.]*$/u', $msg)) {
                if (preg_match('/(gracias|ok|listo|genial|perfecto)/u', $msg)) {
                    return response()->json([
                        'respuesta' => "¡Con mucho gusto" . ($user ? ", **{$user->name}**" : '') . "! 😊 Si necesitas ayuda con tus campañas, horas certificadas, donaciones o certificados QR, escríbeme cuando quieras."
                    ]);
                }
                if ($esOng) {
                    return response()->json([
                        'respuesta' => "¡Hola, **{$user->name}**! 👋 Soy **VoluntBot Cusco**.\n\nTienes **{$misCampanasOng->count()} campaña(s)** registrada(s) y **{$misPostulacionesOng->count()} postulación(es)** recibida(s).\n\n¿En qué te ayudo hoy? Puedes preguntarme:\n• *\"¿Cómo publico una nueva campaña paso a paso?\"*\n• *\"¿Cuántos estudiantes se han registrado en mis campañas?\"*\n• *\"¿Cómo apruebo postulantes y emito certificados QR?\"*"
                    ]);
                }
                if ($esVoluntario) {
                    $faltan = max(0, 100 - $horasAcumuladas);
                    return response()->json([
                        'respuesta' => "¡Hola, **{$user->name}**! 👋 Soy **VoluntBot Cusco**.\n\nActualmente llevas **{$horasAcumuladas} horas certificadas** (te faltan **{$faltan} hrs** para completar tu meta de 100 horas).\n\n¿Qué deseas revisar hoy? Puedes preguntarme por tus horas, campañas abiertas en Cusco, donaciones o certificados QR."
                    ]);
                }
                return response()->json([
                    'respuesta' => "¡Hola! 👋 Bienvenido a **VoluntMatch Cusco**. Soy **VoluntBot Cusco**. Puedo explicarte cómo funciona la plataforma, mostrarte las campañas activas en Cusco o guiarte para registrarte como **Voluntario** u **ONG**."
                ]);
            }

            // FLUJO ESPECIALIZADO PARA ONG
            if ($esOng) {
                if (preg_match('/(cuantos|cuántos|registrado|registrados|inscrito|inscritos|postulante|postulantes|alumno|alumnos|voluntario|voluntarios|quienes|quiénes|solicitud|solicitudes|mi campaña|mis campañas)/u', $msg)) {
                    if ($misCampanasOng->isEmpty()) {
                        return response()->json([
                            'respuesta' => "Aún no tienes campañas creadas en tu cuenta (**{$user->name}**).\n\nPara publicar tu primera convocatoria:\n1. Ve a **Mi Panel** en la barra superior.\n2. Haz clic en el botón **+ Nueva Campaña / Convocatoria**.\n3. Completa el título, distrito de Cusco, cupos y horas a certificar."
                        ]);
                    }

                    $usuariosById = Schema::hasTable('users') ? DB::table('users')->get()->keyBy('id') : collect();
                    $listaDetallada = $misCampanasOng->map(function ($c) use ($misPostulacionesOng, $usuariosById) {
                        $regs = $misPostulacionesOng->where('oportunidad_id', $c->id);
                        $pend = $regs->where('estado', 'En revisión')->count();
                        $acep = $regs->whereIn('estado', ['Aceptada', 'Aprobada'])->count();
                        $comp = $regs->where('estado', 'Completada')->count();

                        $nombres = $regs->take(4)->map(function ($r) use ($usuariosById) {
                            $u = isset($r->user_id) ? $usuariosById->get($r->user_id) : null;
                            return $r->voluntario_nombre ?? $u->name ?? 'Estudiante';
                        })->implode(', ');
                        $extraNombres = $nombres ? "\n   └ Postulantes: *{$nombres}*" : '';

                        return "• **{$c->titulo}** ({$c->distrito} • {$c->horas}h):\n   └ **{$regs->count()} registrado(s)** de {$c->cupos} cupos ({$pend} en revisión, {$acep} aprobados, {$comp} completados){$extraNombres}";
                    })->implode("\n\n");

                    return response()->json([
                        'respuesta' => "📊 **Reporte de Inscritos en tus Campañas ({$user->name}):**\n\n{$listaDetallada}\n\nPara aceptar postulantes o registrar sus horas, ingresa a **Mi Panel → Gestión de Postulantes**."
                    ]);
                }

                if (preg_match('/(crear|publicar|registrar|nueva|hacer|abrir|subir).*(campaña|convocatoria|proyecto|oportunidad)/u', $msg)) {
                    return response()->json([
                        'respuesta' => "📋 **Guía Paso a Paso para Publicar una Campaña como ONG:**\n\n1. Haz clic en **Mi Panel** en el menú superior y presiona **+ Publicar Nueva Campaña**.\n2. **Datos clave:** Escribe un título claro, selecciona la categoría social y el **distrito de Cusco** (Wanchaq, Cusco Centro, San Sebastián, Santiago, San Jerónimo, etc.).\n3. **Horas y Cupos:** Define exactamente cuántas **horas de Proyección Social** otorgará la campaña y el número de vacantes.\n4. **Donaciones (Opcional):** Puedes activar la recepción de aportes por Yape/transferencia y definir una meta transparente.\n5. Al guardar, tu campaña aparecerá inmediatamente en **Oportunidades**."
                    ]);
                }

                if (preg_match('/(validar|aprobar|aceptar|rechazar|baja|hora|horas|certificado|qr|asistencia|avance|completada|emitir)/u', $msg)) {
                    return response()->json([
                        'respuesta' => "✅ **Cómo Aceptar Postulantes, Validar Horas y Emitir Certificados QR:**\n\n1. Entra a **Mi Panel** y ubica la tabla de **Solicitudes Pendientes**.\n2. **Aceptar Postulante:** Haz clic en **Aceptar** para incorporarlo a la campaña (se descuenta 1 cupo y se le notifica por correo).\n3. **Registrar Avance de Horas:** Usa **Registrar Avance** para sumar cada jornada asistida.\n4. **Emitir Certificado QR:** Cuando culmine sus horas, pulsa **Finalizar y Emitir Certificado**. Se generará su diploma oficial con código QR verificable."
                    ]);
                }
            }

            // FLUJO ESPECIALIZADO PARA ESTUDIANTE VOLUNTARIO
            if ($esVoluntario) {
                if (preg_match('/(mis horas|cuantas horas|cuántas horas|cuanto me falta|cuánto me falta|avance|progreso|100|record|récord|constancia)/u', $msg)) {
                    $faltan = max(0, 100 - $horasAcumuladas);
                    $estadoMeta = $horasAcumuladas >= 100
                        ? "¡Felicidades! 🎉 Ya completaste tus **100 horas reglamentarias** y puedes descargar tu **Constancia Consolidada** desde Mi Panel."
                        : "Te faltan **{$faltan} horas** para alcanzar la meta de 100 horas de Proyección Social.";

                    return response()->json([
                        'respuesta' => "🎓 **Tu Avance Académico ({$user->name}):**\n\n• **Horas Certificadas:** {$horasAcumuladas} / 100 hrs\n• **Postulaciones totales:** {$misPostulacionesVol->count()}\n\n{$estadoMeta}"
                    ]);
                }

                // Solo cuando pregunta CÓMO postular (no cuando pregunta qué campañas hay)
                if (preg_match('/(como postul|cómo postul|como inscrib|cómo inscrib|como particip|cómo particip|quiero postular|pasos para postular)/u', $msg)) {
                    return response()->json([
                        'respuesta' => "🚀 **Cómo Postular a una Campaña en Cusco:**\n\n1. Ve a **Oportunidades** en el menú superior y filtra por distrito o área de interés.\n2. Abre la campaña que te interese y presiona **Postular Ahora**.\n3. Completa tu ficha (universidad, ciclo, disponibilidad y motivación). Recibirás confirmación por correo cuando la ONG te acepte.\n\n**Campañas disponibles hoy:**\n{$resumenPublico}"
                    ]);
                }
            }

            // CATÁLOGO DE CAMPAÑAS DISPONIBLES (Prioritario cuando pregunta qué campañas hay)
            if (preg_match('/(que campañas|qué campañas|que oportunidades|qué oportunidades|campañas hay|campañas ay|campañas disponibles|campañas activas|ver campañas|lista de campañas|campaña|campañas|oportunidad|oportunidades|proyecto|proyectos|voluntariado|disponible|activas|cusco|wanchaq|san sebastian|santiago|san jeronimo)/u', $msg)) {
                return response()->json([
                    'respuesta' => "📍 **Convocatorias Activas en VoluntMatch Cusco:**\n\n{$resumenPublico}\n\nIngresa a **Oportunidades** en el menú superior para ver los requisitos, ubicación exacta y postular ahora."
                ]);
            }

            // DONACIONES Y TRANSPARENCIA
            if (preg_match('/(donar|donacion|donación|donaciones|yape|plin|voucher|comprobante|aporte|rendicion|rendición|gasto)/u', $msg)) {
                return response()->json([
                    'respuesta' => "💛 **Sistema de Donaciones Solidarias y Transparencia:**\n\n• **¿Cómo donar?:** Entra al detalle de cualquier campaña que tenga habilitada la recaudación y haz clic en **Apoyar / Donar**.\n• **Métodos:** Puedes aportar vía **Yape / Transferencia** (registrando tu N° de operación) o **Donación en Especie**.\n• **Voucher Oficial:** Al confirmar, se genera un **Voucher Solidario verificable** y la ONG publica la **Rendición de Gastos** directamente en la campaña."
                ]);
            }

            // SOPORTE, CONTACTO, CONTRASEÑA Y PERFIL
            if (preg_match('/(soporte|ayuda|contacto|reporte|reclamo|contraseña|clave|password|perfil|foto|admin|coordinacion|coordinación)/u', $msg)) {
                return response()->json([
                    'respuesta' => "🛠️ **Soporte Institucional y Gestión de Cuenta:**\n\n• **Chat con Coordinación UC:** Desde **Mi Panel** (o en la sección **Contacto**) puedes escribir directamente al Administrador; recibirás la respuesta tanto en tu panel como en tu correo.\n• **Editar Perfil y Foto:** En **Mi Panel → Editar Perfil** puedes actualizar tu teléfono, carrera, distrito, foto de perfil o contraseña.\n• **Recuperar acceso:** Si olvidaste tu clave, escribe a Coordinación UC para que te genere una contraseña temporal."
                ]);
            }

            // FLUJO GENERAL
            if (preg_match('/(que hace|qué hace|para que sirve|para qué sirve|como funciona|cómo funciona|de que trata|sistema|plataforma|voluntmatch|beneficio|ventaja)/u', $msg)) {
                return response()->json([
                    'respuesta' => "**VoluntMatch Cusco** es el ecosistema universitario de Proyección Social en Cusco:\n\n• **Para Estudiantes:** Permite postular a proyectos sociales reales en Cusco, acumular las **100 horas universitarias** y descargar **Certificados Oficiales con Código QR**.\n• **Para ONGs (con RUC):** Permite publicar convocatorias, gestionar voluntarios, recibir donaciones transparentes y emitir certificaciones verificables.\n• **Trazabilidad Total:** Cada certificado y voucher cuenta con código único verificable en línea."
                ]);
            }

            if (preg_match('/(registrar|registro|crear cuenta|requisito|dni|ruc|ong|organizacion|organización|voluntario|estudiante)/u', $msg)) {
                return response()->json([
                    'respuesta' => "📝 **Requisitos de Registro en VoluntMatch Cusco:**\n\n• **Estudiante Voluntario:** Haz clic en *Registrarse → Voluntario*, ingresa tu **DNI (8 dígitos)**, carrera universitaria, teléfono y correo.\n• **Organización / ONG:** Haz clic en *Registrarse → Organización*, ingresa tu **RUC SUNAT (11 dígitos, prefijo 10 o 20)**, razón social y distrito en Cusco."
                ]);
            }

            if (preg_match('/(hora|horas|100|certificado|diploma|qr|validar|convalidar|constancia|verificar)/u', $msg)) {
                return response()->json([
                    'respuesta' => "🏅 **Sistema de Certificación QR y 100 Horas:**\n\n1. Postula a campañas verificadas en Cusco y cumple las jornadas asignadas.\n2. La ONG valida tus horas y marca tu participación como **Completada**.\n3. El sistema emite automáticamente tu **Certificado Digital con Código QR** verificable públicamente y suma las horas hacia tu **Constancia Consolidada de 100 Horas**."
                ]);
            }

            return response()->json([
                'respuesta' => "Puedo ayudarte con cualquier gestión dentro de **VoluntMatch Cusco** 😊. Prueba preguntarme sobre:\n\n• **¿Qué campañas hay?** (lista completa con distrito, horas y cupos).\n• **¿Cuántas horas llevo?** y avance hacia las 100 horas.\n• **Certificados QR** y Constancia Consolidada.\n• **Donaciones solidarias** y vouchers.\n• **Soporte directo** con Coordinación de Proyección Social."
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'respuesta' => 'Soy **VoluntBot Cusco**. Estoy listo para ayudarte con tus campañas, horas de proyección social, donaciones o gestión de postulantes. ¿Qué deseas consultar?'
            ]);
        }
    }

    /**
     * Copiloto Ejecutivo IA para el Panel Administrador (VoluntBot Admin)
     */
    public function adminCopiloto(Request $request)
    {
        $pregunta = trim((string) ($request->input('pregunta') ?? $request->input('mensaje') ?? ''));
        $idioma = (string) $request->input('idioma', 'es');

        if ($pregunta === '') {
            $vacio = match ($idioma) {
                'en' => 'Hello, Coordinator! I am **VoluntBot Admin**. Ask me for the semester diagnosis, students eligible for 100 hours, partner NGOs, or support messages.',
                'qu' => 'Allillanchu, Kamachiq! Ñuqam kani **VoluntBot Admin**. Semestre qhawariymanta, 100 pachayuq yachakuqkunamanta utaq ONGs tantanakuykunamanta tapuway.',
                default => '¡Hola, Coordinador! Soy **VoluntBot Admin**. Pregúntame por el diagnóstico del semestre, estudiantes aptos con 100 horas, ONGs aliadas o mensajes de soporte.',
            };
            return response()->json(['respuesta' => $vacio]);
        }

        $reglaIdioma = match ($idioma) {
            'en' => "CRITICAL LANGUAGE RULE: Respond 100% in executive, clear English. Never respond in Spanish.",
            'qu' => "CRITICAL LANGUAGE RULE: Responde 100% en Quechua Cusqueño (Runasimi) institucional y claro. Nunca respondas en español.",
            default => "Responde siempre en español de forma clara, ejecutiva y completa.",
        };

        $m = $request->input('metricas', []);
        $totalAlumnos      = (int) ($m['total_alumnos'] ?? 0);
        $aptos100          = (int) ($m['aptos_100'] ?? 0);
        $aptosLista        = is_array($m['aptos_lista'] ?? null) ? $m['aptos_lista'] : [];
        $totalOngs         = (int) ($m['total_ongs'] ?? 0);
        $ongsAprobadas     = (int) ($m['ongs_aprobadas'] ?? 0);
        $ongsLista         = is_array($m['ongs_lista'] ?? null) ? $m['ongs_lista'] : [];
        $totalCampanas     = (int) ($m['total_campanas'] ?? 0);
        $distritosCount    = (int) ($m['distritos_count'] ?? 0);
        $totalHoras        = (int) ($m['total_horas'] ?? 0);
        $totalCertificados = (int) ($m['total_certificados'] ?? 0);
        $chatsPendientes   = (int) ($m['soporte_pendiente'] ?? 0);
        $totalHilos        = (int) ($m['total_hilos_chat'] ?? 0);

        $contextoAdmin = "{$reglaIdioma}\n"
            . "Eres VoluntBot Admin, el copiloto ejecutivo con IA del Coordinador Administrador de VoluntMatch Cusco. "
            . "Métricas reales actuales del sistema:\n"
            . "- Estudiantes registrados: {$totalAlumnos}\n"
            . "- Estudiantes aptos con >=100 horas: {$aptos100} (" . (count($aptosLista) ? implode(', ', $aptosLista) : 'Ninguno aún') . ")\n"
            . "- ONGs aliadas con RUC: {$totalOngs} ({$ongsAprobadas} aprobadas)\n"
            . "- Campañas en Cusco: {$totalCampanas} distribuidas en {$distritosCount} distritos\n"
            . "- Horas certificadas acumuladas: {$totalHoras} hrs en {$totalCertificados} diplomas QR\n"
            . "- Mensajes de soporte pendientes: {$chatsPendientes} (de {$totalHilos} conversaciones)\n"
            . "Responde siempre de forma útil y ejecutiva.";

        $ia = $this->consultarGemini($contextoAdmin, $pregunta);
        if ($ia !== null) {
            return response()->json(['respuesta' => $ia]);
        }

        if ($idioma === 'en') {
            return response()->json([
                'respuesta' => "📊 **Real-Time Executive Diagnosis • VoluntMatch Cusco:**\n\n• **Student Registry:** {$totalAlumnos} students ({$aptos100} eligible with ≥100 hrs)\n• **Partner NGOs:** {$totalOngs} verified institutions ({$ongsAprobadas} approved)\n• **Campaigns:** {$totalCampanas} campaigns across {$distritosCount} districts\n• **Social Impact:** {$totalHoras} certified hours in {$totalCertificados} QR certificates\n• **Support Desk:** {$chatsPendientes} pending message(s)"
            ]);
        }

        if ($idioma === 'qu') {
            return response()->json([
                'respuesta' => "📊 **Kunan Pacha Kamachiq Qhawariy • VoluntMatch Qusqu:**\n\n• **Yachakuqkuna:** {$totalAlumnos} qillqasqa ({$aptos100} hunt'aqkuna ≥100 pachayuq)\n• **Yanapaq ONGs:** {$totalOngs} chiqaqchasqa tantanakuykuna ({$ongsAprobadas} allin nisqa)\n• **Llamk'aykuna:** {$totalCampanas} llamk'aykuna {$distritosCount} distritokunapi\n• **Llaqta Yanapay:** {$totalHoras} chiqaqchasqa pachakuna {$totalCertificados} QR qillqakunapi\n• **Yanapay Wasi:** {$chatsPendientes} suyaq willakuykuna"
            ]);
        }

        $p = mb_strtolower($pregunta, 'UTF-8');

        if (preg_match('/(quien eres|quién eres|como te llamas|cómo te llamas|tu nombre|presentate|preséntate|volumai|voluntbot)/u', $p)) {
            return response()->json([
                'respuesta' => "Soy **VoluntBot Admin**, el copiloto inteligente de la consola de administración de **VoluntMatch Cusco**. Monitoreo en tiempo real los indicadores de Proyección Social, el padrón de estudiantes hacia las 100 horas, las ONGs verificadas con RUC, la emisión de certificados QR y la bandeja de soporte."
            ]);
        }

        if (preg_match('/^(hola|holi|buenos dias|buenos días|buenas tardes|buenas noches|hey|que tal|qué tal|saludos)[\s!?.]*$/u', $p)) {
            return response()->json([
                'respuesta' => "¡Hola, Coordinador! 👋 Soy **VoluntBot Admin**, conectado en tiempo real a las métricas de **VoluntMatch Cusco**.\n\n• **Estudiantes:** {$totalAlumnos} registrados ({$aptos100} aptos con 100h)\n• **ONGs Aliadas:** {$totalOngs} verificadas\n• **Impacto:** {$totalHoras} horas certificadas\n• **Soporte:** {$chatsPendientes} mensaje(s) pendiente(s)\n\n¿Qué reporte o gestión deseas revisar ahora?"
            ]);
        }

        if (preg_match('/(que hace|qué hace|para que sirve|para qué sirve|como funciona|cómo funciona|de que trata|sistema|plataforma|voluntmatch)/u', $p)) {
            return response()->json([
                'respuesta' => "**VoluntMatch Cusco** gestiona todo el ciclo universitario de Proyección Social en la Región Cusco:\n\n1. **Control Académico:** Supervisa el progreso de **{$totalAlumnos} estudiantes** hacia sus **100 horas reglamentarias** y permite convalidación manual oficial.\n2. **Gobierno de ONGs:** Administra **{$totalOngs} organizaciones con RUC SUNAT** y modera sus **{$totalCampanas} convocatorias**.\n3. **Certificación QR y Auditoría:** Valida diplomas con código QR único y registra cada acción administrativa en la bitácora de seguridad."
            ]);
        }

        if (preg_match('/(apto|aptos|100|alumno|alumnos|estudiante|estudiantes|hora|horas|certificado|diploma|convalidar)/u', $p)) {
            $detalle = count($aptosLista) > 0
                ? "**Estudiantes que ya alcanzaron las 100 horas:**\n• **" . implode("**\n• **", $aptosLista) . "**"
                : "Aún ningún estudiante llega a las 100 horas completas (acumulado global: **{$totalHoras} hrs** entre **{$totalAlumnos} estudiantes**).";

            return response()->json([
                'respuesta' => "🎓 **Reporte Académico de Estudiantes y Horas:**\n\n• **Total en padrón:** {$totalAlumnos} estudiantes\n• **Aptos para Constancia 100h:** {$aptos100}\n• **Horas certificadas totales:** {$totalHoras} hrs ({$totalCertificados} certificados QR)\n\n{$detalle}\n\n*Tip:* Puedes otorgar horas institucionales directamente desde **Acciones Rápidas → Convalidar Horas Manual**."
            ]);
        }

        if (preg_match('/(ong|ongs|organizacion|organizaciones|ruc|campaña|campañas|distrito|cusco)/u', $p)) {
            $listaOngsTxt = count($ongsLista) > 0
                ? "\n\n**ONGs registradas:**\n• " . implode("\n• ", $ongsLista)
                : '';

            return response()->json([
                'respuesta' => "🏢 **Estado de ONGs y Convocatorias en Cusco:**\n\n• **ONGs aliadas registradas:** {$totalOngs} ({$ongsAprobadas} aprobadas)\n• **Campañas publicadas:** {$totalCampanas} en **{$distritosCount} distrito(s)** de Cusco{$listaOngsTxt}"
            ]);
        }

        if (preg_match('/(soporte|mensaje|mensajes|chat|pendiente|consulta|bandeja)/u', $p)) {
            return response()->json([
                'respuesta' => "💬 **Estado de la Bandeja de Soporte:**\n\nActualmente tienes **{$chatsPendientes} mensaje(s) pendiente(s)** de respuesta dentro de **{$totalHilos} conversación(es)**.\n\n1. Haz clic en **Mensajes y Soporte** en el menú lateral izquierdo.\n2. Selecciona cualquier hilo y pulsa **Sugerir Respuesta IA** para redactar una respuesta institucional al instante."
            ]);
        }

        if (preg_match('/(comunicado|redactar|aviso|difundir|mensaje global|borrador)/u', $p)) {
            return response()->json([
                'respuesta' => "✍️ **Borrador Oficial Listo para Difundir:**\n\n*\"Estimada comunidad de VoluntMatch Cusco: Les recordamos verificar el registro de sus asistencias y horas acumuladas de Proyección Social en su panel personal. Para convalidaciones o soporte académico, escríbanos por la bandeja oficial. Atte. Coordinación de Proyección Social.\"* \n\nPuedes enviarlo ahora mismo desde **Acciones Rápidas → Comunicado Global**."
            ]);
        }

        return response()->json([
            'respuesta' => "📊 **Diagnóstico Ejecutivo en Tiempo Real • VoluntMatch Cusco:**\n\n• **Padrón Estudiantil:** {$totalAlumnos} estudiantes ({$aptos100} aptos con ≥100 hrs)\n• **Red de ONGs:** {$totalOngs} instituciones verificadas ({$ongsAprobadas} aprobadas)\n• **Convocatorias:** {$totalCampanas} campañas en {$distritosCount} distritos\n• **Impacto Social:** {$totalHoras} horas certificadas en {$totalCertificados} diplomas QR\n• **Mesa de Ayuda:** {$chatsPendientes} mensaje(s) pendiente(s)\n\nPuedes preguntarme en detalle por estudiantes aptos, ONGs, comunicados o mensajes pendientes."
        ]);
    }

    /**
     * Redactor automático de respuesta en la bandeja de soporte Admin
     */
    public function adminSugerirRespuesta(Request $request)
    {
        $nombre = trim((string) $request->input('nombre', 'Usuario'));
        $rol = trim((string) $request->input('rol', 'Voluntario'));
        $mensaje = trim((string) $request->input('mensaje', ''));
        $idioma = (string) $request->input('idioma', 'es');

        $reglaIdioma = match ($idioma) {
            'en' => "Respond 100% in polite, professional English.",
            'qu' => "Responde 100% en Quechua Cusqueño (Runasimi) cordial y profesional.",
            default => "Responde en español cordial y profesional.",
        };

        if ($mensaje !== '') {
            $prompt = "{$reglaIdioma} Redacta una respuesta institucional breve, cordial y profesional (máximo 3 líneas) de Coordinación de Proyección Social de VoluntMatch Cusco para {$nombre} ({$rol}), quien escribió: \"{$mensaje}\"";
            $ia = $this->consultarGemini("Eres el coordinador de VoluntMatch Cusco. {$reglaIdioma}", $prompt);
            if ($ia !== null) {
                return response()->json(['sugerencia' => $ia]);
            }
        }

        $fallback = match ($idioma) {
            'en' => "Dear {$nombre}, we have received your inquiry at VoluntMatch Cusco Social Outreach Coordination. We are currently reviewing your request and will get back to you shortly.",
            'qu' => "Allillanchu {$nombre}, VoluntMatch Qusqu Llaqta Yanapay Kamachiypi willakuyniykita chaskiykuña. Kunanpuni qhawarichkayku, utqayllam kutichimusqaykiku.",
            default => "Estimado(a) {$nombre}, hemos recibido su consulta en Coordinación de Proyección Social VoluntMatch Cusco. Ya estamos atendiendo su solicitud y le confirmaremos a la brevedad.",
        };

        return response()->json(['sugerencia' => $fallback]);
    }

    public function mejorarDescripcion(Request $request)
    {
        $titulo = trim((string) $request->input('titulo', 'Campaña de Voluntariado'));
        $descripcion = trim((string) $request->input('descripcion', ''));

        $ia = $this->consultarGemini(
            "Eres un redactor experto de proyectos sociales universitarios en Cusco.",
            "Mejora y profesionaliza esta descripción de campaña de voluntariado llamada '{$titulo}' en máximo 4 líneas motivadoras:\n{$descripcion}"
        );

        return response()->json([
            'descripcion_mejorada' => $ia ?? "Únete a nuestra iniciativa '{$titulo}' en Cusco y contribuye directamente al bienestar comunitario. Desarrollarás habilidades de liderazgo, trabajo en equipo y compromiso social mientras acumulas horas certificadas con código QR para tu Proyección Social Universitaria."
        ]);
    }

    public function recomendarCampanas(Request $request)
    {
        return response()->json(['campanas' => $this->obtenerCampanasDisponibles()->take(3)->values()]);
    }

    private function consultarGemini(string $systemInstruction, string $userMessage): ?string
    {
        $apiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($apiKey === '') {
            return null;
        }

        $esBearerToken = str_starts_with($apiKey, 'AQ.');

        foreach (['gemini-2.5-flash', 'gemini-2.0-flash'] as $modelo) {
            try {
                $url = $esBearerToken
                    ? "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent"
                    : "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key={$apiKey}";

                $cliente = Http::withoutVerifying()->timeout(8);
                if ($esBearerToken) {
                    $cliente = $cliente->withToken($apiKey);
                }

                $response = $cliente->post($url, [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemInstruction]]
                    ],
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $userMessage]]]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.65,
                        'maxOutputTokens' => 650,
                    ]
                ]);

                if ($response->successful()) {
                    $texto = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (!empty($texto)) {
                        return trim($texto);
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return null;
    }
}