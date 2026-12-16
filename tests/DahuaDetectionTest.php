<?php

declare(strict_types=1);

namespace LibreNMS\Plugins\Dahua\Tests;

use App\Models\Device;
use App\Models\DevicePollingMethod;
use App\Models\Secret;
use LibreNMS\Data\Source\Snmp\SnmpBackendInterface;
use LibreNMS\Enum\PollingMethodType;
use LibreNMS\Enum\SecretType;
use LibreNMS\Modules\Core;
use LibreNMS\Tests\Mocks\SnmprecSnmpBackend;
use LibreNMS\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class DahuaDetectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(
            SnmpBackendInterface::class,
            SnmprecSnmpBackend::class
        );
    }

    public static function devices(): array
    {
        return [
            'Standard Linux' => ['linux', 'linux'],
            'NVR native OID' => [
                'dahua-nvr', 'dahua-nvr'
            ],
            'NVR generic OID' => [
                'dahua-nvr', 'dahua-nvr_generic'
            ],
            'PTZ generic OID' => [
                'dahua-ptz', 'dahua-ptz'
            ],
        ];
    }

    #[DataProvider('devices')]
    public function testDetection(
        string $expected,
        string $fixture
    ): void {
        $device = new Device([
            'hostname' => $this->getSnmpsimIp(),
            'os' => 'generic',
        ]);

        $method = new DevicePollingMethod([
            'method_type' => PollingMethodType::Snmp,
            'enabled' => true,
            'affects_availability' => true,
        ]);

        $method->setRelation('secret', new Secret([
            'secret_type' => SecretType::SnmpCommunity,
            'data' => ['community' => $fixture],
        ]));

        $method->settings = [
            'port' => $this->getSnmpsimPort(),
            'timeout' => 3,
            'retries' => 0,
            'max_repeaters' => 25,
        ];

        $device->setRelation(
            'pollingMethods',
            collect([$method])
        );

        $this->assertSame(
            $expected,
            Core::detectOS($device)
        );
    }
}
