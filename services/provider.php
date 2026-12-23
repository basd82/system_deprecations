<?php
defined('_JEXEC') or die;

use Hcc\Plugin\System\Hccdeprecations\Extension\Hccdeprecations;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(PluginInterface::class, static function (Container $container) {
            return new Hccdeprecations((array) PluginHelper::getPlugin('system', 'hccdeprecations'));
        });
    }
};
