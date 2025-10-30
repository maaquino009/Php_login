<?php

// incluir el archivo de conexion
include 'conexion.php';

//configurar el encabezado de la respuesta
header('Content-Type: application/json; charset=utf-8');
// Permitir solicitudes desde cualquier origen
header('Access-Control-Allow-Origin: *');
// Permitir métodos HTTP específicos
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
// Permitir encabezados específicos
header('Access-Control-Allow-Headers: Content-Type ');


// Obtener el método de la solicitud HTTP
$method = $_SERVER['REQUEST_METHOD'];
// funcion para actualizar el archio JSON
function actualizarJson($conexion)
{
    $sql = "SELECT * FROM familia";
    $result = $conexion -> query($sql);
    $familia = array();
    // extraer la informacion de la tabla familia
    if($result -> num_rows >0)
        {
            // recorrer los resultados y almacenarlos en un array
        while($fila = $result -> fetch_assoc())
            {
            $familia[] = $fila;
        }
    }

    // convertir el array de familia a formato JSON

    $json= json_encode($familia, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // darte le nombre al archivo
    file_put_contents('familia.json', $json);

};

//creacion de metodos de la api

switch($method)
{
    // manejar solicitud GET
    case 'GET':
        if(isset ($_GET['id']))

            {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM familia WHERE id= $id";
            $result = $conexion -> query($sql);
            // extraer la informacion de la tabla familia
            if($result -> num_rows >0)
                {
                $familiar = $result -> fetch_assoc();
                echo json_encode($familiar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            else
                {
                echo json_encode (["error" => "familiar no encontrado"]);
            }
        }
        else
        {
            $sql = "SELECT * FROM familia";
            $result = $conexion -> query($sql);
            $familia = array();
            // extraer la informacion de la tabla familia
            if($result -> num_rows >0)
                {
                    // recorrer los resultados y almacenarlos en un array
                while($fila = $result -> fetch_assoc())
                    {
                    $familia[] = $fila;
                }
            }
            echo json_encode($familia, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    // manejar solicitud POST
    case 'POST':
        // obtener los datos enviados en el cuerpo

        $data = json_decode(file_get_contents('php://input'), true);
        if(isset($data['apellido'], $data['direccion'], $data['telefono'], $data['correo']))
        {

            echo json_encode (["error" => "Faltan datos obligatorios"]);
            break;

        }

        //sanitizar y asignar los datos a variables
        $apellido = $conexion -> real_escape_string($data['apellido']);
        $direccion = $conexion -> real_escape_string($data['direccion']);
        $telefono = $conexion -> real_escape_string($data['telefono']);
        $correo = $conexion -> real_escape_string($data['correo']);
        // insertar el nuevo familiar en la base de datos
        $sql = "INSERT INTO familia (apellido, direccion, telefono, correo) VALUES ('$apellido', '$direccion', '$telefono', '$correo')";
        if($conexion -> query($sql) === TRUE)
            {
            // actualizar el archivo JSON
            actualizarJson($conexion);
            echo json_encode (["mensaje" => "Familiar creado correctamente", "id" => $conexion -> insert_id]);
        }
        else
            {
            echo json_encode (["error" => "Error al crear el familiar: " . $conexion -> error]);
        }
        break;

        //metodo put actualizar un familiar

    case 'PUT':
        // obtener los datos enviados en el cuerpo de la solicitud
        $data = json_decode(file_get_contents('php://input'), true);

        // verificar que se haya proporcionado el ID del familiar a actualizar
        $id = isset($data['id']) ? intval($data['id']): (isset($_GET['id']) ? intval ($_GET['id']):0);
        if($id <=0)
            {
            echo json_encode (["error" => "ID de familiar no proporcionado"]);
            break;
        }

        //  construir la consulta de actualización
        $apellido = isset($data['apellido']) ? $conexion -> real_escape_string($data['apellido']): null;
        $direccion = isset($data['direccion']) ? $conexion -> real_escape_string($data['direccion']): null;
        $telefono = isset($data['telefono']) ? $conexion -> real_escape_string($data['telefono']): null;
        $correo = isset($data['correo']) ? $conexion -> real_escape_string($data['correo']): null;
        $actualizar =[];
        if($apellido !== null) $actualizar[] = "apellido='$apellido'";
        if($direccion !== null) $actualizar[] = "direccion='$direccion'";
        if($telefono !== null) $actualizar[] = "telefono='$telefono'";
        if($correo !== null) $actualizar[] = "correo='$correo'";
        if(empty($actualizar))
            {
            echo json_encode (["error" => "No se proporcionaron datos para actualizar"]);
            break;
        }
        $sql = "UPDATE familia SET " . implode (', ', $actualizar) . " WHERE id=$id";
        // ejecutar la consulta de actualizacion
        if($conexion -> query ($sql) === TRUE)
            {
            // actualizar el archivo JSON
            actualizarJson($conexion);
            echo json_encode (["mensaje" => "Familiar actualizado correctamente"]);
        }
        else
            {
            echo json_encode (["error" => "Error al actualizar el familiar: " . $conexion -> error]);
        }
        break;

        //metodo delete
    case 'DELETE':
        // obtener el ID del familiar a eliminar
        if(!isset($_GET['id']))
            {
            echo json_encode (["error" => "ID de familiar no proporcionado"]);
            break;
        }   

        //limpiar ID
        $id = intval($_GET['id']);
        // eliminar el familiar de la base de datos
        $sql = "DELETE FROM familia WHERE id=$id";
        if($conexion -> query($sql) === TRUE)
            {
            // actualizar el archivo JSON
            actualizarJson($conexion);
            echo json_encode (["mensaje" => "Familiar eliminado correctamente"]);
        }
        else
            {
            echo json_encode (["error" => "Error al eliminar el familiar: " . $conexion -> error]);
        }   
        break;

        default:
        echo json_encode (["error" => "Método no soportado"]);
        break;

        $conexion -> close();

    }

?>