> **Archived (2026-12).** This module has been merged into [sthalatech/atropim-catalog](https://github.com/sthalatech/atropim-catalog)
> (module `Catalog`, v1.0.0+), which declares `replace: sthalatech/atropim-npd-fields`. NPD v2 moved the descriptive NPD fields
> to catalog attributes. To upgrade an instance running this module, follow `docs/npd.md` in atropim-catalog
> (run `tools/npd-v1-snapshot.sql` **before** swapping packages). v1.0.7 is the last release here.

# atropim-npd-fields

Declarative new product development (NPD) fields, conditional field rules and category specifications for [AtroPIM / AtroCore](https://www.atrocore.com).

The module adds an NPD Stage and the shared product data from the phase-1 NPD proposal. It does not add a separate workflow engine; stage-dependent validation and automation live in [atropim-workflow](https://github.com/sthalatech/atropim-workflow).

## Requirements

- AtroCore `>=2.3.6`
- AtroPIM `>=1.16.3`
- PHP `>=8.4`

## Install

Add the repository and package to your AtroPIM `composer.json`:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/sthalatech/atropim-npd-fields" }
    ],
    "require": {
        "sthalatech/atropim-npd-fields": "^1.0"
    }
}
```

Run `php composer.phar update` from the AtroPIM root as the web-server user, then confirm **NPD Fields** under Administration → System → Update & Modules.

## What it adds

- NPD Stage: Idea, Shortlisted, In development, Specs frozen, Launch approved, Handed over, Post-launch review, On hold, Dropped.
- Identity, business case, development, commercial, launch, handover, approval and review fields.
- Native Conditional Properties for stage-based required fields and protected specs/commercials.
- Product detail and list layouts.
- A colored NPD Stage badge in the Product detail header.
- `NPD — In production` public product filter for handed-over, post-launch-review, or ready products.
- `NPD Spec` classification type for category specifications.

Category attributes are configuration data, not source data. See [docs-specs.md](docs-specs.md) for the attribute sets and saved searches to create in the UI.

## Notes

Product NPD values are `virtualField` values stored in AtroCore's existing Product `data` JSON column. No database migration, custom entity or core override is used.

Validation is intentionally local and release-gated. Run `./validate.sh` (or `composer run validate`) before pushing a release. It checks every `app/**/*.json` with `python3 -m json.tool` and every `app/**/*.php` with `php -l`. GitHub Actions is not used because the publishing token does not have the `workflow` scope required to manage workflow files.

## License

GPL-3.0 © Sthala
