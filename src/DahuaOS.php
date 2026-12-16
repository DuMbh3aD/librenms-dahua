<?php

namespace LibreNMS\Plugins\Dahua;

use LibreNMS\OS\Generic;
use Symfony\Component\Yaml\Yaml;

class DahuaOS extends Generic
{
    private ?array $dahuaDiscovery = null;

    public function getDiscovery($module = null)
    {
        if ($this->dahuaDiscovery === null) {
            $file = dirname(__DIR__)
                . '/resources/definitions/os_discovery/'
                . $this->getName() . '.yaml';

            $this->dahuaDiscovery = Yaml::parseFile($file);
        }

        if ($module) {
            return $this->dahuaDiscovery['modules'][$module] ?? [];
        }

        return $this->dahuaDiscovery;
    }
}
