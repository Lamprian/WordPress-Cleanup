# WordPress Cleanup

A free, open-source database maintenance plugin for WordPress. Version **0.1.0** is an initial development release, not a production-tested stable release.

## Features

- Read-only database table inventory and estimated storage usage.
- Preview and explicitly confirm up to 200 candidates per operation.
- Remove older post/page revisions while retaining a newer non-autosave revision.
- Remove old automatic post/page drafts, spam and trashed standard comments.
- Remove expired local transients (disabled with external object caching).
- Retain the last 50 cleanup batch results locally.
- Administrator capability checks, POST-only actions, WordPress nonces and per-user expiring previews.

## Screenshots

Screenshots from a real test installation are not yet included.

## Installation

1. Back up the database and use a staging WordPress installation.
2. Upload the plugin ZIP under Plugins > Add New > Upload Plugin.
3. Activate it and open Tools > WordPress Cleanup.
4. Choose a category and minimum age, preview the batch, review IDs and confirm.
5. Review history for deleted and skipped items. Repeat previews for additional batches.

## Requirements and limitations

Target: WordPress 6.5+, PHP 8.0+, single-site MySQL/MariaDB installation. These are intended minimums, not a verified compatibility matrix. The developer reports an initial WordPress trial; detailed integration test results and a compatibility matrix have not been independently verified. Table statistics can be approximate or unavailable depending on database permissions. Comment age refers to original creation, not the date it entered trash/spam. Revision retention uses revision IDs. The plugin does not delete WooCommerce orders, products or custom post type revisions by design; compatibility with extensions still requires testing. It does not provide backups or restore. External object cache transients and network transients are excluded. Multisite is blocked. A crashed PHP worker may leave a cleanup lock; see docs/testing.md. Concurrent changes by other plugins or requests cannot be fully prevented. No telemetry or remote requests.

## Roadmap

See the [development roadmap](ROADMAP.md) for planned versions from 0.2.0 through 1.0.0. See the [initial release notes](RELEASE-v0.1.0.md) for current features and limitations.

## Development

Run `find . -name '*.php' -print0 | xargs -0 -n1 php -l` to check PHP syntax. See docs/testing.md for staging test cases. The included GitHub Actions workflow runs syntax checks. No external runtime dependencies.

## License

GPL-2.0-or-later. WordPress is a trademark of its respective owner. This is an independent plugin.
