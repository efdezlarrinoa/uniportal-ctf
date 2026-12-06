<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universidad Politécnica UniPortal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="hidden md:flex space-x-6 font-semibold items-center">
    <a href="index.php" class="text-blue-300 transition border-b-2 border-blue-300">Inicio</a>
    <a href="grados.php" class="hover:text-blue-300 transition">Grados</a>
    <a href="investigacion.php" class="hover:text-blue-300 transition">Investigación</a>
    <a href="campus.php" class="hover:text-blue-300 transition">Campus</a>
    <div class="flex space-x-2 border-l-2 border-blue-700 pl-4">
        <a href="login_alumno.php" class="bg-gray-100 text-blue-900 hover:bg-gray-200 px-4 py-2 rounded shadow transition text-sm">
            <i class="fas fa-user-graduate mr-1"></i> Alumnos
        </a>
    </div>
</div>

    <div class="relative bg-blue-800 h-96 flex items-center justify-center text-center shadow-inner overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');"></div>
        <div class="relative z-10 max-w-3xl px-4">
            <h1 class="text-5xl font-extrabold text-white mb-4 drop-shadow-lg">Innovación en el Corazón de la Red</h1>
            <p class="text-xl text-blue-100 mb-8 drop-shadow">Liderando la formación en Ciberseguridad y Desarrollo de Software avanzado.</p>
            <div class="flex justify-center space-x-4">
                <a href="grados.php" class="bg-white text-blue-900 font-bold py-3 px-8 rounded-full hover:bg-blue-50 transition shadow-lg">Ver Oferta Académica</a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="md:col-span-2 space-y-6">
            <h2 class="text-3xl font-bold text-gray-800 border-b-4 border-blue-900 pb-2 inline-block">Noticias del Campus</h2>
            
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-600 hover:shadow-lg transition">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <i class="far fa-calendar-alt mr-2"></i> 14 de Mayo, 2026
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Inauguración del Laboratorio de Ciberinteligencia</h3>
                <p class="text-gray-600 leading-relaxed">
                    Hemos abierto las puertas del nuevo centro de excelencia financiado por el programa de Excelencia UniPortal. Este espacio cuenta con 30 puestos de última generación y servidores dedicados para prácticas de Red Team y Blue Team. ¡Ya disponible para alumnos de último curso!
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-gray-300 hover:shadow-lg transition">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <i class="far fa-calendar-alt mr-2"></i> 05 de Mayo, 2026
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Mantenimiento Preventivo de Sistemas</h3>
                <p class="text-gray-600 leading-relaxed">
                    Recordamos a todo el personal que el acceso remoto a la **Intranet Legacy** debe realizarse exclusivamente a través de la VPN institucional para evitar incidentes de seguridad.
                </p>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-blue-50 p-6 rounded-lg shadow-md border border-blue-100">
                <h3 class="text-xl font-bold text-blue-900 mb-4"><i class="far fa-calendar-check mr-2"></i> Eventos Próximos</h3>
                <ul class="space-y-4">
                    <li class="flex border-b border-blue-200 pb-2">
                        <div class="bg-blue-900 text-white font-bold rounded-lg p-2 text-center w-16 mr-4 shadow">
                            <span class="block text-sm">MAY</span>
                            <span class="block text-xl">22</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">CTF Universitario Interno</h4>
                            <p class="text-sm text-gray-600">Demuestra tus habilidades.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 text-gray-400 py-8 text-center">
        <p>&copy; 2026 Universidad Politécnica UniPortal. Todos los derechos reservados.</p>
    </footer>
</body>
</html>