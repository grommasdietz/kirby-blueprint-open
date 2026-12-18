<?php

namespace GrommasDietz\Open\Field;

use Kirby\Cms\App;
use Kirby\Form\Interface\ProvidesAcceptedFileBlueprints;
use Kirby\Reflection\Attributes\Prop;

/**
 * The `open` and `drawer` props of a field that links to pages or files
 *
 * `open: drawer` opens the models in a drawer of the Model Drawer plugin
 * instead of their view, `open: dialog` opens pages in a dialog of the
 * Model Dialog plugin. Without that plugin, and for every other value,
 * such as `area` from Kirby Blueprint Areas, the field keeps Kirby's
 * navigation.
 */
trait OpensModels
{
    /**
     * Where a page or file opens: `view` navigates to its view,
     * `drawer` opens the same view in a drawer and `dialog` opens
     * the fields of a page in a dialog
     */
    #[Prop]
    protected string $open = 'view';

    /**
     * Dialog options: whether it can `expand` to the whole page
     *
     * @var array<string, mixed>
     */
    #[Prop]
    protected array $dialog = [];

    /**
     * Drawer options: its `size` (`tiny`, `small`, `default`, `large`
     * or `huge`) and whether it can `expand` to the full view.
     * A string is a shorthand for the size. They also apply to
     * the drawer that the button of a dialog leads to.
     *
     * @var array<string, mixed>|string
     */
    #[Prop]
    protected array|string $drawer = [];

    /**
     * @return array{expand: bool}
     */
    public function dialog(): array
    {
        return [
            'expand' => ($this->dialog['expand'] ?? true) !== false,
        ];
    }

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
        return match (true) {
            $this->open === 'dialog' && static::hasPageDialogs() => 'dialog',
            $this->open === 'drawer' && static::hasModelDrawers() => 'drawer',
            default => 'view',
        };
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

    /**
     * Whether the Model Dialog plugin provides the dialogs,
     * which it does for pages, but not for files
     */
    protected static function hasPageDialogs(): bool
    {
        return
            is_subclass_of(static::class, ProvidesAcceptedFileBlueprints::class) === false &&
            App::plugin('grommasdietz/model-dialog') !== null;
    }
}
