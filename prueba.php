<?php
require_once('./src/Tarea.php');
require_once('./src/TareaUrgente.php');
require_once('./src/Almacen.php');
require_once('./src/AlmacenJson.php');

$tareas = [
    new Tarea(1, "Comprar pan", true),
    new TareaUrgente(2, "Pagar la luz", false)
];

$almacen = new AlmacenJson("./tareas.json");

$almacen->guardar($tareas);

$tareas = $almacen->cargar();

foreach ($tareas as $tarea) {
    echo $tarea->getId() . " - " . $tarea->getTexto() . " (" . (($tarea->estaHecha()) ? "hecha" : "pendiente") . ") " . PHP_EOL;
}

?>