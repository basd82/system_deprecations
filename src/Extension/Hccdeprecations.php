<?php
namespace Hcc\Plugin\System\Hccdeprecations\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Priority;
use Joomla\Event\SubscriberInterface;

defined('_JEXEC') or die;

final class Hccdeprecations extends CMSPlugin implements SubscriberInterface
{
    private bool $active = false;

    public static function getSubscribedEvents(): array
    {
        return ['onAfterInitialise' => ['installFilter', Priority::MAX]];
    }

    public function installFilter(): void
    {
        if ($this->active) {
            return;
        }
        $root = realpath(JPATH_ROOT);
        if ($root === false) {
            return;
        }
        $prefix = $root . DIRECTORY_SEPARATOR;
        $params = $this->params->toArray();
        $rules = array_key_exists('paths', $params) ? (string) $params['paths'] : 'administrator/components/com_docman/database';
        $dirs = $files = [];
        foreach (preg_split('/\R/', $rules) as $line) {
            $line = trim(str_replace('\\', '/', $line));
            if ($line === '' || $line[0] === '/' || str_contains($line, ':')
                || str_contains($line, "\0") || in_array('..', explode('/', $line), true)) {
                continue;
            }
            $path = realpath($prefix . $line);
            if (!$path || !str_starts_with($path, $prefix)) {
                continue;
            }
            if (is_dir($path)) {
                $dirs[$path . DIRECTORY_SEPARATOR] = true;
            } elseif (is_file($path)) {
                $files[$path] = true;
            }
        }
        if (!$dirs && !$files) {
            return;
        }
        $this->active = true;
        $previous = null;
        $previous = set_error_handler(static function (int $level, string $message, string $file, int $line)
            use ($dirs, $files, &$previous) {
            if ($level === E_DEPRECATED || $level === E_USER_DEPRECATED) {
                if (isset($files[$file])) {
                    return true;
                }
                foreach ($dirs as $dir => $_) {
                    if (str_starts_with($file, $dir)) {
                        return true;
                    }
                }
            }
            return $previous === null ? false : $previous($level, $message, $file, $line);
        });
    }
}
