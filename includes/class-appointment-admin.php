<?php
/**
 * Admin list columns and meta box for viewing / updating appointments.
 */

defined( 'ABSPATH' ) || exit;

class Appointment_Admin {

    public function __construct() {
        add_filter( 'manage_appoint_posts_columns',       array( $this, 'columns' ) );
        add_action( 'manage_appoint_posts_custom_column', array( $this, 'column_data' ), 10, 2 );
        add_action( 'add_meta_boxes',                     array( $this, 'register_meta_box' ) );
        add_action( 'save_post_appoint',                  array( $this, 'save_meta' ), 10, 2 );
    }

    /* ── Admin list columns ────────────────────────────────────────── */

    public function columns( $columns ) {
        unset( $columns['date'] );

        return array_merge( $columns, array(
            'appt_full_name' => 'Full Name',
            'appt_email'     => 'Email',
            'appt_phone'     => 'Phone',
            'appt_service'   => 'Service',
            'appt_date'      => 'Date',
            'appt_time'      => 'Time',
            'appt_status'    => 'Status',
        ) );
    }

    public function column_data( $column, $post_id ) {
        $map = array(
            'appt_full_name' => '_appt_full_name',
            'appt_email'     => '_appt_email',
            'appt_phone'     => '_appt_phone',
            'appt_service'   => '_appt_service',
            'appt_date'      => '_appt_date',
            'appt_time'      => '_appt_time',
            'appt_status'    => '_appt_status',
        );

        if ( isset( $map[ $column ] ) ) {
            echo esc_html( get_post_meta( $post_id, $map[ $column ], true ) );
        }
    }

    /* ── Meta box ──────────────────────────────────────────────────── */

    public function register_meta_box() {
        add_meta_box(
            'appt-details',
            'Appointment Details',
            array( $this, 'meta_box_html' ),
            'appoint',
            'normal',
            'high'
        );
    }

    public function meta_box_html( $post ) {
        $text_fields = array(
            '_appt_full_name' => array( 'label' => 'Full Name',     'type' => 'text'  ),
            '_appt_email'     => array( 'label' => 'Email Address', 'type' => 'email' ),
            '_appt_phone'     => array( 'label' => 'Phone Number',  'type' => 'tel'   ),
            '_appt_date'      => array( 'label' => 'Date',          'type' => 'date'  ),
            '_appt_time'      => array( 'label' => 'Time',          'type' => 'text'  ),
        );

        $service         = get_post_meta( $post->ID, '_appt_service', true );
        $service_options = array(
            'iPhone Screen Repair' => 'iPhone Screen Repair',
            'iPad Repair'          => 'iPad Repair',
        );

        $status          = get_post_meta( $post->ID, '_appt_status', true );
        $status_options  = array(
            'pending'   => 'Pending',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        );

        wp_nonce_field( 'appt_meta_save', 'appt_meta_nonce' );
        ?>
        <table class="form-table">
            <?php foreach ( $text_fields as $key => $field ) : ?>
            <tr>
                <th>
                    <label for="<?php echo esc_attr( $key ); ?>">
                        <?php echo esc_html( $field['label'] ); ?>
                    </label>
                </th>
                <td>
                    <input type="<?php echo esc_attr( $field['type'] ); ?>"
                           id="<?php echo esc_attr( $key ); ?>"
                           name="<?php echo esc_attr( $key ); ?>"
                           value="<?php echo esc_attr( get_post_meta( $post->ID, $key, true ) ); ?>"
                           class="regular-text">
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <th><label for="_appt_service">Service</label></th>
                <td>
                    <select id="_appt_service" name="_appt_service">
                        <?php foreach ( $service_options as $value => $label ) : ?>
                        <option value="<?php echo esc_attr( $value ); ?>"
                            <?php selected( $service, $value ); ?>>
                            <?php echo esc_html( $label ); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="_appt_status">Status</label></th>
                <td>
                    <select id="_appt_status" name="_appt_status">
                        <?php foreach ( $status_options as $value => $label ) : ?>
                        <option value="<?php echo esc_attr( $value ); ?>"
                            <?php selected( $status, $value ); ?>>
                            <?php echo esc_html( $label ); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </table>
        <?php
    }

    /* ── Save meta ─────────────────────────────────────────────────── */

    public function save_meta( $post_id, $post ) {
        if ( ! isset( $_POST['appt_meta_nonce'] ) ) {
            return;
        }

        if ( ! wp_verify_nonce( $_POST['appt_meta_nonce'], 'appt_meta_save' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $text_fields = array( '_appt_full_name', '_appt_phone', '_appt_date', '_appt_time' );

        foreach ( $text_fields as $field ) {
            if ( isset( $_POST[ $field ] ) ) {
                update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
            }
        }

        if ( isset( $_POST['_appt_email'] ) ) {
            update_post_meta( $post_id, '_appt_email', sanitize_email( wp_unslash( $_POST['_appt_email'] ) ) );
        }

        $allowed_services = array( 'iPhone Screen Repair', 'iPad Repair' );

        if ( isset( $_POST['_appt_service'] ) && in_array( $_POST['_appt_service'], $allowed_services, true ) ) {
            update_post_meta( $post_id, '_appt_service', $_POST['_appt_service'] );
        }

        $allowed_statuses = array( 'pending', 'confirmed', 'completed', 'cancelled' );

        if ( isset( $_POST['_appt_status'] ) && in_array( $_POST['_appt_status'], $allowed_statuses, true ) ) {
            update_post_meta( $post_id, '_appt_status', $_POST['_appt_status'] );
        }
    }
}
