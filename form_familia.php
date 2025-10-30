<?php

// url de la API de familias
$apiUrlFamilias = 'http://localhost/php_intecap/Colegio/api_familia.php';
// consumir api con metodo get
// obtener la lista de familias
$responseFamilia = file_get_contents($apiUrlFamilias);
// decodificar la respuesta JSON
$familias = json_decode($responseFamilia, true);

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo familias</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Catalogo Familias</h1>
    <div class="container">
    <a href="form_familia.php"> agregar familia </a>
    <div class="grid">           
        <?php if (!empty ($familias) && is_array ($familias)):?>
            <?php foreach ($familias as $familia): ?>
                <div class="card">

                    <h3><?= htmlspecialchars($familia['apellidos']); ?></h3>
                    <p><strong>Direccion:</strong> <?= htmlspecialchars($familia['direccion']); ?></p>
                    <p><strong>Telefono:</strong> <?= htmlspecialchars($familia['telefono']); ?></p>
                    <p><strong>Correo:</strong> <?= htmlspecialchars($familia['correo']); ?></p>
                    <a href= "form_familia.php?id=<?= $familia['idfamilia']; ?>">Editar</a>
                    <a href= "form_familia.php?delete=<?= $familia['idfamilia']; ?>" onclick="return confirm('¿Estás seguro de que deseas eliminar esta familia?');">Eliminar</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay familias registradas.</p>
        <?php endif; ?>
       </div>

    </div>
    
</body>
</html>