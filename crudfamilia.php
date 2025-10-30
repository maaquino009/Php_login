<?php 
include("conexion.php");

//Creación -> guardar información en la tabla familia
if(isset($_POST['guardar']))
{
    $apellidos=$_POST['apellidos'];
    $direccion=$_POST['direccion'];
    $telefono=$_POST['telefono'];
    $correo=$_POST['correo'];
    $sql="INSERT INTO familia(apellidos,direccion,telefono,correo) VALUES ('$apellidos','$direccion','$telefono','$correo')";
    $conexion ->query($sql);

    header("Location: crudfamilia.php");
    exit;
}    
//Actualizar datos de la tabla familia
if(isset($_POST['actualizar']))
{
    $idfamilia = $_POST['idfamilia'];
    $apellidos=$_POST['apellidos'];
    $direccion=$_POST['direccion'];
    $telefono=$_POST['telefono'];
    $correo=$_POST['correo'];
    $sql="UPDATE familia SET apellidos='$apellidos', direccion='$direccion',telefono='$telefono',correo='$correo' WHERE idfamilia=$idfamilia";
    $conexion ->query($sql);
    header("Location: crudfamilia.php");
    exit;
}
//Eliminar un dato de la tabla familia
if(isset($_GET['eliminar']))
{
    $idfamlia = $_GET['eliminar'];
    $sql="DELETE FROM familia WHERE idfamilia=$idfamilia";
    $conexion ->query($sql);
    header("Location: crudfamilia.php");
    exit;
}
// Editar
$editar=null;
if(isset($_GET['editar']))
{
    $idfamilia= $_GET['editar'];
    $editar=$conexion->query("SELECT * FROM familia WHERE idfamilia=$idfamilia")->fetch_assoc();
   // $resultado_editar = $conexion->query("SELECT * FROM familia WHERE idfamilia=$idfamilia");
   // $editar = $resultado_editar->fetch_assoc();
}    

$resultado=$conexion->query("SELECT * FROM familia");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud Familia</title>
</head>
<body>
    <h2>Crud Tabla Familia</h2>
    <form method="post">
        <input type="hidden" name="idfamilia" value="<?=isset($editar) ? $editar['idfamilia'] : '' ?>">
        Apellidos: <input type="text" name="apellidos" value="<?=isset($editar) ? $editar['apellidos']: ''?>" required>
        Dirección: <input type="text" name="direccion" value="<?=isset($editar) ? $editar['direccion']: ''?>"required>
        Teléfono: <input type="text" name="telefono" value="<?=isset($editar) ? $editar['telefono']: ''?>" required>
        Correo: <input type="email" name="correo" value="<?=isset($editar) ? $editar['correo']: ''?>"  required>
        <?php if (isset($editar)): ?>
            <input type="submit" name="actualizar" value="Actualizar">
            <a href="crudfamilia.php">Cancelar</a>
        <?php else: ?>        
            <input type="submit" name="guardar" value="Guardar">
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>ID</th><th>Apellidos</th><th>Dirección</th><th>Teléfono</th><th>Correo</th><th>Acciones</th>
        </tr>
        <?php while($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $row['idfamilia'] ?></td>
                <td><?= $row['apellidos'] ?></td>
                <td><?= $row['direccion'] ?></td>
                <td><?= $row['telefono'] ?></td>
                <td><?= $row['correo'] ?></td>
                <td>
                    <a href="?editar=<?= $row['idfamilia'] ?>">Editar</a>
                    <a href="?eliminar=<?= $row['idfamilia'] ?>" onclick="return confirm('¿Desea eliminar la familia?'">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
    </table>
</body>
</html>