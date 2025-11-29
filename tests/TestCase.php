<?php

namespace Tests;

use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelTestTranslations\ServiceProvider as TServiceProvider;
use Arielenter\LaravelPhpdocManagement\ServiceProvider as PServiceProvider;
use Illuminate\Support\Facades\App;
use Orchestra\Testbench\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    public const array CLASSES = [
        'ComposerJson', 'CreateReadme', 'TestAssertion'
    ];
    public const array AVAILABLE_LOCALES = [
        'en' => 'English', 'es' => 'Español'
    ];

    public function setUp(): void
    {
        parent::setUp();
        App::currentLocale('en');
    }
    
    protected function getPackageProviders($app): array
    {
        return [
            ServiceProvider::class, TServiceProvider::class,
            PServiceProvider::class
        ];
    }
}
