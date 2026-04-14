<?php
/**
 * The template for displaying all pages (like About, Contact).
 */
get_header(); ?>

<div class="container mt-3 mb-3">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?> style="background: var(--color-white); padding: var(--spacing-md); border-radius: var(--border-radius); box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <header class="entry-header mb-3 text-center">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>

            <div class="entry-content">
                <?php
                the_content();
                ?>
            </div>
        </article>
        <?php
    endwhile;
    ?>
</div>

<?php
get_footer();
