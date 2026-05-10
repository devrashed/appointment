<?php
/**
 * Handles the [book_now] shortcode and asset loading.
 */

defined( 'ABSPATH' ) || exit;

class Appointment_Shortcode {

    public function __construct() {
        add_shortcode( 'book_now', array( $this, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
    }

    public function enqueue() {
        wp_enqueue_style(
            'appointment-css',
            APPT_URL . 'assets/css/appointment.css',
            array(),
            APPT_VERSION
        );

        wp_enqueue_script(
            'appointment-js',
            APPT_URL . 'assets/js/appointment.js',
            array( 'jquery' ),
            APPT_VERSION,
            true
        );

        wp_localize_script( 'appointment-js', 'ApptData', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'appt_nonce' ),
        ) );
    }

    public function render( $atts ) {
        ob_start();
        ?>
        <button id="appt-book-btn" class="appt-btn">Book Now</button>

        <div id="appt-overlay" class="appt-overlay" style="display:none;">
            <div class="appt-modal">
                <button class="appt-close" aria-label="Close">&times;</button>
                <h2>Book an Appointment</h2>
                <form id="appt-form" novalidate>
                    <div class="appt-field">
                        <label for="appt-name">Full Name</label>
                        <input type="text" id="appt-name" name="full_name"
                               placeholder="Enter your full name" required>
                    </div>
                    <div class="appt-field">
                        <label for="appt-email">Email Address</label>
                        <input type="email" id="appt-email" name="email"
                               placeholder="Enter your email" required>
                    </div>
                    <div class="appt-field">
                        <label for="appt-phone">Phone Number</label>
                        <input type="tel" id="appt-phone" name="phone"
                               placeholder="Enter your phone number" required>
                    </div>
                    <div class="appt-field">
                        <label for="appt-service">Service</label>
                        <select id="appt-service" name="service" required>
                            <option value="">-- Select a Service --</option>
                            <option value="iPhone Screen Repair">iPhone Screen Repair</option>
                            <option value="iPad Repair">iPad Repair</option>
                        </select>
                    </div>
                    <div class="appt-field">
                        <label for="appt-date">Date</label>
                        <input type="date" id="appt-date" name="date" required>
                    </div>
                    <div class="appt-field">
                        <label>Time</label>
                        <div class="appt-time-row">
                            <select id="appt-hour" name="time_hour" required>
                                <option value="">Hour</option>
                                <?php for ( $h = 1; $h <= 12; $h++ ) : $hh = str_pad( $h, 2, '0', STR_PAD_LEFT ); ?>
                                <option value="<?php echo esc_attr( $hh ); ?>"><?php echo esc_html( $hh ); ?></option>
                                <?php endfor; ?>
                            </select>
                            <select id="appt-minute" name="time_minute" required>
                                <option value="">Min</option>
                                <option value="00">00</option>
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                            </select>
                            <select id="appt-ampm" name="time_ampm" required>
                                <option value="">AM/PM</option>
                                <option value="AM">AM</option>
                                <option value="PM">PM</option>
                            </select>
                        </div>
                    </div>
                    <div id="appt-message" class="appt-message" role="alert"></div>
                    <button type="submit" class="appt-btn appt-submit">Confirm Booking</button>
                </form>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
