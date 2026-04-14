<?php
/**
 * The template for displaying the front page.
 */
get_header(); ?>

<section class="hero-section text-center" style="background-color: var(--color-dark-navy); color: var(--color-white); padding: var(--spacing-xl) var(--spacing-sm);">
    <div class="container">
        <h1 style="color: var(--color-bright-orange); font-size: 3rem; margin-bottom: var(--spacing-sm);">Angers Comedy Club</h1>
        <p style="font-size: 1.25rem; margin-bottom: var(--spacing-md); color: var(--color-light-blue);">Le lieu incontournable de l'humour à Angers. Venez découvrir les meilleurs stand-uppers.</p>
        <a href="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>" class="btn">Voir les événements</a>
    </div>
</section>

<section class="upcoming-events-section mt-3 mb-3">
    <div class="container">
        <h2 class="text-center mb-3">Prochains Événements</h2>
        <div class="events-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-md);">
            <?php
            $args = array(
                'post_type'      => 'event',
                'posts_per_page' => 3,
                'meta_key'       => '_event_date',
                'orderby'        => 'meta_value',
                'order'          => 'ASC',
                // You would typically filter for upcoming dates only here in production
            );
            $events_query = new WP_Query( $args );

            if ( $events_query->have_posts() ) :
                while ( $events_query->have_posts() ) :
                    $events_query->the_post();
                    $event_date = get_post_meta( get_the_ID(), '_event_date', true );
                    $event_time = get_post_meta( get_the_ID(), '_event_time', true );
                    ?>
                    <article class="event-card" style="background: var(--color-white); border-radius: var(--border-radius); overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="event-thumbnail">
                                <?php the_post_thumbnail( 'medium', array('style' => 'width:100%; height:200px; object-fit:cover;') ); ?>
                            </div>
                        <?php else: ?>
                            <div class="event-thumbnail-placeholder" style="width:100%; height:200px; background-color:var(--color-dark-navy);"></div>
                        <?php endif; ?>
                        <div class="event-info" style="padding: var(--spacing-sm);">
                            <h3 style="font-size: 1.25rem; margin-bottom: var(--spacing-xs);"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <?php if ( $event_date || $event_time ) : ?>
                                <p style="color: var(--color-bright-orange); font-weight: bold; margin-bottom: var(--spacing-xs);">
                                    <?php echo esc_html( date_i18n( 'd F Y', strtotime( $event_date ) ) ); ?> à <?php echo esc_html( $event_time ); ?>
                                </p>
                            <?php endif; ?>
                            <div class="event-excerpt" style="margin-bottom: var(--spacing-sm);">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn" style="width: 100%;">Réserver</a>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="text-center">Aucun événement à venir pour le moment.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
