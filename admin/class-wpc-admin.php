<?php
if (!defined('ABSPATH')) { exit; }

final class WPC_Admin {
    private const PAGE = 'wpc-cleanup';
    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
        add_action('admin_post_wpc_preview', [$this, 'preview']);
        add_action('admin_post_wpc_execute', [$this, 'execute']);
    }
    public function menu(): void {
        add_management_page(__('WordPress Cleanup', 'wordpress-cleanup'), __('WordPress Cleanup', 'wordpress-cleanup'), 'manage_options', self::PAGE, [$this, 'render']);
    }
    public function assets(string $hook): void {
        if ($hook !== 'tools_page_' . self::PAGE) { return; }
        // Ανανέωση της cache μόνο όταν αλλάζει το περιεχόμενο του CSS.
        $css_file = dirname(__DIR__) . '/assets/css/admin.css';
        $css_hash = is_readable($css_file) ? hash_file('sha256', $css_file) : false;
        $css_version = $css_hash ? substr($css_hash, 0, 12) : '0.1.0-ui3';
        wp_enqueue_style('wpc-cleanup', plugins_url('assets/css/admin.css', dirname(__DIR__) . '/wordpress-cleanup.php'), ['dashicons'], $css_version);
    }
    private function guard(string $action): void {
        if (!current_user_can('manage_options') || is_multisite()) { wp_die(esc_html__('Access denied or multisite is unsupported.', 'wordpress-cleanup'), '', ['response'=>403]); }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { wp_die('POST required', '', ['response'=>405]); }
        check_admin_referer($action);
    }
    private function key(): string { return 'wpc_preview_' . get_current_user_id(); }
    private function redirect(string $status): void {
        wp_safe_redirect(add_query_arg(['page'=>self::PAGE, 'wpc_status'=>$status], admin_url('tools.php')));
        exit;
    }
    public function preview(): void {
        $this->guard('wpc_preview');
        $raw = isset($_POST['kind']) && is_string($_POST['kind']) ? sanitize_key(wp_unslash($_POST['kind'])) : '';
        $days = isset($_POST['days']) && is_scalar($_POST['days']) ? max(7, min(365, absint($_POST['days']))) : 30;
        if (!isset(WPC_Cleaner::categories()[$raw])) { $this->redirect('invalid'); }
        set_transient($this->key(), ['kind'=>$raw, 'days'=>$days, 'ids'=>array_map('strval', WPC_Cleaner::candidates($raw, $days)), 'token'=>wp_generate_uuid4()], 10 * MINUTE_IN_SECONDS);
        $this->redirect('preview');
    }
    public function execute(): void {
        $this->guard('wpc_execute');
        $preview = get_transient($this->key());
        $token = isset($_POST['token']) && is_string($_POST['token']) ? sanitize_text_field(wp_unslash($_POST['token'])) : '';
        if (!is_array($preview) || !hash_equals($preview['token'], $token) || empty($_POST['confirm'])) { $this->redirect('invalid'); }
        // Η προσθήκη option είναι ατομική σε επίπεδο μοναδικού κλειδιού βάσης.
        if (!add_option('wpc_cleanup_lock', time(), '', false)) { $this->redirect('locked'); }
        try {
            $current = get_transient($this->key());
            if (!is_array($current) || !hash_equals($current['token'], $token)) {
                delete_option('wpc_cleanup_lock');
                $this->redirect('invalid');
            }
            delete_transient($this->key());
            $removed = 0;
            foreach ($preview['ids'] as $id) { if (WPC_Cleaner::remove($preview['kind'], $id, $preview['days'])) { $removed++; } }
            WPC_Cleaner::log(['time'=>time(), 'kind'=>$preview['kind'], 'removed'=>$removed, 'skipped'=>count($preview['ids'])-$removed, 'user'=>get_current_user_id()]);
        } finally { delete_option('wpc_cleanup_lock'); }
        $this->redirect('done');
    }
    public function render(): void {
        if (!current_user_can('manage_options')) { return; }
        if (is_multisite()) { echo '<div class="wrap"><h1>WordPress Cleanup</h1><p>' . esc_html__('Multisite is not supported in this release.', 'wordpress-cleanup') . '</p></div>'; return; }
        $tables = WPC_Cleaner::tables();
        $preview = get_transient($this->key());
        $history = get_option(WPC_Cleaner::LOG, []);
        $categories = WPC_Cleaner::categories();
        $status = isset($_GET['wpc_status']) && is_string($_GET['wpc_status']) ? sanitize_key(wp_unslash($_GET['wpc_status'])) : '';
        require __DIR__ . '/view.php';
    }
}
