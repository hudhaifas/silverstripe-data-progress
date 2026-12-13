## SilverStripe Data Progress

[![Latest Stable Version](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/v/stable)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress) [![Total Downloads](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/downloads)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress) [![Latest Unstable Version](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/v/unstable)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress) [![License](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/license)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress)

Show the progress of the data completion.

### Features
- Provide a progress status of the dataobject fields filled.
- A form field for each empty field, for a card that asks the user to fill them.
- An accessible progress bar.

## Usage

List the fields to track, each with the form field that fills it:

```php
private static $progress_fields = [
    'Name' => TextField::class,
    'BirthDate' => DateField::class,
];
```

- `$ProgressBar` renders the bar; `$IsNotCompleted` is true while a field is left to ask.
- `getProgress()` gives `Done`, `Total`, `Percentage`, `Percent` (rounded), `Incomplete` and `IsCompleted`.
- `getImportantItems()` gives a form field for each empty field: the class given, or the field's default form field when it is listed by name alone. A has_one listed by name alone gets a dropdown of the related records that submits `{Name}ID`. A has_many or many_many relation has no single field to fill, so list it with a form field class; listed by name alone it throws a `LogicException`.

### Requirements
- SilverStripe Framework 6.x
- SilverStripe CMS 6.x

### Installation
- Install the module through composer:
`$ composer require hudhaifas/silverstripe-data-progress`
- Run dev/build

### License

    MIT License

    Copyright (c) 2018 Hudhaifa Shatnawi

    Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated 
    documentation files (the "Software"), to deal in the Software without restriction, including without 
    limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of 
    the Software, and to permit persons to whom the Software is furnished to do so, subject to the following
    conditions:

    The above copyright notice and this permission notice shall be included in all copies or substantial portions 
    of the Software.

    THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED 
    TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL 
    THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF 
    CONTRACT,  TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER 
    DEALINGS IN THE SOFTWARE.


   [github.com]: <http://github.com/hudhaifas/silverstripe-data-progress/issues>
