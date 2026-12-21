# Kirby Pagepicker Status

Adds the `status` option to the `pagepicker` field. The picker then only offers pages of one status, such as active clients, also inside other pages.

## Requirements

- Kirby 6.0.1 or later, below 7. Checked against Kirby 6.0.2
- PHP 8.3 or later

## Installation

The repository is private for now. Add it to the `composer.json` of the site and require the plugin:

```bash
composer config repositories.kirby-picker vcs https://github.com/grommasdietz/kirby-pagepicker-status
composer require grommasdietz/kirby-pagepicker-status:dev-main
```

---

## Usage

```yaml
clients:
  type: pagepicker
  query: site.find("clients")
  subpages: true
  status: listed
```

| `status`   | Offers                              |
| ---------- | ----------------------------------- |
| none       | All pages, as in Kirby. The default |
| `listed`   | Only listed pages, on every level   |
| `unlisted` | Only unlisted pages, on every level |

With `status`, the dialog differs from Kirby's:

- The status applies to every level. A listed page below an unlisted one is not offered
- The search looks through the current level and all levels below it. Kirby only searches the current level
- A page only has an arrow to its subpages if one of them can be picked
- The query can point to a page without access to its view, such as a page with `access: false` that only holds others

Pages that are already selected stay in the field when their status changes.

---

## How it works

- `Picker` extends the registered class of the `pagepicker` field once all plugins are loaded. The option therefore works together with [kirby-open](https://github.com/grommasdietz/kirby-open#readme)
- `Field\PagePickerField` adds the option and uses the own dialog if it is set
- `Dialog\PagePickerDialogController` extends Kirby's dialog. The Panel needs no code of its own

[kirby-positions](https://github.com/grommasdietz/kirby-positions#readme) uses the dialog as well. Its `except` argument leaves out a page with all pages below it.

---

## Tests

`composer test:checks` runs [tests/status.php](tests/status.php), which is part of `composer verify`. It creates a temporary site and checks the levels, the search and the field with and without the option.

---

## Limitations

> [!IMPORTANT]
> The plugin extends internals of Kirby's page picker. Test it again after every Kirby update.

- A `pagepicker` class that another plugin declares `final` cannot be extended. The option then has no effect

## License

[GD Commercial Plugin License](LICENSE.md) © 2026 Grommas Dietz
