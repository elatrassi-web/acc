<?php
/**
 * Footer template.
 */
?>
</main><!-- #primary -->

<footer class="site-footer">
    <div class="container footer-container">
        <div class="footer-widgets">
            <div class="footer-widget">
                <h3><?php bloginfo('name'); ?></h3>
                <p>Le meilleur de l'humour à Angers. Venez rire avec nous !</p>
            </div>
            <div class="footer-widget">
                <h3>Liens Rapides</h3>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_id'        => 'footer-menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                ) );
                ?>
            </div>
            <div class="footer-widget">
                <h3>Contact</h3>
                <p>Email: contact@angerscomedyclub.com</p>
            </div>
        </div>
        <div class="site-info">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Tous droits réservés.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
