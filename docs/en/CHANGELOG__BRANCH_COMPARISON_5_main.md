# Breaking changes: 5 -> main

Compared: `5` (e06d31d) -> `main` (402aa5c), generated 2026-12-07.

## Summary

The `main` branch only works with Silverstripe 6 (framework and CMS) and a newer `undefinedoffset/sortablegridfield`. No PHP API of this module was changed.

## Breaking changes

### Composer

- `silverstripe/framework` constraint changed from `^4.0 || ^5.0` to `^6.3.10`. Silverstripe 4 and 5 sites can no longer install this branch. Upgrade the site to Silverstripe framework 6.3.10 or newer first.
- `silverstripe/cms` `^6.0` is now a required package (newly added). Projects without the CMS cannot use this module. Install `silverstripe/cms` 6.
- `undefinedoffset/sortablegridfield` constraint changed from `*` to `^3.0`. Sites pinned to an older major version must upgrade to 3.x.
