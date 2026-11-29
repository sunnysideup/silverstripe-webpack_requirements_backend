<?php

namespace Sunnysideup\WebpackRequirementsBackend\Api;

use Exception;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SilverStripe\Assets\Filesystem;
use SilverStripe\Control\Director;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Config\Configurable;
use SilverStripe\Core\Flushable;
use Sunnysideup\WebpackRequirementsBackend\View\RequirementsBackendForWebpack;

class NoteRequiredFiles implements Flushable
{
    use Configurable;

    /**
     * @var bool
     */
    private static $save_requirements_in_folder = true;

    /**
     * @var string
     */
    private static $copy_css_to_folder = 'raw_requirements/css';

    /**
     * @var string
     */
    private static $copy_js_to_folder = 'raw_requirements/js';

    public static function flush()
    {
        if (Director::isDev()) {
            $theme = Configuration::get_theme_for_webpack();
            if ($theme && self::can_save_requirements()) {
                //make raw requirements writeable
                $base = Director::baseFolder();
                $themeFolderWithBase = $base . '/' . Configuration::webpack_theme_folder();
                $srcFolder = $themeFolderWithBase . '/' . Config::inst()->get(Configuration::class, 'webpack_src_folder_extension');
                $rawFolders = [
                    $themeFolderWithBase,
                    $themeFolderWithBase . '/' . Config::inst()->get(Configuration::class, 'webpack_distribution_folder_extension'),
                    $themeFolderWithBase . '/' . Config::inst()->get(Configuration::class, 'webpack_node_modules_folder_extension'),
                    $themeFolderWithBase . '/' . Config::inst()->get(Configuration::class, 'webpack_raw_requirements_folder_extension'),
                    $srcFolder,
                    $srcFolder . '/' . Config::inst()->get(self::class, 'copy_css_to_folder'),
                    $srcFolder . '/' . Config::inst()->get(self::class, 'copy_js_to_folder'),
                ];
                foreach ($rawFolders as $folder) {
                    Filesystem::makeFolder($folder);
                }

                $files = [
                    $srcFolder . '/main.js',
                    $srcFolder . '/style.scss',
                ];
                foreach ($files as $file) {
                    if (! file_exists($file)) {
                        @file_put_contents($file, '//add your customisations in this file');
                    }
                }

                // $varArray = [
                //     'themeName' => Configuration::get_theme_for_webpack(),
                //     'devWebAddress' => isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : Director::protocolAndHost(),
                //     'distributionFolder' => Configuration::get_theme_for_webpack().'_'.$this->Config()->get( 'webpack_distribution_folder_extension'),
                // ];
                // $str = 'module.exports = '.json_encode($varArray).'';
                // @file_put_contents($base.'/'.$this->Config()->get('webpack_variables_file_location'), $str);
            }
        }
    }

    public static function can_save_requirements(): bool
    {
        return Director::isDev() &&
            Config::inst()->get(self::class, 'save_requirements_in_folder') &&
            RequirementsBackendForWebpack::is_themed_request() &&
            '' !== Configuration::get_theme_for_webpack();
    }

    public function noteFileRequired(string $fileLocation, string $type = '')
    {
        if ('' === $type) {
            $type = pathinfo($fileLocation, PATHINFO_EXTENSION);
        }

        $folderLocation = '';
        switch ($type) {
            case 'js':
                $folderLocation = $this->Config()->get('copy_js_to_folder');
                break;
            case 'css':
                $folderLocation = $this->Config()->get('copy_css_to_folder');
                break;
            default:
                user_error('Please make sure to set type to js or css');
                return;
        }

        $fileLocationArray = explode('?', $fileLocation);
        $fileLocation = array_shift($fileLocationArray);
        $base = Director::baseFolder();
        $themeFolderWithBase = $base . '/' . Configuration::webpack_theme_folder();
        $folderLocationWithBase = $themeFolderWithBase . '/' . $folderLocation;
        Filesystem::makeFolder($folderLocationWithBase);
        if (! file_exists($folderLocationWithBase)) {
            user_error('Please update RequirementsBackendForWebpack for the right folder or create ' . $folderLocationWithBase);
        }

        if (str_contains($fileLocation, '//')) {
            $logFile = $folderLocationWithBase . '/TO.INCLUDE.FROM.PAGE.SS.FILE.log';
            $line = filter_var($_SERVER['REQUEST_URI'], FILTER_SANITIZE_URL) . ' | ' . $fileLocation;
            $this->addLinesToFile($logFile, $fileLocation);
        } else {
            $from = $fileLocation;
            $from = str_replace('_resources/', '', $from);
            $importStatement = $this->getImportStatement($type);
            $line = $importStatement . '/' . $from . "'";
            $logFile = $folderLocationWithBase . '/TO.INCLUDE.USING.WEBPACK.METHODS.log';
            $this->addLinesToFile($logFile, $line);
        }
    }

    protected function getImportStatement($type)
    {
        switch ($type) {
            case 'js':
                return "import 'PROJECT_ROOT_DIR";
            case 'css':
                return "@import 'PROJECT_ROOT_DIR";
            default:
                user_error('Please make sure to set type to js or css');
                return '';
        }
    }

    protected function addLinesToFile($fileLocation, $line, $count = 0)
    {
        $line .= "\n";
        $lines = '';

        try {
            $lines = [];
            if (file_exists($fileLocation)) {
                $lines = file($fileLocation);
            }

            if (! in_array($line, $lines, true)) {
                //last catch!
                if (is_writable($fileLocation)) {
                    $handle = fopen($fileLocation, 'a');
                    fwrite($handle, $line);
                } else {
                    echo '<br />
                    Please run something like: <br />
                    =========================================================================================================
                    sudo mkdir -p ' . dirname((string) $fileLocation) . ';
                    sudo touch ' . $fileLocation . ';
                    sudo chown www-data ' . $fileLocation . ';
                    sudo chmod 0775 ' . $fileLocation . '
                    =========================================================================================================  ';
                    user_error('
                        Trying to write ' . $line . ' to ' . $fileLocation . '<br />
                        but the file is not writable.
                    ');
                    if (Director::isDev()) {
                        die('please fix first.');
                    }
                }
            }
        } catch (Exception) {
            $this->makeFolderWritable($fileLocation);
            ++$count;
            if ($count < 3) {
                $this->addLinesToFile($fileLocation, $lines, $count);
            }
        }
    }

    protected function makeFolderWritable($fileLocation)
    {
        if (file_exists($fileLocation)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname((string) $fileLocation)));
            foreach ($iterator as $item) {
                // files only: 0664 on a folder would remove the execute (enter) permission.
                if (is_file((string) $item)) {
                    chmod((string) $item, 0664);
                }
            }
        }
    }
}
