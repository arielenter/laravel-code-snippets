<?php

namespace Tests\Feature;

use Facades\Arielenter\LaravelCodeSnippets\ComposerJson;
use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelTestTranslations\TestTranslations;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ComposerJsonTest extends TestCase
{
    use TestTranslations;
    
    #[Test]
    public function package_description(): void
    {
        $description = $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . '::readme.description',
            locale: 'en'
        );
        ComposerJson::editKey('description', $description);
    }

}
