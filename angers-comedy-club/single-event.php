<?php
/**
 * The template for displaying a single event and the booking form.
 */
get_header(); ?>

<div class="container mt-3 mb-3">
    <?php
    while ( have_posts() ) :
        the_post();

        $event_date = get_post_meta( get_the_ID(), '_event_date', true );
        $event_time = get_post_meta( get_the_ID(), '_event_time', true );
        $event_price = get_post_meta( get_the_ID(), '_event_price', true );
        $total_seats = (int) get_post_meta( get_the_ID(), '_event_total_seats', true );
        $booked_seats = (int) get_post_meta( get_the_ID(), '_event_booked_seats', true );

        $available_seats = $total_seats - $booked_seats;
        $is_sold_out = $available_seats <= 0;
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="display: grid; grid-template-columns: 1fr; gap: var(--spacing-md); background: var(--color-white); padding: var(--spacing-md); border-radius: var(--border-radius); box-shadow: 0 2px 10px rgba(0,0,0,0.05);">

            <div class="event-details">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="event-thumbnail mb-3">
                        <?php the_post_thumbnail( 'large', array('style' => 'width:100%; max-height:400px; object-fit:cover; border-radius: var(--border-radius);') ); ?>
                    </div>
                <?php endif; ?>

                <header class="entry-header mb-2">
                    <?php the_title( '<h1 class="entry-title" style="font-size: 2.5rem;">', '</h1>' ); ?>
                </header>

                <div class="event-meta-info mb-3" style="display: flex; flex-wrap: wrap; gap: var(--spacing-sm); background: var(--color-gray); padding: var(--spacing-sm); border-radius: var(--border-radius);">
                    <?php if ( $event_date ) : ?>
                        <div><strong>Date:</strong> <?php echo esc_html( date_i18n( 'd F Y', strtotime( $event_date ) ) ); ?></div>
                    <?php endif; ?>
                    <?php if ( $event_time ) : ?>
                        <div><strong>Heure:</strong> <?php echo esc_html( $event_time ); ?></div>
                    <?php endif; ?>
                    <?php if ( $event_price ) : ?>
                        <div><strong>Prix:</strong> <?php echo esc_html( $event_price ); ?> €</div>
                    <?php endif; ?>
                    <div>
                        <strong>Places disponibles:</strong>
                        <?php if ( $is_sold_out ) : ?>
                            <span style="color: red; font-weight: bold;">COMPLET</span>
                        <?php else : ?>
                            <?php echo esc_html( $available_seats ); ?> / <?php echo esc_html( $total_seats ); ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </div>

            <div class="event-booking-form-container" id="reserver" style="background: var(--color-light-blue); padding: var(--spacing-md); border-radius: var(--border-radius);">
                <h2 class="mb-2 text-center" style="color: var(--color-dark-navy);">Réserver des places</h2>

                <?php
                // Display success or error messages
                if ( isset( $_GET['booking'] ) ) {
                    if ( $_GET['booking'] == 'success' ) {
                        echo '<div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">Réservation confirmée avec succès !</div>';
                    } elseif ( $_GET['booking'] == 'error' ) {
                        echo '<div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">Erreur lors de la réservation. Veuillez réessayer.</div>';
                    } elseif ( $_GET['booking'] == 'soldout' ) {
                        echo '<div style="background: #fff3cd; color: #856404; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">Désolé, il n\'y a pas assez de places disponibles.</div>';
                    }
                }
                ?>

                <?php if ( ! $is_sold_out ) : ?>
                    <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="POST" class="custom-booking-form" style="display: flex; flex-direction: column; gap: var(--spacing-sm);">
                        <input type="hidden" name="action" value="process_booking">
                        <input type="hidden" name="event_id" value="<?php echo esc_attr( get_the_ID() ); ?>">
                        <?php wp_nonce_field( 'submit_booking_nonce', 'booking_nonce' ); ?>

                        <div>
                            <label for="user_name" style="display: block; margin-bottom: 0.25rem; font-weight: bold;">Nom complet</label>
                            <input type="text" id="user_name" name="user_name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px;">
                        </div>

                        <div>
                            <label for="user_email" style="display: block; margin-bottom: 0.25rem; font-weight: bold;">Adresse Email</label>
                            <input type="email" id="user_email" name="user_email" required style="width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px;">
                        </div>

                        <div>
                            <label for="ticket_count" style="display: block; margin-bottom: 0.25rem; font-weight: bold;">Nombre de places</label>
                            <input type="number" id="ticket_count" name="ticket_count" min="1" max="<?php echo esc_attr( $available_seats ); ?>" value="1" required style="width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px;">
                        </div>

                        <button type="submit" class="btn mt-2" style="width: 100%; font-size: 1.1rem;">Confirmer la réservation</button>
                    </form>
                <?php else : ?>
                    <p class="text-center" style="font-size: 1.25rem; font-weight: bold; color: red;">Cet événement est complet.</p>
                <?php endif; ?>
            </div>

        </article>
        <?php
    endwhile;
    ?>
</div>

<style>
@media (min-width: 768px) {
    #post-<?php the_ID(); ?> {
        grid-template-columns: 2fr 1fr;
    }
}
</style>

<?php
get_footer();
