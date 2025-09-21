<?php

namespace Tests\Unit;

use Arielenter\LaravelCodeSnippets\Phpdoc;
use Arielenter\LaravelCodeSnippets\ServiceProvider;
use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PhpdocTest extends TestCase
{
    use TestTranslations;
    
    public string $file = 'tests/ExampleClass.php';
    public Collection $content;
    public string $examplePhpdoc = "/**\n * Example description\n */";
    public array $methodsPhpdocs = [
        'methodOne' => "    /**\n     * Method One.\n     */",
        'methodTwo' => "    /**\n     * Method Two.\n     */"
    ];

    public function setUp(): void
    {
        parent::setUp();
        $this->content ??= collect(
            [
                'start' => "<?php\n\n", 'namespace' => "namespace Tests;\n\n",
                'class' => "class ExampleClass\n{\n",
                'method_one' => "    public function methodOne(): void\n"
                    . "    {\n        return;\n    }\n\n",
                'method_two' => "    public function methodTwo(): void\n",
                'end' => "    {\n        return;\n    }\n}"
            ]
        );
        $this->writeToFile($this->content);
    }

    public function writeToFile(Collection $content): void
    {
        File::put($this->file, $content->join(''));
    }

    public function tearDown(): void
    {
        File::delete($this->file);
        parent::tearDown();
    }
    
    #[Test]
    public function phpdoc_for_the_document_can_be_inserted(): void
    {
        Phpdoc::insertIntoFile(
            [ 'document'=> $this->examplePhpdoc ], $this->file
        );
        $this->assertStringEqualsFile(
            $this->file, $this->getExpected(1, $this->examplePhpdoc . "\n\n")
        );
    }

    public function getExpected(int $position, string $insert): string
    {
        $expectedContent = $this->content->collect();
        $expectedContent->splice($position, 0, $insert);
        return $expectedContent->join('');
    }

    #[Test]
    public function insert_document_phpdoc_throws_if_it_starts_incorrectly(
    ): void {
        $this->writeToFile($this->content->except('start'));
        
        $this->assertThrows(
            fn() => Phpdoc::insertIntoFile(
                [ 'document'=> $this->examplePhpdoc ], $this->file
            ),
            \Exception::class,
            $this->getPhpdocErrorMsg(
                'file_content_does_not_starts_as_expected',
                [ 'file' => $this->file, 'first_line' => 'namespace Tests;' ]
            )
        );
    }

    public function getPhpdocErrorMsg(string $transKey, array $replace): string
    {
        return $this->tryGetTrans(
            ServiceProvider::TRANSLATIONS . "::phpdoc.$transKey", $replace
        );
    }

    #[Test]
    public function a_phpdoc_can_be_inserted_for_the_class(): void
    {
        Phpdoc::insertIntoFile([ 'class'=> $this->examplePhpdoc ], $this->file);
        $this->assertStringEqualsFile(
            $this->file, $this->getExpected(2, $this->examplePhpdoc . "\n")
        );
    }

    #[Test]
    public function class_can_be_abstract_trait_or_interface(): void
    {
        foreach (['abstract class', 'trait', 'interface'] as $type) {
            $content = $this->content->collect();
            $content->splice(2, 1, "$type ExampleType\n{\n");
            $this->writeToFile($content);
            
            Phpdoc::insertIntoFile(
                [ 'class'=> $this->examplePhpdoc ], $this->file
            );
            
            $content->splice(2, 0, $this->examplePhpdoc . "\n");
            $this->assertStringEqualsFile(
                $this->file, $content->join('')
            );
        }
    }

    #[Test]
    public function insert_class_phpdoc_throws_if_a_definition_does_not_exist(
    ): void {
        $this->writeToFile($this->content->except('class'));
        
        $this->assertThrows(
            fn() => Phpdoc::insertIntoFile(
                [ 'class'=> $this->examplePhpdoc ], $this->file
            ),
            \Exception::class,
            $this->getPhpdocErrorMsg(
                'could_not_find_class_definition', [ 'file' => $this->file ]
            )
        );
    }

    #[Test]
    public function phpdoc_for_methods_can_be_inserted(): void
    {
        Phpdoc::insertIntoFile($this->methodsPhpdocs, $this->file);

        $this->assertStringEqualsFile(
            $this->file, $this->getExpectedAfterMethodsPhpdocInsertion()
        );
    }

    public function getExpectedAfterMethodsPhpdocInsertion(): string
    {
        $expected = $this->content->collect();
        $expected->splice(3, 0, $this->methodsPhpdocs['methodOne'] . "\n");
        $expected->splice(5, 0, $this->methodsPhpdocs['methodTwo'] . "\n");
        
        return $expected->join('');
    }

    #[Test]
    public function snake_style_can_be_used_as_phpdoc_key_for_methods(): void
    {
        $phpdocs = [
            'method_one' => $this->methodsPhpdocs['methodOne'],
            'method_two' => $this->methodsPhpdocs['methodTwo']
        ];
        Phpdoc::insertIntoFile($phpdocs, $this->file);

        $this->assertStringEqualsFile(
            $this->file, $this->getExpectedAfterMethodsPhpdocInsertion()
        );
    }

    #[Test]
    public function method_phpdoc_insertion_throws_if_method_does_not_exist(
    ): void {
        $nonExistingMethod = 'methodThree';
        $this->assertThrows(
            fn() => Phpdoc::insertIntoFile(
                [ $nonExistingMethod => '/**\n * Non existing method.\n */' ],
                $this->file
            ),
            \Exception::class,
            $this->getPhpdocErrorMsg(
                'method_does_not_exist',
                [ 'file' => $this->file, 'method' => $nonExistingMethod ]
            )
        );
    }

    #[Test]
    public function thows_if_a_phpdoc_has_an_incorrect_format(): void
    {
        $invalidPhpdoc = "/*\n Incorrect phpdoc format\n */";
        foreach ([ 'document', 'class', 'methodOne' ] as $key) {
            $this->assertThrows(
                fn() => Phpdoc::insertIntoFile(
                    [ $key => $invalidPhpdoc ], $this->file
                ),
                \Exception::class,
                $this->getPhpdocErrorMsg(
                    'invalid_phpdoc',
                    [ 'key' => $key, 'value' => $invalidPhpdoc ]
                )
            );
        }
    }

    #[Test]
    public function single_line_strings_are_converted_to_phpdoc(): void
    {
        $singleLine = 'Example description.';
        $expectedPhpdoc = "/**\n * $singleLine\n */";
        $position = 1;
        foreach ([ 'document', 'class', 'methodOne' ] as $key) {
            $this->writeToFile($this->content);
            Phpdoc::insertIntoFile([ $key => $singleLine ], $this->file);
            $newLines = ($key == 'document') ? "\n\n" : "\n";
            $this->assertStringEqualsFile(
                $this->file,
                $this->getExpected($position, $expectedPhpdoc . $newLines)
            );
            $position++;
        }
    }

    #[Test]
    public function single_string_converted_to_phpdoc_are_wrapped(): void
    {
        $partOne = "This is a very long description and it should be wraped "
            . "very soon up to this";
        $partTwo = "point on. Meaning the text was wrapped correctly. Then if "
            . "I continue another";
        $partThree = "line break goes in this part.";
        $longString = "$partOne $partTwo $partThree";
        $expectedPhpdoc = "/**\n * $partOne\n * $partTwo\n * $partThree\n */";
        Phpdoc::insertIntoFile([ 'class' => $longString ], $this->file);
        $this->assertStringEqualsFile(
            $this->file, $this->getExpected(2, $expectedPhpdoc . "\n")
        );
    }

    #[Test]
    public function if_phpdoc_already_exist_it_is_replaced(): void
    {
        $phpdocs = $this->getExamplePhpdocs();
        Phpdoc::insertIntoFile($phpdocs, $this->file);
        $this->assertStringEqualsFile(
            $this->file, $this->getExpectedWithMultiplePhpdocs($phpdocs)
        );
        
        $replace = [
            'document' => "/**\n * Doc replaced.\n */",
            'class' => "/**\n * Class replaced.\n */",
            'methodOne' => "/**\n * methodOne replaced.\n */",
            'methodTwo' => "/**\n * methodTwo replaced.\n */"
        ];
        Phpdoc::insertIntoFile($replace, $this->file);
        $this->assertStringEqualsFile(
            $this->file, $this->getExpectedWithMultiplePhpdocs($replace)
        );
    }

    public function getExamplePhpdocs(): array
    {
        return array_merge(
            [
                'document' => $this->examplePhpdoc,
                'class' => "/**\n * Example Description for class.\n */"
            ],
            $this->methodsPhpdocs
        );
    }

    public function getExpectedWithMultiplePhpdocs(array $phpdocs): string
    {
        $position = 1;
        $expectedContent = $this->content->collect();
        foreach ($phpdocs as $key => $phpdoc) {
            $newLines = ($key == 'document') ? "\n\n" : "\n";
            $expectedContent->splice($position, 0, $phpdoc . $newLines);
            $position = $position + 2;
        }
        return $expectedContent->join('');
    }

    #[Test]
    public function if_content_remains_the_same_file_is_not_replaced(): void
    {
        $phpdocs = $this->getExamplePhpdocs();
        Phpdoc::insertIntoFile($phpdocs, $this->file);
        
        $firstTimestamp = File::lastModified($this->file);
        sleep(1);

        Phpdoc::insertIntoFile($phpdocs, $this->file);
        $secondTimestamp = File::lastModified($this->file);
        $this->assertEquals($firstTimestamp, $secondTimestamp);
    }

    #[Test]
    public function spanish_trans_keys(): void
    {
        App::currentLocale('es');
        $this->insert_document_phpdoc_throws_if_it_starts_incorrectly();
        $this->insert_class_phpdoc_throws_if_a_definition_does_not_exist();
        $this->method_phpdoc_insertion_throws_if_method_does_not_exist();
        $this->thows_if_a_phpdoc_has_an_incorrect_format();
    }
}
