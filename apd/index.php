<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portafolio</title>

    <!-- FUENTES PRO -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="extras/css/estilos.css">

    <!-- ICONOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'contenido/header.php'; ?>

<main class="contenido">
    <?php
    $seccion = $_GET['seccion'] ?? 'inicio';

    switch ($seccion) {
        case 'certificados':
            include 'contenido/certificados.php';
            break;
        case 'contacto':
            include 'contenido/contacto.php';
            break;
        case 'idioma':
            include 'contenido/idioma_habilidades.php';
            break;
        case 'experiencia':
            include 'contenido/experiencia.php';
            break;
        default:
            echo "
            <section class='about'>
        <h2>Sobre mi: </h2>
            <p>
                Soy un desarrollador de software con mayor afinidad por la programación y la resolución de problemas mediante lógica. 
                Me enfoco en construir soluciones eficientes, estructuradas y escalables, priorizando siempre la calidad del código 
                y el buen funcionamiento de los sistemas. Disfruto enfrentar desafíos técnicos, optimizar procesos y aprender 
                constantemente nuevas herramientas que me permitan mejorar como profesional. Mi objetivo es desarrollar software 
                sólido que aporte valor real y funcionamiento de manera confiable en distintos entornos informaticos.
            </p>
            </section>
            ";
    }
    ?>
</main>

<?php include 'contenido/footer.php'; ?>

<script src="extras/js/script.js"></script>
</body>
</html>