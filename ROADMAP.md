# Development roadmap

This roadmap describes planned work, not released features or fixed delivery dates. Versions may change after testing and feedback.

| Version | Planned scope | Acceptance criteria |
| --- | --- | --- |
| 0.1.0 | Initial manual cleanup, table inventory, previews, history | Development release; staging validation required |
| 0.2.0 | Dashboard improvements, search, filters, pagination, clearer error reporting | Responsive admin UI; accurate feedback on failed queries and cleanup actions |
| 0.3.0 | Orphaned metadata inspection | Read-only discovery first; deletion only for validated, explicitly supported cases with preview |
| 0.4.0 | Optional scheduled cleanup | Disabled by default; configurable retention, bounded batches, locking, audit history and failure handling |
| 0.5.0 | Optional database table optimization | Engine and permission checks, explicit confirmation and maintenance-window guidance |
| 0.6.0 | Reports and export | CSV/JSON exports with capability checks, no secrets and safe CSV encoding |
| 0.7.0 | WooCommerce compatibility | Test products, orders, HPOS, comments and extension interactions on disposable sites |
| 0.8.0 | Multisite compatibility | Site isolation, network administrator controls and site-specific cleanup tests |
| 0.9.0 | Release candidate | Automated integration tests, security review, accessibility and compatibility matrix |
| 1.0.0 | First stable release | All release-blocking defects resolved; documented supported environments and recovery procedures |

## Release policy

Use semantic versioning. Prioritize data safety and compatibility over new features. No automatic deletion is planned to be enabled by default. A verified backup remains necessary before destructive maintenance. Report bugs through GitHub Issues and security vulnerabilities privately.
