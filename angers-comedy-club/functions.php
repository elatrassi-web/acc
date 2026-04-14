<?php
/**
 * Theme functions and definitions.
 */

if ( ! function_exists( 'angers_comedy_club_setup' ) ) :
    function angers_comedy_club_setup() {
        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        // Let WordPress manage the document title.
        add_theme_support( 'title-tag' );

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support( 'post-thumbnails' );

        // Register navigation menus.
        register_nav_menus( array(
            'primary' => esc_html__( 'Primary Menu', 'angers-comedy-club' ),
            'footer'  => esc_html__( 'Footer Menu', 'angers-comedy-club' ),
        ) );

        // Add support for core custom logo.
        add_theme_support( 'custom-logo', array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ) );
    }
endif;
add_action( 'after_setup_theme', 'angers_comedy_club_setup' );

/**
 * Enqueue scripts and styles.
 */
function angers_comedy_club_scripts() {
    wp_enqueue_style( 'angers-comedy-club-style', get_stylesheet_uri(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'angers_comedy_club_scripts' );

// Further implementation for CPTs and Meta boxes will be added here.

/**
 * Register Custom Post Types: Events and Reservations.
 */
function angers_comedy_club_register_cpts() {
    // Event CPT
    $event_labels = array(
        'name'               => 'Events',
        'singular_name'      => 'Event',
        'menu_name'          => 'Events',
        'name_admin_bar'     => 'Event',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Event',
        'new_item'           => 'New Event',
        'edit_item'          => 'Edit Event',
        'view_item'          => 'View Event',
        'all_items'          => 'All Events',
        'search_items'       => 'Search Events',
        'not_found'          => 'No events found.',
        'not_found_in_trash' => 'No events found in Trash.'
    );

    $event_args = array(
        'labels'             => $event_labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'events' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-tickets-alt',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,
    );
    register_post_type( 'event', $event_args );

    // Reservation CPT (Private)
    $reservation_labels = array(
        'name'               => 'Reservations',
        'singular_name'      => 'Reservation',
        'menu_name'          => 'Reservations',
        'name_admin_bar'     => 'Reservation',
        'all_items'          => 'All Reservations',
    );

    $reservation_args = array(
        'labels'             => $reservation_labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'capability_type'    => 'post',
        'hierarchical'       => false,
        'menu_icon'          => 'dashicons-clipboard',
        'supports'           => array( 'title' ),
    );
    register_post_type( 'reservation', $reservation_args );
}
add_action( 'init', 'angers_comedy_club_register_cpts' );

/**
 * Add Meta Boxes for Event CPT.
 */
function angers_comedy_club_add_event_metaboxes() {
    add_meta_box(
        'event_details_meta_box',
        'Event Details',
        'angers_comedy_club_event_details_callback',
        'event',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'angers_comedy_club_add_event_metaboxes' );

function angers_comedy_club_event_details_callback( $post ) {
    wp_nonce_field( 'angers_comedy_club_save_event_meta', 'event_meta_nonce' );

    $event_date = get_post_meta( $post->ID, '_event_date', true );
    $event_time = get_post_meta( $post->ID, '_event_time', true );
    $event_price = get_post_meta( $post->ID, '_event_price', true );
    $event_total_seats = get_post_meta( $post->ID, '_event_total_seats', true );

    ?>
    <p>
        <label for="event_date">Date:</label><br>
        <input type="date" id="event_date" name="event_date" value="<?php echo esc_attr( $event_date ); ?>" style="width:100%;" />
    </p>
    <p>
        <label for="event_time">Time:</label><br>
        <input type="time" id="event_time" name="event_time" value="<?php echo esc_attr( $event_time ); ?>" style="width:100%;" />
    </p>
    <p>
        <label for="event_price">Price (€):</label><br>
        <input type="number" step="0.01" id="event_price" name="event_price" value="<?php echo esc_attr( $event_price ); ?>" style="width:100%;" />
    </p>
    <p>
        <label for="event_total_seats">Total Seats:</label><br>
        <input type="number" id="event_total_seats" name="event_total_seats" value="<?php echo esc_attr( $event_total_seats ); ?>" style="width:100%;" />
    </p>
    <?php
}

/**
 * Save Meta Box Data.
 */
function angers_comedy_club_save_event_meta( $post_id ) {
    if ( ! isset( $_POST['event_meta_nonce'] ) || ! wp_verify_nonce( $_POST['event_meta_nonce'], 'angers_comedy_club_save_event_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['event_date'] ) ) {
        update_post_meta( $post_id, '_event_date', sanitize_text_field( $_POST['event_date'] ) );
    }
    if ( isset( $_POST['event_time'] ) ) {
        update_post_meta( $post_id, '_event_time', sanitize_text_field( $_POST['event_time'] ) );
    }
    if ( isset( $_POST['event_price'] ) ) {
        update_post_meta( $post_id, '_event_price', sanitize_text_field( $_POST['event_price'] ) );
    }
    if ( isset( $_POST['event_total_seats'] ) ) {
        update_post_meta( $post_id, '_event_total_seats', intval( $_POST['event_total_seats'] ) );
    }
}
add_action( 'save_post', 'angers_comedy_club_save_event_meta' );

/**
 * Add Meta Boxes for Reservation CPT.
 */
function angers_comedy_club_add_reservation_metaboxes() {
    add_meta_box(
        'reservation_details_meta_box',
        'Reservation Details',
        'angers_comedy_club_reservation_details_callback',
        'reservation',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'angers_comedy_club_add_reservation_metaboxes' );

function angers_comedy_club_reservation_details_callback( $post ) {
    $event_id = get_post_meta( $post->ID, '_res_event_id', true );
    $user_name = get_post_meta( $post->ID, '_res_user_name', true );
    $user_email = get_post_meta( $post->ID, '_res_user_email', true );
    $ticket_count = get_post_meta( $post->ID, '_res_ticket_count', true );

    $event_title = $event_id ? get_the_title( $event_id ) : 'N/A';

    ?>
    <p><strong>Event:</strong> <?php echo esc_html( $event_title ); ?> (ID: <?php echo esc_html( $event_id ); ?>)</p>
    <p><strong>Name:</strong> <?php echo esc_html( $user_name ); ?></p>
    <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $user_email ); ?>"><?php echo esc_html( $user_email ); ?></a></p>
    <p><strong>Tickets Booked:</strong> <?php echo esc_html( $ticket_count ); ?></p>
    <?php
}

/**
 * Handle custom booking form submission natively (No Plugins).
 */
function angers_comedy_club_handle_booking() {
    if ( ! isset( $_POST['booking_nonce'] ) || ! wp_verify_nonce( $_POST['booking_nonce'], 'submit_booking_nonce' ) ) {
        wp_die( 'Security check failed.' );
    }

    $event_id = isset( $_POST['event_id'] ) ? intval( $_POST['event_id'] ) : 0;
    $user_name = isset( $_POST['user_name'] ) ? sanitize_text_field( $_POST['user_name'] ) : '';
    $user_email = isset( $_POST['user_email'] ) ? sanitize_email( $_POST['user_email'] ) : '';
    $ticket_count = isset( $_POST['ticket_count'] ) ? intval( $_POST['ticket_count'] ) : 1;

    if ( ! $event_id || empty( $user_name ) || empty( $user_email ) || $ticket_count < 1 ) {
        wp_redirect( add_query_arg( 'booking', 'error', get_permalink( $event_id ) ) . '#reserver' );
        die();
    }

    // Check availability
    $total_seats = (int) get_post_meta( $event_id, '_event_total_seats', true );
    $booked_seats = (int) get_post_meta( $event_id, '_event_booked_seats', true );
    $available_seats = $total_seats - $booked_seats;

    if ( $ticket_count > $available_seats ) {
        wp_redirect( add_query_arg( 'booking', 'soldout', get_permalink( $event_id ) ) . '#reserver' );
        die();
    }

    // Insert Reservation Post
    $reservation_title = sprintf( 'Booking: %s - %s', get_the_title( $event_id ), $user_name );
    $reservation_data = array(
        'post_title'   => $reservation_title,
        'post_type'    => 'reservation',
        'post_status'  => 'publish',
    );
    $reservation_id = wp_insert_post( $reservation_data );

    if ( ! is_wp_error( $reservation_id ) ) {
        // Save Reservation Meta
        update_post_meta( $reservation_id, '_res_event_id', $event_id );
        update_post_meta( $reservation_id, '_res_user_name', $user_name );
        update_post_meta( $reservation_id, '_res_user_email', $user_email );
        update_post_meta( $reservation_id, '_res_ticket_count', $ticket_count );

        // Update Event Booked Seats
        update_post_meta( $event_id, '_event_booked_seats', $booked_seats + $ticket_count );

        wp_redirect( add_query_arg( 'booking', 'success', get_permalink( $event_id ) ) . '#reserver' );
        die();
    } else {
        wp_redirect( add_query_arg( 'booking', 'error', get_permalink( $event_id ) ) . '#reserver' );
        die();
    }
}
add_action( 'admin_post_nopriv_process_booking', 'angers_comedy_club_handle_booking' );
add_action( 'admin_post_process_booking', 'angers_comedy_club_handle_booking' );
