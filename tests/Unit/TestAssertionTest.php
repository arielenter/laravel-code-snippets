<?php

namespace Tests\Unit;

use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelCodeSnippets\TestAssertion;
use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Facades\App;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TestAssertionTest extends TestCase
{
    use TestAssertion;
    use TestTranslations;

    #[Test]
    public function an_assertion_failing_can_be_tested(): void
    {
        $this->assertClosureThrowsAsserionFail(fn() => $this->fail());
    }

    #[Test]
    public function assertion_fail_message_can_be_tested_as_well(): void
    {
        $failMsg = 'Fail message.';
        $this->assertClosureThrowsAsserionFail(
            fn() => $this->fail($failMsg), $failMsg
        );
    }

    #[Test]
    public function fails_if_closure_does_not_triggers_fail(): void
    {
        $this->assertClosureThrowsAsserionFail(
            fn() => $this->assertClosureThrowsAsserionFail(
                fn() => $this->assertTrue(true)
            ),
            $this->getErrorTrans('fail_to_trigger_assertion_failure')
        );

        $failMsg = 'Expected fail message.';
        $this->assertClosureThrowsAsserionFail(
            fn() => $this->assertClosureThrowsAsserionFail(
                fn() => $this->assertTrue(true), $failMsg
            ),
            $this->getErrorTrans(
                'failure_not_triggered_expected_message_was',
                [ 'fail_msg' => $failMsg ]
            )
        );
    }

    #[Test]
    public function fails_if_a_different_message_is_thrown_than_the_expected(
    ): void {
        $failMsg = 'Expected fail message.';
        $actual = 'A different fail message.';
        
        $this->assertClosureThrowsAsserionFail(
            fn() => $this->assertClosureThrowsAsserionFail(
                fn() => $this->fail($actual), $failMsg
            ),
            $this->getErrorTrans(
                'faliure_is_not_what_we_expected',
                [ 'fail_msg' => $failMsg, 'actual' => $actual ]
            )
        );
    }

    public function getErrorTrans(
        string $transKey, array $replace = []
    ): string {
        return $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . "::test_assertion.$transKey",
            $replace
        );
    }

    #[Test]
    public function spanish_error_translations(): void
    {
        App::currentLocale('es');
        $this->fails_if_closure_does_not_triggers_fail();
        $this->fails_if_a_different_message_is_thrown_than_the_expected();
    }

}
