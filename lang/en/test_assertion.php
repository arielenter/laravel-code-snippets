<?php

$failToTriggerAFailer = "Unable to trigger an assertion failure from the "
    . "closure given.";

$messageExpected = "The following message was expected to be recived from an "
    . "assertion fail.\nEXPECTED MESSAGE: ‘:fail_msg’";

return [
    'fail_to_trigger_assertion_failure' => $failToTriggerAFailer,

    'failure_not_triggered_expected_message_was' => $failToTriggerAFailer
        . "\n$messageExpected",

    'faliure_is_not_what_we_expected' => $messageExpected . "\nACTUAL MESSAGE "
        . "RECIEVED: ‘:actual’"
];
