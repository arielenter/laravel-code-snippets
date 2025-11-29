<?php

namespace Tests\Unit;

use Arielenter\LaravelCodeSnippets\CreateReadme;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\ReadmeTestCase;

class CreateReadmeTest extends ReadmeTestCase
{
    use CreateReadme;
    
    #[Test]
    public function creates_a_readme_from_template_for_the_locale(): void
    {
        $locale = 'xx';
        $this->createReadmeFromTemplate(
            self::TEMPLATE_FILE, $locale, null, self::REPLACE_EXAMPLE
        );

        $this->assertFileContetIsWhatsExpected("README.$locale.md");
    }

    public function assertFileContetIsWhatsExpected(
        string $file, ?array $replace = null, ?int $wrap = null
    ): void
    {
        $replace ??= self::REPLACE_EXAMPLE;
        $content = __(self::TEMPLATE_CONTENT, $replace);
        (!is_null($wrap)) && $content = wordwrap($content, $wrap);
        $this->assertStringEqualsFile($file, $content);
    }

    #[Test]
    public function locale_same_as_current_will_create_readme_md(): void
    {
        $this->createReadmeFromTemplate(
            self::TEMPLATE_FILE, 'en', null, self::REPLACE_EXAMPLE
        );

        $this->assertFileContetIsWhatsExpected("README.md");
    }

    #[Test]
    public function replace_values_can_be_given_in_multiple_parts(): void
    {
        [ $title, $subtitle, $main ] = array_values(self::REPLACE_EXAMPLE);
        $this->createReadmeFromTemplate(
            self::TEMPLATE_FILE, 'en', null, compact('title'),
            compact('subtitle'), compact('main')
        );

        $this->assertFileContetIsWhatsExpected("README.md");
    }

    #[Test]
    public function if_content_remains_the_same_file_is_not_replaced(): void
    {
        $examples = [ 'en' => 'README.md', 'xx' => 'README.xx.md' ];
        
        foreach ($examples as $locale => $expectedReadme) {
            $this->createReadmeFromTemplate(
                self::TEMPLATE_FILE, $locale, null, self::REPLACE_EXAMPLE
            );
            $firstTimestamp = File::lastModified($expectedReadme);

            sleep(1);

            $this->createReadmeFromTemplate(
                self::TEMPLATE_FILE, $locale, null, self::REPLACE_EXAMPLE
            );
            $secondTimestamp = File::lastModified($expectedReadme);
            $this->assertEquals($firstTimestamp, $secondTimestamp);
        }
    }

    #[Test]
    public function a_wordwrap_width_can_be_given(): void
    {
        $replace = self::REPLACE_EXAMPLE;
        $replace['main'] = 'Very ' . str_repeat('long ', 40) . 'text';

        $examples = [ 'en' => 'README.md', 'xx' => 'README.xx.md' ];
        foreach ($examples as $locale => $expectedReadme) {
            foreach ([ null, 80 ] as $wrap) {
                $this->createReadmeFromTemplate(
                    self::TEMPLATE_FILE, $locale, $wrap, $replace
                );
                $this->assertFileContetIsWhatsExpected(
                    $expectedReadme, $replace, $wrap
                );
            }
        }
    }


    #[Test]
    public function get_locale_links_return_links_to_every_available_locale(
    ): void {
        $localeLinks = $this->getLocaleLinks($this->availableLocales);

        $expected = "[English](README.md) | [Español](README.es.md) | "
            . "[Português](README.pt.md)";
        $this->assertEquals($localeLinks, $expected);
    }

    #[Test]
    public function an_exception_locale_can_be_given_to_get_locale_links(
    ): void {
        $localeLinks = $this->getLocaleLinks($this->availableLocales, 'es');

        $expected = "[English](README.md) | [Português](README.pt.md)";
        $this->assertEquals($localeLinks, $expected);
    }

    #[Test]
    public function a_diferent_separator_can_be_given(): void
    {
        $localeLinks = $this->getLocaleLinks(
            $this->availableLocales, separator: ' '
        );

        $expected = "[English](README.md) [Español](README.es.md) "
            . "[Português](README.pt.md)";
        $this->assertEquals($localeLinks, $expected);     
    }

}
