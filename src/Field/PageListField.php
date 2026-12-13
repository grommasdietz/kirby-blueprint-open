<?php

namespace GrommasDietz\Open\Field;

use Kirby\Form\Field\PageListField as NativePageListField;

/**
 * The native `pagelist` field with the `open` option. In drawer mode,
 * a new page opens in a drawer instead of its view.
 */
final class PageListField extends NativePageListField
{
    use OpensModels;
    use CreatesInDrawer;
}
