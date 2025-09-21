[Español]('README.es.md')

# **Laravel Code Snippets**

Collection of little helpers neither big nor relevant enough to be their own packages.

## class Phpdoc

Provides helpers to perform operations over a file’s phpdoc entries.

### method insertIntoFile

```php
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
```

## trait CreateReadme

Provides helpers to create ‘README.md’ files.

### method createReadmeFromTemplate

```php
    /**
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
     */
```

### method getLocaleLinks

```php
    /**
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
     */
```

## class ComposerJson

Provides helpers to perform oparations over composer’s json file.

### method editKey

```php
    /**
     * Changes the value of the given key. If the key doesn’t exist, it will be
     * added.
     *
     * @param string $key   Key
     * @param string $value Value
     *
     * @return void
     */
```

## trait TestAssertion

Meant to be use on laravel’s phpunit TestCases to provide trait methods to test assertions.

### method assertClosureThrowsAsserionFail

```php
    /**
     * Asserts that the given closure triggers an asssertion fail error.
     *
     * @param Closure $closure Closure to be tested.
     * @param ?string $failMsg If provided, makes sure that the expected
     *                         resulting assertion fail error throws the
     *                         expected message.
     *
     * @return void
     */
```

## License

GNU General Public License (GPL) version 3
