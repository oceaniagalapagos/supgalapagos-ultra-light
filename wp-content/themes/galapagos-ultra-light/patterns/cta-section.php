<?php
/**
 * Title: Call to Action Section
 * Slug: galapagos-ultra-light/cta
 * Categories: galapagos-ultra-light, featured
 * Keywords: cta, call-to-action, button
 * Description: Sección CTA con título, descripción y botón
 * Viewport Width: 1200
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"color":{"background":"var(--sg-orange)","text":"var(--sg-white)"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="background-color: var(--sg-orange); color: var(--sg-white); padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
    <!-- wp:heading {"textAlign":"center","textColor":"base","fontSize":"x-large"} -->
    <h2 class="wp-block-heading has-text-align-center has-base-color has-text-color has-x-large-font-size">
        <?php echo esc_html__( '¿Listo para tu aventura?', 'galapagos-ultra-light' ); ?>
    </h2>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"align":"center","textColor":"base"} -->
    <p class="has-text-align-center has-base-color has-text-color">
        <?php echo esc_html__( 'Contacta con nosotros hoy para reservar tu tour y vive la experiencia de tu vida.', 'galapagos-ultra-light' ); ?>
    </p>
    <!-- /wp:paragraph -->
    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons">
        <!-- wp:button {"backgroundColor":"accent","textColor":"contrast"} -->
        <div class="wp-block-button">
            <a class="wp-block-button__link has-contrast-color has-accent-background-color has-text-color has-background wp-element-button">
                <?php echo esc_html__( 'Contactar Ahora', 'galapagos-ultra-light' ); ?>
            </a>
        </div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
