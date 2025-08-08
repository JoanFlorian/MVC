<?php
class VistaAsociar {
    public function mostrarFormulario($personas, $tareas) {
        echo "<h2>Asociar Persona a Tarea</h2>";
        echo "<form method='post'>";

        // Select para personas
        echo "<label>Persona:</label>";
        echo "<select name='persona'>";
        foreach ($personas as $p) {
            echo "<option value='{$p['id']}'>{$p['nombre']}</option>";
        }
        echo "</select><br><br>";

        // Select para tareas
        echo "<label>Tarea:</label>";
        echo "<select name='tarea'>";
        foreach ($tareas as $t) {
            echo "<option value='{$t['id']}'>{$t['nombre']}</option>";
        }
        echo "</select><br><br>";

        echo "<button type='submit'>Asociar</button>";
        echo "</form>";
    }
}
?>