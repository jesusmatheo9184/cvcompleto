<?php
// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar que todos los datos lleguen
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $cedula = $_POST['cedula'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';

    // Validar que no estén vacíos
    if (empty($nombre) || empty($email) || empty($cedula) || empty($telefono) || empty($mensaje)) {
        echo "error - Faltan datos";
        exit;
    }

    $linea = "Fecha: " . date('Y-m-d H:i:s') . " | Nombre: $nombre | Cédula: $cedula | Teléfono: $telefono | Email: $email | Mensaje: $mensaje" . PHP_EOL;

    // La ruta correcta según tu estructura
    // El archivo TXT se guardará en la misma carpeta "contenido"
    $archivo = __DIR__ . "/contactos_recibidos.txt";
    
    // Intentar guardar
    $resultado = file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);
    
    if ($resultado !== false) {
        echo "success";
    } else {
        // Intentar crear el archivo si no existe
        $crear = touch($archivo);
        if ($crear) {
            chmod($archivo, 0666);
            $resultado2 = file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);
            if ($resultado2 !== false) {
                echo "success";
            } else {
                echo "error - No se pudo crear el archivo en: " . $archivo;
            }
        } else {
            echo "error - No se pudo crear el archivo en: " . __DIR__;
        }
    }
} else {
    echo "error - Método no permitido";
}
?>