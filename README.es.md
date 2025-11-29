[English](README.md)

# **Pequeños códigos Laravel**

Colección de ayudantes que no son suficientemente grandes o relevantes para
ameritar ser sus propios paquetes.

## rasgo CreateReadme

Provee ayudantes para crear archivos ‘README.md’.

### método createReadmeFromTemplate

```php
/**
 * Crea un archivo ‘README.md’ para un idioma determinado a partir de una
 * platilla.
 *
 * La función ‘trans’ o ‘__’ es utilizada para obtener el archivo
 * ‘leé-me’ resultante. Con esto en mente, el archivo plantilla debe
 * utilizar guarda-espacios en el estilo ‘:llave_a_remplazar’ mientras que
 * los valores de remplazo deben proporcionarse en un arreglo donde las llaves
 * son los guarda-espacios y los valores son el texto de remplazo.
 *
 * @param string               $template Ruta al archivo platilla.
 * @param string               $locale   Código ISO del idioma del cual se
 *                                       desea crear el archivo leé-me, para lo
 *                                       cual se usara el estilo
 *                                       ‘README.xx.md’ para nombrarlo, a
 *                                       menos que sea igual al idioma actual de
 *                                       la aplicación, en cuyo caso se nombra
 *                                       ‘README.md’.
 * @param ?int                 $wrap     Si un valor entero es usado en lugar de
 *                                       nulo, el texto dentro del archivo
 *                                       leé-me resultante sera ajustado
 *                                       utilizando dicho valor para establecer
 *                                       el ancho de cada linea.
 * @param array<string,string> $replace  Reemplazos que se usaran sobre los
 *                                       guarda-espacios contenidos en la
 *                                       plantilla.
 *
 * @return string El contenido generado para el archivo.
 */
```

### método getLocaleLinks

```php
/**
 * Produce un código ‘md’ que corresponde hiperenlaces apuntando a cada
 * archivo leé-me correspondiente a cada idioma.
 *
 * @param array<string,string> $availableLocales Código ISO como la llave y
 *                                               nombre como el valor de cada
 *                                               idioma disponible.
 * @param string               $exception        Opcional. Código ISO del
 *                                               idioma que se quiera omitir.
 * @param string               $separator        Opcional. Texto que separará
 *                                               cada hiperenlace. El valor
 *                                               predeterminado es ‘ | ’.
 *
 * @return string Hiperenlaces a cada archivo leé-me.
 */
```

## clase ComposerJson

Proporciona ayudantes para realizar operaciones sobre el archivo json de
composer.

### método editKey

```php
/**
 * Cambia el valor de llave que se proporcione. Si la llave no existe entonces
 * se agregará al archivo.
 *
 * @param string $key   Llave
 * @param string $value Valor
 *
 * @return void
 */
```

## rasgo TestAssertion

Creado para ser usado en pruebas de ‘phpunit’ de laravel, proporciona
métodos para probar afirmaciones.

### método assertClosureThrowsAsserionFail

```php
/**
 * Afirma que la clausura proporcionada dispara un error de tipo afirmación
 * fallida.
 *
 * @param Closure $closure Clausura que se probará.
 * @param ?string $failMsg Opcional. Si es proporcionado, se utiliza como el
 *                         mensaje error que se espera recibir de la afrimacion
 *                         fallida.
 *
 * @return void
 */
```

## Licencia

Licencia Pública General de GNU (GPL) version 3
