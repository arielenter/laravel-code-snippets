<?php

namespace Tests\Feature;

use Arielenter\LaravelCodeSnippets\Phpdoc;
use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PhpdocTest extends TestCase
{
    use TestTranslations;
    
    #[Test]
    public function insert_phpdoc(): void
    {
        foreach (self::CLASSES as $class) {
            $phpdocs = $this->getTrans('phpdoc_entries.' . Str::snake($class));
            $phpdocs['document'] = $this->getTrans('phpdoc_entries.document');
            Phpdoc::insertIntoFile($phpdocs, "src/$class.php");
        }
    }

    public function getTrans(string $transKey): string|array
    {
        return $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . "::$transKey", locale: 'en'
        );
    }
}
