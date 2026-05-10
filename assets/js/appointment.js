jQuery( function ( $ ) {

    var $overlay = $( '#appt-overlay' );
    var $form    = $( '#appt-form' );
    var $message = $( '#appt-message' );

    /* ── Open modal ─────────────────────────────────────────── */
    $( '#appt-book-btn' ).on( 'click', function () {
        $overlay.fadeIn( 200 );
    } );

    /* ── Close modal (close button or overlay click) ─────────── */
    $( document ).on( 'click', '.appt-close, #appt-overlay', function ( e ) {
        if ( $( e.target ).is( '#appt-overlay' ) || $( e.target ).is( '.appt-close' ) ) {
            closeModal();
        }
    } );

    /* ── Close on Escape key ────────────────────────────────── */
    $( document ).on( 'keydown', function ( e ) {
        if ( e.key === 'Escape' ) {
            closeModal();
        }
    } );

    /* ── Form submit ────────────────────────────────────────── */
    $form.on( 'submit', function ( e ) {
        e.preventDefault();

        setMessage( '', '' );

        var hour   = $( '#appt-hour' ).val();
        var minute = $( '#appt-minute' ).val();
        var ampm   = $( '#appt-ampm' ).val();
        var time   = ( hour && minute && ampm ) ? hour + ':' + minute + ' ' + ampm : '';

        var data = {
            action:      'appt_save',
            nonce:       ApptData.nonce,
            full_name:   $( '#appt-name' ).val().trim(),
            email:       $( '#appt-email' ).val().trim(),
            phone:       $( '#appt-phone' ).val().trim(),
            service:     $( '#appt-service' ).val(),
            date:        $( '#appt-date' ).val(),
            time_hour:   hour,
            time_minute: minute,
            time_ampm:   ampm,
        };

        if ( ! data.full_name || ! data.email || ! data.phone || ! data.service || ! data.date || ! time ) {
            setMessage( 'Please fill in all fields.', 'error' );
            return;
        }

        var $btn = $form.find( '.appt-submit' );
        $btn.prop( 'disabled', true ).text( 'Submitting…' );

        $.post( ApptData.ajax_url, data )
            .done( function ( response ) {
                if ( response.success ) {
                    setMessage( response.data.message, 'success' );
                    $form[ 0 ].reset();
                    setTimeout( closeModal, 2000 );
                } else {
                    setMessage( response.data.message, 'error' );
                }
            } )
            .fail( function () {
                setMessage( 'Something went wrong. Please try again.', 'error' );
            } )
            .always( function () {
                $btn.prop( 'disabled', false ).text( 'Confirm Booking' );
            } );
    } );

    /* ── Helpers ────────────────────────────────────────────── */
    function closeModal() {
        $overlay.fadeOut( 200 );
        $form[ 0 ].reset();
        setMessage( '', '' );
    }

    function setMessage( text, type ) {
        $message
            .text( text )
            .removeClass( 'success error' )
            .addClass( type );
    }

} );
