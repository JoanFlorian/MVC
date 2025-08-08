<?php
require_once __DIR__ . '/../modelos/asignaciones.php';
require_once __DIR__ . '/../vistas/insertar.php';


class ControladorPersonas {
    public function ejecutar($conexion) {
        $modelo = new ModeloAsignaciones($conexion, "personas");
        if (isset($_POST['nombre'])) {
            $nombre = $_POST['nombre'];
            if ($nombre != '') {
                $modelo->agregar($nombre);
                echo "<p>Persona agregada correctamente.</p>";
            } else {
                echo "<p>Por favor ingresa un nombre.</p>";
            }
        }
        $vista = new VistaInsertar();
        $vista->mostrarFormulario("Persona");
    }
}

?>