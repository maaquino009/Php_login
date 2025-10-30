<?php

include ('conexion.php');

// extrar la informacion de la tabla alumnos

$sql = "SELECT * FROM alumnos";
$result = $conexion -> query($sql);
$alumnos = array();

if($result -> num_rows >0)
    {

    while($fila = $result -> fetch_assoc())
        {
        $alumnos[] = $fila;
    }
}

// convertir el array de alumnos a formato JSON

$json= json_encode($alumnos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);


// darte le nombre al archivo 

file_put_contents('alumnos.json', $json);

echo "Archivo JSON creado correctamente.";

$conexion -> close();



?>