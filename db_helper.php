<?php
/**
 * db_helper.php - Archivo de conexión a la base de datos y funciones auxiliares.
 * Maneja la conexión y proporciona funciones de consulta.
 */

// ######################################################################
// CONFIGURACIÓN DE CONEXIÓN - ¡Asegúrate que estos valores son correctos!
// ######################################################################
$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "municipio_db";   

// Crear conexión
$conexion = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión (solo si se ejecuta directamente)
if ($conexion->connect_error) {
    // Si la conexión falla, detenemos la ejecución y mostramos el error.
    die("Error de Conexión (" . $conexion->connect_errno . ") " . $conexion->connect_error);
}

// Establecer el conjunto de caracteres a UTF-8
$conexion->set_charset("utf8mb4");

// Opcional: Función para asegurar que $conexion es accesible si fuera necesario
// Aunque la inclusión directa la hace global, es buena práctica.
function obtener_conexion() {
    global $conexion;
    return $conexion;
}


// ######################################################################
// FUNCIONES AUXILIARES PARA CONSULTA DE DATOS
// ######################################################################

/**
 * Obtiene los requisitos de un trámite específico.
 * @param int $id_tramite El ID del trámite.
 * @param mysqli $conexion La conexión activa a la base de datos.
 * @return mysqli_result|bool Resultado de la consulta o false en caso de error.
 */
function obtener_requisitos($id_tramite, $conexion) {
    $sql = "SELECT 
                r.descripcion_requisito, r.es_original, r.obligatorio, 
                td.nombre_tipo
            FROM requisitos_tramites r
            LEFT JOIN tipos_documento td ON r.id_tipo_doc = td.id_tipo_doc
            WHERE r.id_tramite = ?";
            
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id_tramite);
        $stmt->execute();
        return $stmt->get_result();
    }
    return false;
}

/**
 * Obtiene los pasos ordenados de un trámite específico.
 * @param int $id_tramite El ID del trámite.
 * @param mysqli $conexion La conexión activa a la base de datos.
 * @return mysqli_result|bool Resultado de la consulta o false en caso de error.
 */
function obtener_pasos($id_tramite, $conexion) {
    $sql = "SELECT 
                descripcion_paso
            FROM pasos_tramite
            WHERE id_tramite = ?
            ORDER BY orden ASC";
            
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id_tramite);
        $stmt->execute();
        return $stmt->get_result();
    }
    return false;
}
?>