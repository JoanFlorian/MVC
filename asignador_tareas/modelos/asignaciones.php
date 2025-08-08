<?php
class ModeloAsignaciones {
    private $conexion;
    private $tabla;

    public function __construct($conexion, $tabla = null) {
        $this->conexion = $conexion;
        $this->tabla = $tabla;
    }
    public function agregar($nombre) {
        $stmt = $this->conexion->prepare("INSERT INTO {$this->tabla} (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
    }

    public function obtenerPersonas() {
        $stmt = $this->conexion->prepare("SELECT * FROM personas");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerTareas() {
        $stmt = $this->conexion->prepare("SELECT * FROM tareas");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function agregarAsignacion($persona_id, $tarea_id) {
        $stmt = $this->conexion->prepare("INSERT INTO asignaciones (persona_id, tarea_id) VALUES (?, ?)");
        $stmt->execute([$persona_id, $tarea_id]);
    }

    public function obtenerAsignaciones() {
        $sql = "SELECT a.id, p.nombre AS persona, t.nombre AS tarea 
                FROM asignaciones a
                JOIN personas p ON a.persona_id = p.id
                JOIN tareas t ON a.tarea_id = t.id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>