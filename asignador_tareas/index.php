<?php
require_once "config.php";

$accion = $_GET['accion'] ?? '';
$db = new database();
$conexion = $db->conectar();

switch ($accion) {
    case 'personas':
        require_once "controladores/personas.php";
        $controlador = new ControladorPersonas();
        $controlador->ejecutar($conexion);
        break;

    case 'tareas':
        require_once "controladores/tareas.php";
        $controlador = new ControladorTareas();
        $controlador->ejecutar($conexion);
        break;

    case 'asociar':
        require_once "controladores/c_asignaciones.php";
        $controlador = new ControladorAsociar();
        $controlador->ejecutar($conexion);
        break;

    default:
        echo "<h1>Menú Principal</h1>";
        echo "<ul>";
        echo "<li><a href='?accion=personas'>Agregar Persona</a></li>";
        echo "<li><a href='?accion=tareas'>Agregar Tarea</a></li>";
        echo "<li><a href='?accion=asociar'>Asociar Persona a Tarea</a></li>";
        echo "</ul>";
}
?>