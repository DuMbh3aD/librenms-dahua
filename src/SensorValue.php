<?php

namespace LibreNMS\Plugins\Dahua;

final class SensorValue
{
    public static function diskStatus(
        int|float $value,
        string|int|float|null $raw = null,
        array $sensor = []
    ): int {
        if (is_string($raw) && strcasecmp(trim($raw), 'Running') === 0) {
            return 30001;
        }

        if ($raw === 30001) {
            return 30001;
        }

        return 0;
    }
}
