<?php
class VistaInsertar {
    public function mostrarFormulario($tipo) {
        echo "<h2>Agregar $tipo</h2>";
        echo "<form method='post'>";
        echo "<input type='text' name='nombre' placeholder='Nombre de $tipo' required>";
        echo "<button type='submit'>Guardar</button>";
        echo "</form>";
    }
}
?>