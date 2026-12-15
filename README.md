# Buscador de cartas de Magic en PHP

Una página donde escribís el nombre de una carta y te la muestra con su imagen y su precio. Los datos salen de **Scryfall**, una página que te da la info de todas las cartas gratis.

## Cómo probarlo

1. Instalá **XAMPP** y prendé **Apache**.
2. Copiá esta carpeta adentro de `C:\xampp\htdocs`.
3. Abrí en el navegador: `http://localhost/scryfall-php-ejemplo`

## Qué hace cada archivo

- `index.php`: el buscador.
- `carta.php`: muestra una carta sola, con más detalle.
- `scryfall.php`: le pide los datos a Scryfall. Es el que tenés que copiar a tu proyecto.
- `style.css`: los colores y el diseño.

## Lo más importante

Para pedirle una carta a Scryfall, usás la función `scryfall()`:

```php
$carta = scryfall('/cards/named', ['fuzzy' => 'lightning bolt']);

echo $carta['name'];                 // el nombre
echo $carta['prices']['usd'];        // el precio en dólares
echo $carta['image_uris']['normal']; // el link a la imagen
```

## Si algo no anda

- **Página en blanco o error con `curl`:** abrí `C:\xampp\php\php.ini`, buscá la línea `;extension=curl`, borrale el `;` del principio y reiniciá Apache.
- **"No encontré cartas":** revisá que el nombre esté bien escrito, en inglés.
