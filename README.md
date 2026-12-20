# Kirby Blueprint Open

Open pages and files from blueprint fields in a drawer or a dialog in the [Kirby CMS](https://getkirby.com) Panel. The plugin adds the `open` option to `pagelist`, `filelist`, `pagepicker`, `filepicker`, the tags of tables and a `buttons` field.

## Requirements

- Kirby 6.0.1 or later in the Kirby 6 series
- PHP 8.3+
- [Kirby Model Drawer](https://github.com/grommasdietz/kirby-model-drawer) for `open: drawer`
- [Kirby Model Dialog](https://github.com/grommasdietz/kirby-model-dialog) for `open: dialog`

## Installation

```bash
composer require grommasdietz/kirby-blueprint-open
```

> [!TIP]
> For a manual install, download the **Source code (zip)** archive of a GitHub release and copy it to `site/plugins/kirby-blueprint-open`.

## Quickstart

Set `open` on a field:

```yaml
fields:
  notes:
    type: pagelist
    open: drawer
```

The pages of the list then open in a drawer, so editors stay where they came from. `open: dialog` opens the fields of a page in a dialog instead. Without the plugin for a drawer or dialog, the field keeps Kirby's navigation. See [usage](docs/usage/index.md) for sizes, buttons and tables.

### Documentation

- [Usage](docs/usage/index.md): The `open` option, the `buttons` field and the tags in tables
- [Architecture](docs/usage/architecture.md): How the plugin builds on Kirby

All guides, including [contributions](docs/contributions/index.md) and [maintenance](docs/maintenance/index.md), are listed in the [documentation](docs/index.md).

---

## Project information

- [Changelog](CHANGELOG.md)
- [Security policy and reporting](SECURITY.md)
- [Contributing](CONTRIBUTING.md)

---

## License

[MIT](LICENSE.md) © 2026 Grommas Dietz
