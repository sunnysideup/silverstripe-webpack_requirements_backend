# Breaking changes: 5 -> main

Compared: `5` (c72387a) -> `main` (19df931), generated 2026-12-07.

## Summary

`main` only supports Silverstripe 6 (framework ^6.3.10, CMS ^6) and now throws exceptions when the webpack build is missing, where `5` returned an empty string or logged an error.

## Breaking changes

### PHP

- `Configuration::getWebpackFile()` no longer takes the `$break` parameter (`getWebpackFile(string $file, ?bool $break = true)` is now `getWebpackFile(string $file)`). Remove the second argument from any calls.
- `Configuration::getWebpackFile()` now throws a `RuntimeException` when the file (or its `app.*` fallback) is not found. Before, it returned `''`, or called `user_error` in dev mode. Catch the exception, or use the new `getOptionalWebpackFile()` for files that may be absent.
- `WebpackPageControllerExtension::getWebpackFile()` (protected) has the same signature change. Update any subclass or override that uses `$break`.
- `WebpackPageControllerExtension::AppVendorJSLocation()` now uses `getOptionalWebpackFile()`. It returns `''` when there is no vendor/runtime chunk. Before, it fell back to `app.js`. A template that relied on that fallback no longer loads the file.
- `RequirementsBackendForWebpack::includeInHTML()` now throws a `RuntimeException` on themed requests when no `app.js` or `main.css` build exists in the webpack folder (checked with the new `Configuration::HasWebpackBuild()`). Build the theme, or turn the module off with `webpack_requirements_backend_off` or `webpack_enabled_themes`.
- `RequirementsBackendForWebpack::is_themed_request()` no longer excludes `SilverStripe\Dev\TaskRunner` in code. The exclusion moved to config: `classes_to_exclude` now defaults to `SilverStripe\Dev\DevelopmentAdmin`. If you override `classes_to_exclude`, add `DevelopmentAdmin` yourself. It also now checks `Controller::curr() instanceof Controller` instead of `Controller::has_curr()`.
- `_config.php` now creates the backend with `RequirementsBackendForWebpack::create()` instead of `new`. This only matters if you have replaced the class through Injector.
- `Configuration::get_theme_for_webpack()` has small internal changes, for example it no longer checks for an empty array. Behaviour should be the same.

### Configuration

- `RequirementsBackendForWebpack.classes_to_exclude` has a new default: `SilverStripe\Dev\DevelopmentAdmin`.
- `https://www.google.com/recaptcha/api.js` is added to the default ignore list. It is no longer combined or handled by the module. The diff does not show which ignore key it was added to. Check the config if you depended on it being handled.

### Composer

- `silverstripe/framework` changed from `^4.0 || ^5.0` to `^6.3.10`. Silverstripe 4 and 5 are no longer supported. The matching PHP version is required.
- New required packages: `silverstripe/admin ^3`, `silverstripe/assets ^3` and `silverstripe/cms ^6`.
