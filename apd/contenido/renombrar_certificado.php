<?php
if (isset($_POST['archivo_actual']) && isset($_POST['nuevo_nombre'])) {

    $carpeta = "../extras/certificados/";

    $actual = $carpeta . $_POST['archivo_actual'];
    $extension = pathinfo($actual, PATHINFO_EXTENSION);

    $nuevo = $carpeta . $_POST['nuevo_nombre'] . "." . $extension;

    if (file_exists($actual)) {
        rename($actual, $nuevo);
    }
}

header("Location: /APD/index.php?seccion=certificados");
exit;
?>