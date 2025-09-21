<?php

$readmeFail = "Fail to create the desired ‘readme’ file.\n";
$localeTemplate = "\nLOCALE: ‘:locale’\nTEMPLATE FILE: ‘:template’";

return [
    'placeholder_is_missing' => "${readmeFail}Fail to assert that the content "
        . "of the template file contains at least one placeholder for every "
        . "replace key given.\nThe following replace key doesn’t have a "
        . "suitable placeholder:\nREPLACE KEY: ‘:replace_key’\nEXPECTED "
        . "PLACEHOLDERS: ‘:placeholder_forms’$localeTemplate",
    
    'placeholders_remain' => "${readmeFail}A replace value was not provided "
        . "for one or more placeholders inside the template.\nPLACEHOLDERS "
        . "NOT REPLACED: ‘:placeholders_found’$localeTemplate"
];
