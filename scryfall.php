<?php
// Todo lo que habla con la API de Scryfall está en este archivo.
// Documentación oficial: https://scryfall.com/docs/api

const SCRYFALL_URL = 'https://api.scryfall.com';

/**
 * Hace un pedido GET a Scryfall y devuelve la respuesta como array.
 * Ejemplo: scryfall('/cards/search', ['q' => 't:dragon c:r'])
 */
function scryfall(string $ruta, array $parametros = []): array
{
    $url = SCRYFALL_URL . $ruta;
    if ($parametros) {
        $url .= '?' . http_build_query($parametros);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        // Scryfall rechaza los pedidos que no mandan estos dos headers.
        CURLOPT_HTTPHEADER => [
            'User-Agent: ProyectoEscuelaPHP/1.0',
            'Accept: application/json',
        ],
    ]);
    $respuesta = curl_exec($ch);

    if ($respuesta === false) {
        return ['object' => 'error', 'details' => 'No se pudo conectar con Scryfall: ' . curl_error($ch)];
    }

    // Si hay un error (carta inexistente, búsqueda mal escrita), Scryfall
    // igual devuelve JSON, con "object": "error" y un mensaje en "details".
    return json_decode($respuesta, true) ?? ['object' => 'error', 'details' => 'Respuesta inválida de Scryfall'];
}

/**
 * Devuelve la URL de la imagen de una carta.
 * Las cartas de doble cara no tienen "image_uris" arriba de todo:
 * la tienen dentro de cada cara, en "card_faces".
 * Tamaños: small, normal, large, art_crop.
 */
function imagen(array $carta, string $tamano = 'normal'): ?string
{
    return $carta['image_uris'][$tamano]
        ?? $carta['card_faces'][0]['image_uris'][$tamano]
        ?? null;
}

/** Escapa texto para mostrarlo en HTML sin riesgos. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}
