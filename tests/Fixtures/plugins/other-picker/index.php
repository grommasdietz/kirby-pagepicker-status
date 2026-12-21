<?php

use Kirby\Cms\App;
use Kirby\Form\Field\PagePickerField;

/**
 * Another plugin that replaces the page picker before this plugin extends it,
 * as kirby-blueprint-open does with its `open` option
 */
class OtherPagePickerField extends PagePickerField
{
    protected string $open = 'view';
}

App::plugin('tests/other-picker', [
    'fields' => ['pagepicker' => OtherPagePickerField::class],
]);
