<?php

namespace Tests\Unit;

use Arielenter\LaravelCodeSnippets\CreateReadme;
use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelCodeSnippets\TestAssertion;
use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\ReadmeTestCase;

class TestTranslationTest extends ReadmeTestCase
{
    use TestTranslations;
    use CreateReadme;
    use TestAssertion;

    #[Test]
    public function passes_if_all_placeholders_are_accounted_for(): void
    {
        $this->createReadmeFromTemplate(
            self::TEMPLATE_FILE, 'en', null, self::REPLACE_EXAMPLE
        );        
    }

    #[Test]
    public function fails_if_a_placeholder_does_not_exist_for_replace_key(
    ): void {
        $surplusReplaceKey = 'surplus';
        $placeholderForms = ":$surplusReplaceKey, :"
            . Str::ucfirst($surplusReplaceKey) . ' and/or :'
            . Str::upper($surplusReplaceKey);
        $replace = self::REPLACE_EXAMPLE;
        $replace[$surplusReplaceKey] = 'surplus';
        $locale = 'en';
        $template = self::TEMPLATE_FILE;
        $this->assertClosureThrowsAsserionFail(
            fn() => $this->createReadmeFromTemplate(
                $template, $locale, null, $replace
            ),
            $this->getErrorMsg(
                'placeholder_is_missing', [
                    'replace_key' => $surplusReplaceKey,
                    'placeholder_forms' => $placeholderForms,
                    'locale' => $locale, 'template' => $template
                ]
            )
        );
    }

    public function getErrorMsg(string $transKey, array $replace): string
    {
        return $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . "::create_readme.$transKey",
            $replace
        );
    }

    #[Test]
    public function fails_if_a_replace_value_was_not_given_for_a_plchldr(): void
    {
        $locale = 'en';
        $template = self::TEMPLATE_FILE;
        $this->assertClosureThrowsAsserionFail(
            fn() => $this->createReadmeFromTemplate(
                $template, $locale, null, [ 'title' => 'First' ]
            ),
            $this->getErrorMsg(
                'placeholders_remain',
                [
                    'placeholders_found' => json_encode(
                        [ ':subtitle', ':MAIN' ]
                    ),
                    'locale' => $locale, 'template' => $template
                ]
            )
        );        
    }

    #[Test]
    public function locale_spanish(): void
    {
        App::currentLocale('es');
        $this->fails_if_a_placeholder_does_not_exist_for_replace_key();
        $this->fails_if_a_replace_value_was_not_given_for_a_plchldr();
    }
}
