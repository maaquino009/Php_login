<?php
//Conectarnos a la BD alumnos071025
include("conexion.php");
//Bloque -> Crear un alumno
if (isset($_POST['guardar']))
{
    $nombre=$_POST['nombre'];
    $edad=$_POST['edad'];
    $ciudad=$_POST['ciudad'];
    $correo=$_POST['correo'];
    $idfamilia=$_POST['idfamilia'];

    $sql="INSERT INTO alumnos(nombre,edad,ciudad,correo,idfamilia) VALUES ('$nombre','$edad','$ciudad','$correo','$idfamilia')";
    $conexion -> query($sql); 

    header("Location: crudalumno.php");
    exit;
}  
//Bloque -> Actualizar un alumno
if (isset($_POST['actualizar']))
{
    $id= $_POST['id'];
    $nombre=$_POST['nombre'];
    $edad=$_POST['edad'];
    $ciudad=$_POST['ciudad'];
    $correo=$_POST['correo'];
    $idfamilia=$_POST['idfamilia']; 

    $sql="UPDATE alumnos SET nombre='$nombre', edad='$edad',ciudad='$ciudad',correo='$correo',idfamilia='$idfamilia' WHERE id=$id";
    $conexion -> query($sql); 
    header("Location: crudalumno.php");
    exit;
}
//Bloque de eliminar un alumno
if (isset($_GET['eliminar']))
{
    $id= $_GET['eliminar'];
    $sql="DELETE FROM alumnos WHERE id=$id";

    $conexion -> query($sql); 
    header("Location: crudalumno.php");
    exit;
}

//Bloque de actualizar un alumno
if (isset($_GET['editar']))
{
    $id= $_GET['editar'];
    $editar = $conexion ->query("SELECT * FROM alumnos WHERE id=$id")->fetch_assoc();
}

//Consultas para mostrar los datos
$resultado=$conexion->query("SELECT * FROM alumnos");
$famlias1=$conexion->query("SELECT * FROM familia");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud Alumnos</title>
</head>
<body>
    <h2>Gestión de Alumnos</h2>
    <!-- Formulario para guardar / Actualizar -->
    <form method="post">
        <input type="hidden" name="id" value="<?=isset($editar)?$editar['id']:'' ?>"></input>     
        Nombre: <input type="text" name="nombre" value="<?=isset($editar)?$editar['nombre'] : ''?>" required></input>
        Edad: <input type="number" name="edad" value="<?=isset($editar)?$editar['edad'] : ''?>" required></input>
        Ciudad: <input type="text" name="ciudad" value="<?=isset($editar)?$editar['ciudad'] : ''?>" required></input>
        Correo: <input type="email" name="correo" value="<?=isset($editar)?$editar['correo'] : ''?>" required></input>
        Familia:
        <select name="idfamilia" required>
            <option value="">Seleccione</option>
            <?php
            //Cargar las familias en el select en cada option
             $familias=$conexion->query("select * from familia");   
             while ($f=$familias->fetch_assoc()):
            ?>
                <option value="<?= $f['idfamilia'] ?>"
                    <?=isset($editar) && $editar['idfamilia'] == $f['idfamilia'] ? 'selected' : '' ?>>
                    <?= $f['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select>
        <?php if (isset($editar)): ?>
            <input type="submit" name="actualizar" value="Actualizar">
            <a href="crudalumno.php">Cancelar</a>
        <?php else: ?>
            <input type="submit" name="guardar" value="Guardar">
        <?php endif; ?>
    </form>    
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Ciudad</th>
            <th>Correo</th>
            <th>familia</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $resultado ->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['edad'] ?></td>
                <td><?= $row['ciudad'] ?></td>
                <td><?= $row['correo'] ?></td>
                <td><?= $row['idfamilia'] ?></td>
                <td>
                    <a href="?editar=<?= $row['id'] ?>">Editar</a>
                    <a href="?eliminar=<?= $row['id']?>" onclick="return confirm('¿Eliminar alumno?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>    
</body>
</html>