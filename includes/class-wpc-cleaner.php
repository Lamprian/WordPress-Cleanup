<?php
if (!defined('ABSPATH')) { exit; }

final class WPC_Cleaner {
    public const LIMIT = 200;
    public const LOG = 'wpc_cleanup_history_v1';

    public static function categories(): array {
        return [
            'revisions' => __('Post/page revisions', 'wordpress-cleanup'),
            'drafts' => __('Old automatic drafts', 'wordpress-cleanup'),
            'spam' => __('Old spam comments', 'wordpress-cleanup'),
            'trash_comments' => __('Old trashed comments', 'wordpress-cleanup'),
            'transients' => __('Expired local transients', 'wordpress-cleanup'),
        ];
    }

    // Περιορίζουμε τις ενέργειες σε συγκεκριμένες κατηγορίες και μικρές παρτίδες.
    public static function candidates(string $kind, int $days): array {
        global $wpdb;
        $cutoff = gmdate('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS);
        switch ($kind) {
            case 'revisions':
                return $wpdb->get_col($wpdb->prepare("SELECT r.ID FROM {$wpdb->posts} r INNER JOIN {$wpdb->posts} p ON p.ID=r.post_parent WHERE r.post_type='revision' AND p.post_type IN ('post','page') AND r.post_date_gmt < %s AND r.post_date_gmt <> '0000-00-00 00:00:00' AND r.post_name NOT LIKE %s AND EXISTS (SELECT 1 FROM {$wpdb->posts} newer WHERE newer.post_parent=r.post_parent AND newer.post_type='revision' AND newer.ID>r.ID AND newer.post_name NOT LIKE %s) ORDER BY r.ID LIMIT %d", $cutoff, '%-autosave%', '%-autosave%', self::LIMIT));
            case 'drafts':
                // Τα auto-drafts συχνά έχουν μηδενική GMT ημερομηνία· χρησιμοποιούμε τοπική ώρα.
                $local = wp_date('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS);
                return $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status='auto-draft' AND post_date < %s AND post_date <> '0000-00-00 00:00:00' ORDER BY ID LIMIT %d", $local, self::LIMIT));
            case 'spam':
            case 'trash_comments':
                $status = $kind === 'spam' ? 'spam' : 'trash';
                return $wpdb->get_col($wpdb->prepare("SELECT comment_ID FROM {$wpdb->comments} WHERE comment_approved=%s AND comment_type IN ('','comment') AND comment_date_gmt < %s AND comment_date_gmt <> '0000-00-00 00:00:00' ORDER BY comment_ID LIMIT %d", $status, $cutoff, self::LIMIT));
            case 'transients':
                if (wp_using_ext_object_cache()) { return []; }
                return $wpdb->get_col($wpdb->prepare("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND CAST(option_value AS UNSIGNED) BETWEEN 1 AND %d ORDER BY option_id LIMIT %d", $wpdb->esc_like('_transient_timeout_') . '%', time()-1, self::LIMIT));
        }
        return [];
    }

    // Επανέλεγχος πριν από κάθε μη αναστρέψιμη αλλαγή.
    public static function remove(string $kind, string $id, int $days): bool {
        global $wpdb;
        $cutoff = gmdate('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS);
        if ($kind === 'revisions' || $kind === 'drafts') {
            $post = get_post((int) $id);
            if (!$post) { return false; }
            if ($kind === 'revisions') {
                $parent = get_post($post->post_parent);
                if ($post->post_type !== 'revision' || !$parent || !in_array($parent->post_type, ['post','page'], true) || $post->post_date_gmt >= $cutoff || $post->post_date_gmt === '0000-00-00 00:00:00' || wp_is_post_autosave($post)) { return false; }
                $newer = $wpdb->get_var($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_parent=%d AND post_type='revision' AND ID>%d AND post_name NOT LIKE %s LIMIT 1", $post->post_parent, $post->ID, '%-autosave%'));
                return $newer && (bool) wp_delete_post_revision($post->ID);
            }
            if (!in_array($post->post_type, ['post','page'], true) || $post->post_status !== 'auto-draft' || $post->post_date >= wp_date('Y-m-d H:i:s', time()-$days*DAY_IN_SECONDS) || $post->post_date === '0000-00-00 00:00:00') { return false; }
            return (bool) wp_delete_post($post->ID, true);
        }
        if (in_array($kind, ['spam','trash_comments'], true)) {
            $comment = get_comment((int) $id);
            if (!$comment || $comment->comment_approved !== ($kind === 'spam' ? 'spam' : 'trash') || !in_array($comment->comment_type, ['', 'comment'], true) || $comment->comment_date_gmt >= $cutoff || $comment->comment_date_gmt === '0000-00-00 00:00:00') { return false; }
            return (bool) wp_delete_comment($comment->comment_ID, true);
        }
        if ($kind === 'transients' && !wp_using_ext_object_cache() && str_starts_with($id, '_transient_timeout_')) {
            $name = substr($id, strlen('_transient_timeout_'));
            $timeout = get_option($id, false);
            if ($name === '' || !is_numeric($timeout) || (int) $timeout <= 0 || (int) $timeout >= time()) { return false; }
            return delete_transient($name);
        }
        return false;
    }

    public static function tables(): array {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare('SHOW TABLE STATUS LIKE %s', $wpdb->esc_like($wpdb->prefix) . '%'), ARRAY_A) ?: [];
    }

    public static function log(array $entry): void {
        $history = get_option(self::LOG, []);
        if (!is_array($history)) { $history = []; }
        array_unshift($history, $entry);
        update_option(self::LOG, array_slice($history, 0, 50), false);
    }
}
