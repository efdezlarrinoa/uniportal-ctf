<?php
require_once 'includes/jwt_helper.php';

// Validar que exista el token de autenticación
if (!isset($_COOKIE['auth_token'])) {
    header("Location: login_alumno.php");
    exit();
}

$payload = validar_jwt($_COOKIE['auth_token']);

// Si el token no es válido o el rol no es Alumno, denegar acceso
if (!$payload || $payload['rol'] !== 'Alumno') {
    header("Location: login_alumno.php");
    exit();
}

$conn = new mysqli("db", "uni_user", "uni_password", "uniportal_db");

// Usamos el UUID del JWT de forma segura para traer las notas reales del alumno
$uuid_alumno = $conn->real_escape_string($payload['uuid']);
$sql = "SELECT asig.codigo, asig.nombre AS asignatura_nombre, c.nota, c.convocatoria 
        FROM calificaciones c
        JOIN alumnos a ON c.alumno_id = a.id
        JOIN asignaturas asig ON c.asignatura_id = asig.id
        WHERE a.uuid = '$uuid_alumno'";

$registros = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal del Alumno - UniPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">

    <aside class="w-64 bg-emerald-950 text-white flex flex-col shadow-2xl z-10">
        <div class="p-6 border-b border-emerald-900 text-center">
            <i class="fas fa-user-graduate text-4xl mb-2 text-emerald-400"></i>
            <h2 class="text-xl font-bold tracking-wide">Campus Virtual</h2>
        </div>
        
        <div class="p-6 flex-grow">
            <div class="mb-8 bg-emerald-900/40 p-4 rounded-lg border border-emerald-800">
                <p class="text-emerald-400 text-xs font-bold uppercase tracking-wider mb-1">Estudiante</p>
                <p class="font-bold text-base truncate"><i class="fas fa-circle text-green-400 text-xs mr-2 animate-pulse"></i><?php echo htmlspecialchars($payload['nombre']); ?></p>
                <span class="inline-block mt-2 bg-emerald-800 text-[10px] px-2 py-0.5 rounded-full font-semibold border border-emerald-600">
                    <i class="fas fa-id-card mr-1"></i> Rol: <?php echo htmlspecialchars($payload['rol']); ?>
                </span>
            </div>

            <nav class="space-y-1">
                <a href="#resumen" class="flex items-center space-x-3 bg-emerald-800/60 py-2.5 px-4 rounded text-white font-medium transition">
                    <i class="fas fa-th-large w-5 text-center text-emerald-400"></i> <span>Vista General</span>
                </a>
                <a href="#expediente" class="flex items-center space-x-3 py-2.5 px-4 rounded hover:bg-emerald-900/50 text-emerald-200 hover:text-white transition">
                    <i class="fas fa-file-invoice-amount w-5 text-center"></i> <span>Calificaciones</span>
                </a>
                <a href="#horario" class="flex items-center space-x-3 py-2.5 px-4 rounded hover:bg-emerald-900/50 text-emerald-200 hover:text-white transition">
                    <i class="fas fa-calendar-alt w-5 text-center"></i> <span>Mis Horarios</span>
                </a>
                <a href="#trabajos" class="flex items-center space-x-3 py-2.5 px-4 rounded hover:bg-emerald-900/50 text-emerald-200 hover:text-white transition">
                    <i class="fas fa-tasks w-5 text-center"></i> <span>Trabajos y Tareas</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-emerald-900">
            <a href="logout.php" class="block w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 rounded font-medium transition shadow-md">
                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 flex flex-col">
        
        <header class="bg-white shadow-sm border-b border-gray-200 px-8 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Panel de Control del Estudiante</h1>
            <div class="text-sm text-gray-500 font-medium">
                Año Académico: <span class="text-emerald-700 font-bold">2025/2026</span>
            </div>
        </header>

        <div class="container mx-auto px-8 py-8 space-y-8">
            
            <section id="resumen">
                <h3 class="text-lg font-bold text-gray-700 mb-4"><i class="fas fa-check-double text-emerald-600 mr-2"></i>Control de Asistencia por Meses</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 font-bold text-xs uppercase tracking-wider">Febrero</p>
                            <h4 class="text-2xl font-black text-gray-800 mt-1">100%</h4>
                            <p class="text-xs text-green-600 mt-1"><i class="fas fa-circle text-[8px] mr-1"></i> 0 Ausencias</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg text-green-600 text-xl"><i class="fas fa-calendar-check"></i></div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 font-bold text-xs uppercase tracking-wider">Marzo</p>
                            <h4 class="text-2xl font-black text-gray-800 mt-1">94.2%</h4>
                            <p class="text-xs text-amber-600 mt-1"><i class="fas fa-exclamation-triangle text-[10px] mr-1"></i> 2 Faltas justificadas</p>
                        </div>
                        <div class="bg-amber-50 p-3 rounded-lg text-amber-600 text-xl"><i class="fas fa-calendar-day"></i></div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 font-bold text-xs uppercase tracking-wider">Abril</p>
                            <h4 class="text-2xl font-black text-gray-800 mt-1">97.5%</h4>
                            <p class="text-xs text-green-600 mt-1"><i class="fas fa-circle text-[8px] mr-1"></i> 1 Falta por retraso</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg text-green-600 text-xl"><i class="fas fa-calendar-check"></i></div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 font-bold text-xs uppercase tracking-wider">Mayo (Actual)</p>
                            <h4 class="text-2xl font-black text-gray-800 mt-1">88.0%</h4>
                            <p class="text-xs text-red-600 mt-1 font-semibold"><i class="fas fa-times-circle mr-1"></i> 3 Faltas injustificadas</p>
                        </div>
                        <div class="bg-red-50 p-3 rounded-lg text-red-500 text-xl"><i class="fas fa-calendar-times"></i></div>
                    </div>

                </div>
            </section>

            <section id="expediente">
                <h3 class="text-lg font-bold text-gray-700 mb-4"><i class="fas fa-graduation-cap text-emerald-600 mr-2"></i>Expediente y Calificaciones Oficiales</h3>
                <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs font-bold tracking-wider border-b border-gray-200">
                                <th class="py-3.5 px-6 text-left">Código / Asignatura</th>
                                <th class="py-3.5 px-6 text-center">Convocatoria</th>
                                <th class="py-3.5 px-6 text-center">Estado</th>
                                <th class="py-3.5 px-6 text-center">Calificación</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            <?php if ($registros && $registros->num_rows > 0): ?>
                                <?php while($row = $registros->fetch_assoc()): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50/80 transition">
                                    <td class="py-4 px-6 text-left">
                                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($row['asignatura_nombre']); ?></div>
                                        <div class="text-xs text-emerald-600 font-mono mt-0.5"><?php echo htmlspecialchars($row['codigo']); ?></div>
                                    </td>
                                    <td class="py-4 px-6 text-center font-medium">
                                        <span class="bg-gray-100 text-gray-700 py-1 px-3 rounded-full text-xs border border-gray-200"><?php echo htmlspecialchars($row['convocatoria']); ?></span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <?php if($row['nota'] >= 5): ?>
                                            <span class="text-xs bg-green-100 text-green-800 font-bold px-2.5 py-1 rounded-full"><i class="fas fa-check mr-1"></i> Aprobado</span>
                                        <?php else: ?>
                                            <span class="text-xs bg-red-100 text-red-800 font-bold px-2.5 py-1 rounded-full"><i class="fas fa-times mr-1"></i> Suspenso</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="text-base font-black px-3 py-1 rounded <?php echo ($row['nota'] < 5) ? 'text-red-600 bg-red-50' : 'text-green-600 bg-green-50'; ?>">
                                            <?php echo number_format($row['nota'], 2); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-400 italic">No tienes actas registradas todavía.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="horario">
                <h3 class="text-lg font-bold text-gray-700 mb-4"><i class="fas fa-calendar-alt text-emerald-600 mr-2"></i>Horario Semanal de Clases</h3>
                <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                    <table class="min-w-full table-fixed border-collapse text-center">
                        <thead>
                            <tr class="bg-emerald-900 text-white text-xs font-bold uppercase tracking-wider">
                                <th class="p-3 w-28 border border-emerald-800">Hora</th>
                                <th class="p-3 border border-emerald-800">Lunes</th>
                                <th class="p-3 border border-emerald-800">Martes</th>
                                <th class="p-3 border border-emerald-800">Miércoles</th>
                                <th class="p-3 border border-emerald-800">Jueves</th>
                                <th class="p-3 border border-emerald-800">Viernes</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs font-medium text-gray-600 divide-y divide-gray-200">
                            <tr>
                                <td class="p-3 bg-gray-50 font-bold border-r">08:00 - 10:00</td>
                                <td class="p-3 bg-blue-50 text-blue-800 border-r"><span class="block font-bold">SEG-303</span> Seguridad Informática</td>
                                <td class="p-3 bg-indigo-50 text-indigo-800 border-r"><span class="block font-bold">DAW-202</span> Despliegue Web</td>
                                <td class="p-3 bg-blue-50 text-blue-800 border-r"><span class="block font-bold">SEG-303</span> Seguridad Informática</td>
                                <td class="p-3 bg-indigo-50 text-indigo-800 border-r"><span class="block font-bold">DAW-202</span> Despliegue Web</td>
                                <td class="p-3 bg-gray-50 text-gray-400 italic">Tutorías Libres</td>
                            </tr>
                            <tr>
                                <td class="p-3 bg-gray-50 font-bold border-r">10:00 - 12:00</td>
                                <td class="p-3 bg-emerald-50 text-emerald-800 border-r"><span class="block font-bold">INF-101</span> Sistemas Microinformáticos</td>
                                <td class="p-3 bg-blue-50 text-blue-800 border-r"><span class="block font-bold">SEG-303</span> Criptografía Avanzada</td>
                                <td class="p-3 bg-emerald-50 text-emerald-800 border-r"><span class="block font-bold">INF-101</span> Redes Locales</td>
                                <td class="p-3 bg-gray-50 text-gray-400 italic border-r">Estudio Autónomo</td>
                                <td class="p-3 bg-emerald-50 text-emerald-800"><span class="block font-bold">INF-101</span> Laboratorio de Redes</td>
                            </tr>
                            <tr class="bg-gray-100 text-gray-400 font-bold">
                                <td class="p-2 border-r">12:00 - 12:30</td>
                                <td colspan="5" class="p-2 tracking-widest text-center uppercase text-[10px]">Descanso / Patio</td>
                            </tr>
                            <tr>
                                <td class="p-3 bg-gray-50 font-bold border-r">12:30 - 14:30</td>
                                <td class="p-3 bg-gray-50 text-gray-400 italic border-r">Proyecto Fin de Grado</td>
                                <td class="p-3 bg-emerald-50 text-emerald-800 border-r"><span class="block font-bold">INF-101</span> Sistemas de Red</td>
                                <td class="p-3 bg-indigo-50 text-indigo-800 border-r"><span class="block font-bold">DAW-202</span> Prácticas de Servidor</td>
                                <td class="p-3 bg-blue-50 text-blue-800 border-r"><span class="block font-bold">SEG-303</span> Auditoría de Sistemas</td>
                                <td class="p-3 bg-gray-50 text-gray-400 italic">Proyecto Fin de Grado</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="trabajos">
                <h3 class="text-lg font-bold text-gray-700 mb-4"><i class="fas fa-tasks text-emerald-600 mr-2"></i>Entregas de Trabajos y Proyectos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start">
                                <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Seguridad</span>
                                <span class="text-xs text-green-600 font-bold"><i class="fas fa-check-circle mr-1"></i> Calificado</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-base mt-2">Laboratorio 1: Análisis de Falsificación de Tokens JWT</h4>
                            <p class="text-gray-500 text-xs mt-1 leading-relaxed">Implementación de un entorno controlado para auditar debilidades estructurales en firmas HS256 y ataques de fuerza bruta basados en claves débiles.</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center text-xs">
                            <span class="text-gray-400">Entrega: 10/05/2026</span>
                            <span class="font-bold text-emerald-600">Nota: 9.50 / 10</span>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start">
                                <span class="bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Despliegue Web</span>
                                <span class="text-xs text-amber-600 font-bold"><i class="fas fa-clock mr-1"></i> Pendiente de Revisión</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-base mt-2">Práctica Evaluatoria: Despliegue de Arquitectura Multi-Contenedor (Docker)</h4>
                            <p class="text-gray-500 text-xs mt-1 leading-relaxed">Configuración avanzada de un ecosistema aislado en docker-compose utilizando servicios web Apache con PHP 7.4 y bases de datos relacionales MySQL.</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center text-xs">
                            <span class="text-gray-400">Entrega: Hace 2 días</span>
                            <span class="font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">Enviado para corregir</span>
                        </div>
                    </div>

                </div>
            </section>

        </div>
    </main>

</body>
</html>