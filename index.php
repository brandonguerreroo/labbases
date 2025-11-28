<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Proyecto</title>
    <h1> INICIAR SESIÓN </h1>
    <!-- Cargamos nuestros estilos de la página con CSS -->
    <link rel="preload" href="css/styles.css" as="style">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <main>
        <!-- Hacemos un bloque donde contenemos al login y al register-->
        <div class="contenedor__ambos">
            <!-- Login -->
            <form action="php/logueo_usuario_be.php" method = "POST" class="formulario__login">
                <h2>Iniciar Sesión</h2>
                <input type="text" placeholder = "Correo Electrónico" name = "correo">
                <input type="password" placeholder = "Contraseña" name = "contrasena">
                <button>Enter</button>
            </form>
            <!-- Register -->
            <form action="php/registro_usuario_be.php" method= "POST" class="formulario__register">
                <h2>Registrarse</h2>
                <input type="text" placeholder = "Nombre" name = "nombre">
                <input type="text" placeholder = "Apellido" name = "apellido">
                <input type="text" placeholder = "Correo Electrónico" name = "correo">
                <input type="password" placeholder = "Contraseña" name ="contrasena">
                <input type="password" placeholder = "Confirmar Contraseña" name = "confirmar_contrasena">
                <button>Enter</button>
            </form>
        </div>
    </main>
        <div class="contenedor__footer">
            <p> ¿Olvidaste tu contraseña? </p>
        </div>
</body>

<!-- Pie de página -->
<footer>
    <p>
       Todos los derechos son reservados a la pagina. 
    </p>
</footer>
</html>