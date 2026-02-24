<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modulo de inventario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<nav class="bg-slate-900 text-white p-4 shadow-md sticky top-0 z-50">
  <div class="container mx-auto flex justify-between items-center">
    
    <a href="home.php" class="text-2xl font-bold tracking-tight hover:opacity-80 transition">
      <span class="text-blue-400">UNEXCA</span>Inventario
    </a>

    <ul class="hidden md:flex space-x-8 font-medium">
      <li>
        <a href="home.php" class="hover:text-blue-400 transition-colors">Inicio</a>
      </li>
      <li>
        <a href="equipos_opciones.php" class="hover:text-blue-400 transition-colors">Equipos</a>
      </li>
      <li>
        <a href="incidencia.php" class="hover:text-blue-400 transition-colors">Incidencias</a>
      </li>
    </ul>

    <a href="login.php" class="bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-full text-sm font-semibold transition">
      Cerrar Sesión
    </a>
  </div>
</nav>
</body>
</html>
