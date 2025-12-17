<?php
// 1. Crear/sobrescribir el archivo
file_put_contents("mi_archivo.txt", "Hola, mundo!");

$carpeta = getcwd();
$nombre = "mi_archivo.txt";

// 2. Mostrar tamaño y fecha de modificación
if (file_exists($nombre)) {
    $tamanio = filesize($nombre);
    $momento = filemtime($nombre);
    $fecha   = date("d/m/Y H:i:s", $momento);

    echo "El archivo $nombre ocupa $tamanio bytes<br>";
    echo "La última modificación fue el $fecha<br><br>";
}

// 3. Listar solo archivos .txt
echo "Archivos .txt en esta carpeta:<br>";
$lista = scandir($carpeta);

foreach ($lista as $fichero) {
    if ($fichero != "." && $fichero != ".." && is_file($fichero)) {
        if (strpos($fichero, ".txt") !== false) {
            echo "- $fichero<br>";
        }
    }
}
echo "<br>";

// 4. Crear carpeta mi_directorio (si no existe)
$dir_nue = "mi_directorio";
$rutaCompletaDir = $carpeta . '/' . $dir_nue;

if (!is_dir($rutaCompletaDir)) {
    mkdir($rutaCompletaDir);
    echo "Carpeta '$dir_nue' creada.<br>";
} else {
    echo "La carpeta '$dir_nue' ya existía.<br>";
}

// 5. Hacer copia con otro nombre
$origen = $carpeta . '/' . $nombre;
$copia  = $carpeta . '/mi_archivo_copia.txt';

if (file_exists($origen)) {
    copy($origen, $copia);
    echo "Copia creada: mi_archivo_copia.txt<br>";

    // 6. Mover el original a la carpeta
    $destino_final = $rutaCompletaDir . '/' . $nombre;
    rename($origen, $destino_final);
    echo "Archivo original movido a la carpeta mi_directorio<br>";
}

echo "<br>¡Ejercicio completado con éxito!";
?>