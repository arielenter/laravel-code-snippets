<?php

/**
 * Part of the arielenter/laravel-code-snippets package.
 *
 * PHP version 8+
 *
 * @category  Snippets
 * @package   Arielenter/LaravelCodeSnippets
 * @author    Ariel Del Valle Lozano <arielmazatlan@gmail.com>
 * @copyright 2025 Ariel Del Valle Lozano
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU General Public 
 *            License (GPL) version 3
 * @link      https://github.com/arielenter/laravel-code-snippets
 */

namespace Arielenter\LaravelCodeSnippets;

use PHPUnit\Framework\AssertionFailedError;
use \Closure;

/**
 * Meant to be use on laravel’s phpunit TestCases to provide trait methods to
 * test assertions.
 */
trait TestAssertion
{
    /**
     * Asserts that the given closure triggers an asssertion fail error.
     *
     * @param Closure $closure Closure to be tested.
     * @param ?string $failMsg If provided, makes sure that the expected
     *                         resulting assertion fail error throws the
     *                         expected message.
     *
     * @return void
     */
    public function assertClosureThrowsAsserionFail(
        Closure $closure, ?string $failMsg = null
    ): void {
        try {
            $closure();
        } catch (AssertionFailedError $e) {
            $this->assertionFailErrorTriggered($failMsg, $e->getMessage());
            return;
        }

        $this->errorAssertionFailWasNotTriggered($failMsg);
    }

    protected function assertionFailErrorTriggered(
        ?string $failMsg, string $actual
    ): void {
        if (is_null($failMsg)) {
            $this->assertTrue(true);
            return;
        }
        $this->assertStringContainsString(
            $failMsg, $actual,
            $this->getTestAssertionFailTrans(
                'faliure_is_not_what_we_expected',
                [ 'fail_msg' => $failMsg, 'actual' => $actual ]
            )
        );
    }

    protected function getTestAssertionFailTrans(
        string $transKey, array $replace = []
    ): string {
        return __(
            ServiceProvider::TRANSLATIONS . "::test_assertion.$transKey",
            $replace
        );
    }

    protected function errorAssertionFailWasNotTriggered(?string $failMsg):void
    {
        if (is_null($failMsg)) {
            $this->fail(
                $this->getTestAssertionFailTrans(
                    'fail_to_trigger_assertion_failure'
                )
            );
        }

        $this->fail(
            $this->getTestAssertionFailTrans(
                'failure_not_triggered_expected_message_was',
                [ 'fail_msg' => $failMsg ]
            )
        );
    }
}
