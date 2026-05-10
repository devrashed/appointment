<?php
/**
 * Plugin Name: Appointment Booking
 * Description: Simple appointment booking plugin with a popup form and custom post type.
 * Version:     1.0.0
 * Author:      Your Name
 * Text Domain: appointment
 */

defined( 'ABSPATH' ) || exit;

define( 'APPT_VERSION', '1.0.0' );
define( 'APPT_PATH',    plugin_dir_path( __FILE__ ) );
define( 'APPT_URL',     plugin_dir_url( __FILE__ ) );

require_once APPT_PATH . 'includes/class-appointment-cpt.php';
require_once APPT_PATH . 'includes/class-appointment-shortcode.php';
require_once APPT_PATH . 'includes/class-appointment-ajax.php';
require_once APPT_PATH . 'includes/class-appointment-admin.php';
require_once APPT_PATH . 'includes/class-appointment-plugin.php';

function appointment_init() {
    Appointment_Plugin::instance();
}
add_action( 'plugins_loaded', 'appointment_init' );
