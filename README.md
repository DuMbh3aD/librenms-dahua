# LibreNMS Dahua Integration

Native Dahua NVR and camera monitoring for LibreNMS.

> **Work in Progress**
>
> This project is under active development and is not yet
> recommended for production deployment.

## Overview

Extends LibreNMS with native Dahua surveillance device
detection and SNMP monitoring using the standard LibreNMS
interface.

No additional dashboards or dedicated plugin pages.

## Implemented Features

- Dahua NVR detection
- Dahua PTZ camera detection
- Hardware and firmware identification
- Serial number discovery
- CPU utilization monitoring
- Device health monitoring
- NVR disk health monitoring

## Devices Used During Development

| Model | Device type |
| --- | --- |
| DHI-NVR5432-EI | Network Video Recorder |
| DH-SD5A432GB-HNR | PTZ Camera |

## Development Roadmap

- [x] Native device detection
- [x] CPU and device health monitoring
- [x] NVR disk health sensors
- [x] SNMP simulation and integration tests
- [ ] Disk capacity and utilization monitoring
- [ ] Extended camera monitoring
- [ ] Automated installation
- [ ] LibreNMS update compatibility checks
- [ ] Automatic rollback
- [ ] Live device validation
- [ ] Production release

## Testing

Development is performed in an isolated LibreNMS environment
using SNMP simulation and a dedicated test database.

## Known Limitations

- Disk capacity and utilization are not yet implemented.
- Live device validation is incomplete.
- Unexpected integer disk status values may be misclassified.
- Installation and update automation are under development.

## License

GNU General Public License v3.0 or later.

## Disclaimer

This is an independent community project and is not officially
affiliated with Dahua Technology or LibreNMS.
