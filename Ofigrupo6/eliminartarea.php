<?php
session_start();
$conexion = mysqli_connect("localhost", "root", "", "bd_vicmac");
$id_tarea = isset($_GET['id_tarea']) ? intval($_GET['id_tarea']) : 0;
$clase_id = isset($_SESSION['clase_id']) ? intval($_SESSION['clase_id']) : 0;
if ($id_tarea > 0) {
    $consultaEliminarTarea = "DELETE FROM tarea WHERE idtarea=$id_tarea;";
    try {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $resultado = mysqli_query($conexion, $consultaEliminarTarea);
        header("Location: clase.php?id=$clase_id");
        exit();
    } catch (mysqli_sql_exception $e) {
        $msg = $e->getMessage();
        if (strpos($msg, 'foreign key') !== false || strpos($msg, 'constraint') !== false) {
            $_SESSION['modal_error_message'] = "No se puede eliminar la tarea porque tiene entregas asociadas. Elimina primero las entregas y luego podrás eliminar la tarea.";
        } else {
            $_SESSION['error_message'] = "Error al eliminar la tarea: " . $msg;
        }
        header("Location: clase.php?id=$clase_id");
        exit();
    }
} else {
    header("Location: clase.php?id=$clase_id");
    exit();
}
