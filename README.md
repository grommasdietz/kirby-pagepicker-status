# Kirby Pagepicker Status

Adds the `status` option to the `pagepicker` field of the [Kirby CMS](https://getkirby.com) Panel. The picker then only offers pages of one status, on every level, and its search goes through all levels.

## Requirements

- Kirby 6.0.1 or later in the Kirby 6 series
- PHP 8.3+

## Installation

```bash
composer require grommasdietz/kirby-pagepicker-status
```

> [!TIP]
> For a manual install, download the **Source code (zip)** archive of a GitHub release and copy it to `site/plugins/kirby-pagepicker-status`.

## Quickstart

Set `status` on a page picker:

```yaml
fields:
  authors:
    type: pagepicker
    query: site.find("authors")
    status: listed
```

Editors then browse the listed authors and the listed pages below them. An unlisted author is left out together with everything below it. See [usage](docs/usage/index.md) for the levels, the search and the dialog for fields of other plugins.

### Documentation

- [Usage](docs/usage/index.md): The `status` option, its levels, its search and the dialog for other fields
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
