<?php
require_once '../includes/jwt_helper.php';
require_once '../includes/waf.php';

// 1. VERIFICACIÓN DEL JWT (Falsificación de token)
if (!isset($_COOKIE['auth_token'])) {
    header("Location: login.php");
    exit();
}

$payload = validar_jwt($_COOKIE['auth_token']);

// Si el token es inválido o es un simple Alumno, bloqueamos el acceso
if (!$payload || $payload['rol'] === 'Alumno') {
    header("Location: logout.php");
    exit();
}

$conn = new mysqli("db", "uni_user", "uni_password", "uniportal_db");

// Obtenemos los datos reales del profesor desde la DB usando el UUID del JWT
$uuid_profesor = $conn->real_escape_string($payload['uuid']);
$sql_prof = "SELECT p.*, d.nombre as departamento_nombre 
             FROM profesores p 
             JOIN departamentos d ON p.departamento_id = d.id 
             WHERE p.uuid = '$uuid_profesor'";
$resultado_prof = $conn->query($sql_prof);
$profesor_actual = $resultado_prof->fetch_assoc();

if (!$profesor_actual) {
    header("Location: logout.php");
    exit();
}

// 2. LÓGICA DE NEGOCIO Y CONTROL DE PRIVILEGIOS
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_calificacion']) && isset($_POST['nueva_nota'])) {
    // Comprobamos si el profesor pertenece al departamento correcto (Ciberseguridad = ID 3)
    if ($profesor_actual['departamento_id'] != 3) {
        $error_privilegios = "Error de autorización: Tu departamento (" . $profesor_actual['departamento_nombre'] . ") no tiene permisos para modificar actas de esta asignatura. Contacta con el Dr. Arturo Gómez.";
    } else {
        $id_calificacion = (int)$_POST['id_calificacion'];
        $nota = (float)$_POST['nueva_nota'];
        
        $stmt = $conn->prepare("UPDATE calificaciones SET nota = ? WHERE id = ?");
        $stmt->bind_param("di", $nota, $id_calificacion);
        $stmt->execute();
        $mensaje_exito = "Calificación actualizada correctamente. FLAG{Pr1v1l3g3_3sc4l4t10n_M4st3r}";
    }
}

// 3. BUSCADOR VULNERABLE A SQL INJECTION
$query_alumnos = "SELECT a.expediente, a.nombre, a.email FROM alumnos a";

// Si el usuario usa el buscador...
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    // Pasamos el input por el WAF vulnerable
    $busqueda_limpia = sanitizar_waf($_GET['busqueda']);
    
    // VULNERABILIDAD: Concatenación directa del input (Ideal para SQLmap)
    $query_alumnos .= " WHERE a.nombre LIKE '%" . $busqueda_limpia . "%' OR a.expediente = '" . $busqueda_limpia . "'";
}

$resultado_alumnos = $conn->query($query_alumnos);

// Consulta para mostrar las notas de los alumnos (Solo lectura para la tabla general)
$sql_notas = "SELECT c.id AS id_calificacion, a.expediente, a.nombre AS alumno_nombre, 
               asig.codigo, asig.nombre AS asignatura_nombre, c.nota, c.convocatoria 
        FROM calificaciones c
        JOIN alumnos a ON c.alumno_id = a.id
        JOIN asignaturas asig ON c.asignatura_id = asig.id
        ORDER BY a.nombre ASC";
