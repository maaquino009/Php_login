<?php
session_start();
if(isset($_GET['delete']) && $_SESSION['rol'] === 'admin'){
    $idToDelete = intval($_GET['delete']);
    $api_url = "http://localhost/php_intecap/Colegio/api_alumnos.php?id=" . $idToDelete;

    $options = [
        'http' => [
            'method' => 'DELETE',
        ],
    ];
    $context = stream_context_create($options);
    $response = file_get_contents($api_url, false, $context);

    // Redirigir de nuevo a la página principal después de eliminar
    header("Location: index 1.php");
    exit();
}

?>



<?php





include ('conexion.php');
// Configurar los encabezados HTTP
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
    $sql = "SELECT * FROM alumnos";
    $result = $conexion -> query($sql);
    $alumnos = array();
    // extraer la informacion de la tabla alumnos
    if($result -> num_rows >0)
        {
            // recorrer los resultados y almacenarlos en un array
        while($fila = $result -> fetch_assoc())
            {
            $alumnos[] = $fila;
        }
    }

    // convertir el array de alumnos a formato JSON

    $json= json_encode($alumnos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // darte le nombre al archivo
    file_put_contents('alumnos.json', $json);

}

//creacion de metodos de la api
switch($method)
{
    // manejar solicitud GET
    case 'GET':
        if(isset ($_GET['id']))

            {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM alumnos WHERE id= $id";
            $result = $conexion -> query($sql);
            // extraer la informacion de la tabla alumnos
            if($result -> num_rows >0)
                {
                $alumno = $result -> fetch_assoc();
                echo json_encode($alumno, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            else
                {
                echo json_encode (["error" => "alumnos no encontrado"]);
                
            }


        } 
        else {
            // extraer la informacion de la tabla alumnos
            $sql = "SELECT * FROM alumnos";
            $result = $conexion -> query($sql);
            $alumnos = array();
            if($result -> num_rows >0)
                {
                    // recorrer los resultados y almacenarlos en un array
                    
              while($fila = $result -> fetch_assoc())
                    {
                    $alumnos[] = $fila;
                }
            // convertir el array de alumnos a formato JSON
            echo json_encode($alumnos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
    }
        break;

    //metodo post crear un alumno
    case 'POST':
        // obtener los datos enviados en el cuerpo de la solicitud
        $data = json_decode(file_get_contents('php://input'), true);
        if (!isset($data['nombre'], $data['edad'], $data['ciudad'], $data['correo'], $data['idfamilia']))
        {

            echo json_encode (["error" => "faltan datos"]);
            break;
        }
        // sanitizar y asignar los datos a variables
        $nombre = $conexion -> real_escape_string($data['nombre']);
        $edad = intval($data['edad']);
        $ciudad = $conexion -> real_escape_string($data['ciudad']);
        $correo = $conexion -> real_escape_string($data['correo']);
        $idfamilia = intval($data['idfamilia']);
        // insertar el nuevo alumno en la base de datos
        $sql = "INSERT INTO alumnos (nombre, edad, ciudad, correo, idfamilia) VALUES ('$nombre', $edad, '$ciudad', '$correo', $idfamilia)";
        if($conexion -> query($sql))
        {
            // actualizar el archivo JSON
            actualizarJson($conexion);
            echo json_encode (["mensaje" => "alumno creado correctamente"]);
        }
        else
        {
            echo json_encode (["error" => "Error al crear el alumno: " . $conexion -> error]);
        }
        break;
        //metodo put para actualizar un alumno
    case 'PUT':
        // obtener los datos enviados en el cuerpo de la solicitud
        $data = json_decode(file_get_contents('php://input'), true);
        // verificar que se haya proporcionado el ID del alumno a actualizar
        $id = isset($data['id']) ? intval($data['id']): (isset($_GET['id']) ? intval ($_GET['id']):0);
        if($id <=0)
        {
            echo json_encode (["error" => "ID de alumno no proporcionado"]);
            break;
        }
        // construir la consulta de actualización dinámicamente
        $nombre = isset($data['nombre']) ? $conexion -> real_escape_string($data['nombre']): null;
        $edad = isset($data['edad']) ? intval($data['edad']): null;
        $ciudad = isset($data['ciudad']) ? $conexion -> real_escape_string($data['ciudad']): null;
        $correo = isset($data['correo']) ? $conexion -> real_escape_string($data['correo']): null;
        $idfamilia = isset($data['idfamilia']) ? intval($data['idfamilia']): null;
        $actualizar =[];
        if($nombre !== null) $actualizar[] = "nombre='$nombre'";
        if($edad !== null) $actualizar[] = "edad=$edad";
        if($ciudad !== null) $actualizar[] = "ciudad='$ciudad'";
        if($correo !== null) $actualizar[] = "correo='$correo'";
        if($idfamilia !== null) $actualizar[] = "idfamilia=$idfamilia";
        if(empty($actualizar))
        {
            echo json_encode (["error" => "No se proporcionaron datos para actualizar"]);
            break;
        }
        //insertar la consulta de actualizacion
        $sql = "UPDATE alumnos SET " . implode(", ", $actualizar) . " WHERE id=$id";
        // ejecutar la consulta de actualizacion
        if($conexion -> query ($sql))
        {
            // actualizar el archivo JSON
            actualizarJson($conexion);
            echo json_encode (["mensaje" => "alumno actualizado correctamente"]);
        }
        else
        {
            echo json_encode (["error" => "Error al actualizar el alumno: " . $conexion -> error]);
        }
        break;

        //metodo delete para eliminar un alumno
    case 'DELETE':
        // obtener el ID del alumno a eliminar
        if(!isset($_GET['id']))
        {
           echo json_encode (["error" => "ID de alumno no proporcionado"]);
            break;
        }
        // sanitizar el ID
        $id = intval($_GET['id']);
        // eliminar el alumno de la base de datos
        $sql = "DELETE FROM alumnos WHERE id=$id";
        if($conexion -> query($sql))
        {
            // actualizar el archivo JSON
            actualizarJson($conexion);
            echo json_encode (["mensaje" => "alumno eliminado correctamente"]);
        }
        else
        {
            echo json_encode (["error" => "Error al eliminar el alumno: " . $conexion -> error]);
        }

        break;

        default:
        echo json_encode (["error" => "Metodo no soportado"]);
        break;
        
        
        $conexion -> close();
        }


?>