<?php

namespace Tests\Unit;

use Facades\Arielenter\LaravelCodeSnippets\ComposerJson;
use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ComposerJsonTest extends TestCase
{
    use TestTranslations;
    
    public ?string $originalContent = null;
    public const string COMPOSER_FILE = 'composer.json';
    public const array COMPOSER_CONTENT = [ 'description' => 'Original Value' ];
    
    public function setUp(): void
    {
        parent::setUp();
        $composerFile = self::COMPOSER_FILE;
        if (is_null($this->originalContent) && File::exists($composerFile)) {
            $this->originalContent = File::get($composerFile);
        }
        File::put(
            self::COMPOSER_FILE,
            json_encode(self::COMPOSER_CONTENT, JSON_PRETTY_PRINT)
        );
    }

    public function tearDown(): void
    {
        parent::tearDown();

        if (!is_null($this->originalContent)) {
            File::put(self::COMPOSER_FILE, $this->originalContent);
        } else {
            File::delete(self::COMPOSER_FILE);
        }
    }
    
    #[Test]
    public function key_is_edited_if_it_already_exists(): void
    {
        $key = array_key_first(self::COMPOSER_CONTENT);
        $value = 'New value';
        ComposerJson::editKey($key, $value);
        
        $this->assertStringEqualsFile(
            self::COMPOSER_FILE,
            json_encode([ $key => $value ], JSON_PRETTY_PRINT)
        );
    }

    #[Test]
    public function key_is_added_if_it_does_not_exist(): void
    {
        $key = 'new_key';
        $value = 'Some value';
        ComposerJson::editKey($key, $value);
        
        $composerContent = self::COMPOSER_CONTENT;
        $composerContent[$key] = $value;
        $this->assertStringEqualsFile(
            self::COMPOSER_FILE,
            json_encode($composerContent, JSON_PRETTY_PRINT)
        );
    }

    #[Test]
    public function file_is_not_touch_if_value_remains_the_same(): void
    {
        $firstTimestamp = File::lastModified(self::COMPOSER_FILE);

        sleep(1);

        $key = array_key_first(self::COMPOSER_CONTENT);
        $value = self::COMPOSER_CONTENT[$key];
        ComposerJson::editKey($key, $value);
        
        $secondTimestamp = File::lastModified(self::COMPOSER_FILE);
        $this->assertEquals($firstTimestamp, $secondTimestamp);
    }

    #[Test]
    public function fails_if_file_has_an_incorrect_json_format(): void
    {
        File::put(self::COMPOSER_FILE, 'Not a json content at all');
        $this->assertThrows(
            fn() => ComposerJson::editKey('this', 'Will fail.'),
            \Exception::class,
            $this->tryGetTrans(
                ServiceProvider::TRANSLATIONS . '::composer_json.'
                    . 'fail_decoding_composer_json'
            )            
        );
    }

    #[Test]
    public function spanish_locale(): void
    {
        App::currentLocale('es');
        $this->fails_if_file_has_an_incorrect_json_format();
    }
}
