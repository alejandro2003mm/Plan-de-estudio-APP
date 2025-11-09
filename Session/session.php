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