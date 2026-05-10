<?php
/**
 * Registers the 'appoint' custom post type.
 */

defined( 'ABSPATH' ) || exit;

class Appointment_CPT {

    public function __construct() {
        add_action( 'init', array( $this, 'register' ) );
    }

    public function register() {
        $labels = array(
            'name'               => 'Appointments',
            'singular_name'      => 'Appointment',
            'add_new_item'       => 'Add New Appointment',
            'edit_item'          => 'Edit Appointment',
            'new_item'           => 'New Appointment',
            'search_items'       => 'Search Appointments',
            'not_found'          => 'No appointments found',
            'not_found_in_trash' => 'No appointments found in Trash',
        );

        register_post_type( 'appoint', array(
            'labels'       => $labels,
            'public'       => false,
            'show_ui'      => true,
            'show_in_menu' => true,
            'menu_icon'    => 'dashicons-calendar-alt',
            'supports'     => array( 'title' ),
            'has_archive'  => false,
        ) );
    }
}
