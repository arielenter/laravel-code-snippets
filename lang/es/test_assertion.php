<?php

$failToTriggerAFailer = "No fue posible disparar un error de tipo afirmación "
    . "fallida al ejecutar la clausura proporcionada.";

$messageExpected = "No se recibió el error esperado.\nMENSAJE ESPERADO: "
    . "‘:fail_msg’";

return [
    'fail_to_trigger_assertion_failure' => $failToTriggerAFailer,

    'failure_not_triggered_expected_message_was' => $failToTriggerAFailer
        . "\n$messageExpected",

    'faliure_is_not_what_we_expected' => $messageExpected . "\nMENSAJE "
        . "RECIBIDO: ‘:actual’"
];
