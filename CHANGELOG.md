# Changelog

All notable changes to this project are documented here.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [1.0.0] - 2026-11-27

### Added
- Child theme bootstrap with cache-busted stylesheet and optional `site.css` / `site.js`.
- Auto-registration of custom Bricks elements from `/elements`.
- Example `Notice` element under a "Clickex" builder category.
- `inc/cleanup.php`: removes emoji scripts, legacy head links and the generator tag.
- `inc/security.php`: disables XML-RPC, blocks author enumeration, hides REST user list, generic login errors.
- `inc/bricks.php`: `{echo:}` allowlist with a `clickex_current_year` helper.
- `inc/admin.php`: support footer and a tidier dashboard for client handover.
- PHP syntax CI on 7.4, 8.1 and 8.3.
