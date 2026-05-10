<?php
/**
 * Handles AJAX form submission and saves data to the 'appoint' post type.
 */

defined( 'ABSPATH' ) || exit;

class Appointment_Ajax {

    public function __construct() {
        add_action( 'wp_ajax_appt_save',        array( $this, 'save' ) );
        add_action( 'wp_ajax_nopriv_appt_save', array( $this, 'save' ) );
    }

    public function save() {
        check_ajax_referer( 'appt_nonce', 'nonce' );

        $full_name   = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
        $email       = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
        $phone       = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
        $service     = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
        $date        = sanitize_text_field( wp_unslash( $_POST['date'] ?? '' ) );
        $time_hour   = sanitize_text_field( wp_unslash( $_POST['time_hour'] ?? '' ) );
        $time_minute = sanitize_text_field( wp_unslash( $_POST['time_minute'] ?? '' ) );
        $time_ampm   = sanitize_text_field( wp_unslash( $_POST['time_ampm'] ?? '' ) );

        $allowed_services = array( 'iPhone Screen Repair', 'iPad Repair' );
        $allowed_hours    = array( '01','02','03','04','05','06','07','08','09','10','11','12' );
        $allowed_minutes  = array( '00', '15', '30', '45' );
        $allowed_ampm     = array( 'AM', 'PM' );

        if ( ! $full_name || ! $email || ! $phone || ! $service || ! $date || ! $time_hour || ! $time_minute || ! $time_ampm ) {
            wp_send_json_error( array( 'message' => 'All fields are required.' ) );
        }

        if ( ! is_email( $email ) ) {
            wp_send_json_error( array( 'message' => 'Invalid email address.' ) );
        }

        if ( ! in_array( $service, $allowed_services, true ) ) {
            wp_send_json_error( array( 'message' => 'Invalid service selected.' ) );
        }

        if ( ! in_array( $time_hour, $allowed_hours, true ) || ! in_array( $time_minute, $allowed_minutes, true ) || ! in_array( $time_ampm, $allowed_ampm, true ) ) {
            wp_send_json_error( array( 'message' => 'Invalid time selected.' ) );
        }

        $time = $time_hour . ':' . $time_minute . ' ' . $time_ampm;

        $post_id = wp_insert_post( array(
            'post_title'  => $full_name . ' — ' . $date,
            'post_type'   => 'appoint',
            'post_status' => 'publish',
        ) );

        if ( is_wp_error( $post_id ) ) {
            wp_send_json_error( array( 'message' => 'Could not save appointment. Please try again.' ) );
        }

        update_post_meta( $post_id, '_appt_full_name', $full_name );
        update_post_meta( $post_id, '_appt_email',     $email );
        update_post_meta( $post_id, '_appt_phone',     $phone );
        update_post_meta( $post_id, '_appt_service',   $service );
        update_post_meta( $post_id, '_appt_date',      $date );
        update_post_meta( $post_id, '_appt_time',      $time );
        update_post_meta( $post_id, '_appt_status',    'pending' );

        wp_send_json_success( array( 'message' => 'Appointment booked successfully!' ) );
    }
}
