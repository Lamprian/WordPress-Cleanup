# Staging test checklist

- Install and activate on a disposable single-site WordPress instance; check PHP error log.
- Create old and new revisions; verify newest non-autosave revision and autosaves remain.
- Create old auto-drafts, spam/trash comments and expired transients; confirm only eligible previewed objects are deleted.
- Verify fresh transients, published content, attachments, WooCommerce orders/products and custom post types remain untouched.
- Verify a non-admin cannot execute either endpoint; test missing/invalid nonces, GET requests, missing confirmation, wrong and expired preview tokens.
- Check concurrent cleanup requests, changed item status between preview and execution, and a batch of over 200 records.
- Enable external object cache and verify transient cleanup is disabled. Verify multisite cleanup is blocked.
- Confirm history and check database inventory with restricted database privileges.
- Test Greek and English admin locales and narrow browser widths.
- Verify uninstall leaves content untouched and removes cleanup history and lock.

If a PHP crash leaves the lock in place, confirm no cleanup is running before removing it with `wp option delete wpc_cleanup_lock` using WP-CLI. Do not remove an active lock.

These are planned manual integration tests, not completed test results.
