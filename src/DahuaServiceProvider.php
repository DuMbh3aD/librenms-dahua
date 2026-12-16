<?php

namespace LibreNMS\Plugins\Dahua;

use App\ConfigRepository;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Yaml\Yaml;

class DahuaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        foreach (['DahuaNvr', 'DahuaPtz'] as $name) {
            $class = 'LibreNMS\\OS\\' . $name;

            if (! class_exists($class)) {
                class_alias(DahuaOS::class, $class);
            }
        }

        $this->app->resolving(
            'librenms-config',
            function (ConfigRepository $config): void {
                $directory = dirname(__DIR__)
                    . '/resources/definitions/os_detection';

                foreach (glob($directory . '/dahua-*.yaml') as $file) {
                    $os = basename($file, '.yaml');
                    $definition = Yaml::parseFile($file);

                    $originalFile = $config->get('install_dir')
                        . '/resources/definitions/os_detection/'
                        . $os . '.yaml';

                    $original = is_file($originalFile)
                        ? Yaml::parseFile($originalFile)
                        : [];

                    $current = $config->get("os.$os", []);

                    $merged = array_replace($original, $definition);

                    foreach ($current as $key => $value) {
                        if (in_array($key, ['discovery_modules', 'poller_modules'], true)
                            && is_array($value)) {
                            foreach ($value as $module => $setting) {
                                if (! array_key_exists($module, $original[$key] ?? [])
                                    || $setting !== $original[$key][$module]) {
                                    $merged[$key][$module] = $setting;
                                }
                            }
                        } elseif (! array_key_exists($key, $original)
                            || $value !== $original[$key]) {
                            $merged[$key] = $value;
                        }
                    }

                    $config->set("os.$os", $merged);
                }
            }
        );
    }

    public function boot(): void
    {
    }
}
