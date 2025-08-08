<?php
require_once __DIR__ . '/../modelos/asignaciones.php';
require_once __DIR__ . '/../vistas/insertar.php';
class ControladorTareas {
    public function ejecutar($conexion) {
        $modelo = new ModeloAsignaciones($conexion, "tareas");
        if (isset($_POST['nombre'])) {
            $nombre = $_POST['nombre'];
            if ($nombre != '') {
                $modelo->agregar($nombre);
                echo "<p>Tarea agregada correctamente.</p>";
            } else {
                echo "<p>Por favor ingresa un nombre para la tarea.</p>";
            }
        }
        $vista = new VistaInsertar();
        $vista->mostrarFormulario("Tarea");
    }
}
