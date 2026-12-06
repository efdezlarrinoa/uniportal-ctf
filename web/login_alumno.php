<?php
require_once 'includes/jwt_helper.php';
$conn = new mysqli("db", "uni_user", "uni_password", "uniportal_db");

$error_msg = "";
$success_msg = "";

// Si ya tiene un token válido, podríamos avisarle o dejar que se autentique de nuevo
if (isset($_COOKIE['auth_token'])) {
    $payload = validar_jwt($_COOKIE['auth_token']);
    if ($payload && $payload['rol'] === 'Alumno') {
        $success_msg = "Ya has iniciado sesión como " . htmlspecialchars($payload['nombre']) . ".";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitización básica para evitar romper la DB (El login de alumnos es seguro)
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $result = $conn->query("SELECT uuid, nombre FROM alumnos WHERE email='$email' AND password='$password'");

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Estructura del payload JWT que el alumno crackeará en el CTF
        $payload = [
            'uuid' => $row['uuid'],
            'nombre' => $row['nombre'],
            'rol' => 'Alumno'
        ];
        
        // Guardamos el token en la cookie por 1 hora
        setcookie("auth_token", generar_jwt($payload), time() + 3600, "/");
        
        // Redirigimos al panel de alumnos definitivo
        header("Location: panel_alumnos.php");
        exit();
    } else {
        $error_msg = "El correo institucional o la contraseña son incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Estudiantes - Universidad Politécnica UniPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center bg-cover bg-center" style="background-image: linear-gradient(rgba(4, 47, 46, 0.8), rgba(17, 24, 39, 0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');">

    <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-md border-t-8 border-emerald-700">
        <div class="text-center mb-6">
            <div class="inline-flex bg-emerald-100 p-3 rounded-full text-emerald-800 mb-3">
                <i class="fas fa-user-graduate text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Portal de Estudiantes</h2>
            <p class="text-gray-500 text-sm">Acceso al expediente académico y Campus Virtual</p>
        </div>

        <?php if(!empty($error_msg)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm flex items-start" role="alert">
                <i class="fas fa-exclamation-circle mt-1 mr-3 flex-shrink-0"></i>
                <div>
                    <p class="font-bold text-sm">Error de acceso</p>
                    <p class="text-xs"><?php echo $error_msg; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if(!empty($success_msg)): ?>
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded shadow-sm flex items-start">
                <i class="fas fa-info-circle mt-1 mr-3 flex-shrink-0"></i>
                <div class="text-xs">
                    <p class="font-bold text-sm">Sesión detectada</p>
                    <p><?php echo $success_msg; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2" for="email">
                    <i class="fas fa-envelope mr-1 text-emerald-700"></i> Correo de Alumno
                </label>
                <input class="w-full border border-gray-300 rounded px-4 py-3 text-gray-700 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition" 
                       id="email" name="email" type="email" placeholder="nombre.apellido@alumnos.uniportal.local" required autocomplete="off">
            </div>
            
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2" for="password">
                    <i class="fas fa-key mr-1 text-emerald-700"></i> Contraseña
                </label>
                <input class="w-full border border-gray-300 rounded px-4 py-3 text-gray-700 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition" 
                       id="password" name="password" type="password" placeholder="••••••••" required>
            </div>

            <button class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-4 rounded text-sm shadow-md hover:shadow-lg transition duration-200" type="submit">
                <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión Estudiante
            </button>
        </form>
        
        <div class="text-center mt-6 border-t pt-4">
            <a href="index.php" class="text-xs text-gray-500 hover:text-emerald-700 transition"><i class="fas fa-arrow-left mr-1"></i> Volver a la página principal</a>
        </div>
    </div>

</body>
</html>