<?php
/**
 * @package   Essentials YOOtheme Pro 2.1.3 build 1124.1125
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Storage\Listener;

use YOOtheme\Config;
use YOOtheme\Metadata;
use YOOtheme\Path;
use ZOOlanders\YOOessentials\Storage\StorageAdapterManager;

class LoadCustomizerData
{
    public Config $config;
    public Metadata $metadata;
    public StorageAdapterManager $manager;

    public function __construct(Config $config, Metadata $metadata, StorageAdapterManager $manager)
    {
        $this->config = $config;
        $this->metadata = $metadata;
        $this->manager = $manager;
    }

    public function handle(): void
    {
        $adapters = [];
        foreach ($this->manager->adapters() as $class) {
            $config = $class->metadata();
            $adapters[$config->name] = (array) $config;
        }

        $this->config->set('customizer.yooessentials.storage_adapters', $adapters);
        $this->config->addFile('customizer', Path::get('../../config/customizer.json'));

        $this->metadata->set('script:yooessentials-customizer-storage', [
            'src' => '~yooessentials_url/modules/storage/customizer-ess-storage.min.js',
            'defer' => true,
        ]);
    }
}
