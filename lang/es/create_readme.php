<?php

$readmeFail = "Falla al intentar crear el archivo leé-me deseado.\n";
$localeTemplate = "\nIDIOMA: ‘:locale’\nARCHIVO PLANTILLA: ‘:template’";

return [
    'placeholder_is_missing' => "${readmeFail}Fallo al afirmar que el "
        . "contenido del archivo plantilla contiene al menos un "
        . "guarda-espacio para cada una de los valores de remplazo "
        . "proporcionados.\nLa siguiente llave de remplazo no tiene un "
        . "guarda-espacio adecuado correspondiente.\nLLAVE DE RESPANDO: "
        . "‘:replace_key’\nGUARDA-ESPACIOS ESPERADOS: ‘:placeholder_forms’"
        . $localeTemplate,
    
    'placeholders_remain' => "${readmeFail}No se proporciono un valor de "
        . "remplazo para uno o más guarda-espacios dentro de la plantilla.\n"
        . "GUARDA-ESPACIOS SIN REMPLAZO: ‘:placeholders_found’"
        . $localeTemplate
];
