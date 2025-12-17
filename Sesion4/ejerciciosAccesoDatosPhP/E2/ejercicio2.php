<?php
// EJERCICIO 2 - Árbol con tabulaciones normales (espacios)
// Empieza desde DAW_JHERLAN_SERVIDOR (3 niveles más arriba)

echo "<pre>";

// Subimos 3 niveles para llegar a la carpeta principal
// Mejor rutas absolutas
$raiz = realpath(__DIR__ . "/../../../..");

echo "DAW_JHERLAN_SERVIDOR\n";

function mostrarArbol($ruta, $nivel = 0)
{
    // Array con todo los archivos y carpetas dentro de la ruta
    $elementos = scandir($ruta);
    foreach ($elementos as $elemento) {
        // Ignoramos siempre . y .. / carpeta actual y carpeta padre
        // Para no entrar en bucle
        if ($elemento === "." || $elemento === "..") {
            continue;
        }
        // C:\DAW_JHERLAN_CHOQUE.barra invertida.archivo o carpeta
        $rutaCompleta = $ruta . '/' . $elemento;

        // Repite las veces que le digamos
        $tabulacion = str_repeat("  ", $nivel);

        echo $tabulacion . "##" . $elemento . "\n";

        // Si es carpeta → entramos más profundo
        if (is_dir($rutaCompleta)) {
            mostrarArbol($rutaCompleta, $nivel + 1);
            
        }
    }
}

// Empezamos desde la carpeta raíz con 1 tabulación
mostrarArbol($raiz);

echo "</pre>";
