<?php

namespace Tests\Feature;

use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelPhpdocManagement\FilePhpdocManager;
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
        foreach (self::CLASSES as $clss) {
            $filePhpdocManager = new FilePhpdocManager("src/$clss.php");
            $trans = $this->tryGetTrans(
                ServiceProvider::TRANSLATIONS . '::phpdoc.' . Str::snake($clss),
                locale: 'en'
            );
            $phpdoc = $filePhpdocManager->translateKeys($trans);
            $filePhpdocManager->update($phpdoc);
        }
    }
}
