<?php

return [
    'invalid_phpdoc'=> "Una de las entradas ‘phpdoc’ proporcionadas tiene un "
        . "formato incorrecto. Por favor aseguresé que todas las entradas "
        . "comienzan con ‘/**’, las linas posteriores comiencen con un ‘*’, y "
        . "se termine con ‘*/’; O por el contrario, utilize una cadena de "
        . "texto de una sola linea omitiendo lo ntes mensionado.\nLLAVE: "
        . "‘:key’\nVALOR ENTREGADO: ‘:value’",

    'file_content_does_not_starts_as_expected' => "El contenido del archivo "
        . "no empieza como es esperado. Porfavor asegurese de que el archivo "
        . "empieza con ‘<?php’ sin nada que lo preseda.\nARCHIVO: ‘:file’\n"
        . "PRIMERA LINEA DEL ARCHIVO ENCONTRADA: ‘:first_line’",

    'could_not_find_class_definition' => "No fue posible enontrar una linea "
        . "que empiece con alguna de las palabras claves para insertar la "
        . "entrada ‘phpdoc’ correspondiente.\nPALABRAS CLAVE BUSCADAS: class, "
        . "trait, interface o abstract.\nARCHIVO: ‘:file’",

    'method_does_not_exist' => "Uno de los metodos proporcionados para "
        . "insertar su entrada ‘phpdoc’ no pudo ser encontrado en el archivo "
        . "proporcionado.\nARCHIVO: ‘:file’\nMETODO NO ENCONTRADO: ‘:method’"
];
