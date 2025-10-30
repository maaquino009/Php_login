<?php

session_start();
include ("conexion.php");

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $correo = $conexion->real_escape_string($_POST['correo']);
    $password = $conexion->real_escape_string($_POST['password']);

    //consulta directa (sin MD5)

    $sql = "SELECT * FROM usuarios WHERE correo = '$correo' AND password = '$password'";
    $resultado = $conexion->query($sql);

    if($resultado->num_rows >0){


        $usuario = $resultado -> fetch_assoc();


        //guardar datos en la sesion
        $_SESSION['nombre'] = $usuario['correo']; 
        $_SESSION['rol'] = $usuario['rol'];

        header("Location: index 1.php");
        exit();
    }
}
?>


    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar Session</title>
    </head>
    <body>
        <form action="login.php" method="POST">
        <label >Correo:</label><br>
        <input type="text" name="correo" required><br><br>

        <label>Contraseña</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Ingresar</button>
        </form>


        <?php
        if(isset($_GET['error'])){
            echo "<p style='color:red;'>Credenciales invalidas. Intente de nuevo.</p>";
        }
        ?>
    </body>
    </html>



