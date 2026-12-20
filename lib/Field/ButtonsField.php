<?php

namespace GrommasDietz\Open\Field;

use Kirby\Cms\App;
use Kirby\Form\Field\ButtonsField as NativeButtonsField;

/**
 * The native `buttons` field with the `open` option. In drawer mode,
 * a button that links to a page or file opens its drawer instead,
 * in dialog mode one that links to a page its dialog, through
 * Kirby's own `drawer` and `dialog` options of buttons.
 *
 * Each button can set `open` itself, e.g. `open: view` to keep its link.
 */
final class ButtonsField extends NativeButtonsField
{
    use OpensModels;

    /**
     * Panel paths that have a drawer: pages, page files and site files
     */
    private const string MODEL_PATH = '!^(pages/[^/]+(/files/[^/]+)?|site/files/[^/]+)$!';

    public function buttons(): array
    {
        $buttons = parent::buttons();
        $modes   = array_keys(array_filter([
            'dialog' => static::hasPageDialogs(),
            'drawer' => static::hasModelDrawers(),
        ]));

        foreach ($buttons as $index => $button) {
            $open = $button['open'] ?? $this->open;
            unset($buttons[$index]['open']);

            // buttons with their own dialog or drawer keep them
            if (
                in_array($open, $modes, true) === false ||
                empty($button['dialog']) === false ||
                empty($button['drawer']) === false
            ) {
                continue;
            }

            $path = static::drawerPath($button['link'] ?? null);

            // files have no dialog
            if ($path === null || ($open === 'dialog' && str_contains($path, '/files/') === true)) {
                continue;
            }

            $buttons[$index][$open]    = $path . ($open === 'dialog' ? '/edit' . $this->dialogQuery() : $this->drawerQuery());
            $buttons[$index]['link']   = null;
            $buttons[$index]['target'] = null;
        }

        return $buttons;
    }

    /**
     * Dialog options that differ from the defaults
     */
    protected function dialogQuery(): string
    {
        return $this->dialog()['expand'] === false ? '?expand=false' : '';
    }

    /**
     * Drawer options that differ from the defaults, e.g. `?size=huge`
     */
    protected function drawerQuery(): string
    {
        ['size' => $size, 'expand' => $expand] = $this->drawer();

        $query = http_build_query([
            'size'   => $size !== 'large' ? $size : null,
            'expand' => $expand === false ? 'false' : null,
        ]);

        return $query !== '' ? '?' . $query : '';
    }

    /**
     * Returns the Panel path of a link to a page or file view,
     * e.g. `pages/office+clients+acme` for the absolute or relative
     * Panel URL of the page, or `null` for every other link
     */
    public static function drawerPath(mixed $link): string|null
    {
        if (is_string($link) === false || $link === '') {
            return null;
        }

        $panel = rtrim(App::instance()->url('panel') ?? '', '/');

        if ($panel !== '' && str_starts_with($link, $panel . '/') === true) {
            $link = substr($link, strlen($panel));
        } elseif (preg_match('!^([a-z][a-z0-9+.-]*:|//)!i', $link) === 1) {
            // other sites and schemes such as mailto:
            return null;
        }

        $path = trim(preg_split('/[?#]/', $link)[0] ?? '', '/');

        return preg_match(self::MODEL_PATH, $path) === 1 ? $path : null;
    }
}
