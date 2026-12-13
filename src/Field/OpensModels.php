<?php

namespace GrommasDietz\Open\Field;

use Kirby\Cms\App;
use Kirby\Reflection\Attributes\Prop;

/**
 * The `open` and `drawer` props of a field that links to pages or files
 *
 * `open: drawer` opens the models in a drawer of the Model Drawer plugin
 * instead of their view. Without that plugin, and for every other value,
 * such as `area` from Kirby Blueprint Areas, the field keeps Kirby's
 * navigation.
 */
trait OpensModels
{
    /**
     * Where a page or file opens: `view` navigates to its view,
     * `drawer` opens the same view in a drawer
     */
    #[Prop]
    protected string $open = 'view';

    /**
     * Drawer options: its `size` (`tiny`, `small`, `default`, `large`
     * or `huge`) and whether it can `expand` to the full view.
     * A string is a shorthand for the size.
     *
     * @var array<string, mixed>|string
     */
    #[Prop]
    protected array|string $drawer = [];

    /**
     * @return array{size: string, expand: bool}
     */
    public function drawer(): array
    {
        $drawer = is_string($this->drawer) ? ['size' => $this->drawer] : $this->drawer;
        $size   = $drawer['size'] ?? null;

        return [
            'size'   => in_array($size, ['tiny', 'small', 'default', 'large', 'huge'], true) ? $size : 'large',
            'expand' => ($drawer['expand'] ?? true) !== false,
        ];
    }

    public function open(): string
    {
        return $this->open === 'drawer' && static::hasModelDrawers() ? 'drawer' : 'view';
    }

    public function opensInDrawer(): bool
    {
        return $this->open() === 'drawer';
    }

    /**
     * Whether the Model Drawer plugin provides the drawers
     */
    protected static function hasModelDrawers(): bool
    {
        return App::plugin('grommasdietz/model-drawer') !== null;
    }
}
