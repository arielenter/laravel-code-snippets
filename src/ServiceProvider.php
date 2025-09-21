<?php

namespace Arielenter\LaravelCodeSnippets;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    public const string TRANSLATIONS = 'arielenter_laravel_code_snippets';
    
    public function boot()
    {
        $this->loadTranslationsFrom(__DIR__ . '/../lang', self::TRANSLATIONS);
    }
}
