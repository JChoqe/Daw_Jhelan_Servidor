<?php

// Clase encargada de gestionar las conexiones a los datos
class Conectores
{
    // Configuración cargada desde config.php
    private array $config;

    // Constructor que carga la configuración
    public function __construct()
    {
        $this->config = require __DIR__ . "/config.php";
    }

    // Lee el CSV y devuelve su contenido como array asociativo
    public function getCsv(): array
    {
        // Ruta del archivo CSV
        $ruta = $this->config['csv_path'];

        // Separador del CSV
        $separador = $this->config['csv_separator'];

        // Array donde se guardarán los datos
        $resultado = [];

        // Si el archivo no existe, se devuelve vacío
        if (!file_exists($ruta)) {
            return $resultado;
        }

        // Se abre el archivo en modo lectura
        $f = fopen($ruta, 'r');

        // Se obtiene la cabecera del CSV
        $cabecera = fgetcsv($f, 0, $separador);

        // Se recorren las filas del CSV
        while (($fila = fgetcsv($f, 0, $separador)) !== false) {
            // Se combinan cabecera y fila en un array asociativo
            $resultado[] = array_combine($cabecera, $fila);
        }

        // Se cierra el archivo
        fclose($f);

        // Se devuelve el resultado final
        return $resultado;
    }
}
