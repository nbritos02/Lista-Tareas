<?php
require_once('./src/Tarea.php');
require_once('./src/TareaUrgente.php');
require_once('./src/Almacen.php');
require_once('./src/AlmacenJson.php');

$almacen = new AlmacenJson("tareas.json");
$tareas = $almacen->cargar();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de tareas</title>
</head>

<body>
    <h2>Tareas</h2>
    <ul>
        <?php
        foreach ($tareas as $tarea) {
            echo "<li> " . htmlspecialchars($tarea->getId() . " - " . $tarea->getTexto() . " (" . (($tarea->estaHecha()) ? "hecha" : "pendiente") . ")") . "</li>";
        }
        ?>
    </ul>
</body>

</html>