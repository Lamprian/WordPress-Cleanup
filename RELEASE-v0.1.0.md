# WordPress Cleanup v0.1.0 — Initial development release

WordPress Cleanup is a free, independent, open-source database maintenance plugin for WordPress. This first release focuses on controlled, manual cleanup and database visibility.

## What's included

- Read-only database table inventory and estimated storage usage.
- Manual cleanup of older post/page revisions, automatic drafts, spam and trashed standard comments, and expired local transients.
- Preview and explicit confirmation of up to 200 candidates per batch.
- Administrator capability checks, POST-only actions, WordPress nonces, expiring previews and candidate revalidation.
- Local history of the latest 50 cleanup batches.
- English and Greek translation files.
- No telemetry or external runtime dependencies.

## Installation

Download the installation ZIP attached to this release, upload it under Plugins > Add New > Upload Plugin, activate it, and open Tools > WordPress Cleanup.

## Requirements and known limitations

Target: WordPress 6.5+, PHP 8.0+, single-site MySQL/MariaDB. These are intended minimums, not a fully verified compatibility matrix. Multisite and external object-cache transient cleanup are unsupported. Scheduled cleanup, orphaned metadata inspection, table optimization and exports are not included. No backup or restore feature is provided. Deletion is permanent.

The developer reports an initial WordPress trial; detailed integration test results have not been independently verified. Use a disposable staging installation and a verified database backup. This is a pre-release, not a production-ready stable release.

See ROADMAP.md for planned versions and docs/testing.md for the test checklist.
