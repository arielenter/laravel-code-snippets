<?php

return [
    'invalid_phpdoc'=> "A wrongly formatted phpdoc value was given. Please "
        . "make sure every phpdoc value either starts with ‘/**’, has ‘*’ at "
        . "the begging of every line and ends with ‘*/’, OR it’s a single "
        . "line description without any of it.\nKEY: ‘:key’\nVALUE GIVEN: "
        . "‘:value’",

    'file_content_does_not_starts_as_expected' => "The content of the file "
        . "given doesn’t start as it’s expected. Please make sure its content "
        . "starts with ‘<?php’ without anything else next to it.\nFILE: "
        . "‘:file’\nCURRENT FIRST LINE OF THE FILE: ‘:first_line’",

    'could_not_find_class_definition' => "Unable to find a line that starts "
        . "with any of the following key words to insert the given phpdoc for "
        . "it.\nEXPECTED KEY WORDS: class, trait, interface or abstract.\n"
        . "FILE: ‘:file’",

    'method_does_not_exist' => "One of the methods given to have their Phpdoc "
        . "inserted couldn’t be found in the file given.\nFILE: ‘:file’\n"
        . "METHOD NOT FOUND: ‘:method’"
];
