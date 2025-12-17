<?php
// Se incluye la clase de conexión a datos
require_once "conectores.php";
// Se crea el objeto conector
$conec = new Conectores();
// Se obtienen los juegos desde el CSV
$juegos = $conec->getCsv();
// Se agrupan los juegos por plataforma
$plataformas = [];
foreach ($juegos as $juego) {
    $plataformas[$juego['plataforma']][] = $juego;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Videojuegos por plataforma</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px }
        h2 { margin-top:40px; border-bottom:2px solid #333 }
        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:20px }
        .card { background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,.2) }
        .card img { width:100%; height:280px; object-fit:cover }
        .info { padding:10px; text-align:center }
    </style>
</head>
<body>
<h1>Listado de videojuegos</h1>
<?php foreach ($plataformas as $nombre => $lista): ?>
    <h2><?= htmlspecialchars($nombre) ?></h2>
    <div class="grid">
        <?php foreach ($lista as $juego): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($juego['portada']) ?>" alt="">
                <div class="info">
                    <strong><?= htmlspecialchars($juego['titulo']) ?></strong>
                    <div>Año: <?= $juego['anio'] ?></div>
                    <div>Metacritic: <?= $juego['metacritic'] ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

</body>
</html>
