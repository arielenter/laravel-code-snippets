<?php

return [
    'document' => '/**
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
 */',
    
    'composer_json' => [
        'class' => 'Provides helpers to perform oparations over composer’s '
            . 'json file.',

        'edit_key' => '    /**
     * Changes the value of the given key. If the key doesn’t exist, it will be
     * added.
     *
     * @param string $key   Key
     * @param string $value Value
     *
     * @return void
     */'
    ],
    
    'create_readme' => [
        'class' => 'Provides helpers to create ‘README.md’ files.',

        'create_readme_from_template' => '    /**
     * A ‘README.md’ is created using a template file for the given language.
     *
     * @param string               $template Path to the template file.
     * @param string               $locale   ISO language code that the
     *                                       resulting readme file is made for,
     *                                       using ‘README.xx.md’ style to name
     *                                       it, unless it’s equal to the
     *                                       application’s current language, in
     *                                       which case ‘README.md’ name is
     *                                       used instead.
     * @param array<string,string> $replace  Replace values that will be used
     *                                       on the template’s placeholders.
     *
     * @return string Returns the content of the README.md file that was just
     *                created.
     */',
        
        'get_locale_links' => '    /**
     * Producess the ‘md’ code corresponding to hyper links for every readme
     * file of every given language.
     *
     * @param array<string,string> $availableLocales ISO code as key and name
     *                                               as value of every
     *                                               available language.
     * @param string               $exception        Optional. ISO code of the 
     *                                               language we might want to
     *                                               leave out.
     * @param string               $separator        Optional. Text that should 
     *                                               separate each link. By
     *                                               default it’s ‘ | ’.
     *
     * @return string Hyper links to every README file.
     */'
    ],

    'phpdoc' => [
        'class' => 'Provides helpers to perform operations over a file’s '
            . 'phpdoc entries.',

        'insert_into_file' => '    /**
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
     */'
    ],

    'test_assertion' => [
        'class' => 'Meant to be use on laravel’s phpunit TestCases to '
            . 'provide trait methods to test assertions.',

        'assert_closure_throws_asserion_fail' => '    /**
     * Asserts that the given closure triggers an asssertion fail error.
     *
     * @param Closure $closure Closure to be tested.
     * @param ?string $failMsg If provided, makes sure that the expected
     *                         resulting assertion fail error throws the
     *                         expected message.
     *
     * @return void
     */'
    ]
];
