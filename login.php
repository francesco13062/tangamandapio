<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modulo de inventario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="body-container">

    <div class="login-card">
        
        <div class="header-section">
            <h1 class="title">Bienvenido</h1>
            <p class="subtitle">Ingresa tus credenciales de registro</p>
        </div>

        <form action="login_proceso.php" method="POST" class="space-y-6">
            
            <div class="input-group">
                <label class="label">Usuario</label>
                <input type="text" name="usuario" placeholder="Ej: admin123" class="input-field">
            </div>

                        <div class="input-group">
                <label class="label">Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" class="input-field">
            </div>


            <button type="submit" class="btn-submit">
                Entrar al Sistema
            </button>

        </form>

        <div class="footer-section">
            <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
        </div>

    </div>
</body>
</html>
