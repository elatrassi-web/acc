<?php
/**
 * The template for displaying the event archive.
 */
get_header(); ?>

<div class="container mt-3 mb-3">
    <header class="page-header text-center mb-3">
        <h1 class="page-title">Tous nos Événements</h1>
        <p>Découvrez notre programmation complète et réservez vos places.</p>
    </header>

    <div class="events-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-md);">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                $event_date = get_post_meta( get_the_ID(), '_event_date', true );
                $event_time = get_post_meta( get_the_ID(), '_event_time', true );
                $event_price = get_post_meta( get_the_ID(), '_event_price', true );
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
                        <div class="event-meta" style="margin-bottom: var(--spacing-xs); display:flex; justify-content: space-between; align-items:center;">
                            <?php if ( $event_date ) : ?>
                                <span style="color: var(--color-bright-orange); font-weight: bold;">
                                    <?php echo esc_html( date_i18n( 'd M Y', strtotime( $event_date ) ) ); ?>
                                </span>
                            <?php endif; ?>
                            <?php if ( $event_price ) : ?>
                                <span style="font-weight:bold; color: var(--color-dark-navy);"><?php echo esc_html( $event_price ); ?> €</span>
                            <?php endif; ?>
                        </div>
                        <div class="event-excerpt" style="margin-bottom: var(--spacing-sm);">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn" style="width: 100%;">Réserver</a>
                    </div>
                </article>
                <?php
            endwhile;

            echo '<div class="pagination mt-3 text-center">';
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => 'Précédent',
                'next_text' => 'Suivant',
            ) );
            echo '</div>';

        else :
            echo '<p class="text-center">Aucun événement trouvé.</p>';
        endif;
        ?>
    </div>
</div>

<?php
get_footer();
