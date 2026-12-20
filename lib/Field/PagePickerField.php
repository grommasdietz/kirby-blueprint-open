<?php

namespace GrommasDietz\Open\Field;

use Kirby\Form\Field\PagePickerField as NativePagePickerField;

/**
 * The native `pagepicker` field with the `open` option
 */
final class PagePickerField extends NativePagePickerField
{
    use OpensModels;
}
