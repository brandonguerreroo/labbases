<?php

include 'conexion_be.php';
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];

    $query = "INSERT INTO usuario(nombre, apellido, correo, contrasena, confirmar_contrasena) VALUES('$nombre', '$apellido', '$correo', '$contrasena', '$confirmar_contrasena')";
    if(empty($nombre) || empty($apellido) || empty($correo) || empty($contrasena) || empty($confirmar_contrasena))
    {
        echo '<script> 
        alert("Ingrese todos los datos, por favor");
        window.location = "../index.php"; 
        </script>';
    exit;
    }
    
    if($contrasena != $confirmar_contrasena)
    {
        echo '<script> 
        alert("Las contraseñas no coinciden");
        window.location = "../index.php"; 
        </script>';
    }
    else{ 
    $execute = mysqli_query($conexion, $query);
    }
    if($execute)
    {
        echo '<script> 
        alert("Usuario registrado");
        window.location = "../index.php"; 
        </script>';
        exit;
    }
?>