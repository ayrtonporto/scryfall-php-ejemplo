# Buscador de cartas con la API de Scryfall (PHP)

Ejemplo mínimo en PHP puro, sin frameworks ni base de datos: buscás cartas de Magic y ves su imagen, texto, precio y legalidad. Usa la [API de Scryfall](https://scryfall.com/docs/api), que es gratis y no pide clave.

## Archivos

| Archivo | Qué hace |
|---|---|
| `scryfall.php` | La función `scryfall()` que le hace los pedidos a la API, más dos ayudas (`imagen()` y `e()`). |
| `index.php` | El buscador: formulario y grilla de resultados. |
| `carta.php` | El detalle de una carta, o una carta al azar. |
| `style.css` | Los estilos. |

## Cómo correrlo

**Con XAMPP:** copiá la carpeta dentro de `htdocs`, prendé Apache y entrá a `http://localhost/scryfall-php-ejemplo/`.

**Con PHP instalado:** desde la carpeta del proyecto, ejecutá `php -S localhost:8000` y entrá a `http://localhost:8000`.

Hace falta la extensión **cURL** activada. En XAMPP suele venir activada; si no, en `php.ini` sacale el `;` a la línea `extension=curl` y reiniciá Apache.

## Cosas a tener en cuenta con Scryfall

- **Headers obligatorios:** todo pedido tiene que mandar `User-Agent` y `Accept`. Sin eso, la API lo rechaza. Ya está resuelto en `scryfall.php`.
- **No más de 10 pedidos por segundo.** Si recorrés una lista de cartas, poné `usleep(100000);` entre pedido y pedido.
- **Cartas de doble cara:** la imagen y el texto están dentro de `card_faces`, no arriba de todo. `imagen()` y `carta.php` ya lo contemplan.
- **Errores:** si algo falla, la API igual devuelve JSON, con `"object": "error"` y el motivo en `"details"`.

## Endpoints útiles

| Endpoint | Para qué |
|---|---|
| `/cards/search?q=...` | Buscar con la [sintaxis de Scryfall](https://scryfall.com/docs/syntax), por ejemplo `t:dragon c:r` o `is:commander id:wu`. |
| `/cards/named?fuzzy=...` | Traer una carta por nombre aproximado. |
| `/cards/{id}` | Traer una carta por su id. |
| `/cards/random` | Una carta al azar. |
| `/cards/autocomplete?q=...` | Sugerencias de nombres para un autocompletado. |

## Ideas para seguir

- **Analizador de mazos:** un `<textarea>` donde pegás una lista y te calcula el precio total, la curva de maná y los colores.
- **Mi colección:** guardar en MySQL qué cartas tenés (con su id de Scryfall) y mostrarlas con los datos de la API.
- **Caché:** guardar las respuestas en archivos o en la base durante 24 horas, para no pedir lo mismo muchas veces.
- **Paginación:** cuando la búsqueda trae `has_more: true`, la respuesta incluye `next_page` con la URL de la página siguiente.

Datos e imágenes de [Scryfall](https://scryfall.com). Magic: The Gathering es marca de Wizards of the Coast; este proyecto no está afiliado.
