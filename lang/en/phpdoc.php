<?php

$name = 'Ariel Del Valle Lozano';
$file = [
    'Part of the arielenter/laravel-code-snippets package.', 'PHP version 8+',
    [
        [ '@category', 'Snippets' ],
        [ '@package', 'Arielenter\Laravel\CodeS\nippets' ],
        [ '@author', "$name <arielmazatlan@gmail.com>" ],
        [ '@copyright', "2025 $name" ],
        [
            '@license',
            'http://www.gnu.org/licenses/gpl-3.0.html GNU General Public '
            . 'License (GPL) version 3'
        ],
    ]
];

return [    
    'composer_json' => [
        'class' => 'Provides helpers to perform oparations over composer’s '
            . 'json file.',

        'file' => $file,

        'methods' => [
            'edit_key' => [
                'desc' => 'Changes the value of the given key. If the key '
                    . 'doesn’t exist, it will be added.',
                'params' => [
                    'key' => [ '@param', 'string', '$key', 'desc' => 'Key' ],
                    'value' => [
                        '@param', 'string', '$value', 'desc' => 'Value'
                    ]
                ],
                [ '@return', 'void' ]
            ]
        ]
    ],
    
    'create_readme' => [
        'trait' => 'Provides helpers to create ‘README.md’ files.',

        'file' => $file,

        'methods' => [
            'create_readme_from_template' => [
                'summ' => 'A ‘README.md’ is created using a template file for '
                    . 'the given language.',
                'desc' => 'The function ‘trans’ or ‘__’ is used to get the '
                    . 'resulting ‘readme’ file. With this in mind, the '
                    . 'template file must use placeholders in the form of '
                    . '‘:key_to_translate’ style, and the replace values have '
                    . 'to be given in an array where keys are the placeholders '
                    . 'and the values are the desired replace text.',
                'params' => [
                    'template' => [
                        '@param', 'string', '$template',
                        'desc' => 'Path to the template file.'
                    ],
                    'locale' => [
                        '@param', 'string', '$locale',
                        'desc' => 'ISO language code that the resulting readme '
                            . 'file is made for, using ‘README.xx.md’ style to '
                            . 'name it, unless it’s equal to the application’s '
                            . 'current language, in which case ‘README.md’ '
                            . 'name is used instead.'
                    ],
                    'wrap' => [
                        '@param', '?int', '$wrap',
                        'desc' => 'If an integer is given instead of null, the '
                            . 'text inside the resulting ‘readme’ file will be '
                            . 'wrapped using this value as the width.'
                    ],
                    'replace' => [
                        '@param', 'array<string,string>', '$replace',
                        'desc' => 'Replace values that will be used on the '
                        . 'template’s placeholders.'
                    ]
                ],
                'return' => [
                    '@return', 'string',
                    'desc' => 'The generated content for the file'
                ]
            ],

            'get_locale_links' => [
                'desc' => 'Producess the ‘md’ code corresponding to hyper '
                    . 'links for every readme file of every given language.',
                'params' => [
                    'locales' => [
                        '@param', 'array<string,string>', '$availableLocales',
                        'desc' => 'ISO code as key and name as value of every '
                        . 'available language.'
                    ],
                    'exception' => [
                        '@param', 'string', '$exception',
                        'desc' => 'Optional. ISO code of the  language we '
                        . 'might want to leave out.'
                    ],
                    'separator' => [
                        '@param', 'string', '$separator',
                        'desc' => 'Optional. Text that should separate each '
                        . 'link. By default it’s ‘ | ’.'
                    ]
                ],
                'return' => [
                    '@return', 'string', 'desc' => 'Hyper links to every '
                        . 'README file.'
                ]
            ]
        ]
    ],

    'test_assertion' => [
        'trait' => 'Meant to be use on laravel’s phpunit TestCases to provide '
            . 'trait methods to test assertions.',

        'file' => $file,

        'methods' => [
            'assert_closure_throws_asserion_fail' => [
                'desc' => 'Asserts that the given closure triggers an '
                    . 'asssertion fail error.',
                'params' => [
                    'closure' => [
                        '@param', 'Closure', '$closure',
                        'desc' => 'Closure to be tested.'
                    ],
                    'fail' => [
                        '@param', '?string', '$failMsg',
                        'desc' => 'If provided, makes sure that the expected '
                            . 'resulting assertion fail error throws the '
                            . 'expected message.'
                    ]
                ],
                [ '@return', 'void' ]
            ]
        ]
    ]
];
