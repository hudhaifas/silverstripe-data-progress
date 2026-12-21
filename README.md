## SilverStripe Data Progress

[![Latest Stable Version](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/v/stable)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress) [![Total Downloads](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/downloads)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress) [![Latest Unstable Version](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/v/unstable)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress) [![License](https://poser.pugx.org/hudhaifas/silverstripe-data-progress/license)](https://packagist.org/packages/hudhaifas/silverstripe-data-progress)

Show the progress of the data completion.

### Features
- Provide a progress status of the dataobject fields filled.

## Usage

### Requirements
- SilverStripe Framework 5.x
- SilverStripe CMS 5.x

### Installation
- Install the module through composer:
`$ composer require hudhaifas/silverstripe-data-progress`
- Run dev/build

### Missing-fields endpoint

Attach `ProgressControllerExtension` to any controller that should expose
progress questions. Configure the model on the controller, not in the request:

```yaml
MyProject\Control\RecordController:
  extensions:
    - ProgressControllerExtension
  progress_record_class: 'MyProject\Model\Record'
  progress_max_ids: 6 # Optional; must be positive
```

`GET missing?ids=42,18` under that controller's existing URL reads the first
`progress_max_ids` comma-separated entries (six by default); extra entries
are ignored. It returns `{"questions":[{"id":42,"field":"BirthDate"}]}`,
in input ID and configured field order. Only signed-in members can use it;
missing records and records the member cannot view or edit are omitted.
The endpoint uses the model's existing `progress_fields` and does not
read neighbours, save fields, or choose which question to show first.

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
