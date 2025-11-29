<?php

/**
 * Part of the arielenter/laravel-code-snippets package.
 *
 * PHP version 8+
 *
 * @category  Snippets
 * @package   Arielenter\Laravel\CodeS\nippets
 * @author    Ariel Del Valle Lozano <arielmazatlan@gmail.com>
 * @copyright 2025 Ariel Del Valle Lozano
 * @license   http://www.gnu.org/licenses/gpl-3.0.html GNU General Public
 *            License (GPL) version 3
 */

namespace Arielenter\LaravelCodeSnippets;

use Arielenter\LaravelTestTranslations\TestTranslations;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;

/** Provides helpers to create ‘README.md’ files. */
trait CreateReadme
{
    use TestTranslations;
    
    /**
     * A ‘README.md’ is created using a template file for the given
     * language.
     *
     * The function ‘trans’ or ‘__’ is used to get the resulting
     * ‘readme’ file. With this in mind, the template file must use
     * placeholders in the form of ‘:key_to_translate’ style, and the
     * replace values have to be given in an array where keys are the
     * placeholders and the values are the desired replace text.
     *
     * @param string               $template Path to the template file.
     * @param string               $locale   ISO language code that the
     *                                       resulting readme file is made for,
     *                                       using ‘README.xx.md’ style to
     *                                       name it, unless it’s equal to the
     *                                       application’s current language,
     *                                       in which case ‘README.md’ name
     *                                       is used instead.
     * @param ?int                 $wrap     If an integer is given instead of
     *                                       null, the text inside the resulting
     *                                       ‘readme’ file will be wrapped
     *                                       using this value as the width.
     * @param array<string,string> $replace  Replace values that will be used on
     *                                       the template’s placeholders.
     *
     * @return string The generated content for the file
     */
    public function createReadmeFromTemplate(
        string $template, string $locale, ?int $wrap = null, array ...$replace
    ): string {
        $templateContent = File::get($template);
        $collapsedReplace = Arr::collapse($replace);

        $this->validatePlaceholdersIfTestTransIsAvailable(
            $templateContent, $collapsedReplace, $locale, $template
        );
        
        $readmeContent = __($templateContent, $collapsedReplace);

        $readmeFile = ($locale == App::currentLocale()) ? 'README.md'
            : "README.$locale.md";

        $this->createOrUpdateReadmeFile($readmeFile, $readmeContent, $wrap);

        return $readmeContent;
    }
    /**
     * @param array<string,string> $replace
     */
    protected function validatePlaceholdersIfTestTransIsAvailable(
        string $content, array $replace, string $locale, string $template
    ): void {
        if (!method_exists($this, 'tryGetTrans')) {
            return;
        }
        
        $errorMsgReplace = [ 'locale' => $locale, 'template' => $template ];
        $keysPlcHldrsRmvd = $this
            ->assertAllReplaceKeysExistAndReturnDiscarted(
                $content, $replace, 
                message: $this->getCreateReadmeErrorTrans(
                    'placeholder_is_missing', $errorMsgReplace
                )
            );
        $this->assertTransLacksPlaceholders(
            $keysPlcHldrsRmvd,
            message: $this->getCreateReadmeErrorTrans(
                'placeholders_remain', $errorMsgReplace
            )
        );
    }
    
    /**
     * @param array<string,string> $replace
     */
    protected function getCreateReadmeErrorTrans(
        string $transKey, array $replace
    ): string {
        return __(
            ServiceProvider::TRANSLATIONS . "::create_readme.$transKey",
            $replace
        );
    }

    protected function createOrUpdateReadmeFile(
        string $file, string $content, ?int $wrap
    ): void {
        (!is_null($wrap)) && $content = wordwrap($content, $wrap);
        if (File::exists($file) and File::get($file) == $content) {
            return;
        }
        File::put($file, $content);
    }

    /**
     * Producess the ‘md’ code corresponding to hyper links for every readme
     * file of every given language.
     *
     * @param array<string,string> $availableLocales ISO code as key and name as
     *                                               value of every available
     *                                               language.
     * @param string               $exception        Optional. ISO code of the 
     *                                               language we might want to
     *                                               leave out.
     * @param string               $separator        Optional. Text that should
     *                                               separate each link. By
     *                                               default it’s ‘ | ’.
     *
     * @return string Hyper links to every README file.
     */
    public function getLocaleLinks(
        array $availableLocales, string $exception = '',
        string $separator = ' | '
    ): string {
        $localeLinks = [];
        foreach ($availableLocales as $locale => $name) {
            if ($locale == $exception) {
                continue;
            }
            $readmeFile = ($locale == App::currentLocale()) ? 'README.md'
                : "README.$locale.md";
            $localeLinks[] = "[$name]($readmeFile)";
        }

        return implode($separator, $localeLinks);
    }
}
