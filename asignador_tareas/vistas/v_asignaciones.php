<?php
class VistaAsignaciones {
    public function mostrar($asignaciones) {
        echo "<h2>Asignaciones</h2>";
        if (empty($asignaciones)) {
            echo "<p>No hay asignaciones todavía.</p>";
        } else {
            echo "<ul>";
            foreach ($asignaciones as $a) {
                echo "<li>{$a['persona']} → {$a['tarea']}</li>";
            }
            echo "</ul>";
        }
    }
}
