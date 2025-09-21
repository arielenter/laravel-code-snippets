<?php

namespace Tests;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;

class ReadmeTestCase extends TestCase
{
    public ?string $originalContent = null;
    public const string README_FILE = 'README.md';
    public const string TEMPLATE_FILE = 'tests/readme.template.md';
    public const string TEMPLATE_CONTENT = "# *:title*\n\n## :subtitle\n\n"
        . ":MAIN";
    public const array REPLACE_EXAMPLE = [
        'title' => 'First Title', 'subtitle' => 'Second Title',
        'main' => 'main content.'
    ];
    public array $availableLocales = [
        'en' => 'English', 'es' => 'Español', 'pt' => 'Português'
    ];

    public function setUp(): void
    {
        parent::setUp();

        $readmeFile = self::README_FILE;
        if (is_null($this->originalContent) && File::exists($readmeFile)) {
            $this->originalContent = File::get($readmeFile);
        }

        File::put(self::TEMPLATE_FILE, self::TEMPLATE_CONTENT);
    }

    public function tearDown(): void
    {
        parent::tearDown();
        if (!is_null($this->originalContent)) {
            File::put(self::README_FILE, $this->originalContent);
        } else {
            File::delete(self::README_FILE);
        }
        File::delete(self::TEMPLATE_FILE);
        File::delete('README.xx.md');
    }
}
