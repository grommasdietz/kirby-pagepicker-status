# Picker

Adds the `status` option to the `pagepicker` field. The picker then only offers pages of one status, such as active clients, also inside other pages.

## Classification

- Scope: `project-specific (custom)`
- Mode: `opt-in`

## Requirements

- Kirby 6.0.1 or later, below 7. Checked against Kirby 6.0.2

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

- `Picker` extends the registered class of the `pagepicker` field once all plugins are loaded. The option therefore works together with [custom-open](../custom-open/README.md)
- `Field\PagePickerField` adds the option and uses the own dialog if it is set
- `Dialog\PagePickerDialogController` extends Kirby's dialog. The Panel needs no code of its own

[custom-positions](../custom-positions/README.md) uses the dialog as well. Its `except` argument leaves out a page with all pages below it.

---

## Tests

`composer verify:picker` runs [tests/picker.php](tests/picker.php), which is part of `composer verify`. It creates a temporary site and checks the levels, the search and the field with and without the option.

---

## Limitations

> [!IMPORTANT]
> The plugin extends internals of Kirby's page picker. Test it again after every Kirby update.

- A `pagepicker` class that another plugin declares `final` cannot be extended. The option then has no effect

## License

[GD Proprietary License](LICENSE.md) © 2026 Grommas Dietz
