<?php
include 'conexion_be.php';
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
   
    $query = "SELECT * FROM usuario WHERE correo = '$correo' AND contrasena = '$contrasena'";
    
    if(empty($correo) || empty($contrasena))
    {
        echo '<script> 
        alert("Datos incompletos");
        window.location = "../index.php"; 
        </script>';
    exit;
    }

    $execute = mysqli_query($conexion, $query);
    $row = mysqli_fetch_array($execute);

        if(mysqli_num_rows($execute) == 1)
    {
        echo 'Has iniciado sesión correctamente, puedes cerrar esta pagina';
    }
    else
    {
        echo 'Usuario o contraseña incorrectos';
    }
?>