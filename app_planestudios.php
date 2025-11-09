<?php
session_start(); // Inicia o reanuda la sesión en el servidor, permite usar $_SESSION para guardar datos entre páginas

// Array multidimensional que organiza las materias por cuatrimestre
$planDeEstudios = [
    "primerCuatrimestre" => [],   // Cada clave representa un cuatrimestre y comienza vacío
    "segundoCuatrimestre" => [],
    "tercerCuatrimestre" => [],
    "cuartoCuatrimestre" => [],
    "quintoCuatrimestre" => [],
    "sextoCuatrimestre" => []
];

// Comprueba si la variable de sesión 'planDeEstudios' ya existe
if (!isset($_SESSION['planDeEstudios'])) {
    $_SESSION['planDeEstudios'] = $planDeEstudios; // Si no existe, la inicializa con el array vacío
}

// Verifica si se ha enviado el formulario (tanto cuatrimestre como materia)
if (isset($_POST['cuatrimestre']) && isset($_POST['materia'])) {
    $cuatrimestre = $_POST['cuatrimestre']; // Captura el cuatrimestre seleccionado del formulario
    $materia = trim($_POST['materia']);     // Captura la materia escrita, eliminando espacios al inicio y final

    if (!empty($materia)) { // Solo agrega la materia si no está vacía
        $_SESSION['planDeEstudios'][$cuatrimestre][] = $materia; // Agrega la materia al cuatrimestre correspondiente
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Define la codificación de caracteres para mostrar acentos correctamente -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Hace la página responsiva -->
    <title>Plan de Estudios Dinámico</title> <!-- Título de la página -->
    <link rel="stylesheet" href="../css/plan.css"> <!-- Enlace al archivo CSS externo para estilos -->
</head>

<body>
<div class="container">
    <h2>Agregar Materia al Cuatrimestre</h2>
    
    <!-- Formulario que envía los datos mediante POST -->
    <form method="POST">
        <label for="cuatrimestre">Selecciona un cuatrimestre:</label>
        <select name="cuatrimestre" id="cuatrimestre" required> <!-- Lista desplegable, obligatorio elegir un cuatrimestre -->
            <option value="">--Seleccionar--</option> <!-- Opción vacía por defecto -->
            <option value="primerCuatrimestre">Primer Cuatrimestre</option>
            <option value="segundoCuatrimestre">Segundo Cuatrimestre</option>
            <option value="tercerCuatrimestre">Tercer Cuatrimestre</option>
            <option value="cuartoCuatrimestre">Cuarto Cuatrimestre</option>
            <option value="quintoCuatrimestre">Quinto Cuatrimestre</option>
            <option value="sextoCuatrimestre">Sexto Cuatrimestre</option>
        </select>

        <label for="materia">Nueva materia:</label>
        <input type="text" name="materia" id="materia" placeholder="Escribe la materia..." required> <!-- Input obligatorio para la materia -->

        <button type="submit">Agregar Materia</button> <!-- Botón para enviar el formulario -->
    </form>

    <h2>Plan de Estudios Actual</h2>
    <?php
    // Recorre el array de sesión para mostrar todas las materias por cuatrimestre
    foreach ($_SESSION['planDeEstudios'] as $cuatrimestre => $materias) {
        // Muestra el nombre del cuatrimestre con la primera letra en mayúscula
        echo "<div class='materias'><strong>" . ucfirst($cuatrimestre) . ":</strong><br>";

        if (!empty($materias)) { // Verifica si hay materias en este cuatrimestre
            foreach ($materias as $materia) { // Recorre cada materia y la muestra en lista
                echo "- $materia <br>";
            }
        } else {
            echo "No hay materias registradas."; // Si no hay materias, muestra este mensaje
        }

        echo "</div>"; // Cierra el contenedor del cuatrimestre
    }
    ?>
</div>
</body>
</html>
