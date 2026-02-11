<?php
class WCNP_Shortcode {
    public function __construct() {
        add_shortcode('woo_customer_notes', [$this, 'render_pinboard']);
    }

    public function render_pinboard() {
        if (!is_user_logged_in()) {
            return '<div class="wcnp-login-msg">Please log in to view your notification board.</div>';
        }

        $current_user = wp_get_current_user();
        $read_notes = get_user_meta($current_user->ID, '_wcnp_read_notes', true);
        if (!is_array($read_notes)) {
            $read_notes = [];
        }
        
        $orders = wc_get_orders(['customer' => $current_user->ID, 'limit' => -1, 'status' => array_keys(wc_get_order_statuses())]); // Get all valid statuses
        $all_notes = [];

        foreach ($orders as $order) {
            // Ensure we have an order object
            if (!is_a($order, 'WC_Order')) continue;

            $notes = wc_get_order_notes(['order_id' => $order->get_id(), 'type' => 'customer']);
            foreach ($notes as $note) {
                // Add order details to the note object for easy access
                $note->order_number = $order->get_order_number();
                $order_date = $order->get_date_created();
                $note->order_date = $order_date ? $order_date->date('F j, Y') : '';
                $note->order_total = wc_price($order->get_total());
                $all_notes[] = $note;
            }
        }

        usort($all_notes, function($a, $b) {
            return strtotime($b->date_created) - strtotime($a->date_created);
        });

        ob_start();
        ?>
        <div class="wcnp-container">
            <div class="wcnp-grid">
                <?php if (empty($all_notes)): ?>
                    <p class="wcnp-empty">Your notification board is currently empty.</p>
                <?php else: ?>
                    <?php foreach ($all_notes as $note): 
                        $is_read = in_array($note->id, $read_notes, true);
                        // Use the admin display name from settings, fallback to 'Store Admin'
                        $admin_display_name = sanitize_text_field(get_option('wcnp_admin_display_name', 'Store Admin'));
                        if ($admin_display_name === '') {
                            $admin_display_name = 'Store Admin';
                        }
                        $note_content_text = wp_strip_all_tags((string) $note->content);
                    ?>
                        <div class="wcnp-card <?php echo $is_read ? 'read' : 'unread'; ?>" 
                             data-id="<?php echo esc_attr(absint($note->id)); ?>" 
                             data-content="<?php echo esc_attr($note_content_text); ?>"
                             data-author="<?php echo esc_attr($admin_display_name); ?>"
                             data-date="<?php echo esc_attr(date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($note->date_created))); ?>"
                             data-order-number="<?php echo esc_attr($note->order_number); ?>"
                             data-order-date="<?php echo esc_attr($note->order_date); ?>"
                             data-order-total="<?php echo esc_attr($note->order_total); ?>">
                            
                            <div class="wcnp-badge"></div>
                            
                            <div class="wcnp-card-header">
                                <span class="wcnp-order-info">
                                    Order #<?php echo esc_html($note->order_number); ?>
                                </span>
                                <span class="wcnp-author"><?php echo esc_html($admin_display_name); ?></span>
                                <span class="wcnp-date"><?php echo esc_html(date_i18n('M j, Y', strtotime($note->date_created))); ?></span>
                            </div>
                            
                            <p class="wcnp-excerpt"><?php echo esc_html(wp_trim_words($note_content_text, 12, '...')); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Modal Structure -->
        <div id="wcnp-modal" class="wcnp-modal-overlay">
            <div class="wcnp-modal-content">
                <button class="wcnp-close" aria-label="Close">&times;</button>
                <div class="wcnp-modal-body">
                    <span id="wcnp-modal-meta"></span>
                    <h2 id="wcnp-modal-author"></h2>
                    <div id="wcnp-modal-order-details"></div>
                    <div id="wcnp-modal-text"></div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
