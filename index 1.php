<?php

//verificar session
session_start();
if(!isset($_SESSION['rol'])){
    header("Location: login.php");
    exit();
}

//consumir la api
$api_url = "http://localhost/php_intecap/Colegio/api_alumnos.php"; 
$resonse = file_get_contents($api_url);
$alumnos = json_decode($resonse, true);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion del Colegio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Catalogo de Alumnos</h1>
    <p>Bienvenido <strong><?= htmlspecialchars($_SESSION['nombre']);?></strong>(<?= htmlspecialchars($_SESSION['rol']);?>)</p>

    <a href="logout.php">Cerrar Sesion</a>
    <br><br>
    <?php if($_SESSION['rol'] === 'admin'): ?>
    <a href="form_alumno.php">Agregar Nuevo Alumno</a>
    <?php endif; ?>

    <div class="container">
        <div class="grid">
           <?php if (!empty($alumnos) && is_array($alumnos)): ?>
            <?php foreach($alumnos as $alumno): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($alumno['nombre']); ?></h3>
                    <p><strong>Edad:</strong> <?= htmlspecialchars($alumno['edad']); ?></p>
                    <p> <strong>Ciudad:</strong> <?= htmlspecialchars($alumno['ciudad']); ?></p>
                    <p><strong>Correo:</strong><?= htmlspecialchars($alumno['correo']); ?> </p>


                    <?php if($_SESSION['rol'] === 'admin'): ?>
                    <a href="form_alumno.php?id=<?= $alumno['id']; ?>">Editar</a>
                    <a href="index 1.php?delete=<?= $alumno['id']; ?>" onclick="return confirm('¿Estás seguro de eliminar este alumno?');">Eliminar</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <?php else: ?>
                <p>No hay alumnos registrados.</p>
            <?php endif; ?>

        </div>
    </div>
    
</body>
</html>


?>