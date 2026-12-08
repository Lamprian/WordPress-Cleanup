<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="wrap wpc-wrap">
    <header class="wpc-header">
        <h1><span class="dashicons dashicons-database" aria-hidden="true"></span> WordPress Cleanup <small>0.1.0</small></h1>
    <p><?php esc_html_e('Database maintenance with explicit preview and confirmation.', 'wordpress-cleanup'); ?></p>
    </header>
    <?php if ($status === 'done'): ?><div class="notice notice-success"><p><?php esc_html_e('Batch completed. See history for deleted and skipped items.', 'wordpress-cleanup'); ?></p></div><?php endif; ?>
    <?php if ($status === 'invalid' || $status === 'locked'): ?><div class="notice notice-error"><p><?php esc_html_e('Invalid or expired preview, or another cleanup is running. Check history and try again.', 'wordpress-cleanup'); ?></p></div><?php endif; ?>
    <div class="notice notice-warning inline"><p><?php esc_html_e('Back up your database before cleanup. Deletion is permanent. Test on staging first.', 'wordpress-cleanup'); ?></p></div>
    <div class="wpc-grid">
        <section class="wpc-card"><span class="dashicons dashicons-database wpc-metric-icon" aria-hidden="true"></span><span class="wpc-label"><?php esc_html_e('Matching tables', 'wordpress-cleanup'); ?></span><strong><?php echo esc_html(count($tables)); ?></strong></section>
        <section class="wpc-card"><span class="dashicons dashicons-chart-pie wpc-metric-icon" aria-hidden="true"></span><span class="wpc-label"><?php esc_html_e('Estimated table size', 'wordpress-cleanup'); ?></span><strong><?php echo esc_html(size_format(array_sum(array_map(static fn($t) => (int) $t['Data_length'] + (int) $t['Index_length'], $tables)))); ?></strong></section>
        <section class="wpc-card"><span class="dashicons dashicons-shield wpc-metric-icon" aria-hidden="true"></span><span class="wpc-label"><?php esc_html_e('Batch limit', 'wordpress-cleanup'); ?></span><strong><?php echo esc_html(WPC_Cleaner::LIMIT); ?></strong></section>
    </div>
    <section class="wpc-card">
        <h2><span class="dashicons dashicons-filter" aria-hidden="true"></span><?php esc_html_e('Cleanup preview', 'wordpress-cleanup'); ?></h2>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="wpc-form">
            <input type="hidden" name="action" value="wpc_preview">
            <?php wp_nonce_field('wpc_preview'); ?>
            <label><?php esc_html_e('Category', 'wordpress-cleanup'); ?> <select name="kind"><?php foreach ($categories as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php disabled($key === 'transients' && wp_using_ext_object_cache()); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label>
            <label><?php esc_html_e('Minimum age (days; ignored for expired transients)', 'wordpress-cleanup'); ?> <input type="number" name="days" min="7" max="365" value="30" required></label>
            <button class="button button-primary"><?php esc_html_e('Preview batch', 'wordpress-cleanup'); ?></button>
        </form>
        <?php if (wp_using_ext_object_cache()): ?><p><?php esc_html_e('Transient cleanup is disabled when an external object cache is active.', 'wordpress-cleanup'); ?></p><?php endif; ?>
        <?php if (is_array($preview)): ?>
            <div class="wpc-preview">
            <h3><?php echo esc_html($categories[$preview['kind']] ?? ''); ?> — <?php echo esc_html(count($preview['ids'])); ?> <?php esc_html_e('candidates', 'wordpress-cleanup'); ?></h3>
            <p><?php esc_html_e('Preview expires after 10 minutes. Items are checked again before removal.', 'wordpress-cleanup'); ?></p>
            <?php if ($preview['ids']): ?><details><summary><?php esc_html_e('Show candidate IDs / option names', 'wordpress-cleanup'); ?></summary><p class="wpc-ids"><?php echo esc_html(implode(', ', $preview['ids'])); ?></p></details>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="wpc-confirm">
                <input type="hidden" name="action" value="wpc_execute"><input type="hidden" name="token" value="<?php echo esc_attr($preview['token']); ?>">
                <?php wp_nonce_field('wpc_execute'); ?>
                <label><input type="checkbox" name="confirm" value="1" required> <?php esc_html_e('I have a backup and understand deletion is permanent.', 'wordpress-cleanup'); ?></label>
                <button class="button button-primary"><?php esc_html_e('Delete previewed items', 'wordpress-cleanup'); ?></button>
            </form><?php endif; ?>
        </div>
        <?php endif; ?>
    </section>
    <section class="wpc-card"><h2><span class="dashicons dashicons-list-view" aria-hidden="true"></span><?php esc_html_e('Database tables (read-only)', 'wordpress-cleanup'); ?></h2><div class="wpc-scroll"><table class="widefat striped"><thead><tr><th><?php esc_html_e('Table', 'wordpress-cleanup'); ?></th><th><?php esc_html_e('Engine', 'wordpress-cleanup'); ?></th><th><?php esc_html_e('Estimated rows', 'wordpress-cleanup'); ?></th><th><?php esc_html_e('Size', 'wordpress-cleanup'); ?></th></tr></thead><tbody>
    <?php foreach ($tables as $t): ?><tr><td><?php echo esc_html($t['Name']); ?></td><td><?php echo esc_html($t['Engine'] ?? ''); ?></td><td><?php echo esc_html(number_format_i18n((int) $t['Rows'])); ?></td><td><?php echo esc_html(size_format((int) $t['Data_length']+(int) $t['Index_length'])); ?></td></tr><?php endforeach; ?>
    </tbody></table></div></section>
    <section class="wpc-card"><h2><span class="dashicons dashicons-backup" aria-hidden="true"></span><?php esc_html_e('Cleanup history (last 50 batches)', 'wordpress-cleanup'); ?></h2><div class="wpc-scroll"><table class="widefat striped"><thead><tr><th><?php esc_html_e('Date', 'wordpress-cleanup'); ?></th><th><?php esc_html_e('Category', 'wordpress-cleanup'); ?></th><th><?php esc_html_e('Deleted', 'wordpress-cleanup'); ?></th><th><?php esc_html_e('Skipped', 'wordpress-cleanup'); ?></th></tr></thead><tbody>
    <?php foreach ((array) $history as $entry): ?><tr><td><?php echo esc_html(wp_date('Y-m-d H:i:s', $entry['time'])); ?></td><td><?php echo esc_html($categories[$entry['kind']] ?? $entry['kind']); ?></td><td><?php echo esc_html($entry['removed']); ?></td><td><?php echo esc_html($entry['skipped']); ?></td></tr><?php endforeach; ?>
    </tbody></table></div></section>
</div>
