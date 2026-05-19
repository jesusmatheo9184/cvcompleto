<section class="about">
    <h2>Certificados</h2>

    <!-- SUBIR -->
    <form action="/APD/contenido/subir_certificado.php" method="POST" enctype="multipart/form-data" class="form-contacto">
        <input type="file" name="archivo" accept=".pdf, image/*" required>
        <button type="submit">Agregar certificado</button>
    </form>

    <!-- CERTIFICADOS -->
    <div class="certificados-grid">

        <?php
        $carpeta = "extras/certificados/";

        if (is_dir($carpeta)) {
            $archivos = scandir($carpeta);

            foreach ($archivos as $archivo) {
                if ($archivo != "." && $archivo != "..") {

                    $ruta = $carpeta . $archivo;
                    $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

                    echo "<div class='certificado-card'>";

                    if (in_array($extension, ['jpg','jpeg','png'])) {
                        echo "<img src='$ruta'>";
                    } elseif ($extension === 'pdf') {
                        echo "<iframe src='$ruta'></iframe>";
                    }

                    echo "<a href='$ruta' target='_blank'>$archivo</a>";

                    echo "</div>";
                }
            }
        }
        ?>

    </div>

   
    <div class="acciones-certificados">

        <!-- ELIMINAR -->
        <form action="/APD/contenido/eliminar_certificado.php" method="POST">
            <select name="archivo" required>
                <option value="">Seleccionar archivo para eliminar</option>
                <?php
                foreach ($archivos as $archivo) {
                    if ($archivo != "." && $archivo != "..") {
                        echo "<option value='$archivo'>$archivo</option>";
                    }
                }
                ?>
            </select>

            <button type="submit" class="btn-eliminar">Eliminar</button>
        </form>

        <!-- RENOMBRAR -->
        <form action="/APD/contenido/renombrar_certificado.php" method="POST">
            <select name="archivo_actual" required>
                <option value="">Seleccionar archivo para renombrar</option>
                <?php
                foreach ($archivos as $archivo) {
                    if ($archivo != "." && $archivo != "..") {
                        echo "<option value='$archivo'>$archivo</option>";
                    }
                }
                ?>
            </select>

            <input type="text" name="nuevo_nombre" placeholder="Nuevo nombre" required>

            <button type="submit" class="btn-renombrar">Renombrar</button>
        </form>

    </div>
</section>