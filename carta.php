<?php
require 'scryfall.php';

if (isset($_GET['azar'])) {
    $carta = scryfall('/cards/random');
} elseif (preg_match('/^[0-9a-f-]{36}$/', $_GET['id'] ?? '')) {
    // Validamos que el id tenga formato de id de Scryfall antes de usarlo.
    $carta = scryfall('/cards/' . $_GET['id']);
} else {
    $carta = ['object' => 'error', 'details' => 'Falta el id de la carta.'];
}

// Las cartas de una sola cara tienen todo arriba de todo;
// las de doble cara lo tienen separado en "card_faces".
$caras = $carta['card_faces'] ?? [$carta];

$legalidad = [
    'legal' => 'Legal',
    'not_legal' => 'No legal',
    'banned' => 'Prohibida',
    'restricted' => 'Restringida',
];
$formatos = ['commander' => 'Commander', 'modern' => 'Modern', 'standard' => 'Standard', 'pauper' => 'Pauper'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($carta['name'] ?? 'Carta') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><a href="index.php">Buscador de cartas</a></h1>
        <p><a href="javascript:history.back()">← Volver</a> · <a href="carta.php?azar=1">Otra al azar</a></p>
    </header>

    <main>
        <?php if ($carta['object'] === 'error'): ?>
            <p class="mensaje"><?= e($carta['details']) ?></p>
        <?php else: ?>
            <div class="detalle">
                <img src="<?= e(imagen($carta, 'large')) ?>" alt="<?= e($carta['name']) ?>">

                <div class="datos">
                    <?php foreach ($caras as $cara): ?>
                        <h2><?= e($cara['name']) ?> <span class="coste"><?= e($cara['mana_cost'] ?? '') ?></span></h2>
                        <p class="tipo"><?= e($cara['type_line'] ?? '') ?></p>
                        <p class="texto"><?= nl2br(e($cara['oracle_text'] ?? '')) ?></p>
                        <?php if (isset($cara['power'])): ?>
                            <p><strong><?= e($cara['power']) ?>/<?= e($cara['toughness']) ?></strong></p>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <p>Edición: <?= e($carta['set_name']) ?> (<?= e(strtoupper($carta['set'])) ?>)</p>
                    <p>Precio: <?= $carta['prices']['usd'] ? 'USD ' . e($carta['prices']['usd']) : 'sin dato' ?></p>

                    <table>
                        <?php foreach ($formatos as $clave => $nombre): ?>
                            <?php $estado = $carta['legalities'][$clave] ?? 'not_legal'; ?>
                            <tr>
                                <td><?= $nombre ?></td>
                                <td class="<?= e($estado) ?>"><?= $legalidad[$estado] ?? e($estado) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                    <p><a href="<?= e($carta['scryfall_uri']) ?>" target="_blank" rel="noopener">Ver en Scryfall</a></p>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>Datos e imágenes de <a href="https://scryfall.com">Scryfall</a>. Proyecto escolar sin fines comerciales.</footer>
</body>
</html>
