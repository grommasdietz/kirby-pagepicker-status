<?php

namespace GrommasDietz\PagePickerStatus;

use GrommasDietz\PagePickerStatus\Field\PagePickerField;
use Kirby\Form\Field;
use ReflectionClass;

/**
 * Adds the `status` option to the `pagepicker` field
 *
 * Kirby keeps one class per field type and other plugins replace this
 * one as well. Once all plugins are loaded, the class of this plugin
 * extends the registered one and so keeps what those plugins added.
 */
final class PagePicker
{
    private const string TYPE = 'pagepicker';

    public static function extend(): void
    {
        $registered = Field::$types[self::TYPE] ?? null;

        // a final class keeps the picker of Kirby
        if (
            $registered === null ||
            $registered === PagePickerField::class ||
            (new ReflectionClass($registered))->isFinal() === true
        ) {
            return;
        }

        // `PagePickerField` extends `PagePickerFieldParent`,
        // which only exists as this alias
        if (class_exists(PagePickerField::class . 'Parent', false) === false) {
            class_alias($registered, PagePickerField::class . 'Parent');
        }

        Field::$types[self::TYPE] = PagePickerField::class;
    }
}
