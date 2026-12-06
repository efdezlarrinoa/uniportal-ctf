<?php
require_once '../includes/jwt_helper.php';
$conn = new mysqli("db", "uni_user", "uni_password", "uniportal_db");

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitización para el login (La vulnerabilidad SQLi la movimos al buscador interno)
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT p.uuid, p.nombre, r.nombre_rol 
            FROM profesores p 
            JOIN roles r ON p.rol_id = r.id 
            WHERE p.email='$email' AND p.password='$password'";
    
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Generamos el token JWT con el rol correspondiente del profesor
        $payload = [
            'uuid' => $row['uuid'],
            'nombre' => $row['nombre'],
            'rol' => $row['nombre_rol']
        ];
        
        setcookie("auth_token", generar_jwt($payload), time() + 3600, "/");
        
        header("Location: panel.php");
        exit();
    } else {
        $error_msg = "Credenciales del personal docente incorrectas o acceso no autorizado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intranet Central - Universidad Politécnica UniPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center bg-cover bg-center" style="background-image: linear-gradient(rgba(30, 58, 138, 0.85), rgba(17, 24, 39, 0.95)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');">

    <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-md border-t-8 border-blue-900">
        <div class="text-center mb-6">
            <div class="inline-flex bg-blue-100 p-3 rounded-full text-blue-900 mb-3">
                <i class="fas fa-shield-alt text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Intranet Docente</h2>
            <p class="text-gray-500 text-sm">Sistema de Gestión del Claustro y Calificaciones</p>
        </div>

        <?php if(!empty($error_msg)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm flex items-start" role="alert">
                <i class="fas fa-user-shield mt-1 mr-3 flex-shrink-0 text-red-500"></i>
                <div>
                    <p class="font-bold text-sm">Fallo de Autenticación</p>
                    <p class="text-xs"><?php echo $error_msg; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2" for="email">
                    <i class="fas fa-envelope mr-1 text-blue-900"></i> Identificador Institucional
                </label>
                <input class="w-full border border-gray-300 rounded px-4 py-3 text-gray-700 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800 focus:bg-white transition" 
                       id="email" name="email" type="text" placeholder="usuario@uniportal.local" required autocomplete="off">
            </div>
            
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2" for="password">
                    <i class="fas fa-key mr-1 text-blue-900"></i> Clave de Acceso
                </label>
                <input class="w-full border border-gray-300 rounded px-4 py-3 text-gray-700 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800 focus:bg-white transition" 
                       id="password" name="password" type="password" placeholder="••••••••" required>
            </div>

            <button class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded text-sm shadow-md hover:shadow-lg transition duration-200" type="submit">
                <i class="fas fa-lock-open mr-2"></i> Autenticar Personal
            </button>
        </form>
        
        <div class="text-center mt-6 border-t pt-4">
            <a href="../index.php" class="text-xs text-gray-500 hover:text-blue-900 transition"><i class="fas fa-arrow-left mr-1"></i> Regresar al Portal Público</a>
        </div>
    </div>

</body>
</html>