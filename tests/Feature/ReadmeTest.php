<?php

namespace Tests\Feature;

use Arielenter\ArrayToPhpdoc\DocBlockCreator;
use Arielenter\LaravelCodeSnippets\CreateReadme;
use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReadmeTest extends TestCase
{
    use TestTranslations;
    use CreateReadme;

    public DocBlockCreator $docBlockCreator;

    public function setUp(): void
    {
        parent::setUp();
        $this->docBlockCreator ??= new DocBlockCreator;
    }
    
    #[Test]
    public function create_readme_files(): void
    {
        foreach (array_keys(self::AVAILABLE_LOCALES) as $locale) {
            $replaces = $this->getAllPhpdocs($locale);
            $replaces[] = $this->getClassDescriptions($locale);
            $replaces[] = $this->getTrans('readme', $locale);
            $replaces[] = [
                'locale_links' => $this->getLocaleLinks(
                    self::AVAILABLE_LOCALES, $locale
                )
            ];
            $this->createReadmeFromTemplate(
                'resources/README.teamplate.md', $locale, 80, ...$replaces
            );
        }
    }
    
    /**
     * @return array
     */
    public function getAllPhpdocs(string $locale): array
    {
        return array_map(
            fn($c) => $this->methodsDocBlock($c, $locale),
            self::CLASSES
        );
    }
    
    /**
     * @return array
     */
    public function methodsDocBlock(string $class, string $locale): array
    {
        $snake = Str::snake($class);
        $ms = $this->getTrans("phpdoc.$snake.methods", $locale);
        return array_map(fn($m) => $this->docBlockCreator->fromArray($m), $ms);
    }
    
    public function getTrans(string $transKey, string $locale): array
    {
        return $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . "::$transKey",
            locale: $locale
        );
    }

    public function getClassDescriptions(string $locale): array
    {
        return array_map('array_first', $this->getTrans('phpdoc', $locale));
    }
}
