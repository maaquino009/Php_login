<?php
$apiUrl = 'http://localhost/php_intecap/Colegio/api_alumnos.php';

//si se envia un formulario post 

if ($_SERVER ['REQUEST_METHOD']== 'POST' ){
    // recopilar los datos del formulario
    $data = [
        "nombre" => $_POST['nombre'],
        "edad" => $_POST['edad'],
        "ciudad" => $_POST['ciudad'],
        "correo" => $_POST['correo'],
        "idfamilia" =>(int) $_POST['idfamilia']
    ];  

    $id = isset($_POST['id']) ? (int)$_POST['id']: 0;
    // determinar si es una creacion o actualizacion
    // si hay un id, es una actualizacion (PUT), si no, es una creacion (POST)
    $options = [
        'http' => [
            
            'header' => "Content-Type: application/json\r\n",
            'method' => $id > 0 ? 'PUT' : 'POST',
            'content' => json_encode($id > 0 ? array_merge($data, ['id' => $id]) : $data),
        ]
    ];

    $context = stream_context_create($options);
    // realizar la solicitud a la API
    $result = file_get_contents ("$apiUrl" . ($id > 0 ? "?id=$id" : ""), false, $context);
    // redirigir de vuelta a la pagina principal
    header ("Location: index 1.php");
    exit;

}

//si se solicita eliminar un alumno
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $options = [
        'http' => [
         'method' => 'DELETE'
        ]
    ];
    // crear el contexto de la solicitud
    $context = stream_context_create($options);
    // realizar la solicitud DELETE a la API
    file_get_contents ("$apiUrl?id=$id", false, $context);
    // redirigir de vuelta a la pagina principal
    header ("Location: index 1.php");
    exit;

}

//si se solicita editar un alumno
$alumno = null;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    // obtener los detalles del alumno desde la API
    $response = file_get_contents ("$apiUrl?id=$id");
    // decodificar la respuesta JSON
    $alumno = json_decode($response, true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$alumno ? "Editar Alumno" :"Agregar Alumno";?> </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?=$alumno ? "Editar Alumno":"Agregar Alumno";?></h2>
    <form method ="POST" class = "container">
        <?php if($alumno): ?>
         <input type="hidden" name="id" value="<?= $alumno['id']; ?>">
        <?php endif; ?>
        <label>Nombre:</label>
        <input type="text" name="nombre" required value="<?= $alumno['edad']??''; ?>"><br><br>
        <label>Edad:</label>
        <input type="number" name="edad" required value="<?= $alumno['edad']??''; ?>"><br><br>
        <label>Ciudad:</label>
        <input type="text" name="ciudad" required value="<?= $alumno['ciudad']??''; ?>"><br><br>
        <label>Correo:</label>
        <input type="email" name="correo" required value="<?= $alumno['correo']??''; ?>"><br><br>
        <label>ID Familia:</label>
        <input type="number" name="idfamilia" required value="<?= $alumno['idfamilia']??''; ?>"><br><br>
        
        <button type="submit"><?=$alumno ? "Actualizar":"Crear";?></button>
        <a href="index 1.php">Volver</a>
    </form>    
</body>
</html>