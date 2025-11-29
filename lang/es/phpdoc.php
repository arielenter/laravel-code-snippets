<?php

use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Illuminate\Support\Arr;

$a = Arr::dot(__(ServiceProvider::TRANSLATIONS . '::phpdoc', locale: 'en'));

$a['composer_json.class'] = 'Proporciona ayudantes para realizar operaciones '
    . 'sobre el archivo json de composer.';
$a['composer_json.methods.edit_key.desc'] = 'Cambia el valor de llave que se '
    . 'proporcione. Si la llave no existe entonces se agregará al archivo.';
$a['composer_json.methods.edit_key.params.key.desc'] = 'Llave';
$a['composer_json.methods.edit_key.params.value.desc'] = 'Valor';

$a['create_readme.trait'] = 'Provee ayudantes para crear archivos ‘README.md’.';
$methodOne = 'create_readme_from_template';
$a["create_readme.methods.$methodOne.summ"] = 'Crea un archivo ‘README.md’ '
    . 'para un idioma determinado a partir de una platilla.';
$a["create_readme.methods.$methodOne.desc"] = 'La función ‘trans’ o ‘__’ es '
    . 'utilizada para obtener el archivo ‘leé-me’ resultante. Con esto en '
    . 'mente, el archivo plantilla debe utilizar guarda-espacios en el estilo '
    . '‘:llave_a_remplazar’ mientras que los valores de remplazo deben '
    . 'proporcionarse en un arreglo donde las llaves son los guarda-espacios y '
    . 'los valores son el texto de remplazo.';
$a["create_readme.methods.$methodOne.params.template.desc"] = 'Ruta al archivo '
    . 'platilla.';
$a["create_readme.methods.$methodOne.params.locale.desc"] = 'Código ISO del '
    . 'idioma del cual se desea crear el archivo leé-me, para lo cual se usara '
    . 'el estilo ‘README.xx.md’ para nombrarlo, a menos que sea igual al '
    . 'idioma actual de la aplicación, en cuyo caso se nombra ‘README.md’.';
$a["create_readme.methods.$methodOne.params.wrap.desc"] = 'Si un valor entero '
    . 'es usado en lugar de nulo, el texto dentro del archivo leé-me '
    . 'resultante sera ajustado utilizando dicho valor para establecer el '
    . 'ancho de cada linea.';
$a["create_readme.methods.$methodOne.params.replace.desc"] = 'Reemplazos que '
    . 'se usaran sobre los guarda-espacios contenidos en la plantilla.';
$a["create_readme.methods.$methodOne.return.desc"] = 'El contenido generado '
    . 'para el archivo.';
$methodTwo = 'get_locale_links';
$a["create_readme.methods.$methodTwo.desc"] = 'Produce un código ‘md’ que '
    . 'corresponde hiperenlaces apuntando a cada archivo leé-me '
    . 'correspondiente a cada idioma.';
$a["create_readme.methods.$methodTwo.params.locales.desc"] = 'Código ISO como '
    . 'la llave y nombre como el valor de cada idioma disponible.';
$a["create_readme.methods.$methodTwo.params.exception.desc"] = 'Opcional. '
    . 'Código ISO del idioma que se quiera omitir.';
$a["create_readme.methods.$methodTwo.params.separator.desc"] = 'Opcional. '
    . 'Texto que separará cada hiperenlace. El valor predeterminado es ‘ | ’.';
$a["create_readme.methods.$methodTwo.return.desc"] = 'Hiperenlaces a cada '
    . 'archivo leé-me.';

$a['test_assertion.trait'] = 'Creado para ser usado en pruebas de ‘phpunit’ de '
    . 'laravel, proporciona métodos para probar afirmaciones.';
$method = 'methods.assert_closure_throws_asserion_fail';
$a["test_assertion.$method.desc"] = 'Afirma que la clausura proporcionada '
    . 'dispara un error de tipo afirmación fallida.';
$a["test_assertion.$method.params.closure.desc"] = 'Clausura que se probará.';
$a["test_assertion.$method.params.fail.desc"] = 'Opcional. Si es '
    . 'proporcionado, se utiliza como el mensaje error que se espera recibir '
    . 'de la afrimacion fallida.';

return Arr::undot($a);
