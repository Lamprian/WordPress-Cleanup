<?php
if (!defined('WP_UNINSTALL_PLUGIN')) { exit; }
// Αφαιρούμε μόνο τις ρυθμίσεις και το ιστορικό του plugin.
if (!is_multisite()) {
    delete_option('wpc_cleanup_history_v1');
    delete_option('wpc_cleanup_lock');
    // Τα προσωρινά previews λήγουν αυτόματα μετά από 10 λεπτά.
}
