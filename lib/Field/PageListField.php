<?php

namespace GrommasDietz\Open\Field;

/**
 * The registered `pagelist` field with the `open` option. In drawer
 * mode, a new page opens in a drawer instead of its view.
 * Its parent is an alias, see `GrommasDietz\Open\Fields`.
 */
class PageListField extends PageListFieldParent
{
    use OpensModels;
    use CreatesInDrawer;
}
