<?php
/**
 * Facade class — boots all plugin components.
 */

defined( 'ABSPATH' ) || exit;

class Appointment_Plugin {

    private static $instance = null;
    private $cpt;
    private $shortcode;
    private $ajax;
    private $admin;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->cpt       = new Appointment_CPT();
        $this->shortcode = new Appointment_Shortcode();
        $this->ajax      = new Appointment_Ajax();
        $this->admin     = new Appointment_Admin();
    }

    private function __clone() {}
}
