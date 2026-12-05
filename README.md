# Silverstripe webpack requirements backend module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-webpack_requirements_backend.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-webpack_requirements_backend)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-webpack_requirements_backend/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-webpack_requirements_backend/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-webpack_requirements_backend/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-webpack_requirements_backend?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/webpack_requirements_backend/version)](https://packagist.org/packages/sunnysideup/webpack_requirements_backend)
[![License](https://poser.pugx.org/sunnysideup/webpack_requirements_backend/license)](https://packagist.org/packages/sunnysideup/webpack_requirements_backend)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/webpack_requirements_backend/d/monthly)](https://packagist.org/packages/sunnysideup/webpack_requirements_backend)


## TL;DR

This module refines the Requirements class for Silverstripe. It moves all your CSS and JS requirements into one folder for easy inclusion via webpack.

### what it does

The `customScripts` and `customCSS` calls work as normal. On the other hand, any css and js files included via requirement calls (in `.php` or `.ss` files) are copied to a special directory (for inclusion in a `webpack`) instead of being included in the HTML output. You can then include your webpack files by adding two includes to your `Page.ss` template:

 * WebpackCSSLinks
 * WebpackJSLinks

 Your html template should look something like this (note the **includes**)
 ```html
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Webpack example</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <% include WebpackCSSLinks %>
    </head>
    <body>
        <% include WebpackJSLinks %>
    </body>
</html>
 ```

All css/jss files required will be copied to a special requirements folder. You can go through this requirements folder and pick the CSS and JS you would like to include in your `webpack` using the standard webpack methodologies.

_*DO NOT CHANGE THE FILES IN THESE COLLATED REQUIREMENTS FOLDERS AS THEY WILL BE OVERWRITTEN BY NEW VERSIONS FROM THE MODULES / REGULAR THEME FOLDERS*_

If you would like to change any CSS / JS then please change the original files only.

External requirements (e.g. https://www.google.com/better.css) are written to a `requirements file` called `requirements` in the same folder to give you greater flexibility on how to manage these.

You can also exclude files from being blocked so that they can be included as per usual (see configs).

### include anyway ...


add this to your yml:
```yml
Sunnysideup\WebpackRequirementsBackend\View\RequirementsBackendForWebpack:
  files_to_ignore:
    - vendor/team/package/dir/file1.js
    - vendor/team/package/dir/file2.js
  domains_to_ignore: 
    - maps.googleapis.com
  files_starts_with_ignore: 
    - vendor/silvestripe/
```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/webpack_requirements_backend
```

### Configuration



In the `_config` folder you will find the `webpack_requirements_backend.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `webpack_requirements_backend.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
