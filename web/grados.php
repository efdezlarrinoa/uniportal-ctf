<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Grados Académicos - UniPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-900 text-white shadow-lg p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="index.php" class="font-bold text-xl tracking-wider italic">UniPortal</a>
            <div class="space-x-6">
                <a href="index.php" class="hover:text-blue-300">Inicio</a>
                <a href="grados.php" class="text-blue-300 font-bold">Grados</a>
                <a href="investigacion.php" class="hover:text-blue-300">Investigación</a>
                <a href="campus.php" class="hover:text-blue-300">Campus</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-4xl font-extrabold text-blue-900 mb-8 border-b-2 pb-4">Nuestra Oferta Académica</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:scale-105 transition transform">
                <div class="h-48 bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-terminal text-white text-6xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Grado en Ingeniería de Ciberseguridad</h3>
                    <p class="text-gray-600 mb-4 text-sm">Formación integral en defensa de infraestructuras críticas, criptografía y respuesta ante incidentes.</p>
                    <span class="text-blue-900 font-bold">4 Años | 240 ECTS</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:scale-105 transition transform">
                <div class="h-48 bg-indigo-600 flex items-center justify-center">
                    <i class="fas fa-brain text-white text-6xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Grado en Inteligencia Artificial</h3>
                    <p class="text-gray-600 mb-4 text-sm">Especialízate en Machine Learning, redes neuronales y automatización de procesos complejos.</p>
                    <span class="text-blue-900 font-bold">4 Años | 240 ECTS</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:scale-105 transition transform">
                <div class="h-48 bg-gray-800 flex items-center justify-center">
                    <i class="fas fa-server text-white text-6xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Grado en Administración de Redes</h3>
                    <p class="text-gray-600 mb-4 text-sm">Aprende a diseñar y gestionar infraestructuras de red escalables y seguras en entornos cloud.</p>
                    <span class="text-blue-900 font-bold">4 Años | 240 ECTS</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>