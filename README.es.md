[English]('README.md')

# **Pequeños códigos Laravel**

Colección de ayudantes que no son suficientemente grandes o relevantes para ameritar ser sus propios paquetes.

## clase Phpdoc

Provee ayudantes para realizar operaciones sobre las entradas ‘phpdoc’ de un archivo.

### método insertIntoFile

```php
    /**
     * Inserta o remplaza la entradas ‘phpdoc’ que correspondan.
     *
     * @param array<string,string> $phpdocs La entrada ‘phpdoc’ y el sujeto al
     *                                      que corresponde. La llave
     *                                      ‘document’ esta reservada para el
     *                                      ‘phpdoc’ del documento, mientras 
     *                                      que ‘class’ corresponde a la clase,
     *                                      rasgo, abstracción o interfase
     *                                      indistintamente. El resto
     *                                      corresponderá a métodos. Es posible
     *                                      proveer los nombres de métodos en
     *                                      estilo serpiente.
     * @param string               $file    Ruta del archivo donde se insertará
     *                                      el ‘phpdoc’.
     *
     * @return void
     */
```

## rasgo CreateReadme

Provee ayudantes para crear archivos ‘README.md’.

### método createReadmeFromTemplate

```php
    /**
     * Crea un archivo ‘README.md’ para un idioma determinado a partir de una
     * platilla.
     *
     * @param string               $template Ruta al archivo platilla.
     * @param string               $locale   Código ISO del idioma del cual se
     *                                       desea crear el archivo leé-me,
     *                                       para lo cual se usara el estilo
     *                                       ‘README.xx.md’ para nombrarlo, a
     *                                       menos que sea igual al idioma
     *                                       actual de la aplicación, en cuyo
     *                                       caso se nombra ‘README.md’.
     * @param array<string,string> $replace  Reemplazos que se usaran sobre los
     *                                       guarda-espacios contenidos en la
     *                                       plantilla.
     *
     * @return string Regresa el contenido que se ha usado para crear el
     *                archivo leé-me.
     */
```

### método getLocaleLinks

```php
    /**
     * Produce un código ‘md’ que corresponde hiperenlaces apuntando a cada
     * archivo leé-me correspondiente a cada idioma.
     *
     * @param array<string,string> $availableLocales Código ISO como la llave y
     *                                               nombre como el valor de
     *                                               cada idioma disponible.
     * @param string               $exception        Opcional. Código ISO del
     *                                               idioma que se quiera
     *                                               omitir.
     * @param string               $separator        Opcional. Texto que
     *                                               separará cada hiperenlace.
     *                                               El valor predeterminado es
     *                                               ‘ | ’.
     *
     * @return string Hiperenlaces a cada archivo leé-me.
     */
```

## clase ComposerJson

Proporciona ayudantes para realizar operaciones sobre el archivo json de composer.

### método editKey

```php
    /**
     * Cambia el valor de llave que se proporcione. Si la llave no existe
     * entonces se agregará al archivo.
     *
     * @param string $key   Llave
     * @param string $value Valor
     *
     * @return void
     */
```

## rasgo TestAssertion

Creado para ser usado en pruebas de ‘phpunit’ de laravel, proporciona métodos para probar afirmaciones.

### método assertClosureThrowsAsserionFail

```php
    /**
     * Afirma que la clausura proporcionada dispara un error de tipo afirmación
     * fallida.
     *
     * @param Closure $closure Clausura que se probará.
     * @param ?string $failMsg Opcional. Si es proporcionado, se utiliza como
     *                         el mensaje error que se espera recibir de la
     *                         afrimacion fallida.
     *
     * @return void
     */
```

## Licencia

Licencia Pública General de GNU (GPL) version 3
