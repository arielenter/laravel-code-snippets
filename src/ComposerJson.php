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

/**
 * Provides helpers to perform oparations over composer’s json file.
 */
class ComposerJson
{
    /**
     * Changes the value of the given key. If the key doesn’t exist, it will be
     * added.
     *
     * @param string $key   Key
     * @param string $value Value
     *
     * @return void
     */
    public static function editKey(string $key, string $value): void
    {
        $composerFile = 'composer.json';
        $jsonArray = json_decode(File::get($composerFile), true);
        if (is_null($jsonArray)) {
            throw new \Exception(
                __(
                    ServiceProvider::TRANSLATIONS . '::composer_json.'
                        . 'fail_decoding_composer_json'
                )
            );
        }
        
        if (array_key_exists($key, $jsonArray) && $value == $jsonArray[$key]) {
            return;
        }
        $jsonArray[$key] = $value;
        File::put($composerFile, json_encode($jsonArray, JSON_PRETTY_PRINT));
    }
}
