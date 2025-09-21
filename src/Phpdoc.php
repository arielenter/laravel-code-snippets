<?php

/**
 * Part of the arielenter/laravel-code-snippets package.
 *
 * PHP version 8+
 *
 * @category  Snippets
 * @package   Arielenter/LaravelCodeSnippets
 * @author    Ariel Del Valle Lozano <arielmazatlan@gmail.com>
 * @copyright 2025 Ariel Del Valle Lozano
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU General Public 
 *            License (GPL) version 3
 * @link      https://github.com/arielenter/laravel-code-snippets
 */

namespace Arielenter\LaravelCodeSnippets;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Provides helpers to perform operations over a file’s phpdoc entries.
 */
class Phpdoc
{
    /**
     * Inserts or replaces the given phpdoc to its corresponding subject.
     *
     * @param array<string,string> $phpdocs The Subject and its phpdoc.
     *                                      ‘document’ key is reserved
     *                                      to the document, while ‘class’
     *                                      corresponds to the class, trait,
     *                                      abstract or interface declaration
     *                                      indistinctly. Any other key will
     *                                      correspond to methods. Methods
     *                                      names can be given in a snake 
     *                                      naming style.
     * @param string               $file    Path of the file where the phpdocs
     *                                      will be inserted.
     *
     * @return void
     */
    public static function insertIntoFile(array $phpdocs, string $file): void
    {
        $new = $original = File::get($file);

        foreach ($phpdocs as $key => $value) {
            $phpdoc = self::convertToOrValidatePhpdoc($key, $value);
            switch ($key) {
            case 'document':
                $new = self::insertDocumentPhpdoc($new, $file, $phpdoc);
                break;
            case 'class':
                $new = self::insertClassPhpdoc($new, $file, $phpdoc);
                break;
            default:
                $new = self::insertMethodPhpdoc($new, $file, $key, $phpdoc);
            }
        }

        self::putInFileIfDiferent($new, $original, $file);
    }

    protected static function convertToOrValidatePhpdoc(
        string $key, string $value
    ): string {
        if (preg_match('/^[^\n]+$/', $value)) {
            return "/**\n * " . wordwrap($value, 76, "\n * ") . "\n */";
        }
        return self::hasCorrectPhpdocFormat($key, $value);
    }

    protected static function hasCorrectPhpdocFormat(
        string $key, string $value
    ): string {
        if (preg_match('/^' . self::phpdocPattern() . '$/', $value)) {
            return $value;
        }
        
        throw new \Exception(
            self::phpdocErrorMsg(
                'invalid_phpdoc', [ 'key' => $key, 'value' => $value ]
            )
        );
    }

    protected static function phpdocPattern(): string
    {
        return "[ ]*" . preg_quote('/**', '/') . ".*\n([ ]*[\*].*\n)*[ ]*"
            . preg_quote('*/', '/') . "[ ]*";
    }

    protected static function phpdocErrorMsg(
        string $errorKey, array $replace
    ): string {
        return __(
            ServiceProvider::TRANSLATIONS . "::phpdoc.$errorKey", $replace
        );
    }
    
    protected static function insertDocumentPhpdoc(
        string $code, string $file, string $value
    ): string {
        self::validateFileContentStartsAsExpected($code, $file);
        
        $phpdocPattern = self::phpdocPattern();
        return preg_replace(
            "/^<\?php[ ]*\n([ ]*\n)*($phpdocPattern)*([ ]*\n)*/",
            "<?php\n\n$value\n\n", $code
        );
    }

    protected static function validateFileContentStartsAsExpected(
        string $code, string $file
    ): void {
        if (preg_match('/^<\?php[ ]*\n/', $code)) {
            return;
        }

        preg_match('/^.*/', $code, $matches);
        throw new \Exception(
            __(
                self::phpdocErrorMsg(
                    'file_content_does_not_starts_as_expected',
                    [ 'file' => $file, 'first_line' => $matches[0] ]
                )
            )
        );
    }

    protected static function insertClassPhpdoc(
        string $code, string $file, string $value
    ): string {
        $classType = self::classType($code, $file);
        $phpdocPattern = self::phpdocPattern();
        
        return preg_replace(
            "/^($phpdocPattern\n)?$classType/m",
            "$value\n$classType", $code
        );
    }

    protected static function classType(string $code, string $file): string
    {
        $result = preg_match(
            '/^(class|trait|interface|abstract)/m', $code, $matches
        );
        if ($result) {
            return $matches[1];
        }
        throw new \Exception(
            self::phpdocErrorMsg(
                'could_not_find_class_definition', [ 'file' => $file ]
            )
        );
    }

    protected static function insertMethodPhpdoc(
        string $code, string $file, string $key, string $value
    ): string {
        $method = Str::camel($key);
        $declaration = self::methodDeclaration($code, $file, $method);
        $phpdocPattern = self::phpdocPattern();
        
        return preg_replace(
            "/^($phpdocPattern\n)?.*$method/m", "$value\n$declaration", $code
        );
    }

    protected static function methodDeclaration(
        string $code, string $file, string $method
    ): string {
        $result = preg_match("/.*function $method/", $code, $matches);
        if ($result) {
            return $matches[0];
        }
        throw new \Exception(
            self::phpdocErrorMsg(
                'method_does_not_exist',
                [ 'file' => $file, 'method' => $method ]
            )
        );
    }

    protected static function putInFileIfDiferent(
        string $new, string $original, string $file
    ): void {
        if ($new == $original) {
            return;
        }
        File::put($file, $new);
    }
}
