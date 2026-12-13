# Open

Adds the `open` option to the fields that link to pages and files: `pagelist`, `filelist`, `pagepicker`, `filepicker` and `buttons`. With `open: drawer`, a page or file opens in a drawer instead of its view, so editors stay where they came from.

The drawers come from [custom-model-drawer](../custom-model-drawer/README.md). Without it, `open: drawer` keeps Kirby's navigation.

## Classification

- Scope: `project-specific (custom)`
- Mode: `opt-in`

## Requirements

- Kirby 6.0.1 or later, below 7. Checked against Kirby 6.0.2
- custom-model-drawer for `open: drawer`

---

## Usage

The default keeps Kirby's navigation:

```yaml
clients:
  type: pagelist
```

Open pages in a drawer:

```yaml
clients:
  type: pagelist
  open: drawer
```

Set the drawer width with `tiny`, `small`, `default`, `large` or `huge`. The default is `large`:

```yaml
clients:
  type: pagelist
  open: drawer
  drawer: huge
```

`drawer: { size: huge }` is the long form of the same option.

A button in the drawer opens the full view. Hide it with `expand: false`:

```yaml
clients:
  type: pagelist
  open: drawer
  drawer:
    expand: false
```

| Value    | Effect                                                        |
| -------- | ------------------------------------------------------------- |
| `view`   | Pages and files open in their view. The default               |
| `drawer` | Pages and files open in a drawer, if custom-model-drawer runs |

Every other value counts as `view`, such as `area` from Kirby Blueprint Areas.

### Fields

| Field        | Opens in the drawer                                     |
| ------------ | ------------------------------------------------------- |
| `pagelist`   | Its pages, including a page created with the Add button |
| `filelist`   | Its files                                               |
| `pagepicker` | The selected pages                                      |
| `filepicker` | The selected files                                      |
| `buttons`    | Buttons whose `link` is the Panel URL of a page or file |

Legacy blueprints work as well. Kirby turns the `pages` and `files` sections into `pagelist` and `filelist` fields, and the `pages` and `files` fields into `pagepicker` and `filepicker`, before it creates the field. The plugin therefore only replaces the Kirby 6 field types.

A button opens its drawer through Kirby's own `drawer` option. A button can set `open` itself, and one with its own `dialog` or `drawer` keeps it:

```yaml
client:
  type: buttons
  open: drawer
  buttons:
    - text: "{{ page.client.toPage.title }}"
      icon: users
      link: "{{ page.client.toPage.panel.url }}"
    - text: Website
      icon: globe
      link: "{{ page.client.toPage.website }}"
    - text: Invoices
      link: "{{ page.parent.panel.url }}"
      open: view
```

The website button keeps its link, as it does not point to a page or file view.

### In Blueprint Areas

[Kirby Blueprint Areas](https://github.com/grommasdietz/kirby-blueprint-areas) passes the `open` value of an area to these fields when they set none. `open: drawer` on the area therefore opens the pages of all its lists, pickers and buttons in drawers:

```yaml
# site/blueprints/areas/office.yml
query: site.find("office")
open: drawer
```

The area routes the create dialog of its fields, so creating a page works as in a page view. Neither plugin needs the other.

---

## Behavior

### Opening

- In `list`, `cardlets` and `cards` layouts, a click on the entry opens it. Status buttons, selection, sorting and the options dropdown keep their native behavior
- In `table` layout, the title link opens the entry. So does an `html` column that links to the page, e.g. `{< page.title.toLink(page.panel.url) >}`
- Links to pages or files that are not entries of the field keep their native behavior
- Clicks with a modifier key, such as Cmd or Ctrl, follow the link as usual, e.g. into a new tab

### Creating pages

The `pagelist` field keeps Kirby's create dialog with its fields and validation. After the page is created, the field opens it in the drawer instead of redirecting to its view. The dialog also opens when the blueprint has no create fields, where Kirby would otherwise create the page right away and redirect.

---

## How it works

### PHP

- `Field\OpensModels` adds the `open` and `drawer` props. `open()` returns `drawer` only if custom-model-drawer is installed
- `Field\PageListField`, `Field\FileListField`, `Field\PagePickerField` and `Field\FilePickerField` replace the native field classes with the trait
- `Field\CreatesInDrawer` gives `Field\PageListField` its own create dialog in drawer mode. `Dialog\PageCreateDialogController` extends Kirby's create dialog. It always shows the form and adds the ID of the new page to the response
- With [custom-batch-actions](../custom-batch-actions/README.md), `Field\BatchPageListField` and `Field\BatchFileListField` replace the list fields instead. They extend the classes of that plugin with the same traits, as Kirby registers one class per field type
- `Field\ButtonsField` replaces the `link` of a button with a `drawer` when the link is the Panel URL of a page or file

### Panel

- `opensModels(entries)` is a mixin for a native list or picker field. A click on an entry opens the drawer at the path of the entry's view, e.g. `pages/office+clients+acme`
- `createsInDrawer` keeps the create dialog of `k-pagelist-field` and opens the new page in a drawer

---

## Limitations

> [!IMPORTANT]
> The plugin replaces the classes of the `pagelist`, `filelist`, `pagepicker`, `filepicker` and `buttons` fields and extends their internal Panel components. Test it again after every Kirby update. Another plugin that replaces one of these field classes conflicts with it, except custom-batch-actions, which the lists extend.

- Users have no drawer yet, so the `userpicker` field keeps Kirby’s navigation
- The lists detect custom-batch-actions by its classes, so that plugin must load first. It does by its folder name, or through Composer's autoloader
