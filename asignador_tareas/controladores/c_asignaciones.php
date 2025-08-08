<?php
require_once __DIR__ . "/../modelos/asignaciones.php";
require_once __DIR__ . "/../vistas/asociar.php";
require_once __DIR__ . "/../vistas/v_asignaciones.php";


class ControladorAsociar {
    public function ejecutar($conexion) {
        $modelo = new ModeloAsignaciones($conexion);
        $personas = $modelo->obtenerPersonas();
        $tareas = $modelo->obtenerTareas();

        if (isset($_POST['persona']) && isset($_POST['tarea'])) {
            $persona_id = $_POST['persona'];
            $tarea_id = $_POST['tarea'];

            $modelo->agregarAsignacion($persona_id, $tarea_id);

            echo "<p>Asignación creada correctamente.</p>";
        }
        $vistaForm = new VistaAsociar();
        $vistaForm->mostrarFormulario($personas, $tareas);
        $asignaciones = $modelo->obtenerAsignaciones();
        $vistaLista = new VistaAsignaciones();
        $vistaLista->mostrar($asignaciones);
    }
}
