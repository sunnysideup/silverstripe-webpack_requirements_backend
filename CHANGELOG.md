# Changelog

## [Unreleased] — from f44dcd2 to c72387a (2026-11-29)

### Added
- New ignore settings to control which requirements are left to Silverstripe's normal handling instead of being routed through webpack: `domains_to_ignore` (e.g. Google Fonts or Maps) and `files_starts_with_ignore` (path prefixes such as `vendor/silverstripe`).
- Default config now ignores Google Fonts and Maps domains, and vendor paths for Silverstripe core, nocaptcha, debugbar, altcha spam protection and elemental-edit-me-button.
- The dev-time requirements log now writes proper `import '…'` lines for JS and `@import '…'` lines for CSS, using a `PROJECT_ROOT_DIR` placeholder, and records each file's parameters.
- Docs and the example config describe the new settings.

### Changed
- Major overhaul and simplification of the requirements backend. Files that are not ignored are now removed from the normal page output (to be bundled by webpack), while ignored files stay and are rendered by Silverstripe as usual. The module no longer builds its own head/body HTML.
- Any requirement starting with `https://` is always ignored (left as an external resource).
- Requirements are only recorded when running in dev mode with saving enabled.
- The long hard-coded list of ignored vendor files was replaced by the prefix-based list.
- The example config no longer lists `force_update`; the `urls_to_exclude` example is now named `urls_to_ignore`. The default for `classes_to_exclude` is now empty (UserDefinedFormController is no longer excluded by default).
- Property types tightened and strict types enabled; `composer.json` re-indented.
- The `Configuration` class can now be created via Injector.
- Clearer, more readable instructions when the log file is not writable.

### Removed
- The `force_update` setting.
- The `includeInResponse` override, so Ajax `X-Include-JS`/`X-Include-CSS` headers now follow Silverstripe's default behaviour on themed requests.

### Fixed
- Requirement registration restored after the overhaul broke it.
- Permission fix: only files (not folders) are set to 0664, with a correct octal value; previously folders could lose their execute permission.
- Stray `.php-cs-fixer.dist.php` was added inside `src/View` (tooling only).

### ⚠️ Review carefully
- Behaviour change in how CSS/JS is output on themed pages: non-ignored files are removed from the page and nothing is rendered in their place. Check front-end pages and that your webpack bundle includes everything needed.
- Ignore rules changed: the old explicit `files_to_ignore` entries in default config were removed in favour of prefix matching. Projects relying on specific vendor files being loaded (or not) should verify.
- Removed `force_update`, renamed example key `urls_to_ignore` (code still reads `urls_to_exclude`), and removed `includeInResponse`; custom config or subclasses using these may be affected.
- `classes_to_exclude` default no longer excludes UserDefinedFormController, so user forms pages may now be affected.
- Log output format changed (`PROJECT_ROOT_DIR` placeholder, import statements); webpack setups consuming it need to match.
- Composer constraint still `^4.0 || ^5.0` for silverstripe/framework, although the code relies on newer APIs.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
