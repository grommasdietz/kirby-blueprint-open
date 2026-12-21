<?php

namespace GrommasDietz\Open\Field;

use Kirby\Form\Field\PagePickerField as NativePagePickerField;

/**
 * The native `pagepicker` field with the `open` option
 *
 * Not final: other plugins extend the class that is registered for
 * `pagepicker`, such as kirby-pagepicker-status with its `status`.
 */
class PagePickerField extends NativePagePickerField
{
    use OpensModels;
}
