<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $archivo = $_FILES['archivo'];
    $carpeta = "../extras/certificados/";

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $nombre = basename($archivo['name']);
    $ruta = $carpeta . $nombre;

    $tipo = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));

    if (in_array($tipo, ['pdf','jpg','jpeg','png'])) {

        if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
            header("Location: /APD/index.php?seccion=certificados");
            exit;
        } else {
            echo "Error al subir archivo";
        }

    } else {
        echo "Solo se permiten PDF o imágenes";
    }
}
?>