(function () {
    // Banderas SVG nítidas (Perú, Estados Unidos y Cusco/Tahuantinsuyo 7 franjas)
    const BANDERAS_SVG = {
        es: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 20">
                <rect width="10" height="20" x="0" fill="#D91023"/>
                <rect width="10" height="20" x="10" fill="#FFFFFF"/>
                <rect width="10" height="20" x="20" fill="#D91023"/>
             </svg>`,
        en: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 20">
                <rect width="30" height="20" fill="#B22234"/>
                <rect y="2.85" width="30" height="2.85" fill="#FFFFFF"/>
                <rect y="8.55" width="30" height="2.85" fill="#FFFFFF"/>
                <rect y="14.25" width="30" height="2.85" fill="#FFFFFF"/>
                <rect width="13" height="11.4" fill="#3C3B6E"/>
                <circle cx="3" cy="3" r="0.8" fill="#FFF"/><circle cx="6.5" cy="3" r="0.8" fill="#FFF"/><circle cx="10" cy="3" r="0.8" fill="#FFF"/>
                <circle cx="4.7" cy="5.7" r="0.8" fill="#FFF"/><circle cx="8.2" cy="5.7" r="0.8" fill="#FFF"/>
                <circle cx="3" cy="8.4" r="0.8" fill="#FFF"/><circle cx="6.5" cy="8.4" r="0.8" fill="#FFF"/><circle cx="10" cy="8.4" r="0.8" fill="#FFF"/>
             </svg>`,
        qu: `<svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 21">
                <rect y="0" width="30" height="3" fill="#E40303"/>
                <rect y="3" width="30" height="3" fill="#FF8C00"/>
                <rect y="6" width="30" height="3" fill="#FFED00"/>
                <rect y="9" width="30" height="3" fill="#008026"/>
                <rect y="12" width="30" height="3" fill="#004DFF"/>
                <rect y="15" width="30" height="3" fill="#24408E"/>
                <rect y="18" width="30" height="3" fill="#732982"/>
             </svg>`
    };

    const IDIOMAS_META = {
        es: { nombre: 'Español', codigo: 'ES' },
        en: { nombre: 'English', codigo: 'EN' },
        qu: { nombre: 'Quechua Cusqueño', codigo: 'QU' }
    };

    const DICCIONARIO = {
        en: {
            // ================= NAVBAR Y MENÚS =================
            "Inicio": "Home",
            "Oportunidades": "Opportunities",
            "Nosotros": "About Us",
            "Guía de Uso": "User Guide",
            "Guía": "Guide",
            "Contacto": "Contact",
            "Ingresar": "Sign In",
            "Registrarse": "Sign Up",
            "Mi Panel": "My Dashboard",
            "Voluntario": "Volunteer",
            "Salir": "Log Out",
            "Cerrar Sesión": "Log Out",
            "Cerrar Sesión Admin": "Admin Log Out",
            "Ver Portal Público": "View Public Portal",

            // ================= FOOTER =================
            "Explorar Plataforma": "Explore Platform",
            "Catálogo de Convocatorias": "Opportunities Catalog",
            "Sobre Nosotros": "About Us",
            "Guía de Uso Paso a Paso": "Step-by-Step User Guide",
            "Mesa de Ayuda y Contacto": "Help Desk & Contact",
            "Acceso al Sistema": "System Access",
            "Ir a Mi Panel de Control": "Go to My Control Panel",
            "Récord Consolidado 100 Horas": "100-Hour Consolidated Record",
            "Publicar Nueva Campaña": "Publish New Campaign",
            "Iniciar Sesión": "Sign In",
            "Registro Estudiante Voluntario": "Student Volunteer Sign Up",
            "Registro Organización / ONG": "Organization / NGO Sign Up",
            "Políticas y Términos de Uso": "Policies & Terms of Use",
            "Respaldo Académico": "Academic Backing",
            "Todos los derechos reservados.": "All rights reserved.",
            "Privacidad & Términos": "Privacy & Terms",
            "Verificación QR Activa 24/7": "24/7 Active QR Verification",
            "Filial Cusco • Perú": "Cusco Campus • Peru",
            "Ecosistema universitario de proyección social y voluntariado verificado en la Región Cusco. Conectamos talento estudiantil con ONGs aliadas mediante trazabilidad y certificación digital QR.": "University ecosystem for social outreach and verified volunteering in the Cusco Region. We connect student talent with partner NGOs through traceability and QR digital certification.",
            "Escuela Académico Profesional de Ingeniería de Sistemas e Informática • Proyección Social y Extensión Universitaria.": "Academic Professional School of Systems and Computer Engineering • Social Outreach and University Extension.",

            // ================= INICIO (index.blade.php) =================
            "Ecosistema Universitario • Región Cusco 2026": "University Ecosystem • Cusco Region 2026",
            "Conecta tu Talento con": "Connect your Talent with",
            "Causas Reales en Cusco": "Real Causes in Cusco",
            "Articulación directa entre estudiantes universitarios y ONGs verificadas del Cusco. Desarrolla proyectos con impacto social, registra tus jornadas y obtén certificados digitales con código QR.": "Direct articulation between university students and verified NGOs in Cusco. Develop social impact projects, log your sessions and obtain digital certificates with QR codes.",
            "Explorar Convocatorias Activas": "Explore Active Campaigns",
            "Ver Guía de Uso": "View User Guide",
            "Áreas activas:": "Active areas:",
            "Medio Ambiente": "Environment",
            "Tecnología": "Technology",
            "Educación": "Education",
            "Salud & Bienestar": "Health & Wellness",
            "Horas Validadas": "Validated Hours",
            "Trazabilidad": "Traceability",
            "ONGs Aliadas": "Partner NGOs",
            "Campañas Activas": "Active Campaigns",
            "Verificación": "Verification",
            "Organizaciones e Instituciones Aliadas en la Región Cusco": "Partner Organizations and Institutions in the Cusco Region",
            "Propósito Académico y Social": "Academic and Social Purpose",
            "¿Por qué nació": "Why was",
            "¿Por qué nació VoluntMatch Cusco?": "Why was VoluntMatch Cusco created?",
            "Desarrollada por estudiantes de": "Developed by students of",
            "Ingeniería de Sistemas e Informática": "Systems and Computer Engineering",
            "de la": "from",
            "Universidad Continental (Filial Cusco)": "Universidad Continental (Cusco Campus)",
            "para eliminar la informalidad en las convocatorias de Proyección Social y garantizar constancias digitales verificables con código QR.": "to eliminate informality in Social Outreach calls and guarantee verifiable digital certificates with QR codes.",
            "Articulación Académica Real": "Real Academic Articulation",
            "Conectamos el perfil profesional del estudiante con convocatorias técnicas en los 6 distritos de Cusco.": "We connect the student's professional profile with technical calls across the 6 districts of Cusco.",
            "Certificación Digital con Código QR": "Digital Certification with QR Code",
            "Cada diploma y constancia consolidada cuenta con validación pública en línea 24/7.": "Every diploma and consolidated record has 24/7 online public validation.",
            "Universidad Continental": "Universidad Continental",
            "Filial Cusco • Ing. de Sistemas": "Cusco Campus • Systems Eng.",
            "Conocer Equipo →": "Meet the Team →",
            "integra arquitectura MVC en Laravel, base de datos relacional MySQL, geolocalización interactiva con Leaflet Maps y verificación criptográfica por QR para respaldar cada hora cumplida.": "integrates MVC architecture in Laravel, MySQL relational database, interactive geolocation with Leaflet Maps and cryptographic QR verification to back every completed hour.",
            "Meta Universitaria": "University Goal",
            "2 Perfiles": "2 Profiles",
            "Voluntario & ONG": "Volunteer & NGO",
            "Flujo Dual del Sistema": "Dual System Workflow",
            "¿Cómo Utilizar la Plataforma?": "How to Use the Platform?",
            "Haz clic en tu perfil para crear tu cuenta al instante en Cusco.": "Click on your profile to create your account instantly in Cusco.",
            "Abrir Guía Completa Paso a Paso": "Open Complete Step-by-Step Guide",
            "Perfil 01 • Estudiante": "Profile 01 • Student",
            "Para Voluntarios Universitarios": "For University Volunteers",
            "Regístrate con tu": "Register with your",
            "DNI de 8 dígitos": "8-digit ID (DNI)",
            "y carrera profesional.": "and professional major.",
            "Explora campañas con fechas exactas, mapa y reloj regresivo de cierre.": "Explore campaigns with exact dates, map and closing countdown timer.",
            "Envía tu ficha académica, acumula horas en bitácora y descarga tu": "Submit your academic file, accumulate logbook hours and download your",
            "Certificado con QR": "QR Certificate",
            "Crear Cuenta Voluntario": "Create Volunteer Account",
            "Perfil 02 • Organización": "Profile 02 • Organization",
            "Para Empresas, Albergues y ONGs": "For Companies, Shelters and NGOs",
            "Registra tu entidad con": "Register your entity with",
            "RUC institucional (11 dígitos)": "institutional RUC (11 digits)",
            "y distrito sede en Cusco.": "and headquarters district in Cusco.",
            "Publica campañas con vacantes automáticas, portada y punto GPS en mapa.": "Publish campaigns with automatic slots, cover image and GPS point on map.",
            "Audita expedientes, suma horas por jornada y emite certificados oficiales con QR.": "Audit applicant files, add hours per session and issue official QR certificates.",
            "Registrar Organización / ONG": "Register Organization / NGO",
            "Convocatorias Recientes": "Recent Campaigns",
            "Misiones Destacadas en Cusco": "Featured Missions in Cusco",
            "Ver todo el catálogo": "View full catalog",
            "Ver Detalle / Postular": "View Details / Apply",
            "Reforestación e Impacto Ambiental en Valle Sagrado": "Reforestation and Environmental Impact in Sacred Valley",
            "Apoyo activo en la plantación de especies nativas para la recuperación de microcuencas.": "Active support in planting native species for micro-watershed recovery.",
            "Soporte TI y Digitalización de Archivos Históricos": "IT Support and Digitization of Historical Archives",
            "Desarrollo de módulos web para catalogar documentos coloniales e implementación de backup.": "Development of web modules to catalog colonial documents and backup implementation.",
            "Tutoría Académica y Refuerzo Escolar": "Academic Tutoring and School Reinforcement",
            "Acompañamiento a niños de primaria en competencias de lectoescritura y matemática.": "Accompanying elementary school children in reading, writing and math skills.",
            "Telemetría & Geolocalización Cusco": "Telemetry & Geolocation Cusco",
            "Ubica las Misiones cerca de tu Sede": "Locate Missions near your Campus",
            "Sincronización en vivo con servicios meteorológicos, reloj oficial de Perú (": "Live synchronization with weather services, official Peru clock (",
            ") y cartografía de Cusco.": ") and Cusco cartography.",
            "Hora Oficial Cusco (America/Lima)": "Official Cusco Time (America/Lima)",
            "Sincronizando zona horaria...": "Synchronizing time zone...",
            "Clima en Vivo Cusco (Open-Meteo API)": "Live Weather Cusco (Open-Meteo API)",
            "Estación Cusco Centro • Altitud: 3,399 m": "Cusco Center Station • Altitude: 3,399 m",

            // ================= OPORTUNIDADES (oportunidades.blade.php) =================
            "Explorador de Misiones": "Mission Explorer",
            "Oportunidades de Voluntariado en Cusco": "Volunteering Opportunities in Cusco",
            "Haz clic en cualquier campaña para ver su banner completo, temporizador de cierre y ubicación, o postula directamente.": "Click on any campaign to view its full banner, closing timer and location, or apply directly.",
            "Todas": "All",
            "Salud Mental": "Mental Health",
            "Gestión / Marketing": "Management / Marketing",
            "Salud": "Health",
            "Cupos Agotados": "Sold Out Slots",
            "Apoyo Solidario": "Solidarity Support",
            "Ver detalles": "View details",
            "Cerrada": "Closed",
            "Únete / Postular": "Join / Apply",

            // ================= NOSOTROS (nosotros.blade.php) =================
            "Universidad Continental • Filial Cusco": "Universidad Continental • Cusco Campus",
            "Tecnología creada en": "Technology created in",
            "para conectar el talento universitario con impacto real.": "to connect university talent with real impact.",
            "Facultad de Ingeniería": "Faculty of Engineering",
            "Ing. de Sistemas e Informática": "Systems & Computer Eng.",
            "Plataforma web diseñada para digitalizar, auditar y certificar con validez académica las horas de Proyección Social en toda la Región Cusco.": "Web platform designed to digitize, audit and certify with academic validity Social Outreach hours across the entire Cusco Region.",
            "Programación Web": "Web Programming",
            "v2.0 Producción": "v2.0 Production",
            "01 — Diagnóstico & Motivación": "01 — Diagnosis & Motivation",
            "Cada ciclo universitario, miles de estudiantes cusqueños deben cumplir": "Every university term, thousands of Cusco students must complete",
            "100 horas de Proyección Social": "100 hours of Social Outreach",
            "aplicando los conocimientos de su carrera en beneficio de la sociedad. Sin embargo, el esquema tradicional presentaba tres problemas críticos:": "applying their career knowledge for the benefit of society. However, the traditional scheme presented three critical problems:",
            "Convocatorias dispersas y sin filtros por carrera": "Scattered calls without career filters",
            "Los estudiantes dependían de avisos informales sin conocer horarios reales, vacantes disponibles ni ubicación exacta en Cusco.": "Students depended on informal notices without knowing actual schedules, available slots or exact location in Cusco.",
            "Control manual y extravío de constancias físicas": "Manual tracking and loss of physical certificates",
            "El registro en cuadernos físicos y papeles sin validación electrónica dificultaba acreditar las horas ante la universidad.": "Recording in physical notebooks and papers without electronic validation made it difficult to accredit hours at the university.",
            "Brecha operativa en ONGs y albergues locales": "Operational gap in local NGOs and shelters",
            "Las organizaciones sociales de Cusco carecían de una plataforma gratuita para evaluar expedientes, controlar cupos y emitir diplomas verificables.": "Social organizations in Cusco lacked a free platform to evaluate applicant files, control slots and issue verifiable diplomas.",
            "02 — Misión": "02 — Mission",
            "Articulación directa y trazable": "Direct and traceable articulation",
            "Conectar a estudiantes de carreras profesionales (Sistemas, Ambiental, Educación, Psicología, Administración y Salud) con convocatorias reales en ONGs de Cusco, garantizando la convalidación segura de sus horas mediante certificados digitales con QR.": "Connect students from professional careers (Systems, Environmental, Education, Psychology, Administration and Health) with real calls in Cusco NGOs, guaranteeing secure validation of their hours through QR digital certificates.",
            "03 — Visión": "03 — Vision",
            "Estándar regional en el sur del Perú": "Regional standard in southern Peru",
            "Consolidarnos como la infraestructura tecnológica referente de responsabilidad social universitaria en el sur del Perú, impulsando el desarrollo sostenible, la educación y la conservación ambiental en Cusco.": "Consolidate ourselves as the benchmark technological infrastructure for university social responsibility in southern Peru, promoting sustainable development, education and environmental conservation in Cusco.",
            "Meta Social": "Social Goal",
            "Validación": "Validation",
            "6 Zonas": "6 Zones",
            "Cusco Mapa": "Cusco Map",
            "Stack Tecnológico & Arquitectura Implementada": "Tech Stack & Implemented Architecture",
            "Pasa el cursor para pausar • Tecnologías en producción": "Hover to pause • Technologies in production",
            "Base de Datos Relacional": "Relational Database",
            "Sistema de Diseño UI": "UI Design System",
            "Interactividad & Tiempo Real": "Interactivity & Real Time",
            "Estructura Semántica": "Semantic Structure",
            "Animaciones & Layout": "Animations & Layout",
            "Control de Versiones": "Version Control",
            "04 — Ingeniería & Desarrollo": "04 — Engineering & Development",
            "Equipo Creador del Sistema": "System Creator Team",
            "Carrera Profesional de": "Professional Career of",
            "Universidad Continental — Sede Cusco": "Universidad Continental — Cusco Campus",
            "Cátedra: Programación Web • 2026": "Course: Web Programming • 2026",
            "Docente Asesor • Filial Cusco": "Faculty Advisor • Cusco Campus",
            "Arquitectura Full Stack & Lógica Laravel": "Full Stack Architecture & Laravel Logic",
            "Diseño de controladores MVC, motor de estados de postulación, sistema de notificaciones en tiempo real y reglas de negocio.": "MVC controller design, application state engine, real-time notification system and business rules.",
            "Ingeniería de Base de Datos MySQL & Seguridad": "MySQL Database Engineering & Security",
            "Modelado relacional, migraciones estructuradas, control de integridad referencial, roles de sesión y cifrado de credenciales.": "Relational modeling, structured migrations, referential integrity control, session roles and credential encryption.",
            "Diseño de Interfaz UI/UX & Experiencia Interactiva": "UI/UX Interface Design & Interactive Experience",
            "Arquitectura visual responsive, temporizadores regresivos en vivo, carruseles dinámicos y optimización de usabilidad.": "Responsive visual architecture, live countdown timers, dynamic carousels and usability optimization.",
            "Geolocalización Leaflet Maps & Certificación QR": "Leaflet Maps Geolocation & QR Certification",
            "Integración de mapas interactivos en Cusco, bitácoras de asistencia por jornada y emisión de diplomas verificables con QR.": "Interactive Cusco maps integration, daily attendance logs and issuance of QR-verifiable diplomas.",

            // ================= GUÍA DE USO (proceso.blade.php) =================
            "Manual Interactivo del Sistema • 2026": "Interactive System Manual • 2026",
            "Paso a Paso": "Step by Step",
            "para operar en Cusco.": "to operate in Cusco.",
            "Flujo Dual Certificado": "Certified Dual Workflow",
            "Selecciona tu rol (Estudiante o Institución ONG) para visualizar cada etapa desde el registro hasta la emisión del diploma con código QR.": "Select your role (Student or NGO Institution) to view each stage from registration to issuing the diploma with a QR code.",
            "5 Etapas Clave": "5 Key Stages",
            "100% Trazable": "100% Traceable",
            "Perfil 01": "Profile 01",
            "Voluntario / Estudiante": "Volunteer / Student",
            "Perfil 02": "Profile 02",
            "Empresa / ONG": "Company / NGO",
            "Ruta del Estudiante Universitario": "University Student Path",
            "Del registro con DNI al Certificado Oficial con QR": "From ID Registration to Official QR Certificate",
            "Convalida tus 100 horas de Proyección Social en ONGs verificadas de Cusco.": "Validate your 100 hours of Social Outreach in verified NGOs in Cusco.",
            "Ir al Registro de Voluntario": "Go to Volunteer Sign Up",
            "PASO 01": "STEP 01",
            "Registro Académico con Validación de DNI": "Academic Registration with ID Validation",
            "Registrarse → Soy Voluntario": "Sign Up → I am a Volunteer",
            "Completa tus nombres completos,": "Complete your full name,",
            ", carrera profesional y correo electrónico. Estos datos quedan vinculados a tu perfil académico y se imprimen automáticamente en todos tus diplomas y constancias oficiales.": ", professional major and email address. This data is linked to your academic profile and automatically printed on all your official diplomas and records.",
            "PASO 02": "STEP 02",
            "Búsqueda en Catálogo, Fechas y Mapa de Cusco": "Catalog Search, Dates and Cusco Map",
            "Menú → Oportunidades": "Menu → Opportunities",
            "Filtra convocatorias por área (": "Filter calls by area (",
            "Medio Ambiente, Tecnología, Educación, Salud Mental, Gestión/Marketing o Salud": "Environment, Technology, Education, Mental Health, Management/Marketing or Health",
            "). Al abrir una campaña verás su portada panorámica, el": "). When opening a campaign you will see its panoramic cover, the",
            "rango exacto de fechas": "exact date range",
            ", el horario flexible, el": ", flexible schedule, the",
            "temporizador regresivo hasta el cierre": "countdown timer until closing",
            ", las vacantes libres y el mapa interactivo de Cusco.": ", available slots and the interactive map of Cusco.",
            "PASO 03": "STEP 03",
            "Envío de Ficha Académica de Postulación": "Submission of Academic Application File",
            "Botón → Únete / Postular": "Button → Join / Apply",
            "Presiona": "Press",
            "para enviar tu ficha con universidad de procedencia, ciclo actual, teléfono WhatsApp, disponibilidad horaria y carta de motivación. El sistema bloquea postulaciones duplicadas y envía tu expediente a la ONG.": "to submit your file with home university, current semester, WhatsApp phone, schedule availability and motivation letter. The system blocks duplicate applications and sends your file to the NGO.",
            "PASO 04": "STEP 04",
            "Seguimiento de Bitácora y Barra de 100 Horas": "Logbook Tracking and 100-Hour Progress Bar",
            "Panel → Mi Dashboard": "Panel → My Dashboard",
            "recibes notificaciones automáticas cuando la ONG acepta tu postulación y cada vez que registra tus asistencias por jornada, viendo avanzar tu barra de progreso hacia la meta de": "you receive automatic notifications when the NGO accepts your application and each time it logs your daily attendance, watching your progress bar advance toward the goal of",
            "100 horas de Proyección Social": "100 hours of Social Outreach",
            "PASO 05": "STEP 05",
            "Descarga de Certificado Individual y Constancia Consolidada con QR": "Download of Individual Certificate and Consolidated Record with QR",
            "Validación Oficial": "Official Validation",
            "Al culminar la campaña, descarga tu": "Upon completing the campaign, download your",
            "Certificado Oficial con código QR único": "Official Certificate with unique QR code",
            "(verificable en línea por cualquier autoridad universitaria) y tu": "(verifiable online by any university authority) and your",
            "Constancia Consolidada Acumulada": "Accumulated Consolidated Record",
            "lista para imprimir o guardar en PDF.": "ready to print or save as PDF.",
            "Ruta Institucional de Organizaciones": "Institutional Path for Organizations",
            "Publicación, Auditoría de Expedientes y Certificación": "Publication, File Auditing and Certification",
            "Gestiona tus campañas sociales en Cusco con control automático de vacantes.": "Manage your social campaigns in Cusco with automatic slot control.",
            "Ir al Registro de Organización": "Go to Organization Sign Up",
            "Registro Institucional con RUC y Sede en Cusco": "Institutional Registration with RUC and Cusco Headquarters",
            "Registrarse → Soy Organización": "Sign Up → I am an Organization",
            "Registra la razón social de tu ONG o institución,": "Register the legal name of your NGO or institution,",
            "RUC de 11 dígitos": "11-digit RUC",
            ", distrito sede en Cusco y correo oficial para activar tu": ", headquarters district in Cusco and official email to activate your",
            "Panel Institucional ONG": "NGO Institutional Panel",
            "Publicación de Campañas con Fechas, Temporizador y Mapa": "Campaign Publication with Dates, Timer and Map",
            "Botón → Publicar Nueva Campaña": "Button → Publish New Campaign",
            "Configura título, categoría, fecha de inicio, fecha de fin,": "Set title, category, start date, end date,",
            "fecha/hora límite para el reloj regresivo de cierre": "deadline date/time for the closing countdown clock",
            ", vacantes disponibles, horas a certificar, portada fotográfica y ubicación exacta en el mapa de Cusco.": ", available slots, hours to certify, cover photo and exact location on the Cusco map.",
            "Auditoría de Expedientes y Control Automático de Cupos": "File Auditing and Automatic Slot Control",
            "Postulantes Pendientes": "Pending Applicants",
            "Abre el expediente de cada postulante para revisar su universidad, ciclo, motivación, horas previas y reputación. Al aceptarlo (": "Open each applicant's file to review their university, semester, motivation, previous hours and reputation. Upon accepting (",
            "Aceptar -1 cupo": "Accept -1 slot",
            "), el sistema descuenta una vacante y cierra automáticamente la convocatoria al llenarse.": "), the system deducts a slot and automatically closes the call when full.",
            "Coordinación por WhatsApp y Registro de Asistencias": "WhatsApp Coordination and Attendance Logging",
            "Lista Oficial de Voluntarios": "Official Volunteer List",
            "Coordina directamente por": "Coordinate directly via",
            "con tus voluntarios aceptados y registra sus horas jornada por jornada mediante": "with your accepted volunteers and log their hours session by session via",
            "+ Sumar Horas": "+ Add Hours",
            ", alimentando su bitácora oficial.": ", feeding their official logbook.",
            "Cierre de Campaña y Emisión de Certificado Oficial con QR": "Campaign Closing and Issuance of Official QR Certificate",
            "Finalizar y Dar Certificado": "Finish and Issue Certificate",
            "Confirma las horas totales cumplidas, asigna una calificación en estrellas y una reseña institucional. El sistema genera el diploma con firma digital, código único y QR verificable.": "Confirm total hours completed, assign a star rating and an institutional review. The system generates the diploma with digital signature, unique code and verifiable QR.",

            // ================= CONTACTO (contacto.blade.php) =================
            "Soporte Académico & Institucional • Cusco": "Academic & Institutional Support • Cusco",
            "Centro de Atención": "Service Center",
            "en tiempo real.": "in real time.",
            "Sede Operativa": "Operational Headquarters",
            "Universidad Continental — Cusco": "Universidad Continental — Cusco",
            "Canal directo con la Coordinación de Proyección Social. Las respuestas llegan directamente a tu panel de usuario.": "Direct channel with the Social Outreach Coordination. Responses arrive directly to your user dashboard.",
            "Atención Digital": "Digital Service",
            "Respuesta en Dashboard": "Response in Dashboard",
            "Envíanos una Consulta": "Send Us an Inquiry",
            "Conectado al Admin": "Connected to Admin",
            "Nombre Completo *": "Full Name *",
            "Correo Institucional o Personal *": "Institutional or Personal Email *",
            "Asunto / Tipo de Consulta *": "Subject / Inquiry Type *",
            "Acreditación de 100 Horas y Certificados QR": "100-Hour Accreditation and QR Certificates",
            "Consulta de Organización / ONG Aliada": "Partner Organization / NGO Inquiry",
            "Soporte Técnico de Cuenta o Expediente": "Account or File Technical Support",
            "Consulta sobre Donaciones y Vouchers": "Donations and Vouchers Inquiry",
            "Mensaje Detallado *": "Detailed Message *",
            "Enviar Consulta al Administrador": "Send Inquiry to Administrator",
            "Reloj Cusco": "Cusco Clock",
            "Clima Cusco": "Cusco Weather",
            "Cargando...": "Loading...",
            "Sincronizando...": "Synchronizing...",
            "Ubicación Sede - Cusco, Perú": "Headquarters Location - Cusco, Peru",

            // ================= PANEL ADMIN, ONG Y VOLUNTARIO =================
            "Dashboard Ejecutivo • Proyección Social Cusco": "Executive Dashboard • Social Outreach Cusco",
            "Gestión integral de estudiantes, organizaciones RUC, certificaciones QR y VoluntBot Admin": "Comprehensive management of students, RUC organizations, QR certifications and VoluntBot Admin",
            "Gobierno del Sistema": "System Governance",
            "Dashboard Ejecutivo": "Executive Dashboard",
            "Directorio Estudiantes": "Student Directory",
            "Directorio ONGs (RUC)": "NGO Directory (RUC)",
            "Mensajes y Soporte": "Messages & Support",
            "Moderación Campañas": "Campaign Moderation",
            "Certificados QR": "QR Certificates",
            "Bitácora Auditoría": "Audit Log",
            "Acciones Rápidas": "Quick Actions",
            "Convalidar Horas Manual": "Manual Hour Validation",
            "Registrar Nueva ONG": "Register New NGO",
            "Comunicado Global": "Global Announcement",
            "Avisos Recientes": "Recent Notices",
            "Marcar leídas": "Mark read",
            "Sin notificaciones nuevas.": "No new notifications.",
            "Buscar rápido": "Quick search",
            "Validar QR": "Validate QR",
            "Exportar Excel": "Export Excel",
            "Estudiantes": "Students",
            "Campañas Cusco": "Cusco Campaigns",
            "Horas Certificadas": "Certified Hours",
            "Cobertura Cusco": "Cusco Coverage",
            "Campañas por distrito": "Campaigns by district",
            "Áreas Académicas": "Academic Areas",
            "Proyectos sociales": "Social projects",
            "Líderes hacia las 100 Horas": "Leaders toward 100 Hours",
            "Abrir directorio completo →": "Open full directory →",
            "Monitor Institucional": "Institutional Monitor",
            "EN VIVO": "LIVE",
            "Aptos 100h": "100h Eligible",
            "Chats Soporte": "Support Chats",
            "Últimos Certificados Emitidos": "Latest Issued Certificates",
            "Sin certificados recientes.": "No recent certificates.",
            "Consultar a VoluntBot Admin": "Ask VoluntBot Admin",
            "Abrir Bandeja de Soporte": "Open Support Inbox",
            "Directorio de Estudiantes": "Student Directory",
            "+ Convalidar Horas": "+ Validate Hours",
            "Todos": "All",
            "En Progreso": "In Progress",
            "Nuevos (0h)": "New (0h)",
            "Apto 100h": "100h Eligible",
            "Activo": "Active",
            "Nuevo": "New",
            "Ver Ficha": "View Profile",
            "Mensaje": "Message",
            "Cobertura 100h": "100h Coverage",
            "en padrón": "registered",
            "Aptos (100h)": "Eligible (100h)",
            "Directorio de ONGs": "NGO Directory",
            "Aliadas Cusco": "Cusco Partners",
            "+ Registrar ONG": "+ Register NGO",
            "RUC Activo": "Active RUC",
            "Pendiente": "Pending",
            "Mensajes y Soporte Institucional": "Institutional Messages & Support",
            "Conversaciones": "Conversations",
            "Selecciona una conversación": "Select a conversation",
            "Respuesta sincronizada con Dashboard del usuario": "Response synced with user Dashboard",
            "Sugerir Respuesta IA": "Suggest AI Reply",
            "Soporte UC": "UC Support",
            "Moderación Global de Convocatorias": "Global Campaign Moderation",
            "Supervisa, pausa o elimina campañas publicadas en la plataforma": "Supervise, pause or delete campaigns published on the platform",
            "Campaña": "Campaign",
            "Categoría / Distrito": "Category / District",
            "Cupos / Horas": "Slots / Hours",
            "Estado": "Status",
            "Moderación": "Moderation",
            "Reactivar": "Reactivate",
            "Pausar": "Pause",
            "Ver": "View",
            "Registro Maestro de Certificados con Código QR": "Master Registry of QR Code Certificates",
            "Verificar Código QR": "Verify QR Code",
            "Código QR": "QR Code",
            "Estudiante": "Student",
            "Campaña / Entidad": "Campaign / Entity",
            "Horas": "Hours",
            "Diploma": "Diploma",
            "Abrir Diploma": "Open Diploma",
            "Bitácora de Auditoría y Seguridad Institucional": "Institutional Audit & Security Log",
            "Fecha / Hora": "Date / Time",
            "Módulo": "Module",
            "Acción Ejecutada": "Executed Action",
            "Responsable": "Responsible",
            "Conectado a métricas reales": "Connected to live metrics",
            "📊 Diagnóstico semestre": "📊 Semester diagnosis",
            "🎓 Aptos 100h": "🎓 100h Eligible",
            "💬 Soporte pendiente": "💬 Pending support",
            "✍️ Redactar comunicado": "✍️ Draft announcement",
            "Panel Institucional ONG": "NGO Institutional Panel",
            "Editar Perfil": "Edit Profile",
            "Campañas Publicadas": "Published Campaigns",
            "Postulantes por Evaluar": "Applicants to Review",
            "Chat Institucional con Coordinación UC": "Institutional Chat with UC Coordination",
            "Canal Directo ONG": "Direct NGO Channel",
            "Comunicados Recientes": "Recent Announcements",
            "Postulantes Pendientes de Evaluación": "Applicants Pending Review",
            "Postulante": "Applicant",
            "Universidad / Carrera": "University / Major",
            "Campaña Solicitada": "Requested Campaign",
            "Evaluación y Decisión": "Evaluation & Decision",
            "Ver Expediente": "View File",
            "Aceptar (-1 cupo)": "Accept (-1 slot)",
            "Rechazar": "Reject",
            "Mis Campañas, Voluntarios Oficiales y Aportes Solidarios": "My Campaigns, Official Volunteers & Solidarity Contributions",
            "Ver Pública": "View Public",
            "Reabrir": "Reopen",
            "Cerrar Vacantes": "Close Slots",
            "Editar": "Edit",
            "Progreso": "Progress",
            "Gestión": "Management",
            "+ Horas": "+ Hours",
            "Dar Certificado": "Issue Certificate",
            "Ver Certificado": "View Certificate",
            "Panel de Voluntario Universitario": "University Volunteer Panel",
            "Recomendar Campaña IA": "AI Campaign Recommender",
            "Récord Consolidado": "Consolidated Record",
            "Explorar Campañas": "Explore Campaigns",
            "Ruta de Convalidación Universitaria (100 Horas)": "University Validation Path (100 Hours)",
            "25h • Iniciado": "25h • Started",
            "50h • Comprometido": "50h • Committed",
            "75h • Líder Social": "75h • Social Leader",
            "100h • Meta Cumplida": "100h • Goal Achieved",
            "Horas en Progreso": "Hours in Progress",
            "Certificados Oficiales": "Official Certificates",
            "Chat con Coordinación UC": "Chat with UC Coordination",
            "Soporte Directo": "Direct Support",
            "Avisos Institucionales": "Institutional Notices",
            "Marcar leído": "Mark read",
            "Mis Campañas, Avance de Horas y Certificados": "My Campaigns, Hour Progress & Certificates",
            "Campaña / Organización": "Campaign / Organization",
            "Avance de Horas": "Hour Progress",
            "Bitácora y Coordinación": "Logbook & Coordination",
            "Certificado": "Certificate",
            "En revisión": "Under review",
            "Aceptado (En curso)": "Accepted (In progress)",
            "Completada": "Completed",
            "Al finalizar campaña": "Upon campaign completion"
        },

        qu: {
            // ================= NAVBAR Y MENÚS (QUECHUA CUSQUEÑO) =================
            "Inicio": "Qallariy",
            "Oportunidades": "Llamk'aykuna",
            "Nosotros": "Ñuqayku",
            "Guía de Uso": "Yanapay Qillqa",
            "Guía": "Yanapay",
            "Contacto": "Tinkunakuy",
            "Ingresar": "Yaykuy",
            "Registrarse": "Qillqakuy",
            "Mi Panel": "Ñuqap Panelniy",
            "Voluntario": "Yanapaq",
            "Salir": "Lluqsiy",
            "Cerrar Sesión": "Lluqsiy",
            "Cerrar Sesión Admin": "Kamachiq Lluqsiy",
            "Ver Portal Público": "Llaqta Punkuta Qhaway",

            // ================= FOOTER =================
            "Explorar Plataforma": "Llikata Maskhay",
            "Catálogo de Convocatorias": "Waqyakuykuna Qhawana",
            "Sobre Nosotros": "Ñuqaykumanta",
            "Guía de Uso Paso a Paso": "Imayna Llamk'ana Qillqa",
            "Mesa de Ayuda y Contacto": "Yanapay Wasi",
            "Acceso al Sistema": "Llikaman Yaykuy",
            "Ir a Mi Panel de Control": "Panelniyman Riy",
            "Récord Consolidado 100 Horas": "100 Pacha Hunt'asqa Qillqa",
            "Publicar Nueva Campaña": "Musuq Llamk'ayta Willay",
            "Iniciar Sesión": "Yaykuy",
            "Registro Estudiante Voluntario": "Yachakuq Yanapaq Qillqakuy",
            "Registro Organización / ONG": "Tantanakuy / ONG Qillqakuy",
            "Políticas y Términos de Uso": "Kamachikuykuna",
            "Respaldo Académico": "Yachay Wasi Yanapay",
            "Todos los derechos reservados.": "Llapan hayñikuna waqaychasqa.",
            "Privacidad & Términos": "Pakasqa & Kamachikuykuna",
            "Verificación QR Activa 24/7": "24/7 QR Chiqaqchay Kawsaq",
            "Filial Cusco • Perú": "Qusqu Suyu • Perú",
            "Ecosistema universitario de proyección social y voluntariado verificado en la Región Cusco. Conectamos talento estudiantil con ONGs aliadas mediante trazabilidad y certificación digital QR.": "Qusqu Suyupi yachakuqkunap llaqta yanapaynin llika. Yachakuqkunata yanapaq ONGs tantanakuykunawan tinkichiyku QR chiqaq qillqakunawan.",
            "Escuela Académico Profesional de Ingeniería de Sistemas e Informática • Proyección Social y Extensión Universitaria.": "Ingeniería de Sistemas e Informática Yachay Wasi • Llaqta Yanapay.",

            // ================= INICIO (index.blade.php) =================
            "Ecosistema Universitario • Región Cusco 2026": "Yachay Wasi Llika • Qusqu Suyu 2026",
            "Conecta tu Talento con": "Yachayniykita Tinkichiy",
            "Causas Reales en Cusco": "Qusqupi Chiqaq Yanapaykunawan",
            "Articulación directa entre estudiantes universitarios y ONGs verificadas del Cusco. Desarrolla proyectos con impacto social, registra tus jornadas y obtén certificados digitales con código QR.": "Yachakuqkunawan Qusqupi chiqaq ONGs tantanakuykunawan chiqan tinkiy. Llaqta yanapay ruraykunata ruway, llamk'asqaykita qillqay hinaspa QR chiqaq qillqakunata chaskiy.",
            "Explorar Convocatorias Activas": "Kawsaq Llamk'aykunata Maskhay",
            "Ver Guía de Uso": "Yanapay Qillqata Qhaway",
            "Áreas activas:": "Kawsaq k'itikuna:",
            "Medio Ambiente": "Pachamama Waqaychay",
            "Tecnología": "Musuq Yachay (TI)",
            "Educación": "Yachachiy",
            "Salud & Bienestar": "Allin Kawsay & Hampiy",
            "Horas Validadas": "Chiqaqchasqa Pachakuna",
            "Trazabilidad": "Qatipay Chiqaq",
            "ONGs Aliadas": "Yanapaq ONGs",
            "Campañas Activas": "Kawsaq Llamk'aykuna",
            "Verificación": "Chiqaqchay",
            "Organizaciones e Instituciones Aliadas en la Región Cusco": "Qusqu Suyupi Yanapaq Tantanakuykuna",
            "Propósito Académico y Social": "Yachay Wasi Llaqta Munaynin",
            "¿Por qué nació": "¿Imaraykutaq paqarirqan",
            "¿Por qué nació VoluntMatch Cusco?": "¿Imaraykutaq VoluntMatch Qusqu paqarirqan?",
            "Desarrollada por estudiantes de": "Kaytaqa ruwarqanku yachakuqkuna",
            "Ingeniería de Sistemas e Informática": "Ingeniería de Sistemas e Informática",
            "de la": "kaymanta",
            "Universidad Continental (Filial Cusco)": "Universidad Continental (Qusqu Suyu)",
            "para eliminar la informalidad en las convocatorias de Proyección Social y garantizar constancias digitales verificables con código QR.": "Llaqta Yanapay waqyakuykunapi mana allin ruwaykunata chinkachinapaq hinaspa QR chiqaq qillqakunata qunapaq.",
            "Articulación Académica Real": "Chiqaq Yachay Wasi Tinkiy",
            "Conectamos el perfil profesional del estudiante con convocatorias técnicas en los 6 distritos de Cusco.": "Yachakuqpa yachayninta Qusqup suqta distritonkunapi llamk'aykunawan tinkichiyku.",
            "Certificación Digital con Código QR": "QR Chiqaq Qillqakuna",
            "Cada diploma y constancia consolidada cuenta con validación pública en línea 24/7.": "Sapa qillqapas 100 pacha hunt'asqapas 24/7 llikapi chiqaqchasqa kachkan.",
            "Universidad Continental": "Universidad Continental",
            "Filial Cusco • Ing. de Sistemas": "Qusqu Suyu • Ing. de Sistemas",
            "Conocer Equipo →": "Ruwaqkunata Riqsiy →",
            "integra arquitectura MVC en Laravel, base de datos relacional MySQL, geolocalización interactiva con Leaflet Maps y verificación criptográfica por QR para respaldar cada hora cumplida.": "Laravel MVC llikata, MySQL willay waqaychanata, Leaflet Maps saywitukunata hinaspa QR chiqaqchayta huñun sapa llamk'asqa pachata waqaychanapaq.",
            "Meta Universitaria": "Yachay Wasi Taripana",
            "2 Perfiles": "2 Rikch'aykuna",
            "Voluntario & ONG": "Yanapaq & ONG",
            "Flujo Dual del Sistema": "Iskay Ñan Llika",
            "¿Cómo Utilizar la Plataforma?": "¿Imaynatam Llikata Llamk'achina?",
            "Haz clic en tu perfil para crear tu cuenta al instante en Cusco.": "Rikch'ayniykipi ñit'iy Qusqupi kunanpacha qillqakunaykipaq.",
            "Abrir Guía Completa Paso a Paso": "Hunt'asqa Yanapay Qillqata Kichay",
            "Perfil 01 • Estudiante": "Rikch'ay 01 • Yachakuq",
            "Para Voluntarios Universitarios": "Yachay Wasi Yanapaqkunapaq",
            "Regístrate con tu": "Qillqakuy kaywan",
            "DNI de 8 dígitos": "8 yupayniyuq DNI",
            "y carrera profesional.": "hinaspa yachay ñanniykiwan.",
            "Explora campañas con fechas exactas, mapa y reloj regresivo de cierre.": "Llamk'aykunata maskhay p'unchawninwan, saywituwan hinaspa wichq'ana pacha yupaywan.",
            "Envía tu ficha académica, acumula horas en bitácora y descarga tu": "Yachay qillqaykita apachiy, pachakunata huñuy hinaspa urquy",
            "Certificado con QR": "QR Chiqaq Qillqaykita",
            "Crear Cuenta Voluntario": "Yanapaq Qillqakuy",
            "Perfil 02 • Organización": "Rikch'ay 02 • Tantanakuy",
            "Para Empresas, Albergues y ONGs": "Empresakuna, Wasiyukkuna & ONGs-paq",
            "Registra tu entidad con": "Tantanakuykita qillqay kaywan",
            "RUC institucional (11 dígitos)": "11 yupayniyuq RUC",
            "y distrito sede en Cusco.": "hinaspa Qusqupi distritonwan.",
            "Publica campañas con vacantes automáticas, portada y punto GPS en mapa.": "Llamk'aykunata willay yaykunakunawan, rikch'aywan hinaspa GPS saywituwan.",
            "Audita expedientes, suma horas por jornada y emite certificados oficiales con QR.": "Qillqakunata qhaway, sapa p'unchaw pachakunata yapay hinaspa QR qillqakunata quy.",
            "Registrar Organización / ONG": "Tantanakuy / ONG Qillqay",
            "Convocatorias Recientes": "Chayraq Waqyakuykuna",
            "Misiones Destacadas en Cusco": "Qusqupi Allin Llamk'aykuna",
            "Ver todo el catálogo": "Llapan llamk'aykunata qhaway",
            "Ver Detalle / Postular": "Astawan Qhaway / Mañakuy",
            "Reforestación e Impacto Ambiental en Valle Sagrado": "Willkamayu Qhichwapi Sach'akuna Churay",
            "Apoyo activo en la plantación de especies nativas para la recuperación de microcuencas.": "Llaqta sach'akunata churaypi yanapay yakukuna waqaychanapaq.",
            "Soporte TI y Digitalización de Archivos Históricos": "TI Yanapay & Ñawpa Qillqakuna Digitalización",
            "Desarrollo de módulos web para catalogar documentos coloniales e implementación de backup.": "Ñawpa qillqakunata llikapi waqaychanapaq yanapay.",
            "Tutoría Académica y Refuerzo Escolar": "Yachay Yanapay & Wawakuna Yachachiy",
            "Acompañamiento a niños de primaria en competencias de lectoescritura y matemática.": "Wawakunata ñawinchaypi, qillqaypi hinaspa yupaypi yanapay.",
            "Telemetría & Geolocalización Cusco": "Qusqu Pacha & Saywitu Qhaway",
            "Ubica las Misiones cerca de tu Sede": "Yachay Wasiykiq Kayllanpi Llamk'aykunata Tariy",
            "Sincronización en vivo con servicios meteorológicos, reloj oficial de Perú (": "Kunanpacha tinkisqa pacha willakuywan, Perú suyu pacha tupuqwan (",
            ") y cartografía de Cusco.": ") hinaspa Qusqu saywitukunawan.",
            "Hora Oficial Cusco (America/Lima)": "Qusqu Chiqaq Pacha (America/Lima)",
            "Sincronizando zona horaria...": "Pachata tupachichkan...",
            "Clima en Vivo Cusco (Open-Meteo API)": "Qusqu Pacha Kunanpacha (Open-Meteo API)",
            "Estación Cusco Centro • Altitud: 3,399 m": "Qusqu Chawpi • Hanaq kaynin: 3,399 m",

            // ================= OPORTUNIDADES (oportunidades.blade.php) =================
            "Explorador de Misiones": "Llamk'aykuna Maskhaq",
            "Oportunidades de Voluntariado en Cusco": "Qusqupi Yanapakuy Llamk'aykuna",
            "Haz clic en cualquier campaña para ver su banner completo, temporizador de cierre y ubicación, o postula directamente.": "Mayqin llamk'aypipas ñit'iy hunt'asqa willakuyninta, wichq'ana pachanta hinaspa maypi kasqanta qhawanaykipaq, utaq chiqanta mañakuy.",
            "Todas": "Llapan",
            "Salud Mental": "Uma Allin Kay",
            "Gestión / Marketing": "Kamachiy / Qhatuy",
            "Salud": "Allin Kay",
            "Cupos Agotados": "Yaykunakuna Hunt'asqa",
            "Apoyo Solidario": "Ayni Yanapay",
            "Ver detalles": "Astawan qhaway",
            "Cerrada": "Wichq'asqa",
            "Únete / Postular": "Yaykuy / Mañakuy",

            // ================= NOSOTROS (nosotros.blade.php) =================
            "Universidad Continental • Filial Cusco": "Universidad Continental • Qusqu Suyu",
            "Tecnología creada en": "Musuq yachay ruwasqa",
            "para conectar el talento universitario con impacto real.": "yachakuqkunap atiyninta chiqaq yanapaywan tinkichinapaq.",
            "Facultad de Ingeniería": "Ingeniería Yachay Wasi",
            "Ing. de Sistemas e Informática": "Ing. de Sistemas e Informática",
            "Plataforma web diseñada para digitalizar, auditar y certificar con validez académica las horas de Proyección Social en toda la Región Cusco.": "Qusqu Suyuntinpi Llaqta Yanapay pachakunata qhawanapaq, yupananapaq hinaspa chiqaqchanapaq ruwasqa llika.",
            "Programación Web": "Programación Web",
            "v2.0 Producción": "v2.0 Kawsaq",
            "01 — Diagnóstico & Motivación": "01 — Qhawariy & Kallpachakuy",
            "Cada ciclo universitario, miles de estudiantes cusqueños deben cumplir": "Sapa yachay mit'api, waranqa Qusqu yachakuqkuna hunt'ananku tiyan",
            "100 horas de Proyección Social": "100 Pacha Llaqta Yanapayta",
            "aplicando los conocimientos de su carrera en beneficio de la sociedad. Sin embargo, el esquema tradicional presentaba tres problemas críticos:": "yachayninkuta llaqtap allinninpaq churaspa. Ichaqa ñawpa ruwaypi kimsa hatun sasachakuykuna karqan:",
            "Convocatorias dispersas y sin filtros por carrera": "Ch'iqisqa waqyakuykuna mana yachayman hina akllasqa",
            "Los estudiantes dependían de avisos informales sin conocer horarios reales, vacantes disponibles ni ubicación exacta en Cusco.": "Yachakuqkuna yanqa willakuykunallata suyakuqku mana pachanta, yaykunanta nitaq Qusqupi maypi kasqanta yachaspa.",
            "Control manual y extravío de constancias físicas": "Makiwan qillqay hinaspa raphikuna chinkachiy",
            "El registro en cuadernos físicos y papeles sin validación electrónica dificultaba acreditar las horas ante la universidad.": "Raphikunallapi qillqasqa mana llikapi chiqaqchasqa kaptin sasa karqan yachay wasipi rikuchiy.",
            "Brecha operativa en ONGs y albergues locales": "Qusqu ONGs tantanakuykunapi yanapay pisiy",
            "Las organizaciones sociales de Cusco carecían de una plataforma gratuita para evaluar expedientes, controlar cupos y emitir diplomas verificables.": "Qusqu tantanakuykuna mana yanqa llikayuq karqanku qillqakunata qhawanankupaq nitaq QR qillqakunata qunankupaq.",
            "02 — Misión": "02 — Ruranayku",
            "Articulación directa y trazable": "Chiqan hinaspa qatipasqa tinkiy",
            "Conectar a estudiantes de carreras profesionales (Sistemas, Ambiental, Educación, Psicología, Administración y Salud) con convocatorias reales en ONGs de Cusco, garantizando la convalidación segura de sus horas mediante certificados digitales con QR.": "Tukuy yachay ñan yachakuqkunata Qusqu ONGs waqyakuykunawan tinkichiy, pachankuta QR chiqaq qillqakunawan waqaychaspa.",
            "03 — Visión": "03 — Qhawariyniyku",
            "Estándar regional en el sur del Perú": "Urin Perú suyupi ñawpaq llika",
            "Consolidarnos como la infraestructura tecnológica referente de responsabilidad social universitaria en el sur del Perú, impulsando el desarrollo sostenible, la educación y la conservación ambiental en Cusco.": "Urin Perú suyupi yachay wasikunap llaqta yanapayninpi ñawpaq llika kay, Qusqupi pachamama waqaychayta yachachiytawan kallpachaspa.",
            "Meta Social": "Llaqta Taripana",
            "Validación": "Chiqaqchay",
            "6 Zonas": "6 K'itikuna",
            "Cusco Mapa": "Qusqu Saywitu",
            "Stack Tecnológico & Arquitectura Implementada": "Llikap Ruwaynin & Tecnologías",
            "Pasa el cursor para pausar • Tecnologías en producción": "Kuyuchiqta sayachiy • Kawsaq tecnologías",
            "Base de Datos Relacional": "Willay Waqaychana",
            "Sistema de Diseño UI": "UI Rikch'ay Ruway",
            "Interactividad & Tiempo Real": "Kunanpacha Llamk'ay",
            "Estructura Semántica": "Llika Sayay",
            "Animaciones & Layout": "Kuyuykuna & Rikch'ay",
            "Control de Versiones": "Qillqa Waqaychay",
            "04 — Ingeniería & Desarrollo": "04 — Ingeniería & Llika Ruway",
            "Equipo Creador del Sistema": "Llikata Ruwaq Huñu",
            "Carrera Profesional de": "Yachay Ñan",
            "Universidad Continental — Sede Cusco": "Universidad Continental — Qusqu Suyu",
            "Cátedra: Programación Web • 2026": "Yachachiy: Programación Web • 2026",
            "Docente Asesor • Filial Cusco": "Yachachiq Yanapaq • Qusqu Suyu",
            "Arquitectura Full Stack & Lógica Laravel": "Full Stack Ruway & Laravel Yuyay",
            "Diseño de controladores MVC, motor de estados de postulación, sistema de notificaciones en tiempo real y reglas de negocio.": "MVC kamachiqkuna ruway, mañakuykuna purichiy, kunanpacha willakuykuna hinaspa llikap kamachikuyninkuna.",
            "Ingeniería de Base de Datos MySQL & Seguridad": "MySQL Willay Waqaychana & Waqaychay",
            "Modelado relacional, migraciones estructuradas, control de integridad referencial, roles de sesión y cifrado de credenciales.": "Willaykuna tupachiy, tabla ruwaykuna, yaykuy kamachiy hinaspa pakasqa simikuna waqaychay.",
            "Diseño de Interfaz UI/UX & Experiencia Interactiva": "UI/UX Rikch'ay Ruway & Allin Llamk'ay",
            "Arquitectura visual responsive, temporizadores regresivos en vivo, carruseles dinámicos y optimización de usabilidad.": "Tukuy pantallaspaq rikch'ay, kunanpacha pacha yupaykuna hinaspa sumaq llamk'ana ruway.",
            "Geolocalización Leaflet Maps & Certificación QR": "Leaflet Maps Saywitukuna & QR Chiqaqchay",
            "Integración de mapas interactivos en Cusco, bitácoras de asistencia por jornada y emisión de diplomas verificables con QR.": "Qusqu saywitukuna churay, sapa p'unchaw llamk'ay qillqay hinaspa QR qillqakuna quy.",

            // ================= GUÍA DE USO (proceso.blade.php) =================
            "Manual Interactivo del Sistema • 2026": "Llikap Yanapay Qillqan • 2026",
            "Paso a Paso": "Thatkiymanta Thatkiy",
            "para operar en Cusco.": "Qusqupi llamk'anapaq.",
            "Flujo Dual Certificado": "Iskay Ñan Chiqaqchasqa",
            "Selecciona tu rol (Estudiante o Institución ONG) para visualizar cada etapa desde el registro hasta la emisión del diploma con código QR.": "Rikch'ayniykita akllay (Yachakuq utaq ONG Tantanakuy) qillqakuymanta QR qillqa chaskiykama qhawanaykipaq.",
            "5 Etapas Clave": "5 Hatun Thatkikuna",
            "100% Trazable": "100% Qatipasqa",
            "Perfil 01": "Rikch'ay 01",
            "Voluntario / Estudiante": "Yanapaq / Yachakuq",
            "Perfil 02": "Rikch'ay 02",
            "Empresa / ONG": "Empresa / ONG",
            "Ruta del Estudiante Universitario": "Yachakuqpa Purinan Ñan",
            "Del registro con DNI al Certificado Oficial con QR": "DNI Qillqakuymanta QR Chiqaq Qillqakama",
            "Convalida tus 100 horas de Proyección Social en ONGs verificadas de Cusco.": "Qusqupi chiqaq ONGs tantanakuykunapi 100 pacha Llaqta Yanapayniykita chiqaqchay.",
            "Ir al Registro de Voluntario": "Yanapaq Qillqakuyman Riy",
            "PASO 01": "THATKIY 01",
            "Registro Académico con Validación de DNI": "DNI Chiqaqchasqa Yachay Qillqakuy",
            "Registrarse → Soy Voluntario": "Qillqakuy → Yanapaq Kani",
            "Completa tus nombres completos,": "Hunt'asqa sutiykita qillqay,",
            ", carrera profesional y correo electrónico. Estos datos quedan vinculados a tu perfil académico y se imprimen automáticamente en todos tus diplomas y constancias oficiales.": ", yachay ñanniykita chaski qillqaykitawan. Kay willakuykunaqa llapan QR qillqaykikunapi lluqsinqa.",
            "PASO 02": "THATKIY 02",
            "Búsqueda en Catálogo, Fechas y Mapa de Cusco": "Qhawana, P'unchawkuna & Qusqu Saywitu Maskhay",
            "Menú → Oportunidades": "Akllana → Llamk'aykuna",
            "Filtra convocatorias por área (": "Waqyakuykunata k'itiman hina akllay (",
            "Medio Ambiente, Tecnología, Educación, Salud Mental, Gestión/Marketing o Salud": "Pachamama, Tecnología, Yachachiy, Uma Allin Kay, Kamachiy utaq Allin Kay",
            "). Al abrir una campaña verás su portada panorámica, el": "). Llamk'ayta kichaspa rikunki rikch'ayninta,",
            "rango exacto de fechas": "chiqaq p'unchawninkunata",
            ", el horario flexible, el": ", llamk'ana pachanta,",
            "temporizador regresivo hasta el cierre": "wichq'ana pacha yupayta",
            ", las vacantes libres y el mapa interactivo de Cusco.": ", yaykunakunata hinaspa Qusqu saywitunta.",
            "PASO 03": "THATKIY 03",
            "Envío de Ficha Académica de Postulación": "Mañakuy Yachay Qillqa Apachiy",
            "Botón → Únete / Postular": "Ñit'ina → Yaykuy / Mañakuy",
            "Presiona": "Ñit'iy",
            "para enviar tu ficha con universidad de procedencia, ciclo actual, teléfono WhatsApp, disponibilidad horaria y carta de motivación. El sistema bloquea postulaciones duplicadas y envía tu expediente a la ONG.": "yachay wasiykita, ciklukita, WhatsApp yupaynikita hinaspa munay qillqaykita ONG-man apachinaykipaq.",
            "PASO 04": "THATKIY 04",
            "Seguimiento de Bitácora y Barra de 100 Horas": "Llamk'ay Qillqa & 100 Pacha Qhaway",
            "Panel → Mi Dashboard": "Panel → Ñuqap Panelniy",
            "recibes notificaciones automáticas cuando la ONG acepta tu postulación y cada vez que registra tus asistencias por jornada, viendo avanzar tu barra de progreso hacia la meta de": "willakuykunata chaskinki ONG mañakuyniykita chaskiptin hinaspa sapa p'unchaw pachaykikunata yapaptin, ñawpariyniykita qhawaspa",
            "100 horas de Proyección Social": "100 Pacha Llaqta Yanapayman",
            "PASO 05": "THATKIY 05",
            "Descarga de Certificado Individual y Constancia Consolidada con QR": "Sapa QR Qillqa & Hunt'asqa 100 Pacha Qillqa Urquy",
            "Validación Oficial": "Chiqaqchay",
            "Al culminar la campaña, descarga tu": "Llamk'ayta tukuspa, urquy",
            "Certificado Oficial con código QR único": "Sapaq QR yupayniyuq Chiqaq Qillqaykita",
            "(verificable en línea por cualquier autoridad universitaria) y tu": "(llikapi chiqaqchana) hinaspa",
            "Constancia Consolidada Acumulada": "Huñusqa Hunt'asqa Qillqaykita",
            "lista para imprimir o guardar en PDF.": "PDF-pi waqaychanapaq.",
            "Ruta Institucional de Organizaciones": "Tantanakuykunap Purinan Ñan",
            "Publicación, Auditoría de Expedientes y Certificación": "Willay, Qillqakuna Qhaway & Chiqaq Qillqa Quy",
            "Gestiona tus campañas sociales en Cusco con control automático de vacantes.": "Qusqupi llamk'ayniykikunata kamachiy yaykunakunawan.",
            "Ir al Registro de Organización": "Tantanakuy Qillqakuyman Riy",
            "Registro Institucional con RUC y Sede en Cusco": "RUC-wan & Qusqu Distritowan Qillqakuy",
            "Registrarse → Soy Organización": "Qillqakuy → Tantanakuy Kani",
            "Registra la razón social de tu ONG o institución,": "ONG tantanakuykiq sutinta qillqay,",
            "RUC de 11 dígitos": "11 yupayniyuq RUC",
            ", distrito sede en Cusco y correo oficial para activar tu": ", Qusqu distritonta chaski qillqantawan kicharinaykipaq",
            "Panel Institucional ONG": "ONG Tantanakuy Panelniyki",
            "Publicación de Campañas con Fechas, Temporizador y Mapa": "Llamk'aykuna Willay P'unchaw, Pacha & Saywituwan",
            "Botón → Publicar Nueva Campaña": "Ñit'ina → Musuq Llamk'ayta Willay",
            "Configura título, categoría, fecha de inicio, fecha de fin,": "Churay sutinta, k'itinta, qallariy p'unchawta, tukukuy p'unchawta,",
            "fecha/hora límite para el reloj regresivo de cierre": "wichq'ana pacha yupayta",
            ", vacantes disponibles, horas a certificar, portada fotográfica y ubicación exacta en el mapa de Cusco.": ", yaykunakunata, pachakunata, rikch'ayninta hinaspa Qusqu saywitupi maypi kasqanta.",
            "Auditoría de Expedientes y Control Automático de Cupos": "Qillqakuna Qhaway & Yaykunakuna Kamachiy",
            "Postulantes Pendientes": "Suyaq Mañakuqkuna",
            "Abre el expediente de cada postulante para revisar su universidad, ciclo, motivación, horas previas y reputación. Al aceptarlo (": "Sapa mañakuqpa qillqanta kichay yachay wasinta qhawanaykipaq. Chaskispa (",
            "Aceptar -1 cupo": "Chaskiy (-1 yaykuna)",
            "), el sistema descuenta una vacante y cierra automáticamente la convocatoria al llenarse.": "), llika huk yaykunata pisiyachin hunt'akuptintaq wichq'an.",
            "Coordinación por WhatsApp y Registro de Asistencias": "WhatsApp-wan Rimay & Pachakuna Qillqay",
            "Lista Oficial de Voluntarios": "Chaskisqa Yanapaqkuna",
            "Coordina directamente por": "Chiqanta rimay kaywan",
            "con tus voluntarios aceptados y registra sus horas jornada por jornada mediante": "chaskisqa yanapaqniykikunawan hinaspa sapa p'unchaw pachankuta yapay kaywan",
            "+ Sumar Horas": "+ Pachakuna Yapay",
            ", alimentando su bitácora oficial.": ", qillqankuta hunt'achispa.",
            "Cierre de Campaña y Emisión de Certificado Oficial con QR": "Llamk'ay Wichq'ay & QR Chiqaq Qillqa Quy",
            "Finalizar y Dar Certificado": "Tukuy & Qillqata Quy",
            "Confirma las horas totales cumplidas, asigna una calificación en estrellas y una reseña institucional. El sistema genera el diploma con firma digital, código único y QR verificable.": "Hunt'asqa pachakunata chiqaqchay, ch'askakunata quy. Llikaqa QR yupayniyuq chiqaq qillqata ruwanqa.",

            // ================= CONTACTO (contacto.blade.php) =================
            "Soporte Académico & Institucional • Cusco": "Yachay Wasi & Tantanakuy Yanapay • Qusqu",
            "Centro de Atención": "Yanapay Wasi",
            "en tiempo real.": "kunanpacha.",
            "Sede Operativa": "Llamk'ana Wasi",
            "Universidad Continental — Cusco": "Universidad Continental — Qusqu",
            "Canal directo con la Coordinación de Proyección Social. Las respuestas llegan directamente a tu panel de usuario.": "Llaqta Yanapay Kamachiqwan chiqan tinkiy. Kutichiykunaqa panelniykiman chayamunqa.",
            "Atención Digital": "Llika Yanapay",
            "Respuesta en Dashboard": "Panelpi Kutichiy",
            "Envíanos una Consulta": "Tapukuyta Apachimuwankiku",
            "Conectado al Admin": "Kamachiqwan Tinkisqa",
            "Nombre Completo *": "Hunt'asqa Suti *",
            "Correo Institucional o Personal *": "Yachay Wasi utaq Sapaq Chaski *",
            "Asunto / Tipo de Consulta *": "Imamanta Tapukuy *",
            "Acreditación de 100 Horas y Certificados QR": "100 Pacha Chiqaqchay & QR Qillqakuna",
            "Consulta de Organización / ONG Aliada": "Yanapaq Tantanakuy / ONG Tapukuy",
            "Soporte Técnico de Cuenta o Expediente": "Qillqakuy utaq Llika Yanapay",
            "Consulta sobre Donaciones y Vouchers": "Ayni Yanapay & Vouchers Tapukuy",
            "Mensaje Detallado *": "Hunt'asqa Willakuy *",
            "Enviar Consulta al Administrador": "Kamachiqman Tapukuyta Apachiy",
            "Reloj Cusco": "Qusqu Pacha",
            "Clima Cusco": "Qusqu Pacha Kawsay",
            "Cargando...": "Chayamuchkan...",
            "Sincronizando...": "Tupachichkan...",
            "Ubicación Sede - Cusco, Perú": "Tiyaynin - Qusqu, Perú",

            // ================= PANEL ADMIN, ONG Y VOLUNTARIO =================
            "Dashboard Ejecutivo • Proyección Social Cusco": "Kamachiq Qhawana • Qusqu Llaqta Yanapay",
            "Gestión integral de estudiantes, organizaciones RUC, certificaciones QR y VoluntBot Admin": "Yachakuqkuna, ONGs RUC, QR chiqaq qillqakuna hinallataq VoluntBot Kamachiq",
            "Gobierno del Sistema": "Llika Kamachiy",
            "Dashboard Ejecutivo": "Kamachiq Qhawana",
            "Directorio Estudiantes": "Yachakuqkuna Suti",
            "Directorio ONGs (RUC)": "ONG Tantanakuykuna",
            "Mensajes y Soporte": "Willakuykuna & Yanapay",
            "Moderación Campañas": "Llamk'aykuna Kamachiy",
            "Certificados QR": "QR Chiqaq Qillqakuna",
            "Bitácora Auditoría": "Rurasqakuna Qillqa",
            "Acciones Rápidas": "Utqay Ruranakuna",
            "Convalidar Horas Manual": "Pachakunata Yapay",
            "Registrar Nueva ONG": "Musuq ONGs Qillqay",
            "Comunicado Global": "Llapanman Willakuy",
            "Avisos Recientes": "Chayraq Willakuykuna",
            "Marcar leídas": "Ñawinchasqaña",
            "Sin notificaciones nuevas.": "Manam musuq willakuykuna kanchu.",
            "Buscar rápido": "Utqay maskhay",
            "Validar QR": "QR Chiqaqchay",
            "Exportar Excel": "Excel Urquy",
            "Estudiantes": "Yachakuqkuna",
            "Campañas Cusco": "Qusqu Llamk'aykuna",
            "Horas Certificadas": "Chiqaqchasqa Pachakuna",
            "Cobertura Cusco": "Qusqu Suyukuna",
            "Campañas por distrito": "Distritokunapi llamk'aykuna",
            "Áreas Académicas": "Yachay K'itikuna",
            "Proyectos sociales": "Llaqta llamk'aykuna",
            "Líderes hacia las 100 Horas": "100 Pachaman Ñawpaqkuna",
            "Abrir directorio completo →": "Llapan yachakuqkunata qhaway →",
            "Monitor Institucional": "Llaqta Qhawaq",
            "EN VIVO": "KUNANPUNI",
            "Aptos 100h": "100p Hunt'aqkuna",
            "Chats Soporte": "Yanapay Rimaykuna",
            "Últimos Certificados Emitidos": "Qhipa QR Qillqakuna",
            "Sin certificados recientes.": "Manam chayraq qillqakuna kanchu.",
            "Consultar a VoluntBot Admin": "VoluntBot Kamachiqta Tapuy",
            "Abrir Bandeja de Soporte": "Yanapay Wasi Kichay",
            "Directorio de Estudiantes": "Yachakuqkuna Suti",
            "+ Convalidar Horas": "+ Pachakuna Yapay",
            "Todos": "Llapan",
            "En Progreso": "Rurakuchkan",
            "Nuevos (0h)": "Musuqkuna (0p)",
            "Apto 100h": "100p Hunt'asqa",
            "Activo": "Kawsaq",
            "Nuevo": "Musuq",
            "Ver Ficha": "Qillqata Qhaway",
            "Mensaje": "Willakuy",
            "Cobertura 100h": "100p Hunt'ay",
            "en padrón": "qillqasqa",
            "Aptos (100h)": "Hunt'aqkuna (100p)",
            "Directorio de ONGs": "ONG Tantanakuykuna",
            "Aliadas Cusco": "Qusqu Yanapaqkuna",
            "+ Registrar ONG": "+ ONG Qillqay",
            "RUC Activo": "Kawsaq RUC",
            "Pendiente": "Suyachkan",
            "Mensajes y Soporte Institucional": "Willakuykuna & Yanapay",
            "Conversaciones": "Rimaykuna",
            "Selecciona una conversación": "Huk rimayta akllay",
            "Respuesta sincronizada con Dashboard del usuario": "Kutichiyqa panelninwan tinkisqa",
            "Sugerir Respuesta IA": "IA Kutichiyta Mañay",
            "Soporte UC": "UC Yanapay",
            "Moderación Global de Convocatorias": "Llamk'aykuna Kamachiy",
            "Supervisa, pausa o elimina campañas publicadas en la plataforma": "Llikapi llamk'aykunata qhaway, sayachiy utaq pichay",
            "Campaña": "Llamk'ay",
            "Categoría / Distrito": "K'iti / Distrito",
            "Cupos / Horas": "Yaykuna / Pachakuna",
            "Estado": "Imayna Kasqan",
            "Moderación": "Kamachiy",
            "Reactivar": "Kawsachiy",
            "Pausar": "Sayachiy",
            "Ver": "Qhaway",
            "Registro Maestro de Certificados con Código QR": "QR Chiqaq Qillqakuna Kamachina",
            "Verificar Código QR": "QR Yupayta Chiqaqchay",
            "Código QR": "QR Yupay",
            "Estudiante": "Yachakuq",
            "Campaña / Entidad": "Llamk'ay / Tantanakuy",
            "Horas": "Pachakuna",
            "Diploma": "Qillqa",
            "Abrir Diploma": "Qillqata Kichay",
            "Bitácora de Auditoría y Seguridad Institucional": "Rurasqakuna Qillqa & Waqaychay",
            "Fecha / Hora": "P'unchaw / Pacha",
            "Módulo": "K'iti",
            "Acción Ejecutada": "Rurasqa",
            "Responsable": "Kamachiq",
            "Conectado a métricas reales": "Chiqaq yupaykunawan tinkisqa",
            "📊 Diagnóstico semestre": "📊 Semestre qhawariy",
            "🎓 Aptos 100h": "🎓 100p Hunt'aqkuna",
            "💬 Soporte pendiente": "💬 Suyaq willakuykuna",
            "✍️ Redactar comunicado": "✍️ Willakuyta qillqay",
            "Panel Institucional ONG": "ONG Tantanakuy Panel",
            "Editar Perfil": "Qillqata T'ikray",
            "Campañas Publicadas": "Willasqa Llamk'aykuna",
            "Postulantes por Evaluar": "Qhawanapaq Mañakuqkuna",
            "Chat Institucional con Coordinación UC": "UC Kamachiqwan Rimay",
            "Canal Directo ONG": "ONG Chiqan Tinkiy",
            "Comunicados Recientes": "Chayraq Willakuykuna",
            "Postulantes Pendientes de Evaluación": "Suyaq Mañakuqkuna Qhaway",
            "Postulante": "Mañakuq",
            "Universidad / Carrera": "Yachay Wasi / Yachay",
            "Campaña Solicitada": "Mañakusqa Llamk'ay",
            "Evaluación y Decisión": "Qhaway & Akllay",
            "Ver Expediente": "Qillqata Qhaway",
            "Aceptar (-1 cupo)": "Chaskiy (-1 yaykuna)",
            "Rechazar": "Mana Chaskiy",
            "Mis Campañas, Voluntarios Oficiales y Aportes Solidarios": "Llamk'ayniykuna, Yanapaqkuna & Ayni Yanapaykuna",
            "Ver Pública": "Punkupi Qhaway",
            "Reabrir": "Kichariy",
            "Cerrar Vacantes": "Yaykunata Wichq'ay",
            "Editar": "T'ikray",
            "Progreso": "Ñawpariy",
            "Gestión": "Kamachiy",
            "+ Horas": "+ Pachakuna",
            "Dar Certificado": "Qillqata Quy",
            "Ver Certificado": "Qillqata Qhaway",
            "Panel de Voluntario Universitario": "Yachakuq Yanapaq Panel",
            "Recomendar Campaña IA": "IA Llamk'ay Maskhaq",
            "Récord Consolidado": "100 Pacha Qillqa",
            "Explorar Campañas": "Llamk'aykunata Maskhay",
            "Ruta de Convalidación Universitaria (100 Horas)": "100 Pacha Chiqaqchay Ñan",
            "25h • Iniciado": "25p • Qallarisqa",
            "50h • Comprometido": "50p • Llamk'achkaq",
            "75h • Líder Social": "75p • Ñawpaq Yanapaq",
            "100h • Meta Cumplida": "100p • Hunt'asqa",
            "Horas en Progreso": "Rurakuchkaq Pachakuna",
            "Certificados Oficiales": "Chiqaq Qillqakuna",
            "Chat con Coordinación UC": "UC Kamachiqwan Rimay",
            "Soporte Directo": "Chiqan Yanapay",
            "Avisos Institucionales": "Yachay Wasi Willakuykuna",
            "Marcar leído": "Ñawinchasqaña",
            "Mis Campañas, Avance de Horas y Certificados": "Llamk'ayniykuna, Pachakuna & Qillqakuna",
            "Campaña / Organización": "Llamk'ay / Tantanakuy",
            "Avance de Horas": "Pachakuna Ñawpariy",
            "Bitácora y Coordinación": "Llamk'ay Qillqa & Rimay",
            "Certificado": "Chiqaq Qillqa",
            "En revisión": "Qhawakuchkan",
            "Aceptado (En curso)": "Chaskisqa (Rurakuchkan)",
            "Completada": "Hunt'asqa",
            "Al finalizar campaña": "Llamk'ay tukukuptin"
        }
    };

    const FRASES_PARCIALES = {
        en: [
            ["¿Por qué nació", "Why was"],
            ["Desarrollada por estudiantes de", "Developed by students of"],
            ["de la", "from"],
            ["para eliminar la informalidad en las convocatorias de Proyección Social y garantizar constancias digitales verificables con código QR.", "to eliminate informality in Social Outreach calls and guarantee verifiable digital certificates with QR codes."],
            ["Tecnología creada en", "Technology created in"],
            ["para conectar el talento universitario con impacto real.", "to connect university talent with real impact."],
            ["Cada ciclo universitario, miles de estudiantes cusqueños deben cumplir", "Every university term, thousands of Cusco students must complete"],
            ["aplicando los conocimientos de su carrera en beneficio de la sociedad. Sin embargo, el esquema tradicional presentaba tres problemas críticos:", "applying their career knowledge for the benefit of society. However, the traditional scheme presented three critical problems:"],
            ["Carrera Profesional de", "Professional Career of"],
            ["estudiantes registrados", "registered students"],
            ["con meta de 100h completada", "with 100h goal completed"],
            ["organizaciones verificadas con RUC SUNAT", "organizations verified with SUNAT RUC"],
            ["hrs emitidas", "hrs issued"],
            ["campañas", "campaigns"],
            ["distritos", "districts"],
            ["aprobadas", "approved"],
            ["hilos", "threads"],
            ["Pendientes", "Pending"],
            ["vacantes libres", "available slots"],
            ["de", "of"],
            ["cupos", "slots"],
            ["Te faltan", "You need"],
            ["horas certificadas", "certified hours"],
            ["para completar tu requisito de Proyección Social.", "to complete your Social Outreach requirement."],
            ["Sesión identificada como", "Session identified as"],
            ["La respuesta del Administrador aparecerá en las notificaciones de tu Dashboard.", "The Administrator's response will appear in your Dashboard notifications."]
        ],
        qu: [
            ["¿Por qué nació", "¿Imaraykutaq paqarirqan"],
            ["Desarrollada por estudiantes de", "Kaytaqa ruwarqanku yachakuqkuna"],
            ["de la", "kaymanta"],
            ["para eliminar la informalidad en las convocatorias de Proyección Social y garantizar constancias digitales verificables con código QR.", "Llaqta Yanapay waqyakuykunapi mana allin ruwaykunata chinkachinapaq hinaspa QR chiqaq qillqakunata qunapaq."],
            ["Tecnología creada en", "Musuq yachay ruwasqa"],
            ["para conectar el talento universitario con impacto real.", "yachakuqkunap atiyninta chiqaq yanapaywan tinkichinapaq."],
            ["Cada ciclo universitario, miles de estudiantes cusqueños deben cumplir", "Sapa yachay mit'api, waranqa Qusqu yachakuqkuna hunt'ananku tiyan"],
            ["aplicando los conocimientos de su carrera en beneficio de la sociedad. Sin embargo, el esquema tradicional presentaba tres problemas críticos:", "yachayninkuta llaqtap allinninpaq churaspa. Ichaqa ñawpa ruwaypi kimsa hatun sasachakuykuna karqan:"],
            ["Carrera Profesional de", "Yachay Ñan"],
            ["estudiantes registrados", "qillqasqa yachakuqkuna"],
            ["con meta de 100h completada", "100 pacha hunt'asqayuq"],
            ["organizaciones verificadas con RUC SUNAT", "RUC SUNAT chiqaqchasqa tantanakuykuna"],
            ["hrs emitidas", "qusqa pachakuna"],
            ["campañas", "llamk'aykuna"],
            ["distritos", "distritokuna"],
            ["aprobadas", "chaskisqakuna"],
            ["hilos", "rimaykuna"],
            ["Pendientes", "Suyachkaq"],
            ["vacantes libres", "yaykunakuna kachkan"],
            ["de", "kaymanta"],
            ["cupos", "yaykunakuna"],
            ["Te faltan", "Pisinraqmi"],
            ["horas certificadas", "chiqaqchasqa pachakuna"],
            ["para completar tu requisito de Proyección Social.", "Llaqta Yanapayniykita hunt'anaykipaq."],
            ["Sesión identificada como", "Riqsisqa yaykuy"],
            ["La respuesta del Administrador aparecerá en las notificaciones de tu Dashboard.", "Kamachiqpa kutichiyninqa panelniykiman chayamunqa."]
        ]
    };

    const PLACEHOLDERS = {
        en: {
            "Pregunta sobre VoluntMatch Cusco...": "Ask about VoluntMatch Cusco...",
            "Ej. ¿Cuántos inscritos tengo en mis campañas?": "E.g. How many applicants are in my campaigns?",
            "Ej. ¿Cómo llego a mis 100 horas?": "E.g. How do I reach my 100 hours?",
            "Pregunta sobre métricas, ONGs, distritos...": "Ask about metrics, NGOs, districts...",
            "Buscar por título, ONG o distrito...": "Search by title, NGO or district...",
            "Buscar nombre, DNI o carrera...": "Search name, ID or major...",
            "Buscar ONG, RUC o distrito...": "Search NGO, RUC or district...",
            "Filtrar persona...": "Filter person...",
            "Escribe una respuesta oficial o usa 'Sugerir Respuesta IA'...": "Write an official reply or use 'Suggest AI Reply'...",
            "Escribir mensaje a Coordinación UC...": "Write message to UC Coordination...",
            "Escribe tu consulta al Administrador...": "Write your inquiry to the Administrator...",
            "Describe tu consulta o solicitud para la Coordinación...": "Describe your inquiry or request for Coordination..."
        },
        qu: {
            "Pregunta sobre VoluntMatch Cusco...": "VoluntMatch Qusqumanta tapuy...",
            "Ej. ¿Cuántos inscritos tengo en mis campañas?": "Hayk'a yachakuqkunam llamk'ayniypi kachkan?",
            "Ej. ¿Cómo llego a mis 100 horas?": "Imaynatam 100 pachaman chayasaq?",
            "Pregunta sobre métricas, ONGs, distritos...": "Yupaykunamanta, ONGmanta, distritomanta tapuy...",
            "Buscar por título, ONG o distrito...": "Sutiman, ONG-man utaq distritoman hina maskhay...",
            "Buscar nombre, DNI o carrera...": "Sutita, DNI-ta utaq yachayta maskhay...",
            "Buscar ONG, RUC o distrito...": "ONG-ta, RUC-ta utaq distritota maskhay...",
            "Filtrar persona...": "Runata maskhay...",
            "Escribe una respuesta oficial o usa 'Sugerir Respuesta IA'...": "Kutichiyta qillqay utaq 'IA Kutichiyta' ñit'iy...",
            "Escribir mensaje a Coordinación UC...": "UC Kamachiqman willakuyta qillqay...",
            "Escribe tu consulta al Administrador...": "Kamachiqman tapukuyniykita qillqay...",
            "Describe tu consulta o solicitud para la Coordinación...": "Tapukuyniykita utaq mañakuyniykita qillqay..."
        }
    };

    const INVERSO_A_ES = {};
    Object.keys(DICCIONARIO).forEach(lang => {
        Object.entries(DICCIONARIO[lang]).forEach(([es, trad]) => {
            INVERSO_A_ES[trad] = es;
        });
    });

    const INVERSO_PLACEHOLDER_ES = {};
    Object.keys(PLACEHOLDERS).forEach(lang => {
        Object.entries(PLACEHOLDERS[lang]).forEach(([es, trad]) => {
            INVERSO_PLACEHOLDER_ES[trad] = es;
        });
    });

    function traducirCadena(texto, lang) {
        const limpio = texto.replace(/\s+/g, ' ').trim();
        if (!limpio) return texto;

        const baseEs = INVERSO_A_ES[limpio] || limpio;
        if (lang === 'es') {
            if (baseEs !== limpio) return texto.replace(limpio, baseEs);
            let rev = texto;
            ['en', 'qu'].forEach(l => {
                (FRASES_PARCIALES[l] || []).forEach(([es, tr]) => {
                    if (rev.includes(tr)) rev = rev.replace(tr, es);
                });
            });
            return rev;
        }

        const exacto = DICCIONARIO[lang]?.[baseEs];
        if (exacto && exacto !== limpio) {
            return texto.replace(limpio, exacto);
        }

        let modificado = texto;
        ['en', 'qu'].forEach(l => {
            if (l !== lang) {
                (FRASES_PARCIALES[l] || []).forEach(([es, tr]) => {
                    if (modificado.includes(tr)) modificado = modificado.replace(tr, es);
                });
            }
        });
        (FRASES_PARCIALES[lang] || []).forEach(([es, tr]) => {
            if (modificado.includes(es)) modificado = modificado.replace(es, tr);
        });
        return modificado;
    }

    function actualizarDropdownsUI(lang) {
        const meta = IDIOMAS_META[lang] || IDIOMAS_META.es;
        const svg = BANDERAS_SVG[lang] || BANDERAS_SVG.es;

        document.querySelectorAll('.vm-lang-dropdown').forEach(dd => {
            const flagSlot = dd.querySelector('[data-lang-flag]');
            const nameSlot = dd.querySelector('[data-lang-name]');
            const codeSlot = dd.querySelector('[data-lang-code]');
            if (flagSlot) flagSlot.innerHTML = svg;
            if (nameSlot) nameSlot.textContent = meta.nombre;
            if (codeSlot) codeSlot.textContent = meta.codigo;

            dd.querySelectorAll('[data-lang-option]').forEach(opt => {
                const isSelected = opt.getAttribute('data-lang-option') === lang;
                const check = opt.querySelector('[data-lang-check]');
                if (check) check.classList.toggle('opacity-0', !isSelected);
                opt.classList.toggle('bg-emerald-50', isSelected);
                opt.classList.toggle('dark:bg-emerald-500/15', isSelected);
            });
        });
    }

    let __observer = null;
    let __traduciendo = false;
    let __debounceTimer = null;

    function aplicarIdiomaDOM(lang) {
        if (__traduciendo) return;
        __traduciendo = true;

        if (__observer) __observer.disconnect();

        try {
            if (!['es', 'en', 'qu'].includes(lang)) lang = 'es';
            localStorage.setItem('vm_idioma', lang);
            document.documentElement.lang = lang;
            actualizarDropdownsUI(lang);

            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
                acceptNode: function (node) {
                    const parent = node.parentElement;
                    const tag = parent?.tagName;
                    if (!tag || ['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEXTAREA', 'CODE'].includes(tag)) {
                        return NodeFilter.FILTER_REJECT;
                    }
                    if (parent.closest('.vm-lang-dropdown')) {
                        return NodeFilter.FILTER_REJECT;
                    }
                    return node.nodeValue.trim().length > 1 ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_SKIP;
                }
            });

            let nodo;
            while ((nodo = walker.nextNode())) {
                const nuevo = traducirCadena(nodo.nodeValue, lang);
                if (nuevo !== nodo.nodeValue) {
                    nodo.nodeValue = nuevo;
                }
            }

            document.querySelectorAll('input[placeholder], textarea[placeholder]').forEach(el => {
                const actual = el.getAttribute('placeholder');
                const baseEs = INVERSO_PLACEHOLDER_ES[actual] || actual;
                const nuevoPh = lang === 'es' ? baseEs : (PLACEHOLDERS[lang]?.[baseEs] || baseEs);
                if (nuevoPh !== actual) {
                    el.setAttribute('placeholder', nuevoPh);
                }
            });
        } finally {
            __traduciendo = false;
            if (__observer && document.body) {
                __observer.observe(document.body, { childList: true, subtree: true });
            }
        }
    }

    window.toggleMenuIdioma = function (btn) {
        const wrapper = btn.closest('.vm-lang-dropdown');
        const menu = wrapper?.querySelector('[data-lang-menu]');
        if (!menu) return;
        document.querySelectorAll('[data-lang-menu]').forEach(m => {
            if (m !== menu) m.classList.add('hidden');
        });
        menu.classList.toggle('hidden');
    };

    window.cambiarIdiomaSistema = function (lang) {
        document.querySelectorAll('[data-lang-menu]').forEach(m => m.classList.add('hidden'));
        aplicarIdiomaDOM(lang);
    };

    window.obtenerIdiomaActual = function () {
        return localStorage.getItem('vm_idioma') || 'es';
    };

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.vm-lang-dropdown')) {
            document.querySelectorAll('[data-lang-menu]').forEach(m => m.classList.add('hidden'));
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const guardado = localStorage.getItem('vm_idioma') || 'es';
        actualizarDropdownsUI(guardado);
        if (guardado !== 'es') {
            aplicarIdiomaDOM(guardado);
        }

        __observer = new MutationObserver(() => {
            if (__traduciendo) return;
            const langActual = localStorage.getItem('vm_idioma') || 'es';
            if (langActual === 'es') return;
            clearTimeout(__debounceTimer);
            __debounceTimer = setTimeout(() => {
                aplicarIdiomaDOM(langActual);
            }, 150);
        });
        __observer.observe(document.body, { childList: true, subtree: true });
    });
})();