<?php

include ('conexion.php');
// extraer la informacion de la tabla familia
$sql = "SELECT * FROM familia";
$result = $conexion -> query($sql);
$familia = array();

// Verificar si hay resultados
if($result -> num_rows >0)
    {

    while($fila = $result -> fetch_assoc())
        {
        $familia[] = $fila;
    }
}
// convertir el array de familia a formato JSON
$json= json_encode($familia, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// darte le nombre al archivo

file_put_contents('familia.json', $json);
echo "Archivo JSON creado correctamente.";
$conexion -> close();

?>