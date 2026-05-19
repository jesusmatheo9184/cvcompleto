<?php
if (isset($_POST['archivo'])) {

    $ruta = "../extras/certificados/" . $_POST['archivo'];

    if (file_exists($ruta)) {
        unlink($ruta);
    }
}

header("Location: /APD/index.php?seccion=certificados");
exit;
?>