$registros_notas = $conn->query($sql_notas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Docente - UniPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">

    <aside class="w-64 bg-blue-900 text-white flex flex-col shadow-2xl">
        <div class="p-6 border-b border-blue-800 text-center">
            <i class="fas fa-university text-4xl mb-2 text-blue-300"></i>
            <h2 class="text-xl font-bold">Portal Docente</h2>
        </div>
        
        <div class="p-6 flex-grow">
            <div class="mb-8 bg-blue-800/50 p-4 rounded-lg">
                <p class="text-blue-300 text-xs font-bold uppercase tracking-wider mb-1">Usuario Activo</p>
                <p class="font-bold text-sm truncate"><i class="fas fa-user-circle mr-2"></i><?php echo htmlspecialchars($profesor_actual['nombre']); ?></p>
                <p class="text-xs text-blue-200 mt-1 truncate"><i class="fas fa-building mr-1"></i> <?php echo htmlspecialchars($profesor_actual['departamento_nombre']); ?></p>
                <span class="inline-block mt-2 bg-blue-700 text-xs px-2 py-1 rounded-full font-semibold border border-blue-500">
                    <i class="fas fa-shield-alt mr-1"></i> Rol: <?php echo htmlspecialchars($payload['rol']); ?>
                </span>
            </div>
            <nav class="space-y-2">
                <a href="#" class="block bg-blue-800 py-2.5 px-4 rounded text-white transition"><i class="fas fa-graduation-cap w-5 text-center"></i> Gestión de Actas</a>
            </nav>
        </div>

        <div class="p-4 border-t border-blue-800">
            <a href="logout.php" class="block w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 rounded transition shadow-lg">
                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        <div class="container mx-auto px-8 py-8">
            <h3 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">Gestión de Calificaciones y Alumnado</h3>

            <?php if(isset($error_privilegios)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                    <i class="fas fa-hand-paper mr-2"></i> <?php echo $error_privilegios; ?>
                </div>
            <?php endif; ?>

            <?php if(isset($mensaje_exito)): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                    <i class="fas fa-flag mr-2"></i> <?php echo $mensaje_exito; ?>
                </div>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-md mb-8 border border-gray-200">
                <h4 class="text-lg font-bold text-gray-700 mb-4"><i class="fas fa-search text-blue-600 mr-2"></i>Buscador de Alumnos</h4>
                <form method="GET" class="flex space-x-4">
                    <input type="text" name="busqueda" placeholder="Buscar por nombre o expediente..." class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold transition shadow-md">Buscar</button>
                </form>

                <?php if(isset($_GET['busqueda'])): ?>
                    <div class="mt-4">
                        <table class="min-w-full text-sm text-left text-gray-500 border mt-4">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr><th class="px-6 py-3">Expediente</th><th class="px-6 py-3">Nombre</th><th class="px-6 py-3">Email Institucional</th></tr>
                            </thead>
                            <tbody>
                                <?php if($resultado_alumnos && $resultado_alumnos->num_rows > 0): ?>
                                    <?php while($al_row = $resultado_alumnos->fetch_assoc()): ?>
                                        <tr class="bg-white border-b"><td class="px-6 py-4"><?php echo $al_row['expediente']; ?></td><td class="px-6 py-4 font-bold"><?php echo $al_row['nombre']; ?></td><td class="px-6 py-4 text-blue-600"><?php echo $al_row['email']; ?></td></tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="px-6 py-4 text-center italic">No se encontraron resultados para su búsqueda.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h4 class="font-bold text-gray-700"><i class="fas fa-list text-blue-600 mr-2"></i>Actas Abiertas</h4>
                </div>
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <th class="py-3 px-6 text-left">Expediente / Alumno</th>
                            <th class="py-3 px-6 text-left">Asignatura</th>
                            <th class="py-3 px-6 text-center">Nota Actual</th>
                            <th class="py-3 px-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm">
                        <?php while($row = $registros_notas->fetch_assoc()): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                            <td class="py-4 px-6 text-left whitespace-nowrap">
                                <div class="font-bold text-gray-800"><?php echo htmlspecialchars($row['alumno_nombre']); ?></div>
                                <div class="text-xs text-gray-500"><?php echo htmlspecialchars($row['expediente']); ?></div>
                            </td>
                            <td class="py-4 px-6 text-left">
                                <div class="font-semibold"><?php echo htmlspecialchars($row['asignatura_nombre']); ?></div>
                                <div class="text-xs text-blue-600 font-mono"><?php echo htmlspecialchars($row['codigo']); ?></div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <?php $clase_nota = ($row['nota'] < 5) ? 'bg-red-100 text-red-800 border-red-200' : 'bg-green-100 text-green-800 border-green-200'; ?>
                                <span class="py-1 px-3 rounded font-bold border <?php echo $clase_nota; ?>"><?php echo number_format($row['nota'], 2); ?></span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <form method="POST" class="flex items-center justify-center space-x-2">
                                    <input type="hidden" name="id_calificacion" value="<?php echo $row['id_calificacion']; ?>">
                                    <input type="number" step="0.01" min="0" max="10" name="nueva_nota" value="<?php echo $row['nota']; ?>" class="w-20 border border-gray-300 rounded px-2 py-1 focus:outline-none focus:border-blue-500 text-center font-bold">
                                    <button type="submit" class="bg-blue-600 text-white p-1.5 rounded hover:bg-blue-700 transition" title="Guardar cambios"><i class="fas fa-save"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>