<?php

namespace Tests\Feature;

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
    
    #[Test]
    public function create_readme_files(): void
    {
        foreach (array_keys(self::AVAILABLE_LOCALES) as $locale) {
            $replaces = $this->getAllPhpdocs($locale);
            $replaces[] = $this->getTrans('readme', $locale);
            $replaces[] = [
                'locale_links' => $this->getLocaleLinks(
                    self::AVAILABLE_LOCALES, $locale
                )
            ];
            $this->createReadmeFromTemplate(
                'resources/README.teamplate.md', $locale, ...$replaces
            );
        }
    }

    public function getAllPhpdocs(string $locale): array
    {
        $allPhpdocs = [];
        foreach (self::CLASSES as $class) {
            $snake = Str::snake($class);
            $classPhpdocs = $this->getTrans("phpdoc_entries.$snake", $locale);
            $classPhpdocs[$snake] = $classPhpdocs['class'];
            unset($classPhpdocs['class']);
            $allPhpdocs[] = $classPhpdocs;
        }

        return $allPhpdocs;
    }

    public function getTrans(string $transKey, string $locale): array
    {
        return $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . "::$transKey",
            locale: $locale
        );
    }
}
