<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tqm-admin-wrap">
    <h1 class="wp-heading-inline"><?php esc_html_e( 'Quotes', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h1>
    <hr class="wp-header-end">

    <?php
    // Status tabs
    $counts = array();
    foreach ( TRIOQUMA_Post_Type::get_all_statuses() as $s ) {
        $counts[$s] = wp_count_posts('trioquma_quote')->$s ?? 0;
    }
    $total = array_sum( $counts );
    $tabs  = array( 'all' => __('All','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce') . " ($total)" );
    $labels = array(
        TRIOQUMA_Post_Type::STATUS_PENDING   => __('Pending','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'),
        TRIOQUMA_Post_Type::STATUS_REVIEWING => __('Reviewing','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'),
        TRIOQUMA_Post_Type::STATUS_QUOTED    => __('Quoted','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'),
        TRIOQUMA_Post_Type::STATUS_ACCEPTED  => __('Accepted','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'),
        TRIOQUMA_Post_Type::STATUS_DECLINED  => __('Declined','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'),
        TRIOQUMA_Post_Type::STATUS_ORDERED   => __('Ordered','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'),
    );
    foreach ( $labels as $key => $label ) {
        $c = $counts[$key] ?? 0;
        $tabs[$key] = $label . ( $c ? " ($c)" : '' );
    }
    ?>
    <ul class="subsubsub">
        <?php foreach ( $tabs as $key => $label ) :
            $url = add_query_arg( array( 'page' => 'trioquma-quotes', 'status' => $key ), admin_url('admin.php') );
            $active = ( $status_filter === $key ) ? 'aria-current="page" class="current"' : '';
        ?>
            <li><a href="<?php echo esc_url($url); ?>"<?php echo esc_attr( $active ); ?>><?php echo esc_html($label); ?></a> |</li>
        <?php endforeach; ?>
    </ul>
    <br class="clear">

    <?php if ( empty( $quotes ) ) : ?>
        <p><?php esc_html_e( 'No quotes found.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>
    <?php else : ?>
    <table class="wp-list-table widefat fixed striped tqm-quote-table">
        <thead>
            <tr>
                <th><?php esc_html_e( 'Quote', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Customer', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Items', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Status', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Date', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Actions', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $quotes as $post ) :
                $q = TRIOQUMA_Quote::get( $post->ID );
                if ( ! $q ) continue;
                $items     = $q->items;
                $status_lbl = $labels[ $q->status ] ?? ucfirst( str_replace('trioquma-', '', $q->status) );
                $status_class = 'trioquma-status-' . sanitize_html_class( str_replace('trioquma-', '', $q->status) );
            ?>
            <tr>
                <td><strong>#<?php echo esc_html( $q->id ); ?></strong></td>
                <td>
                    <?php echo esc_html( $q->customer_name ); ?><br>
                    <small><?php echo esc_html( $q->customer_email ); ?></small>
                </td>
                <td><?php echo count( $items ); ?> <?php esc_html_e( 'product(s)', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></td>
                <td><span class="trioquma-badge <?php echo esc_attr($status_class); ?>"><?php echo esc_html($status_lbl); ?></span></td>
                <td><?php echo esc_html( date_i18n( get_option('date_format'), strtotime($q->created_at) ) ); ?></td>
                <td>
                    <a href="<?php echo esc_url( add_query_arg( array('page'=>'trioquma-quotes','quote_id'=>$q->id), admin_url('admin.php') ) ); ?>"
                       class="button button-small">
                        <?php esc_html_e( 'Review & Price', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
                    </a>
                    <?php if ( $q->order_id ) : ?>
                        <a href="<?php echo esc_url( admin_url('post.php?post='.$q->order_id.'&action=edit') ); ?>"
                           class="button button-small">
                            <?php esc_html_e( 'View Order', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
