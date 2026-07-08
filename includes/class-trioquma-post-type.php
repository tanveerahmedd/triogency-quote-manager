<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TRIOQUMA_Post_Type {

    const STATUS_PENDING   = 'trioquma-pending';
    const STATUS_REVIEWING = 'trioquma-reviewing';
    const STATUS_QUOTED    = 'trioquma-quoted';
    const STATUS_ACCEPTED  = 'trioquma-accepted';
    const STATUS_DECLINED  = 'trioquma-declined';
    const STATUS_ORDERED   = 'trioquma-ordered';
    const STATUS_EXPIRED   = 'trioquma-expired';

    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_post_type' ) );
        add_action( 'init', array( __CLASS__, 'register_statuses' ) );
    }

    public static function register_post_type() {
        register_post_type( 'trioquma_quote', array(
            'labels' => array(
                'name'               => __( 'Quotes',              'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'singular_name'      => __( 'Quote',               'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'menu_name'          => __( 'Quotes',              'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'add_new_item'       => __( 'New Quote',           'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'edit_item'          => __( 'Edit Quote',          'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'view_item'          => __( 'View Quote',          'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'search_items'       => __( 'Search Quotes',       'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'not_found'          => __( 'No quotes found.',    'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'not_found_in_trash' => __( 'No quotes in trash.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            ),
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => false,
            'capability_type' => 'post',
            'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
            'map_meta_cap'    => true,
            'supports'        => array( 'title', 'custom-fields' ),
            'has_archive'     => false,
            'rewrite'         => false,
            'query_var'       => false,
        ) );
    }

    public static function register_statuses() {

        register_post_status( self::STATUS_PENDING, array(
            'label'                     => __( 'Pending', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Pending <span class="count">(%s)</span>',
                'Pending <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );

        register_post_status( self::STATUS_REVIEWING, array(
            'label'                     => __( 'Reviewing', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Reviewing <span class="count">(%s)</span>',
                'Reviewing <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );

        register_post_status( self::STATUS_QUOTED, array(
            'label'                     => __( 'Quoted', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Quoted <span class="count">(%s)</span>',
                'Quoted <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );

        register_post_status( self::STATUS_ACCEPTED, array(
            'label'                     => __( 'Accepted', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Accepted <span class="count">(%s)</span>',
                'Accepted <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );

        register_post_status( self::STATUS_DECLINED, array(
            'label'                     => __( 'Declined', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Declined <span class="count">(%s)</span>',
                'Declined <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );

        register_post_status( self::STATUS_ORDERED, array(
            'label'                     => __( 'Ordered', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Ordered <span class="count">(%s)</span>',
                'Ordered <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );

        register_post_status( self::STATUS_EXPIRED, array(
            'label'                     => __( 'Expired', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'public'                    => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            /* translators: %s: number of quotes with this status */
            'label_count'               => _n_noop(
                'Expired <span class="count">(%s)</span>',
                'Expired <span class="count">(%s)</span>',
                'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'
            ),
        ) );
    }

    public static function get_all_statuses() {
        return array(
            self::STATUS_PENDING,
            self::STATUS_REVIEWING,
            self::STATUS_QUOTED,
            self::STATUS_ACCEPTED,
            self::STATUS_DECLINED,
            self::STATUS_ORDERED,
            self::STATUS_EXPIRED,
        );
    }
}
