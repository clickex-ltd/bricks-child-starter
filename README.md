# Bricks Child Starter

[![Lint](https://github.com/clickex-ltd/bricks-child-starter/actions/workflows/lint.yml/badge.svg)](https://github.com/clickex-ltd/bricks-child-starter/actions/workflows/lint.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

The child theme [Clickex](https://clickex.ca) starts every [Bricks Builder](https://bricksbuilder.io) site from.
It keeps the theme layer thin — design lives in Bricks global classes and variables — and gives each build the same predictable place for custom code.

## What's included

```
bricks-child-starter/
├── style.css              # Theme header + tiny overrides
├── functions.php          # Asset loading, element auto-registration, module includes
├── inc/
│   ├── cleanup.php        # Removes emoji scripts, legacy <head> links, generator tag
│   ├── security.php       # XML-RPC off, no author enumeration, hidden REST users, generic login errors
│   ├── bricks.php         # {echo:} function allowlist + builder category label
│   └── admin.php          # Client-friendly admin footer and dashboard
├── elements/
│   └── notice.php         # Example custom element (copy it to make your own)
└── assets/
    ├── css/site.css       # Optional site CSS (loaded only if non-empty)
    └── js/site.js         # Optional site JS, deferred (loaded only if non-empty)
```

## Install

1. Install and activate the **Bricks** parent theme.
2. Download this repo as a ZIP (**Code → Download ZIP**), rename the folder to something site-specific, e.g. `acme-bricks-child`.
3. Edit the header in `style.css` (Theme Name, Author, Text Domain).
4. Upload via **Appearance → Themes → Add New → Upload Theme**, then activate.

## Working with it

**Custom elements** — any PHP file dropped into `/elements` is registered automatically on `init` (priority 11, as Bricks requires). Duplicate `elements/notice.php`, change the class name and `$name`, and it appears in the builder under the *Clickex* category.

**Dynamic `{echo:}` tags** — Bricks blocks functions in `{echo:...}` unless they're allowlisted. Add function names to the array in `inc/bricks.php`. The starter ships with `{echo:clickex_current_year}` for footers.

**Turning modules off** — each file in `/inc` is independent. Comment out its `require_once` line in `functions.php` to disable it (for example, if a security plugin already handles XML-RPC).

**Assets** — `site.css` and `site.js` are only enqueued when they contain something, and are versioned by modification time so browser caches bust on deploy.

## Requirements

- WordPress 6.3+
- Bricks 1.9.7+ (for the `{echo:}` allowlist filter)
- PHP 7.4+

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

[MIT](LICENSE) © Clickex Ltd.
