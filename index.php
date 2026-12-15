<?php
require 'scryfall.php';

$busqueda = trim($_GET['q'] ?? '');
$cartas = [];
$mensaje = '';

if ($busqueda !== '') {
    $resultado = scryfall('/cards/search', ['q' => $busqueda]);

    if ($resultado['object'] === 'error') {
        $mensaje = ($resultado['code'] ?? '') === 'not_found'
            ? 'No encontré cartas con esa búsqueda.'
            : $resultado['details'];
    } else {
        // Scryfall devuelve hasta 175 cartas por página.
        $cartas = $resultado['data'];
        $mensaje = $resultado['total_cards'] . ' cartas encontradas';
        if ($resultado['has_more']) {
            $mensaje .= ' (mostrando las primeras ' . count($cartas) . ')';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de cartas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><a href="index.php">Buscador de cartas</a></h1>
        <form method="get" action="index.php">
            <input type="text" name="q" value="<?= e($busqueda) ?>" placeholder="Nombre o búsqueda de Scryfall" autofocus>
            <button type="submit">Buscar</button>
            <a class="boton" href="carta.php?azar=1">Carta al azar</a>
        </form>
        <p class="ayuda">
            Probá:
            <a href="?q=lightning+bolt">lightning bolt</a> ·
            <a href="?q=t%3Adragon+c%3Ar">t:dragon c:r</a> (dragones rojos) ·
            <a href="?q=is%3Acommander+id%3Awu">is:commander id:wu</a> (comandantes blanco-azules)
        </p>
    </header>

    <main>
        <?php if ($mensaje): ?>
            <p class="mensaje"><?= e($mensaje) ?></p>
        <?php endif; ?>

        <div class="grilla">
            <?php foreach ($cartas as $carta): ?>
                <a class="carta" href="carta.php?id=<?= e($carta['id']) ?>">
                    <?php if ($img = imagen($carta, 'normal')): ?>
                        <img src="<?= e($img) ?>" alt="<?= e($carta['name']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="sin-imagen"><?= e($carta['name']) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>Datos e imágenes de <a href="https://scryfall.com">Scryfall</a>. Proyecto escolar sin fines comerciales.</footer>
</body>
</html>
