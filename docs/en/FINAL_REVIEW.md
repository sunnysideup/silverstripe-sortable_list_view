# Final review

No code changes were needed; no SS5-only code, leftovers or security issues found in `src/`, `_config/` or `composer.json`.

## ⚠️ Upgrade work still to do
- `composer.json`: confirm `undefinedoffset/sortablegridfield ^3.0` has a release compatible with `silverstripe/framework ^6`; also the module extends `SilverStripe\CMS\Controllers\CMSMain`, so consider requiring `silverstripe/cms ^6.0`.
- `src/SortableCMSMainListView.php`: docblock references `CMSMain` without a `use` (comment only, harmless).
