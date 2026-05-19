<?php
echo "=== TEST DE GUARDADO ===<br><br>";

$archivo = __DIR__ . "/contactos_recibidos.txt";
echo "1. Ruta del archivo: " . $archivo . "<br>";

// Verificar si la carpeta tiene permisos
if (is_writable(__DIR__)) {
    echo "2.  La carpeta tiene permisos de escritura<br>";
} else {
    echo "2.  La carpeta NO tiene permisos de escritura<br>";
}

// Probar escritura
$test = "Test de escritura: " . date('Y-m-d H:i:s') . "\n";
$resultado = file_put_contents($archivo, $test, FILE_APPEND);

if ($resultado !== false) {
    echo "3. Se pudo escribir en el archivo<br>";
    
    // Leer el archivo
    if (file_exists($archivo)) {
        echo "4.  El archivo existe<br>";
        echo "5. Contenido actual:<br>";
        echo "<pre>";
        echo htmlspecialchars(file_get_contents($archivo));
        echo "</pre>";
    }
} else {
    echo "3.  No se pudo escribir en el archivo<br>";
}
?>